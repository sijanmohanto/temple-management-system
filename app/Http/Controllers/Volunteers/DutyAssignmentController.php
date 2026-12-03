<?php

namespace App\Http\Controllers\Volunteers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Volunteers\CancelDutyAssignmentRequest;
use App\Http\Requests\Volunteers\StoreDutyAssignmentRequest;
use App\Http\Requests\Volunteers\UpdateDutyAssignmentRequest;
use App\Models\DutyAssignment;
use App\Models\Event;
use App\Models\Person;
use App\Models\ServiceCategory;
use App\Services\DutyAssignmentService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DutyAssignmentController extends Controller implements HasMiddleware
{
    public function __construct(
        protected DutyAssignmentService $dutyService
    ) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_duty_assignments', only: ['index', 'schedule', 'show', 'checkConflict']),
            new Middleware('permission:create_duty_assignments', only: ['create', 'store']),
            new Middleware('permission:edit_duty_assignments', only: ['edit', 'update']),
            new Middleware('permission:cancel_duty_assignments', only: ['cancel']),
            new Middleware('permission:complete_duty_assignments', only: ['complete']),
        ];
    }

    /**
     * Display listing of Duty Assignments.
     */
    public function index(Request $request): View|JsonResponse
    {
        if (($request->ajax() || $request->wantsJson()) && $request->has('draw')) {
            return $this->dataTableResponse($request);
        }

        $events = Event::orderByDesc('start_date')->get();
        $categories = ServiceCategory::active()->ordered()->get();

        $metrics = [
            'total' => DutyAssignment::count(),
            'scheduled' => DutyAssignment::where('status', DutyAssignment::STATUS_SCHEDULED)->count(),
            'in_progress' => DutyAssignment::where('status', DutyAssignment::STATUS_IN_PROGRESS)->count(),
            'completed' => DutyAssignment::where('status', DutyAssignment::STATUS_COMPLETED)->count(),
            'cancelled' => DutyAssignment::where('status', DutyAssignment::STATUS_CANCELLED)->count(),
        ];

        return view('volunteers.duties.index', compact('events', 'categories', 'metrics'));
    }

    /**
     * DataTables Server-Side Processing for Duty Assignments.
     */
    protected function dataTableResponse(Request $request): JsonResponse
    {
        $draw = $request->integer('draw');
        $start = $request->integer('start', 0);
        $length = $request->integer('length', 15);
        $searchValue = trim($request->input('search.value', ''));

        $query = DutyAssignment::query()
            ->with(['event', 'serviceCategory', 'assignedPeople']);

        $totalRecords = DutyAssignment::count();

        // Event filter
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }

        // Category filter
        if ($request->filled('service_category_id')) {
            $query->where('service_category_id', $request->integer('service_category_id'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Priority filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        // Date filter
        if ($request->filled('duty_date')) {
            $query->whereDate('duty_date', $request->input('duty_date'));
        }

        // Search
        if (! empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('assignment_code', 'like', "%{$searchValue}%")
                    ->orWhere('title_en', 'like', "%{$searchValue}%")
                    ->orWhere('title_bn', 'like', "%{$searchValue}%")
                    ->orWhere('location', 'like', "%{$searchValue}%")
                    ->orWhereHas('event', function ($eq) use ($searchValue) {
                        $eq->where('name_en', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('assignedPeople', function ($pq) use ($searchValue) {
                        $pq->where('name_en', 'like', "%{$searchValue}%")
                            ->orWhere('phone', 'like', "%{$searchValue}%");
                    });
            });
        }

        $filteredRecords = (clone $query)->count();

        $duties = $query->latest('duty_date')
            ->orderBy('start_time')
            ->skip($start)
            ->take($length)
            ->get();

        $data = $duties->map(function (DutyAssignment $duty) {
            $membersCount = $duty->assignedPeople->count();
            $memberAvatars = $duty->assignedPeople->take(3)->map(function ($p) {
                return '<img src="'.$p->avatar_url.'" class="rounded-circle border border-white" width="28" height="28" title="'.e($p->name_en).'" style="margin-left: -6px;">';
            })->implode('');

            if ($membersCount > 3) {
                $memberAvatars .= '<span class="badge bg-secondary rounded-pill ms-1">+'.($membersCount - 3).'</span>';
            }

            $actions = '<div class="btn-group btn-group-sm">';
            $actions .= '<a href="'.route('volunteers.duties.show', $duty->id).'" class="btn btn-outline-primary" title="'.__('common.view').'"><i class="bi bi-eye"></i></a>';

            if (auth()->user()->hasPermission('manage_duty_attendance') && $duty->status !== DutyAssignment::STATUS_CANCELLED) {
                $actions .= '<a href="'.route('volunteers.attendance.sheet', $duty->id).'" class="btn btn-outline-success" title="'.__('volunteers.attendance_sheet').'"><i class="bi bi-card-checklist"></i></a>';
            }

            if (auth()->user()->hasPermission('edit_duty_assignments') && $duty->status !== DutyAssignment::STATUS_CANCELLED) {
                $actions .= '<a href="'.route('volunteers.duties.edit', $duty->id).'" class="btn btn-outline-secondary" title="'.__('common.edit').'"><i class="bi bi-pencil"></i></a>';
            }

            $actions .= '</div>';

            return [
                'code_title' => '
                    <div>
                        <a href="'.route('volunteers.duties.show', $duty->id).'" class="fw-bold text-decoration-none">'.e($duty->title).'</a>
                        <div class="small text-muted font-monospace">'.e($duty->assignment_code).'</div>
                    </div>',
                'event' => $duty->event ? e($duty->event->name_en) : '<span class="text-muted">—</span>',
                'category' => $duty->serviceCategory ? '<span class="badge bg-light text-dark border">'.e($duty->serviceCategory->name).'</span>' : '<span class="text-muted">—</span>',
                'schedule' => '
                    <div>
                        <div class="fw-semibold">'.$duty->duty_date->format('d M, Y').'</div>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i>'.e($duty->time_range).'</small>
                    </div>',
                'location' => $duty->location ? '<small><i class="bi bi-geo-alt text-danger me-1"></i>'.e($duty->location).'</small>' : '<span class="text-muted">—</span>',
                'assigned' => '<div class="d-flex align-items-center" style="padding-left: 6px;">'.$memberAvatars.'</div>',
                'priority' => '<span class="badge '.$duty->priority_badge_class.'">'.ucfirst($duty->priority).'</span>',
                'status' => '<span class="badge '.$duty->status_badge_class.'">'.ucfirst(str_replace('_', ' ', $duty->status)).'</span>',
                'actions' => $actions,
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
     * Dedicated Duty Schedule and Shift Management View.
     */
    public function schedule(Request $request): View
    {
        $selectedDate = $request->input('date', Carbon::today()->toDateString());
        $eventId = $request->integer('event_id');
        $categoryId = $request->integer('category_id');

        $query = DutyAssignment::query()
            ->with(['event', 'serviceCategory', 'assignedPeople'])
            ->where('status', '!=', DutyAssignment::STATUS_CANCELLED);

        if ($eventId > 0) {
            $query->where('event_id', $eventId);
        }

        if ($categoryId > 0) {
            $query->where('service_category_id', $categoryId);
        }

        // Group by date for the selected week or date
        $startDate = Carbon::parse($selectedDate)->startOfWeek();
        $endDate = Carbon::parse($selectedDate)->endOfWeek();

        $weekDuties = (clone $query)
            ->whereBetween('duty_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($d) => $d->duty_date->toDateString());

        $events = Event::orderByDesc('start_date')->get();
        $categories = ServiceCategory::active()->ordered()->get();

        return view('volunteers.duties.schedule', compact(
            'weekDuties',
            'selectedDate',
            'startDate',
            'endDate',
            'events',
            'categories',
            'eventId',
            'categoryId'
        ));
    }

    /**
     * Show create duty form.
     */
    public function create(Request $request): View
    {
        $events = Event::whereIn('status', [Event::STATUS_ACTIVE, Event::STATUS_UPCOMING])->orderBy('start_date')->get();
        $categories = ServiceCategory::active()->ordered()->get();

        $preselectedPerson = null;
        if ($request->has('person_id')) {
            $preselectedPerson = Person::find($request->integer('person_id'));
        }

        return view('volunteers.duties.create', compact('events', 'categories', 'preselectedPerson'));
    }

    /**
     * Store newly created Duty Assignment.
     */
    public function store(StoreDutyAssignmentRequest $request): RedirectResponse
    {
        try {
            $data = $request->only([
                'event_id', 'service_category_id', 'title_en', 'title_bn',
                'duty_date', 'start_time', 'end_time', 'location',
                'instructions', 'priority',
            ]);
            $memberIds = $request->input('member_ids', []);
            $overrideConflict = $request->boolean('override_conflict', false);

            $assignment = $this->dutyService->createAssignment(
                $data,
                $memberIds,
                $overrideConflict,
                auth()->id()
            );

            return redirect()->route('volunteers.duties.show', $assignment->id)
                ->with('success', __('volunteers.duty_created_successfully'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display duty assignment details.
     */
    public function show(DutyAssignment $duty): View
    {
        $duty->load([
            'event',
            'serviceCategory',
            'assignedPeople.volunteerProfile',
            'attendances.recorder',
            'creator',
            'completer',
            'canceller',
        ]);

        // Key attendance records by person_id
        $attendancesByPerson = $duty->attendances->keyBy('person_id');

        return view('volunteers.duties.show', compact('duty', 'attendancesByPerson'));
    }

    /**
     * Show edit form.
     */
    public function edit(DutyAssignment $duty): View
    {
        if ($duty->status === DutyAssignment::STATUS_CANCELLED) {
            return redirect()->route('volunteers.duties.show', $duty->id)
                ->with('error', __('volunteers.cannot_update_cancelled_duty'));
        }

        $duty->load(['event', 'serviceCategory', 'assignedPeople']);
        $events = Event::orderBy('start_date')->get();
        $categories = ServiceCategory::active()->ordered()->get();

        return view('volunteers.duties.edit', compact('duty', 'events', 'categories'));
    }

    /**
     * Update duty assignment.
     */
    public function update(UpdateDutyAssignmentRequest $request, DutyAssignment $duty): RedirectResponse
    {
        try {
            $data = $request->only([
                'event_id', 'service_category_id', 'title_en', 'title_bn',
                'duty_date', 'start_time', 'end_time', 'location',
                'instructions', 'priority',
            ]);
            $memberIds = $request->input('member_ids');
            $overrideConflict = $request->boolean('override_conflict', false);

            $this->dutyService->updateAssignment(
                $duty,
                $data,
                $memberIds,
                $overrideConflict,
                auth()->id()
            );

            return redirect()->route('volunteers.duties.show', $duty->id)
                ->with('success', __('volunteers.duty_updated_successfully'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel duty assignment.
     */
    public function cancel(CancelDutyAssignmentRequest $request, DutyAssignment $duty): RedirectResponse
    {
        try {
            $this->dutyService->cancelAssignment(
                $duty,
                $request->input('reason'),
                auth()->id()
            );

            return back()->with('success', __('volunteers.duty_cancelled_successfully'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Complete duty assignment.
     */
    public function complete(Request $request, DutyAssignment $duty): RedirectResponse
    {
        try {
            $this->dutyService->completeAssignment(
                $duty,
                $request->input('completion_notes'),
                auth()->id()
            );

            return back()->with('success', __('volunteers.duty_completed_successfully'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * AJAX endpoint: Check for schedule conflicts on the fly.
     */
    public function checkConflict(Request $request): JsonResponse
    {
        $personIds = (array) $request->input('member_ids', []);
        $dutyDate = (string) $request->input('duty_date', '');
        $startTime = (string) $request->input('start_time', '');
        $endTime = (string) $request->input('end_time', '');
        $excludeAssignmentId = $request->integer('exclude_assignment_id');

        if (empty($personIds) || empty($dutyDate) || empty($startTime) || empty($endTime)) {
            return response()->json(['has_conflict' => false, 'conflicts' => []]);
        }

        $conflicts = $this->dutyService->detectConflicts(
            $personIds,
            $dutyDate,
            $startTime,
            $endTime,
            $excludeAssignmentId ?: null
        );

        return response()->json([
            'has_conflict' => ! empty($conflicts),
            'conflicts' => $conflicts,
        ]);
    }
}
