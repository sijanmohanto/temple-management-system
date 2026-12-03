<?php

namespace App\Http\Controllers\Volunteers;

use App\Http\Controllers\Controller;
use App\Models\DutyAssignment;
use App\Models\DutyAttendance;
use App\Models\ServiceCategory;
use App\Models\VolunteerProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class VolunteerDashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_sevaks_volunteers'),
        ];
    }

    /**
     * Display Volunteer & Sevak management dashboard.
     */
    public function index(Request $request): View
    {
        $today = Carbon::today()->toDateString();

        // High-level statistics
        $totalVolunteers = VolunteerProfile::count();
        $activeVolunteers = VolunteerProfile::active()->count();
        $totalCategories = ServiceCategory::active()->count();

        // Duties statistics
        $scheduledDutiesCount = DutyAssignment::where('status', DutyAssignment::STATUS_SCHEDULED)->count();
        $inProgressDutiesCount = DutyAssignment::where('status', DutyAssignment::STATUS_IN_PROGRESS)->count();
        $completedDutiesCount = DutyAssignment::where('status', DutyAssignment::STATUS_COMPLETED)->count();

        $todayDuties = DutyAssignment::with(['event', 'serviceCategory', 'assignedPeople'])
            ->whereDate('duty_date', $today)
            ->where('status', '!=', DutyAssignment::STATUS_CANCELLED)
            ->orderBy('start_time')
            ->get();

        $upcomingDuties = DutyAssignment::with(['event', 'serviceCategory', 'assignedPeople'])
            ->whereDate('duty_date', '>', $today)
            ->where('status', '!=', DutyAssignment::STATUS_CANCELLED)
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        // Attendance stats for today
        $todayDutyIds = $todayDuties->pluck('id');
        $todayTotalScheduled = 0;
        foreach ($todayDuties as $d) {
            $todayTotalScheduled += $d->assignedPeople->count();
        }

        $todayAttendances = DutyAttendance::whereIn('duty_assignment_id', $todayDutyIds)->get();
        $todayPresentCount = $todayAttendances->whereIn('attendance_status', [DutyAttendance::STATUS_PRESENT, DutyAttendance::STATUS_LATE])->count();
        $todayLateCount = $todayAttendances->where('attendance_status', DutyAttendance::STATUS_LATE)->count();
        $todayAbsentCount = $todayAttendances->where('attendance_status', DutyAttendance::STATUS_ABSENT)->count();

        $attendanceRate = $todayTotalScheduled > 0 ? round(($todayPresentCount / $todayTotalScheduled) * 100, 1) : 0;

        // Recent completed duties
        $recentCompletedDuties = DutyAssignment::with(['event', 'serviceCategory', 'assignedPeople'])
            ->where('status', DutyAssignment::STATUS_COMPLETED)
            ->orderByDesc('duty_date')
            ->limit(5)
            ->get();

        return view('volunteers.dashboard', compact(
            'totalVolunteers',
            'activeVolunteers',
            'totalCategories',
            'scheduledDutiesCount',
            'inProgressDutiesCount',
            'completedDutiesCount',
            'todayDuties',
            'upcomingDuties',
            'todayTotalScheduled',
            'todayPresentCount',
            'todayLateCount',
            'todayAbsentCount',
            'attendanceRate',
            'recentCompletedDuties'
        ));
    }
}
