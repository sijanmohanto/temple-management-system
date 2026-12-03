<?php

namespace App\Http\Controllers\Volunteers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Volunteers\StoreVolunteerProfileRequest;
use App\Http\Requests\Volunteers\UpdateVolunteerProfileRequest;
use App\Http\Requests\Volunteers\UpdateVolunteerStatusRequest;
use App\Models\Classification;
use App\Models\DutyAssignment;
use App\Models\DutyAttendance;
use App\Models\ServiceCategory;
use App\Models\VolunteerProfile;
use App\Services\VolunteerService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VolunteerProfileController extends Controller implements HasMiddleware
{
    public function __construct(
        protected VolunteerService $volunteerService
    ) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_sevaks_volunteers', only: ['index', 'show', 'searchActive']),
            new Middleware('permission:create_sevaks_volunteers', only: ['create', 'store']),
            new Middleware('permission:edit_sevaks_volunteers', only: ['edit', 'update']),
            new Middleware('permission:manage_sevak_volunteer_status', only: ['updateStatus']),
        ];
    }

    /**
     * Display listing of Sevaks and Volunteers.
     */
    public function index(Request $request): View|JsonResponse
    {
        if (($request->ajax() || $request->wantsJson()) && $request->has('draw')) {
            return $this->dataTableResponse($request);
        }

        $categories = ServiceCategory::active()->ordered()->get();
        $classifications = Classification::whereIn('slug', ['sevak', 'volunteer'])->get();

        $metrics = [
            'total' => VolunteerProfile::count(),
            'active' => VolunteerProfile::active()->count(),
            'inactive' => VolunteerProfile::inactive()->count(),
            'suspended' => VolunteerProfile::suspended()->count(),
        ];

        return view('volunteers.index', compact('categories', 'classifications', 'metrics'));
    }

    /**
     * DataTables Server-Side Processing for Volunteer Directory.
     */
    protected function dataTableResponse(Request $request): JsonResponse
    {
        $draw = $request->integer('draw');
        $start = $request->integer('start', 0);
        $length = $request->integer('length', 15);
        $searchValue = trim($request->input('search.value', ''));

        $query = VolunteerProfile::query()
            ->with(['person.classifications', 'skills'])
            ->withCount([
                'dutyMembers as assigned_duties_count',
                'dutyMembers as completed_duties_count' => function ($q) {
                    $q->whereHas('dutyAssignment', function ($da) {
                        $da->where('status', DutyAssignment::STATUS_COMPLETED);
                    });
                },
            ]);

        $totalRecords = VolunteerProfile::count();

        // Status filter
        if ($request->filled('status')) {
            $query->where('service_status', $request->input('status'));
        }

        // Classification filter
        if ($request->filled('classification')) {
            $classificationSlug = $request->input('classification');
            $query->whereHas('person.classifications', function ($q) use ($classificationSlug) {
                $q->where('slug', $classificationSlug);
            });
        }

        // Skill / Service Category filter
        if ($request->filled('skill_id')) {
            $skillId = $request->integer('skill_id');
            $query->whereHas('skills', function ($q) use ($skillId) {
                $q->where('service_categories.id', $skillId);
            });
        }

        // Global search
        if (! empty($searchValue)) {
            $query->whereHas('person', function ($q) use ($searchValue) {
                $q->where('name_en', 'like', "%{$searchValue}%")
                    ->orWhere('name_bn', 'like', "%{$searchValue}%")
                    ->orWhere('phone', 'like', "%{$searchValue}%")
                    ->orWhere('person_code', 'like', "%{$searchValue}%");
            });
        }

        $filteredRecords = (clone $query)->count();

        $profiles = $query->latest('registration_date')
            ->skip($start)
            ->take($length)
            ->get();

        $data = $profiles->map(function (VolunteerProfile $profile) {
            $person = $profile->person;
            $classificationsHtml = $person->classifications->map(function ($c) {
                $badgeClass = $c->slug === 'sevak' ? 'bg-primary' : 'bg-info text-dark';

                return '<span class="badge '.$badgeClass.' me-1">'.e($c->name).'</span>';
            })->implode('');

            $skillsHtml = $profile->skills->take(3)->map(function ($s) {
                return '<span class="badge bg-light text-dark border me-1">'.e($s->name).'</span>';
            })->implode('');

            if ($profile->skills->count() > 3) {
                $skillsHtml .= '<span class="badge bg-secondary">+'.($profile->skills->count() - 3).'</span>';
            }

            $statusBadge = '<span class="badge '.$profile->status_badge_class.'">'.e($profile->status_label).'</span>';

            $actions = '<div class="btn-group btn-group-sm">';
            $actions .= '<a href="'.route('volunteers.show', $profile->id).'" class="btn btn-outline-primary" title="'.__('common.view').'"><i class="bi bi-eye"></i></a>';
            if (auth()->user()->hasPermission('edit_sevaks_volunteers')) {
                $actions .= '<a href="'.route('volunteers.edit', $profile->id).'" class="btn btn-outline-secondary" title="'.__('common.edit').'"><i class="bi bi-pencil"></i></a>';
            }
            if (auth()->user()->hasPermission('create_duty_assignments') && $profile->isActive()) {
                $actions .= '<a href="'.route('volunteers.duties.create', ['person_id' => $person->id]).'" class="btn btn-outline-success" title="'.__('volunteers.assign_duty').'"><i class="bi bi-calendar-plus"></i></a>';
            }
            $actions .= '</div>';

            return [
                'name' => '
                    <div class="d-flex align-items-center">
                        <img src="'.$person->avatar_url.'" class="rounded-circle me-2" width="36" height="36" alt="">
                        <div>
                            <div class="fw-semibold">'.e($person->name_en).'</div>
                            <small class="text-muted">'.e($person->person_code).' | '.e($person->phone).'</small>
                        </div>
                    </div>',
                'classifications' => $classificationsHtml ?: '<span class="text-muted">—</span>',
                'skills' => $skillsHtml ?: '<span class="text-muted">—</span>',
                'assigned_duties' => '<span class="badge bg-secondary">'.$profile->assigned_duties_count.'</span>',
                'completed_duties' => '<span class="badge bg-success">'.$profile->completed_duties_count.'</span>',
                'status' => $statusBadge,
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
     * Show registration form (Option A and Option B).
     */
    public function create(): View
    {
        $categories = ServiceCategory::active()->ordered()->get();
        $classifications = Classification::whereIn('slug', ['sevak', 'volunteer'])->get();

        return view('volunteers.create', compact('categories', 'classifications'));
    }

    /**
     * Store registration (Option A or Option B).
     */
    public function store(StoreVolunteerProfileRequest $request): RedirectResponse
    {
        $mode = $request->input('registration_mode', 'existing');

        try {
            if ($mode === 'existing') {
                $profile = $this->volunteerService->registerExistingPerson(
                    $request->validated(),
                    auth()->id()
                );
            } else {
                $personData = $request->only([
                    'name_en', 'name_bn', 'phone', 'email', 'gender', 'blood_group',
                    'present_address', 'permanent_address', 'father_name', 'mother_name', 'occupation',
                ]);
                $profileData = $request->only([
                    'service_status', 'registration_date', 'classifications', 'skill_ids',
                    'availability_notes', 'emergency_contact_name', 'emergency_contact_relation',
                    'emergency_contact_phone', 'experience_notes', 'remarks',
                ]);

                $profile = $this->volunteerService->registerNewPerson(
                    $personData,
                    $profileData,
                    auth()->id()
                );
            }

            return redirect()->route('volunteers.show', $profile->id)
                ->with('success', __('volunteers.registered_successfully'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display volunteer profile details and duty history.
     */
    public function show(VolunteerProfile $volunteer): View
    {
        $volunteer->load([
            'person.classifications',
            'person.family',
            'skills',
            'statusChangedByUser',
            'creator',
        ]);

        $person = $volunteer->person;

        // Upcoming and active duties
        $upcomingDuties = DutyAssignment::whereHas('members', function ($q) use ($person) {
            $q->where('person_id', $person->id);
        })
            ->with(['event', 'serviceCategory'])
            ->where('status', '!=', DutyAssignment::STATUS_CANCELLED)
            ->where('duty_date', '>=', now()->toDateString())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->get();

        // Completed and past duties
        $pastDuties = DutyAssignment::whereHas('members', function ($q) use ($person) {
            $q->where('person_id', $person->id);
        })
            ->with(['event', 'serviceCategory', 'attendances' => function ($q) use ($person) {
                $q->where('person_id', $person->id);
            }])
            ->where(function ($q) {
                $q->where('status', DutyAssignment::STATUS_COMPLETED)
                    ->orWhere('duty_date', '<', now()->toDateString());
            })
            ->orderByDesc('duty_date')
            ->paginate(10);

        // Attendance summary
        $totalDutiesCount = DutyAssignment::whereHas('members', function ($q) use ($person) {
            $q->where('person_id', $person->id);
        })->where('status', '!=', DutyAssignment::STATUS_CANCELLED)->count();

        $attendances = DutyAttendance::where('person_id', $person->id)->get();
        $presentCount = $attendances->where('attendance_status', DutyAttendance::STATUS_PRESENT)->count();
        $lateCount = $attendances->where('attendance_status', DutyAttendance::STATUS_LATE)->count();
        $absentCount = $attendances->where('attendance_status', DutyAttendance::STATUS_ABSENT)->count();
        $excusedCount = $attendances->where('attendance_status', DutyAttendance::STATUS_EXCUSED)->count();

        $attendanceRate = $totalDutiesCount > 0 ? round((($presentCount + $lateCount) / $totalDutiesCount) * 100, 1) : 0;

        return view('volunteers.show', compact(
            'volunteer',
            'person',
            'upcomingDuties',
            'pastDuties',
            'totalDutiesCount',
            'presentCount',
            'lateCount',
            'absentCount',
            'excusedCount',
            'attendanceRate'
        ));
    }

    /**
     * Show edit form.
     */
    public function edit(VolunteerProfile $volunteer): View
    {
        $volunteer->load(['person.classifications', 'skills']);
        $categories = ServiceCategory::active()->ordered()->get();
        $classifications = Classification::whereIn('slug', ['sevak', 'volunteer'])->get();

        return view('volunteers.edit', compact('volunteer', 'categories', 'classifications'));
    }

    /**
     * Update volunteer profile.
     */
    public function update(UpdateVolunteerProfileRequest $request, VolunteerProfile $volunteer): RedirectResponse
    {
        try {
            $this->volunteerService->updateProfile(
                $volunteer,
                $request->validated(),
                auth()->id()
            );

            return redirect()->route('volunteers.show', $volunteer->id)
                ->with('success', __('volunteers.updated_successfully'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Update volunteer service status (active, inactive, suspended).
     */
    public function updateStatus(UpdateVolunteerStatusRequest $request, VolunteerProfile $volunteer): RedirectResponse
    {
        try {
            $this->volunteerService->updateStatus(
                $volunteer,
                $request->input('service_status'),
                $request->input('reason'),
                auth()->id()
            );

            return back()->with('success', __('volunteers.status_updated_successfully'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * AJAX endpoint: Search active Sevaks/Volunteers for Select2 duty assignment.
     */
    public function searchActive(Request $request): JsonResponse
    {
        $term = trim($request->input('q', ''));
        $categoryId = $request->integer('category_id');

        $query = VolunteerProfile::active()
            ->with(['person.classifications', 'skills'])
            ->whereHas('person');

        if (! empty($term)) {
            $query->whereHas('person', function ($q) use ($term) {
                $q->where('name_en', 'like', "%{$term}%")
                    ->orWhere('name_bn', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('person_code', 'like', "%{$term}%");
            });
        }

        if ($categoryId > 0) {
            // Priority ordering for volunteers with matching category skill
            $query->orderByRaw("(EXISTS (SELECT 1 FROM volunteer_profile_skills WHERE volunteer_profile_id = volunteer_profiles.id AND service_category_id = {$categoryId})) DESC");
        }

        $volunteers = $query->limit(20)->get();

        $results = $volunteers->map(function (VolunteerProfile $v) {
            $skills = $v->skills->pluck('name')->implode(', ');
            $skillText = $skills ? " [{$skills}]" : '';

            return [
                'id' => $v->person_id,
                'text' => "{$v->person->name_en} ({$v->person->person_code}) - {$v->person->phone}{$skillText}",
                'name' => $v->person->name_en,
                'code' => $v->person->person_code,
                'phone' => $v->person->phone,
            ];
        });

        return response()->json(['results' => $results]);
    }
}
