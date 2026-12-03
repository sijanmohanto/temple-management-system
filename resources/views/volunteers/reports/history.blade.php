@extends('layouts.app')

@section('title', __('volunteers.service_history'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.service_history') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.service_history') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @if($person)
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> {{ __('volunteers.print') }}
                </button>
            @endif
        </div>
    </div>

    <!-- Person Selector Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 d-print-none">
        <div class="card-body p-3">
            <form action="{{ route('volunteers.reports.history') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-9">
                    <select name="person_id" class="form-select select2" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.select_person_to_view_history') }}</option>
                        @foreach($volunteers as $v)
                            <option value="{{ $v->person->id }}" {{ $personId == $v->person->id ? 'selected' : '' }}>
                                {{ $v->person->name_en }} ({{ $v->person->person_code }}) - {{ $v->person->phone }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> {{ __('common.search') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($person)
        <!-- Volunteer Profile Details Card -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ $person->avatar_url }}" class="rounded-circle me-3 border" width="64" height="64" alt="">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $person->name_en }}</h4>
                        <div class="text-muted small">
                            <span class="font-monospace fw-bold">{{ $person->person_code }}</span> | 
                            <span>{{ $person->phone }}</span> | 
                            @foreach($person->classifications as $c)
                                <span class="badge {{ $c->slug === 'sevak' ? 'bg-primary' : 'bg-info text-dark' }} me-1">{{ $c->name }}</span>
                            @endforeach
                            <span class="badge {{ $person->volunteerProfile?->status_badge_class }}">
                                {{ $person->volunteerProfile?->status_label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stats summary -->
                <div class="row g-3 text-center border-top pt-3">
                    <div class="col-sm-3 col-6">
                        <div class="text-muted small">{{ __('volunteers.total_assigned') }}</div>
                        <div class="h4 fw-bold mb-0">{{ $attendanceStats['totalAssigned'] }}</div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="text-muted small">{{ __('volunteers.completed_duties') }}</div>
                        <div class="h4 fw-bold mb-0 text-success">{{ $attendanceStats['completed'] }}</div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="text-muted small">{{ __('volunteers.attendance_present') }}</div>
                        <div class="h4 fw-bold mb-0 text-primary">{{ $attendanceStats['present'] }}</div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="text-muted small">{{ __('volunteers.attendance_rate') }}</div>
                        <div class="h4 fw-bold mb-0 text-info">{{ $attendanceStats['rate'] !== null ? $attendanceStats['rate'] . '%' : 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Duties List -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold mb-0 text-dark">
                    <i class="bi bi-clock-history text-primary me-2"></i>{{ __('volunteers.service_history') }} ({{ $duties->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>{{ __('volunteers.duty_code') }}</th>
                                <th>{{ __('volunteers.duty_title') }}</th>
                                <th>{{ __('volunteers.event') }}</th>
                                <th>{{ __('volunteers.duty_date') }}</th>
                                <th>{{ __('volunteers.time_range') }}</th>
                                <th>{{ __('volunteers.attendance') }}</th>
                                <th>{{ __('common.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($duties as $duty)
                                @php
                                    $att = $duty->attendances->first();
                                @endphp
                                <tr>
                                    <td class="font-monospace fw-bold">{{ $duty->assignment_code }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $duty->title }}</div>
                                        <small class="text-muted">{{ $duty->location ?: '—' }}</small>
                                    </td>
                                    <td>{{ $duty->event?->name_en ?? '—' }}</td>
                                    <td>{{ $duty->duty_date->format('d M, Y') }}</td>
                                    <td><small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $duty->time_range }}</small></td>
                                    <td>
                                        @if($att)
                                            <span class="badge {{ $att->status_badge_class }}">{{ $att->status_label }}</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $duty->status_badge_class }}">{{ ucfirst(str_replace('_', ' ', $duty->status)) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        {{ __('common.no_records_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-3 text-center py-5">
            <div class="card-body">
                <i class="bi bi-person-badge fs-1 text-muted d-block mb-2"></i>
                <h5 class="text-muted">{{ __('volunteers.select_person_to_view_history') }}</h5>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap-5' });
    });
</script>
@endpush
