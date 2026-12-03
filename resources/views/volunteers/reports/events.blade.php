@extends('layouts.app')

@section('title', __('volunteers.event_duties_report'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.event_duties_report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.event_duties_report') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> {{ __('volunteers.print') }}
            </button>
            @if(auth()->user()->hasPermission('export_sevak_volunteer_reports'))
                <a href="{{ route('volunteers.reports.export', array_merge(request()->query(), ['type' => 'events'])) }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> {{ __('volunteers.export_csv') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 d-print-none">
        <div class="card-body p-3">
            <form action="{{ route('volunteers.reports.events') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="event_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_events') }}</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ $eventId == $event->id ? 'selected' : '' }}>{{ $event->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}" placeholder="{{ __('volunteers.date_from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}" placeholder="{{ __('volunteers.date_to') }}">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-50">{{ __('common.filter') }}</button>
                    <a href="{{ route('volunteers.reports.events') }}" class="btn btn-sm btn-outline-secondary w-50">{{ __('common.reset') }}</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>{{ __('volunteers.duty_code') }}</th>
                            <th>{{ __('volunteers.event') }}</th>
                            <th>{{ __('volunteers.duty_title') }}</th>
                            <th>{{ __('volunteers.service_category') }}</th>
                            <th>{{ __('volunteers.duty_date') }} & {{ __('volunteers.time_range') }}</th>
                            <th>{{ __('volunteers.assigned_members') }}</th>
                            <th>{{ __('volunteers.priority') }}</th>
                            <th>{{ __('common.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($duties as $duty)
                            <tr>
                                <td class="font-monospace fw-bold">{{ $duty->assignment_code }}</td>
                                <td>{{ $duty->event?->name_en ?? '—' }}</td>
                                <td>
                                    <div class="fw-bold">{{ $duty->title }}</div>
                                    <small class="text-muted">{{ $duty->location ?: '—' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $duty->serviceCategory?->name ?? '—' }}</span>
                                </td>
                                <td>
                                    <div>{{ $duty->duty_date->format('d M, Y') }}</div>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $duty->time_range }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill me-1">{{ $duty->assignedPeople->count() }}</span>
                                    <small class="text-muted">
                                        {{ $duty->assignedPeople->take(2)->pluck('name_en')->implode(', ') }}
                                        @if($duty->assignedPeople->count() > 2)
                                            +{{ $duty->assignedPeople->count() - 2 }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <span class="badge {{ $duty->priority_badge_class }}">{{ ucfirst($duty->priority) }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $duty->status_badge_class }}">{{ ucfirst(str_replace('_', ' ', $duty->status)) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    {{ __('common.no_records_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 d-print-none">
                {{ $duties->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
