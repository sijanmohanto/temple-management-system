@extends('layouts.app')

@section('title', __('volunteers.dashboard'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.module_title') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.dashboard') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @if(auth()->user()->hasPermission('create_sevaks_volunteers'))
                <a href="{{ route('volunteers.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i> {{ __('volunteers.register_volunteer') }}
                </a>
            @endif
            @if(auth()->user()->hasPermission('create_duty_assignments'))
                <a href="{{ route('volunteers.duties.create') }}" class="btn btn-success">
                    <i class="bi bi-calendar-plus me-1"></i> {{ __('volunteers.create_duty') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 border-start border-primary border-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted small fw-semibold">{{ __('volunteers.total_volunteers') }}</div>
                            <div class="h3 fw-bold mb-0 text-dark">{{ $totalVolunteers }}</div>
                            <small class="text-success"><i class="bi bi-check-circle me-1"></i>{{ $activeVolunteers }} {{ __('volunteers.status_active') }}</small>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                            <i class="bi bi-people fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 border-start border-info border-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted small fw-semibold">{{ __('volunteers.scheduled_duties') }}</div>
                            <div class="h3 fw-bold mb-0 text-dark">{{ $scheduledDutiesCount }}</div>
                            <small class="text-info"><i class="bi bi-clock me-1"></i>{{ $inProgressDutiesCount }} {{ __('volunteers.status_in_progress') }}</small>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle">
                            <i class="bi bi-calendar-check fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 border-start border-success border-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted small fw-semibold">{{ __('volunteers.completed_duties') }}</div>
                            <div class="h3 fw-bold mb-0 text-dark">{{ $completedDutiesCount }}</div>
                            <small class="text-muted">{{ __('volunteers.service_categories') }}: {{ $totalCategories }}</small>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                            <i class="bi bi-check2-all fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 border-start border-warning border-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase text-muted small fw-semibold">{{ __('volunteers.today_attendance_rate') }}</div>
                            <div class="h3 fw-bold mb-0 text-dark">{{ $attendanceRate }}%</div>
                            <small class="text-muted">{{ $todayPresentCount }} / {{ $todayTotalScheduled }} {{ __('volunteers.attendance_present') }}</small>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                            <i class="bi bi-person-check fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area: Today's Duties & Upcoming Duties -->
    <div class="row g-4">
        <!-- Today's Duties -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="bi bi-calendar-event text-primary me-2"></i>{{ __('volunteers.today_duties') }} ({{ $todayDuties->count() }})
                    </h5>
                    <a href="{{ route('volunteers.duties.schedule') }}" class="btn btn-sm btn-outline-primary">
                        {{ __('volunteers.duty_schedule') }} &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($todayDuties->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary"></i>
                            <p class="mb-0">{{ __('common.no_records_found') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>{{ __('volunteers.duty_title') }}</th>
                                        <th>{{ __('volunteers.service_category') }}</th>
                                        <th>{{ __('volunteers.time_range') }}</th>
                                        <th>{{ __('volunteers.assigned_members') }}</th>
                                        <th class="text-end">{{ __('common.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayDuties as $duty)
                                        <tr>
                                            <td>
                                                <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="fw-bold text-decoration-none">
                                                    {{ $duty->title }}
                                                </a>
                                                <div class="small text-muted font-monospace">{{ $duty->assignment_code }}</div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ $duty->serviceCategory?->name ?? '—' }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted fw-semibold">
                                                    <i class="bi bi-clock me-1"></i>{{ $duty->time_range }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary rounded-pill">
                                                    {{ $duty->assignedPeople->count() }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="btn btn-outline-primary" title="{{ __('common.view') }}">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @if(auth()->user()->hasPermission('manage_duty_attendance'))
                                                        <a href="{{ route('volunteers.attendance.sheet', $duty->id) }}" class="btn btn-outline-success" title="{{ __('volunteers.attendance_sheet') }}">
                                                            <i class="bi bi-card-checklist"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upcoming Duties & Shortcuts -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="bi bi-clock-history text-info me-2"></i>{{ __('volunteers.upcoming_duties') }}
                    </h5>
                    <a href="{{ route('volunteers.duties.index') }}" class="btn btn-sm btn-outline-info">
                        {{ __('common.view_all') }} &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($upcomingDuties->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <p class="mb-0">{{ __('common.no_records_found') }}</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($upcomingDuties as $duty)
                                <li class="list-group-item p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="fw-bold text-decoration-none">
                                                {{ $duty->title }}
                                            </a>
                                            <div class="small text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>{{ $duty->duty_date->format('d M, Y') }} | 
                                                <i class="bi bi-clock me-1"></i>{{ $duty->time_range }}
                                            </div>
                                        </div>
                                        <span class="badge {{ $duty->priority_badge_class }}">
                                            {{ ucfirst($duty->priority) }}
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <!-- Quick Management Links -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="bi bi-grid text-secondary me-2"></i>{{ __('common.quick_links') }}
                    </h5>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('volunteers.index') }}" class="btn btn-light w-100 text-start py-2 border">
                                <i class="bi bi-people text-primary me-2"></i>{{ __('volunteers.directory') }}
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('volunteers.categories.index') }}" class="btn btn-light w-100 text-start py-2 border">
                                <i class="bi bi-tags text-success me-2"></i>{{ __('volunteers.service_categories') }}
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('volunteers.attendance.index') }}" class="btn btn-light w-100 text-start py-2 border">
                                <i class="bi bi-card-checklist text-info me-2"></i>{{ __('volunteers.attendance') }}
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('volunteers.reports.summary') }}" class="btn btn-light w-100 text-start py-2 border">
                                <i class="bi bi-file-earmark-bar-graph text-warning me-2"></i>{{ __('volunteers.reports') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
