<?php

namespace App\Http\Controllers\Volunteers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Volunteers\RecordAttendanceRequest;
use App\Models\DutyAssignment;
use App\Models\DutyAttendance;
use App\Models\Event;
use App\Services\DutyAttendanceService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DutyAttendanceController extends Controller implements HasMiddleware
{
    public function __construct(
        protected DutyAttendanceService $attendanceService
    ) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:manage_duty_attendance'),
        ];
    }

    /**
     * Display general attendance log across all duties.
     */
    public function index(Request $request): View|JsonResponse
    {
        if (($request->ajax() || $request->wantsJson()) && $request->has('draw')) {
            return $this->dataTableResponse($request);
        }

        $events = Event::orderByDesc('start_date')->get();

        $metrics = [
            'total' => DutyAttendance::count(),
            'present' => DutyAttendance::where('attendance_status', DutyAttendance::STATUS_PRESENT)->count(),
            'late' => DutyAttendance::where('attendance_status', DutyAttendance::STATUS_LATE)->count(),
            'absent' => DutyAttendance::where('attendance_status', DutyAttendance::STATUS_ABSENT)->count(),
            'excused' => DutyAttendance::where('attendance_status', DutyAttendance::STATUS_EXCUSED)->count(),
        ];

        return view('volunteers.attendance.index', compact('events', 'metrics'));
    }

    /**
     * DataTables response for attendance records.
     */
    protected function dataTableResponse(Request $request): JsonResponse
    {
        $draw = $request->integer('draw');
        $start = $request->integer('start', 0);
        $length = $request->integer('length', 15);
        $searchValue = trim($request->input('search.value', ''));

        $query = DutyAttendance::query()
            ->with(['dutyAssignment.event', 'dutyAssignment.serviceCategory', 'person', 'recorder']);

        $totalRecords = DutyAttendance::count();

        // Event filter
        if ($request->filled('event_id')) {
            $eventId = $request->integer('event_id');
            $query->whereHas('dutyAssignment', function ($q) use ($eventId) {
                $q->where('event_id', $eventId);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('attendance_status', $request->input('status'));
        }

        // Date filter
        if ($request->filled('date')) {
            $date = $request->input('date');
            $query->whereHas('dutyAssignment', function ($q) use ($date) {
                $q->whereDate('duty_date', $date);
            });
        }

        // Search
        if (! empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->whereHas('person', function ($pq) use ($searchValue) {
                    $pq->where('name_en', 'like', "%{$searchValue}%")
                        ->orWhere('name_bn', 'like', "%{$searchValue}%")
                        ->orWhere('phone', 'like', "%{$searchValue}%")
                        ->orWhere('person_code', 'like', "%{$searchValue}%");
                })->orWhereHas('dutyAssignment', function ($dq) use ($searchValue) {
                    $dq->where('assignment_code', 'like', "%{$searchValue}%")
                        ->orWhere('title_en', 'like', "%{$searchValue}%");
                });
            });
        }

        $filteredRecords = (clone $query)->count();

        $attendances = $query->latest('created_at')
            ->skip($start)
            ->take($length)
            ->get();

        $data = $attendances->map(function (DutyAttendance $att) {
            $person = $att->person;
            $duty = $att->dutyAssignment;

            return [
                'person' => '
                    <div class="d-flex align-items-center">
                        <img src="'.$person->avatar_url.'" class="rounded-circle me-2" width="32" height="32" alt="">
                        <div>
                            <div class="fw-semibold">'.e($person->name_en).'</div>
                            <small class="text-muted">'.e($person->person_code).'</small>
                        </div>
                    </div>',
                'duty' => '
                    <div>
                        <a href="'.route('volunteers.duties.show', $duty->id).'" class="fw-semibold text-decoration-none">'.e($duty->title).'</a>
                        <div class="small text-muted font-monospace">'.e($duty->assignment_code).'</div>
                    </div>',
                'event' => $duty->event ? e($duty->event->name_en) : '—',
                'date' => $duty->duty_date->format('d M, Y'),
                'timing' => '<small>'.($att->check_in_time ? e($att->check_in_time) : '—').' to '.($att->check_out_time ? e($att->check_out_time) : '—').'</small>',
                'status' => '<span class="badge '.$att->status_badge_class.'">'.e($att->status_label).'</span>',
                'remarks' => $att->remarks ? '<small class="text-muted">'.e($att->remarks).'</small>' : '—',
                'recorded_by' => $att->recorder ? e($att->recorder->name) : '—',
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Interactive Duty Attendance Sheet for a specific duty.
     */
    public function sheet(DutyAssignment $duty): View|RedirectResponse
    {
        if ($duty->status === DutyAssignment::STATUS_CANCELLED) {
            return redirect()->route('volunteers.duties.show', $duty->id)
                ->with('error', __('volunteers.cannot_record_attendance_for_cancelled_duty'));
        }

        $duty->load([
            'event',
            'serviceCategory',
            'assignedPeople.volunteerProfile',
            'attendances',
        ]);

        $attendancesByPerson = $duty->attendances->keyBy('person_id');

        return view('volunteers.attendance.sheet', compact('duty', 'attendancesByPerson'));
    }

    /**
     * Store bulk attendance for duty assignment.
     */
    public function store(RecordAttendanceRequest $request, DutyAssignment $duty): RedirectResponse
    {
        try {
            $savedCount = $this->attendanceService->recordBulkAttendance(
                $duty,
                $request->input('records', []),
                auth()->id()
            );

            return redirect()->route('volunteers.duties.show', $duty->id)
                ->with('success', __('volunteers.attendance_recorded_successfully', ['count' => $savedCount]));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * AJAX endpoint: Quick record single attendance.
     */
    public function quickRecord(Request $request, DutyAssignment $duty): JsonResponse
    {
        $request->validate([
            'person_id' => ['required', 'integer', 'exists:people,id'],
            'attendance_status' => ['required', 'string', 'in:present,absent,late,excused'],
            'check_in_time' => ['nullable', 'string'],
            'check_out_time' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $attendance = $this->attendanceService->recordSingleAttendance(
                $duty,
                $request->integer('person_id'),
                $request->only(['attendance_status', 'check_in_time', 'check_out_time', 'remarks']),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'status' => $attendance->attendance_status,
                'status_label' => $attendance->status_label,
                'status_badge' => $attendance->status_badge_class,
                'message' => __('volunteers.attendance_updated'),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
