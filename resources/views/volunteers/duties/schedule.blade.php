@extends('layouts.app')

@section('title', __('volunteers.duty_schedule'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.duty_schedule') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.duties.index') }}">{{ __('volunteers.duties') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.duty_schedule') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('volunteers.duties.index') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm">
                <i class="bi bi-list-task me-1"></i> {{ __('volunteers.duties') }}
            </a>
            @if(auth()->user()->hasPermission('create_duty_assignments'))
                <a href="{{ route('volunteers.duties.create', ['date' => $selectedDate]) }}" class="btn btn-primary rounded-pill px-3 shadow-sm" style="background-color: var(--temple-maroon, #75141c); border-color: var(--temple-maroon, #75141c);">
                    <i class="bi bi-calendar-plus me-1"></i> {{ __('volunteers.create_duty') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Calendar Navigation & Week Summary Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <!-- Left: Week Range Display & Icon Badge -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center text-white flex-shrink-0 shadow-sm" 
                         style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--temple-maroon, #75141c) 0%, #9e202f 100%);">
                        <i class="bi bi-calendar3-week fs-4"></i>
                    </div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h4 class="fw-bold mb-0 text-dark">
                                {{ $startDate->translatedFormat('d M, Y') }} — {{ $endDate->translatedFormat('d M, Y') }}
                            </h4>
                            @if(now()->between($startDate, $endDate))
                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 fw-semibold">
                                    <i class="bi bi-circle-fill text-danger me-1" style="font-size: 0.55rem; vertical-align: middle;"></i>{{ __('volunteers.current_week') }}
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small mt-1 d-flex flex-wrap align-items-center gap-2">
                            <span>
                                <i class="bi bi-check2-circle text-success me-1"></i>
                                {{ __('volunteers.total_shifts_this_week') }}: 
                                <strong class="text-dark">{{ $weekDuties->flatten()->count() }}</strong>
                            </span>
                            <span class="text-secondary">&bull;</span>
                            <span>
                                <i class="bi bi-calendar2-range text-primary me-1"></i>
                                {{ __('volunteers.active_schedule_days') }}: 
                                <strong class="text-dark">{{ $weekDuties->count() }} / 7</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right: Week Navigation Controls (Unified Pill) -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="btn-group shadow-sm rounded-pill overflow-hidden border bg-white" role="group">
                        <a href="{{ route('volunteers.duties.schedule', ['date' => $startDate->copy()->subWeek()->toDateString(), 'event_id' => $eventId, 'category_id' => $categoryId]) }}" 
                           class="btn btn-white btn-sm px-3 py-2 fw-medium border-0 d-inline-flex align-items-center gap-1"
                           title="{{ __('common.previous_week') }}">
                            <i class="bi bi-chevron-left"></i>
                            <span class="d-none d-sm-inline">{{ __('common.previous_week') }}</span>
                        </a>
                        <a href="{{ route('volunteers.duties.schedule', ['date' => now()->toDateString(), 'event_id' => $eventId, 'category_id' => $categoryId]) }}" 
                           class="btn btn-sm px-3 py-2 fw-bold border-0 border-start border-end {{ now()->between($startDate, $endDate) ? 'text-white' : 'btn-light text-primary' }}"
                           style="{{ now()->between($startDate, $endDate) ? 'background-color: var(--temple-maroon, #75141c); border-color: var(--temple-maroon, #75141c);' : '' }}"
                           title="{{ __('common.today') }}">
                            <i class="bi bi-calendar-check me-1"></i>{{ __('common.today') }}
                        </a>
                        <a href="{{ route('volunteers.duties.schedule', ['date' => $startDate->copy()->addWeek()->toDateString(), 'event_id' => $eventId, 'category_id' => $categoryId]) }}" 
                           class="btn btn-white btn-sm px-3 py-2 fw-medium border-0 d-inline-flex align-items-center gap-1"
                           title="{{ __('common.next_week') }}">
                            <span class="d-none d-sm-inline">{{ __('common.next_week') }}</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 7-Day Mini Calendar Ribbon -->
    <div class="row g-2 mb-4">
        @php
            $stripDate = $startDate->copy();
        @endphp
        @while($stripDate <= $endDate)
            @php
                $sDateKey = $stripDate->toDateString();
                $sIsToday = $stripDate->isToday();
                $sDutyCount = $weekDuties->get($sDateKey, collect())->count();
            @endphp
            <div class="col-6 col-sm-4 col-md-3 col-lg">
                <a href="#day-{{ $sDateKey }}" class="text-decoration-none">
                    <div class="card text-center p-2 rounded-3 h-100 transition-all border {{ $sIsToday ? 'border-primary bg-primary-subtle shadow-sm' : 'border-secondary-subtle bg-white hover-shadow' }}">
                        <div class="small fw-bold text-uppercase {{ $sIsToday ? 'text-primary' : 'text-muted' }}" style="font-size: 0.75rem;">
                            {{ $stripDate->translatedFormat('D') }}
                        </div>
                        <div class="fs-4 fw-bold {{ $sIsToday ? 'text-primary' : 'text-dark' }} my-1">
                            {{ $stripDate->format('d') }}
                        </div>
                        <div>
                            @if($sDutyCount > 0)
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0" style="font-size: 0.7rem;">
                                    {{ $sDutyCount }} {{ __('volunteers.duties') }}
                                </span>
                            @else
                                <span class="badge rounded-pill bg-light text-muted border px-2 py-0" style="font-size: 0.7rem;">
                                    ০
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @php $stripDate->addDay(); @endphp
        @endwhile
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('volunteers.duties.schedule') }}" method="GET" class="row g-3 align-items-end" id="scheduleFilterForm">
                <div class="col-md-4 col-lg-4">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-flag-fill me-1 text-primary"></i>{{ __('volunteers.event') }}
                    </label>
                    <select name="event_id" class="form-select rounded-3 shadow-none border-secondary-subtle" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_events') }}</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ $eventId == $event->id ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'bn' && $event->name_bn ? $event->name_bn : $event->name_en }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-lg-4">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-tag-fill me-1 text-success"></i>{{ __('volunteers.service_category') }}
                    </label>
                    <select name="category_id" class="form-select rounded-3 shadow-none border-secondary-subtle" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'bn' && $cat->name_bn ? $cat->name_bn : $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-lg-3">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-calendar-date me-1 text-danger"></i>{{ __('volunteers.duty_date') }}
                    </label>
                    <input type="date" name="date" class="form-control rounded-3 shadow-none border-secondary-subtle" value="{{ $selectedDate }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-1 col-lg-1 text-end">
                    <a href="{{ route('volunteers.duties.schedule') }}" class="btn btn-outline-secondary rounded-pill w-100 shadow-sm" title="{{ __('common.reset') }}">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Day-by-Day Roster List (Main Content Area) -->
    @php
        $currentDate = $startDate->copy();
    @endphp

    <div class="d-flex flex-column gap-4">
        @while($currentDate <= $endDate)
            @php
                $dateKey = $currentDate->toDateString();
                $isToday = $currentDate->isToday();
                $dayDuties = $weekDuties->get($dateKey, collect());
            @endphp

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden {{ $isToday ? 'border-start border-4' : '' }}" 
                 id="day-{{ $dateKey }}"
                 style="{{ $isToday ? 'border-left-color: var(--temple-maroon, #75141c) !important;' : '' }}">
                
                <!-- Day Header -->
                <div class="card-header bg-white border-bottom border-light-subtle py-3 px-3 px-md-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <!-- Left Date Block -->
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex flex-column align-items-center justify-content-center text-center shadow-xs flex-shrink-0"
                                 style="width: 54px; height: 54px; {{ $isToday ? 'background: linear-gradient(135deg, var(--temple-maroon, #75141c), #9e202f); color: #fff;' : 'background: #f8fafc; border: 1px solid #e2e8f0; color: #334155;' }}">
                                <span class="fw-bold fs-5 lh-1">{{ $currentDate->format('d') }}</span>
                                <span class="text-uppercase small lh-1 mt-1 font-monospace" style="font-size: 0.65rem;">
                                    {{ $currentDate->translatedFormat('M') }}
                                </span>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="fw-bold mb-0 {{ $isToday ? 'text-primary' : 'text-dark' }}">
                                        {{ $currentDate->translatedFormat('l') }}
                                    </h5>
                                    @if($isToday)
                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2 py-0 fw-bold" style="font-size: 0.725rem;">
                                            <i class="bi bi-circle-fill text-danger me-1" style="font-size: 0.45rem; vertical-align: middle;"></i>{{ __('common.today') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted small mt-1">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $currentDate->translatedFormat('d F, Y') }}
                                </div>
                            </div>
                        </div>

                        <!-- Right Stats & Action -->
                        <div class="d-flex align-items-center gap-2">
                            @if($dayDuties->isEmpty())
                                <span class="badge rounded-pill bg-light text-muted border px-3 py-2 fw-normal">
                                    <i class="bi bi-dash-circle me-1"></i>{{ __('volunteers.no_shifts_today') }}
                                </span>
                            @else
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-semibold">
                                    <i class="bi bi-check2-circle me-1"></i>{{ $dayDuties->count() }} {{ __('volunteers.duties') }}
                                </span>
                            @endif

                            @if(auth()->user()->hasPermission('create_duty_assignments'))
                                <a href="{{ route('volunteers.duties.create', ['date' => $dateKey, 'event_id' => $eventId, 'category_id' => $categoryId]) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-xs"
                                   title="{{ __('volunteers.schedule_duty_for_day') }}">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    <span class="d-none d-sm-inline">{{ __('volunteers.assign_duty') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Day Content -->
                <div class="card-body p-0">
                    @if($dayDuties->isEmpty())
                        <div class="py-4 px-3 text-center bg-light bg-opacity-40">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" 
                                 style="width: 48px; height: 48px; background: rgba(117,20,28,0.06); color: var(--temple-maroon, #75141c);">
                                <i class="bi bi-calendar2-check fs-4"></i>
                            </div>
                            <div class="fw-semibold text-secondary small">
                                {{ __('volunteers.no_duties_for_day') }}
                            </div>
                            <p class="text-muted text-xs mb-3" style="font-size: 0.8rem;">
                                {{ __('volunteers.no_duties_for_day_desc') }}
                            </p>
                            @if(auth()->user()->hasPermission('create_duty_assignments'))
                                <a href="{{ route('volunteers.duties.create', ['date' => $dateKey, 'event_id' => $eventId, 'category_id' => $categoryId]) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 shadow-sm" 
                                   style="font-size: 0.825rem;">
                                    <i class="bi bi-plus-circle me-1"></i> {{ __('volunteers.schedule_duty_for_day') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th class="ps-3">{{ __('volunteers.time') }}</th>
                                        <th>{{ __('volunteers.duty') }}</th>
                                        <th>{{ __('volunteers.event') }}</th>
                                        <th>{{ __('volunteers.category') }}</th>
                                        <th>{{ __('volunteers.location') }}</th>
                                        <th>{{ __('volunteers.sevak') }}</th>
                                        <th>{{ __('common.status') }}</th>
                                        <th class="text-end pe-3">{{ __('common.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dayDuties as $duty)
                                        <tr>
                                            <td class="ps-3 fw-bold text-nowrap">
                                                <span class="badge bg-light text-dark border px-2 py-1 font-monospace fw-semibold">
                                                    <i class="bi bi-clock text-primary me-1"></i>{{ $duty->time_range }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div>
                                                        <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="fw-bold text-dark text-decoration-none">
                                                            {{ $duty->title }}
                                                        </a>
                                                        <div class="small text-muted font-monospace">{{ $duty->assignment_code }}</div>
                                                    </div>
                                                    @if($duty->priority === 'urgent' || $duty->priority === 'high')
                                                        <span class="badge {{ $duty->priority_badge_class }} rounded-pill" style="font-size: 0.65rem;">
                                                            {{ __('volunteers.priority_' . $duty->priority) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-medium text-dark text-nowrap">
                                                    <i class="bi bi-flag-fill text-warning me-1"></i>
                                                    {{ app()->getLocale() === 'bn' && $duty->event?->name_bn ? $duty->event->name_bn : ($duty->event?->name_en ?? '—') }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">
                                                    {{ app()->getLocale() === 'bn' && $duty->serviceCategory?->name_bn ? $duty->serviceCategory->name_bn : ($duty->serviceCategory?->name ?? '—') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="text-muted small text-nowrap">
                                                    <i class="bi bi-geo-alt text-danger me-1"></i>{{ $duty->location ?: '—' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1 align-items-center" style="max-width: 260px;">
                                                    @forelse($duty->assignedPeople as $person)
                                                        <span class="badge bg-white text-dark border shadow-xs rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                                            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 18px; height: 18px; font-size: 10px; font-weight: bold;">
                                                                {{ mb_substr($person->name_en, 0, 1) }}
                                                            </span>
                                                            <span class="small">{{ app()->getLocale() === 'bn' && $person->name_bn ? $person->name_bn : $person->name_en }}</span>
                                                        </span>
                                                    @empty
                                                        <span class="text-muted small"><em>{{ __('volunteers.no_assigned_volunteers') }}</em></span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $duty->status_badge_class }} rounded-pill">
                                                    {{ __('volunteers.status_' . $duty->status) }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-3">
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    <a href="{{ route('volunteers.duties.show', $duty->id) }}" 
                                                       class="table-action-btn table-action-btn-view" 
                                                       title="{{ __('common.view') }}">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @if(auth()->user()->hasPermission('manage_duty_attendance'))
                                                        <a href="{{ route('volunteers.attendance.sheet', $duty->id) }}" 
                                                           class="table-action-btn table-action-btn-edit" 
                                                           title="{{ __('volunteers.attendance_sheet') }}"
                                                           style="color: #10b981; border-color: #d1fae5; background-color: #ecfdf5;">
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

            @php
                $currentDate->addDay();
            @endphp
        @endwhile
    </div>
</div>
@endsection
