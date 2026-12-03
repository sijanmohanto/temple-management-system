@extends('layouts.app')

@section('title', __('volunteers.volunteer_details') . ' - ' . $person->name_en)

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ $person->name_en }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.index') }}">{{ __('volunteers.directory') }}</a></li>
                    <li class="breadcrumb-item active">{{ $person->person_code }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('volunteers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('common.back') }}
            </a>
            @if(auth()->user()->hasPermission('create_duty_assignments') && $volunteer->isActive())
                <a href="{{ route('volunteers.duties.create', ['person_id' => $person->id]) }}" class="btn btn-success">
                    <i class="bi bi-calendar-plus me-1"></i> {{ __('volunteers.assign_duty') }}
                </a>
            @endif
            @if(auth()->user()->hasPermission('edit_sevaks_volunteers'))
                <a href="{{ route('volunteers.edit', $volunteer->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> {{ __('common.edit') }}
                </a>
            @endif
            @if(auth()->user()->hasPermission('manage_sevak_volunteer_status'))
                <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#statusModal">
                    <i class="bi bi-gear me-1"></i> {{ __('volunteers.change_status') }}
                </button>
            @endif
        </div>
    </div>

    <!-- Overview Metrics Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.total_assigned') }}</div>
                        <div class="fs-4 fw-bold">{{ $totalDutiesCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.attendance_present') }}</div>
                        <div class="fs-4 fw-bold text-success">{{ $presentCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.attendance_late') }}</div>
                        <div class="fs-4 fw-bold text-warning">{{ $lateCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3">
                        <i class="bi bi-percent fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.attendance_rate') }}</div>
                        <div class="fs-4 fw-bold text-info">{{ $attendanceRate }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Profile & Duties Row -->
    <div class="row g-4">
        <!-- Profile Column -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body text-center p-4">
                    <img src="{{ $person->avatar_url }}" class="rounded-circle mb-3 border shadow-sm" width="96" height="96" alt="{{ $person->name_en }}">
                    <h5 class="fw-bold mb-1">{{ $person->name_en }}</h5>
                    @if($person->name_bn)
                        <div class="text-muted small mb-2">{{ $person->name_bn }}</div>
                    @endif
                    <div class="mb-3">
                        @foreach($person->classifications as $c)
                            <span class="badge {{ $c->slug === 'sevak' ? 'bg-primary' : 'bg-info text-dark' }} me-1">
                                {{ $c->name }}
                            </span>
                        @endforeach
                        <span class="badge {{ $volunteer->status_badge_class }}">
                            {{ $volunteer->status_label }}
                        </span>
                    </div>

                    <div class="border-top pt-3 text-start small">
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">{{ __('common.code') }}:</span>
                            <span class="fw-bold font-monospace">{{ $person->person_code }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">{{ __('common.phone') }}:</span>
                            <span class="fw-semibold">{{ $person->phone }}</span>
                        </div>
                        @if($person->email)
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">{{ __('common.email') }}:</span>
                                <span>{{ $person->email }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">{{ __('volunteers.registration_date') }}:</span>
                            <span>{{ $volunteer->registration_date->format('d M, Y') }}</span>
                        </div>
                        @if($person->blood_group)
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">{{ __('common.blood_group') }}:</span>
                                <span class="badge bg-danger">{{ $person->blood_group }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Skills Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="card-title fw-bold mb-0">
                        <i class="bi bi-tags text-primary me-2"></i>{{ __('volunteers.skills') }}
                    </h6>
                </div>
                <div class="card-body p-3">
                    @if($volunteer->skills->isEmpty())
                        <span class="text-muted small">{{ __('common.no_records_found') }}</span>
                    @else
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($volunteer->skills as $skill)
                                <span class="badge bg-light text-dark border p-2">
                                    <i class="bi bi-check2 text-success me-1"></i>{{ $skill->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Emergency Contact & Notes -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="card-title fw-bold mb-0">
                        <i class="bi bi-shield-plus text-danger me-2"></i>{{ __('volunteers.emergency_contact') }}
                    </h6>
                </div>
                <div class="card-body p-3 small">
                    <div class="mb-2">
                        <span class="text-muted">{{ __('volunteers.emergency_contact_name') }}:</span>
                        <div class="fw-semibold">{{ $volunteer->emergency_contact_name ?: '—' }}</div>
                    </div>
                    <div class="mb-2">
                        <span class="text-muted">{{ __('volunteers.emergency_contact_relation') }}:</span>
                        <div class="fw-semibold">{{ $volunteer->emergency_contact_relation ?: '—' }}</div>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted">{{ __('volunteers.emergency_contact_phone') }}:</span>
                        <div class="fw-semibold">{{ $volunteer->emergency_contact_phone ?: '—' }}</div>
                    </div>

                    @if($volunteer->availability_notes)
                        <div class="mb-2">
                            <span class="text-muted">{{ __('volunteers.availability_notes') }}:</span>
                            <div class="p-2 bg-light rounded mt-1">{{ $volunteer->availability_notes }}</div>
                        </div>
                    @endif

                    @if($volunteer->remarks)
                        <div>
                            <span class="text-muted">{{ __('volunteers.remarks') }}:</span>
                            <div class="p-2 bg-light rounded mt-1">{{ $volunteer->remarks }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Duties Column -->
        <div class="col-lg-8">
            <!-- Upcoming Duties Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="bi bi-calendar-event text-info me-2"></i>{{ __('volunteers.upcoming_duties') }} ({{ $upcomingDuties->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($upcomingDuties->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <p class="mb-0">{{ __('common.no_records_found') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>{{ __('volunteers.duty_title') }}</th>
                                        <th>{{ __('volunteers.event') }}</th>
                                        <th>{{ __('volunteers.time_range') }}</th>
                                        <th>{{ __('volunteers.location') }}</th>
                                        <th class="text-end">{{ __('common.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingDuties as $duty)
                                        <tr>
                                            <td>
                                                <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="fw-bold text-decoration-none">
                                                    {{ $duty->title }}
                                                </a>
                                                <div class="small text-muted font-monospace">{{ $duty->assignment_code }}</div>
                                            </td>
                                            <td>{{ $duty->event?->name_en ?? '—' }}</td>
                                            <td>
                                                <div>{{ $duty->duty_date->format('d M, Y') }}</div>
                                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $duty->time_range }}</small>
                                            </td>
                                            <td>{{ $duty->location ?: '—' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Past Duties & Attendance History Card -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-secondary me-2"></i>{{ __('volunteers.service_history') }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($pastDuties->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <p class="mb-0">{{ __('common.no_records_found') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>{{ __('volunteers.duty_title') }}</th>
                                        <th>{{ __('volunteers.event') }}</th>
                                        <th>{{ __('volunteers.duty_date') }}</th>
                                        <th>{{ __('volunteers.attendance') }}</th>
                                        <th>{{ __('common.status') }}</th>
                                        <th class="text-end">{{ __('common.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pastDuties as $duty)
                                        @php
                                            $attendance = $duty->attendances->first();
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="fw-bold text-decoration-none">
                                                    {{ $duty->title }}
                                                </a>
                                                <div class="small text-muted font-monospace">{{ $duty->assignment_code }}</div>
                                            </td>
                                            <td>{{ $duty->event?->name_en ?? '—' }}</td>
                                            <td>{{ $duty->duty_date->format('d M, Y') }}</td>
                                            <td>
                                                @if($attendance)
                                                    <span class="badge {{ $attendance->status_badge_class }}">
                                                        {{ $attendance->status_label }}
                                                    </span>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $duty->status_badge_class }}">
                                                    {{ ucfirst($duty->status) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3">
                            {{ $pastDuties->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Status Modal -->
@if(auth()->user()->hasPermission('manage_sevak_volunteer_status'))
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('volunteers.status.update', $volunteer->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">{{ __('volunteers.change_status') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="service_status_modal" class="form-label fw-bold">{{ __('volunteers.service_status') }}</label>
                            <select name="service_status" id="service_status_modal" class="form-select" required>
                                <option value="active" {{ $volunteer->service_status === 'active' ? 'selected' : '' }}>{{ __('volunteers.status_active') }}</option>
                                <option value="inactive" {{ $volunteer->service_status === 'inactive' ? 'selected' : '' }}>{{ __('volunteers.status_inactive') }}</option>
                                <option value="suspended" {{ $volunteer->service_status === 'suspended' ? 'selected' : '' }}>{{ __('volunteers.status_suspended') }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_reason" class="form-label fw-bold">{{ __('volunteers.status_change_reason') }}</label>
                            <textarea name="reason" id="status_reason" class="form-control" rows="3" placeholder="Enter reason if inactivating or suspending..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                        <button type="submit" class="btn btn-warning">{{ __('common.save') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
