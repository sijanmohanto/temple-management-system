<?php

namespace App\Http\Controllers\Volunteers;

use App\Http\Controllers\Controller;
use App\Models\Classification;
use App\Models\DutyAssignment;
use App\Models\DutyAttendance;
use App\Models\Event;
use App\Models\Person;
use App\Models\ServiceCategory;
use App\Models\VolunteerProfile;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VolunteerReportController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_sevak_volunteer_reports', only: ['summary', 'eventDuties', 'attendance', 'personHistory']),
            new Middleware('permission:export_sevak_volunteer_reports', only: ['export']),
        ];
    }

    /**
     * Sevak & Volunteer Summary Report.
     */
    public function summary(Request $request): View
    {
        $status = $request->input('status');
        $classification = $request->input('classification');
        $categoryId = $request->integer('category_id');

        $query = VolunteerProfile::query()
            ->with(['person.classifications', 'skills'])
            ->withCount([
                'dutyMembers as total_duties_count',
                'dutyMembers as completed_duties_count' => function ($q) {
                    $q->whereHas('dutyAssignment', fn ($da) => $da->where('status', DutyAssignment::STATUS_COMPLETED));
                },
            ]);

        if (! empty($status)) {
            $query->where('service_status', $status);
        }

        if (! empty($classification)) {
            $query->whereHas('person.classifications', fn ($q) => $q->where('slug', $classification));
        }

        if ($categoryId > 0) {
            $query->whereHas('skills', fn ($q) => $q->where('service_categories.id', $categoryId));
        }

        $volunteers = $query->latest('registration_date')->get();
        $categories = ServiceCategory::active()->ordered()->get();
        $classifications = Classification::whereIn('slug', ['sevak', 'volunteer'])->get();

        return view('volunteers.reports.summary', compact('volunteers', 'categories', 'classifications', 'status', 'classification', 'categoryId'));
    }

    /**
     * Event-wise Duty Assignment Report.
     */
    public function eventDuties(Request $request): View
    {
        $eventId = $request->integer('event_id');
        $categoryId = $request->integer('category_id');
        $status = $request->input('status');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = DutyAssignment::query()
            ->with(['event', 'serviceCategory', 'assignedPeople', 'attendances']);

        if ($eventId > 0) {
            $query->where('event_id', $eventId);
        }

        if ($categoryId > 0) {
            $query->where('service_category_id', $categoryId);
        }

        if (! empty($status)) {
            $query->where('status', $status);
        }

        if (! empty($fromDate)) {
            $query->whereDate('duty_date', '>=', $fromDate);
        }

        if (! empty($toDate)) {
            $query->whereDate('duty_date', '<=', $toDate);
        }

        $duties = $query->orderByDesc('duty_date')->orderBy('start_time')->paginate(20)->withQueryString();
        $events = Event::orderByDesc('start_date')->get();
        $categories = ServiceCategory::active()->ordered()->get();

        return view('volunteers.reports.events', compact('duties', 'events', 'categories', 'eventId', 'categoryId', 'status', 'fromDate', 'toDate'));
    }

    /**
     * Volunteer Duty Attendance Report.
     */
    public function attendance(Request $request): View
    {
        $eventId = $request->integer('event_id');
        $status = $request->input('status');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = DutyAttendance::query()
            ->with(['dutyAssignment.event', 'dutyAssignment.serviceCategory', 'person']);

        if ($eventId > 0) {
            $query->whereHas('dutyAssignment', fn ($q) => $q->where('event_id', $eventId));
        }

        if (! empty($status)) {
            $query->where('attendance_status', $status);
        }

        if (! empty($fromDate)) {
            $query->whereHas('dutyAssignment', fn ($q) => $q->whereDate('duty_date', '>=', $fromDate));
        }

        if (! empty($toDate)) {
            $query->whereHas('dutyAssignment', fn ($q) => $q->whereDate('duty_date', '<=', $toDate));
        }

        $attendances = $query->latest('created_at')->paginate(25)->withQueryString();

        // Overall rate calculations
        $totalRecorded = DutyAttendance::count();
        $totalPresent = DutyAttendance::whereIn('attendance_status', [DutyAttendance::STATUS_PRESENT, DutyAttendance::STATUS_LATE])->count();
        $totalLate = DutyAttendance::where('attendance_status', DutyAttendance::STATUS_LATE)->count();
        $totalAbsent = DutyAttendance::where('attendance_status', DutyAttendance::STATUS_ABSENT)->count();
        $totalExcused = DutyAttendance::where('attendance_status', DutyAttendance::STATUS_EXCUSED)->count();
        $overallRate = $totalRecorded > 0 ? round(($totalPresent / $totalRecorded) * 100, 1) : 0;

        $events = Event::orderByDesc('start_date')->get();

        return view('volunteers.reports.attendance', compact(
            'attendances',
            'events',
            'eventId',
            'status',
            'fromDate',
            'toDate',
            'totalRecorded',
            'totalPresent',
            'totalLate',
            'totalAbsent',
            'totalExcused',
            'overallRate'
        ));
    }

    /**
     * Individual Sevak / Volunteer Service History.
     */
    public function personHistory(Request $request): View
    {
        $personId = $request->integer('person_id');
        $person = null;
        $duties = collect();
        $attendanceStats = [];

        if ($personId > 0) {
            $person = Person::with(['volunteerProfile.skills', 'classifications'])->find($personId);

            if ($person) {
                $duties = DutyAssignment::whereHas('members', fn ($q) => $q->where('person_id', $personId))
                    ->with(['event', 'serviceCategory', 'attendances' => fn ($q) => $q->where('person_id', $personId)])
                    ->orderByDesc('duty_date')
                    ->get();

                $totalAssigned = $duties->where('status', '!=', DutyAssignment::STATUS_CANCELLED)->count();
                $completed = $duties->where('status', DutyAssignment::STATUS_COMPLETED)->count();

                // ADV-02 Denominator Rule:
                // An assigned duty is eligible for historical attendance rate evaluation if:
                // 1. It is NOT cancelled (status != cancelled).
                // AND:
                // 2. Its attendance outcome is due or finalized, meaning:
                //    a. Duty is marked completed (status == completed), OR
                //    b. Attendance was explicitly recorded for this person on this duty, OR
                //    c. The duty date is strictly in the past (duty_date < today).
                // Future scheduled duties that have not yet occurred are strictly excluded so they do not lower the historical attendance rate.
                $today = Carbon::today()->toDateString();
                $eligibleDuties = $duties->filter(function (DutyAssignment $duty) use ($today) {
                    if ($duty->status === DutyAssignment::STATUS_CANCELLED) {
                        return false;
                    }

                    if ($duty->status === DutyAssignment::STATUS_COMPLETED) {
                        return true;
                    }

                    if ($duty->attendances->isNotEmpty()) {
                        return true;
                    }

                    return $duty->duty_date->toDateString() < $today;
                });

                $eligibleDutyIds = $eligibleDuties->pluck('id')->toArray();
                $eligibleCount = count($eligibleDutyIds);

                $eligibleAttendances = DutyAttendance::where('person_id', $personId)
                    ->whereIn('duty_assignment_id', $eligibleDutyIds)
                    ->get();

                $present = $eligibleAttendances->where('attendance_status', DutyAttendance::STATUS_PRESENT)->count();
                $late = $eligibleAttendances->where('attendance_status', DutyAttendance::STATUS_LATE)->count();
                $absent = $eligibleAttendances->where('attendance_status', DutyAttendance::STATUS_ABSENT)->count();
                $excused = $eligibleAttendances->where('attendance_status', DutyAttendance::STATUS_EXCUSED)->count();

                $rate = $eligibleCount > 0 ? round((($present + $late) / $eligibleCount) * 100, 1) : null;

                $attendanceStats = compact('totalAssigned', 'completed', 'eligibleCount', 'present', 'late', 'absent', 'excused', 'rate');
            }
        }

        $volunteers = VolunteerProfile::with('person')->orderBy('registration_date', 'desc')->get();

        return view('volunteers.reports.history', compact('person', 'duties', 'attendanceStats', 'volunteers', 'personId'));
    }

    /**
     * Export reports to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'summary');

        AuditLogger::log(
            'export_sevak_volunteer_reports',
            "Exported {$type} report for Sevaks and Volunteers"
        );

        return match ($type) {
            'events' => $this->exportEventDutiesCsv($request),
            'attendance' => $this->exportAttendanceCsv($request),
            default => $this->exportSummaryCsv($request),
        };
    }

    protected function exportSummaryCsv(Request $request): StreamedResponse
    {
        $filename = 'sevak_volunteers_summary_'.date('Y-m-d').'.csv';

        $query = VolunteerProfile::query()->with(['person.classifications', 'skills']);
        if ($request->filled('status')) {
            $query->where('service_status', $request->input('status'));
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return Response::stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['Person Code', 'Name', 'Phone', 'Classifications', 'Skills', 'Status', 'Registration Date', 'Emergency Contact', 'Emergency Phone']);

            $query->chunk(100, function ($profiles) use ($handle) {
                foreach ($profiles as $profile) {
                    $classifications = $profile->person->classifications->pluck('name')->implode(', ');
                    $skills = $profile->skills->pluck('name')->implode(', ');

                    fputcsv($handle, [
                        $profile->person->person_code,
                        $profile->person->name_en,
                        $profile->person->phone,
                        $classifications,
                        $skills,
                        ucfirst($profile->service_status),
                        $profile->registration_date->toDateString(),
                        $profile->emergency_contact_name,
                        $profile->emergency_contact_phone,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    protected function exportEventDutiesCsv(Request $request): StreamedResponse
    {
        $filename = 'event_duties_report_'.date('Y-m-d').'.csv';

        $query = DutyAssignment::query()->with(['event', 'serviceCategory', 'assignedPeople']);
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return Response::stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['Duty Code', 'Event', 'Title', 'Service Category', 'Date', 'Start Time', 'End Time', 'Location', 'Priority', 'Status', 'Assigned Count', 'Assigned Members']);

            $query->chunk(100, function ($duties) use ($handle) {
                foreach ($duties as $duty) {
                    $members = $duty->assignedPeople->pluck('name_en')->implode(', ');

                    fputcsv($handle, [
                        $duty->assignment_code,
                        $duty->event ? $duty->event->name_en : '',
                        $duty->title_en,
                        $duty->serviceCategory ? $duty->serviceCategory->name_en : '',
                        $duty->duty_date->toDateString(),
                        $duty->start_time,
                        $duty->end_time,
                        $duty->location,
                        ucfirst($duty->priority),
                        ucfirst($duty->status),
                        $duty->assignedPeople->count(),
                        $members,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    protected function exportAttendanceCsv(Request $request): StreamedResponse
    {
        $filename = 'volunteer_attendance_report_'.date('Y-m-d').'.csv';

        $query = DutyAttendance::query()->with(['dutyAssignment.event', 'dutyAssignment.serviceCategory', 'person', 'recorder']);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return Response::stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['Duty Code', 'Event', 'Duty Title', 'Person Code', 'Person Name', 'Date', 'Status', 'Check-In', 'Check-Out', 'Remarks', 'Recorded By']);

            $query->chunk(100, function ($attendances) use ($handle) {
                foreach ($attendances as $att) {
                    fputcsv($handle, [
                        $att->dutyAssignment->assignment_code,
                        $att->dutyAssignment->event ? $att->dutyAssignment->event->name_en : '',
                        $att->dutyAssignment->title_en,
                        $att->person->person_code,
                        $att->person->name_en,
                        $att->dutyAssignment->duty_date->toDateString(),
                        ucfirst($att->attendance_status),
                        $att->check_in_time,
                        $att->check_out_time,
                        $att->remarks,
                        $att->recorder ? $att->recorder->name : '',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
