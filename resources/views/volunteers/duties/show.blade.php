@extends('layouts.app')

@section('title', __('volunteers.duty_details') . ' - ' . $duty->assignment_code)

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">{{ $duty->title }}</h1>
                <span class="badge {{ $duty->priority_badge_class }}">{{ ucfirst($duty->priority) }}</span>
                <span class="badge {{ $duty->status_badge_class }}">{{ ucfirst(str_replace('_', ' ', $duty->status)) }}</span>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.duties.index') }}">{{ __('volunteers.duties') }}</a></li>
                    <li class="breadcrumb-item active">{{ $duty->assignment_code }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('volunteers.duties.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('common.back') }}
            </a>
            @if(auth()->user()->hasPermission('manage_duty_attendance') && $duty->status !== 'cancelled')
                <a href="{{ route('volunteers.attendance.sheet', $duty->id) }}" class="btn btn-success">
                    <i class="bi bi-card-checklist me-1"></i> {{ __('volunteers.attendance_sheet') }}
                </a>
            @endif
            @if(auth()->user()->hasPermission('edit_duty_assignments') && $duty->status !== 'cancelled')
                <a href="{{ route('volunteers.duties.edit', $duty->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> {{ __('common.edit') }}
                </a>
            @endif
            @if(auth()->user()->hasPermission('complete_duty_assignments') && $duty->status !== 'cancelled' && $duty->status !== 'completed')
                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#completeModal">
                    <i class="bi bi-check-circle me-1"></i> {{ __('volunteers.complete_duty') }}
                </button>
            @endif
            @if(auth()->user()->hasPermission('cancel_duty_assignments') && $duty->status !== 'cancelled' && $duty->status !== 'completed')
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                    <i class="bi bi-x-circle me-1"></i> {{ __('volunteers.cancel_duty') }}
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($duty->status === 'cancelled')
        <div class="alert alert-danger shadow-sm rounded-3 mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-octagon-fill fs-3 me-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">{{ __('volunteers.status_cancelled') }}</h6>
                    <div class="small">
                        <strong>{{ __('volunteers.cancellation_reason') }}:</strong> {{ $duty->cancellation_reason }}
                        @if($duty->canceller)
                            <span class="ms-2">({{ __('volunteers.recorded_by') }}: {{ $duty->canceller->name }} on {{ $duty->cancelled_at?->format('d M, Y H:i') }})</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Duty Overview Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="card-title fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle text-primary me-2"></i>{{ __('common.overview') }}
                    </h6>
                </div>
                <div class="card-body p-3 small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.duty_code') }}:</span>
                        <span class="fw-bold font-monospace">{{ $duty->assignment_code }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.event') }}:</span>
                        <span class="fw-semibold">{{ $duty->event?->name_en ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.service_category') }}:</span>
                        <span class="badge bg-light text-dark border">{{ $duty->serviceCategory?->name ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.duty_date') }}:</span>
                        <span class="fw-semibold">{{ $duty->duty_date->format('d M, Y (l)') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.time_range') }}:</span>
                        <span class="fw-semibold"><i class="bi bi-clock me-1"></i>{{ $duty->time_range }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.location') }}:</span>
                        <span>{{ $duty->location ?: '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">{{ __('volunteers.total_assigned') }}:</span>
                        <span class="badge bg-secondary rounded-pill">{{ $duty->assignedPeople->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">{{ __('volunteers.recorded_by') }}:</span>
                        <span>{{ $duty->creator?->name ?? '—' }}</span>
                    </div>
                </div>
            </div>

            @if($duty->completion_notes)
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="card-title fw-bold mb-0 text-success">
                            <i class="bi bi-check2-circle me-2"></i>{{ __('volunteers.completion_notes') }}
                        </h6>
                    </div>
                    <div class="card-body p-3 small">
                        <p class="mb-1">{{ $duty->completion_notes }}</p>
                        @if($duty->completer)
                            <div class="text-muted small mt-2">
                                {{ __('volunteers.recorded_by') }}: {{ $duty->completer->name }} ({{ $duty->completed_at?->format('d M, Y H:i') }})
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if($duty->instructions)
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="card-title fw-bold mb-0 text-dark">
                            <i class="bi bi-card-text text-secondary me-2"></i>{{ __('volunteers.instructions') }}
                        </h6>
                    </div>
                    <div class="card-body p-3 small">
                        <p class="mb-0 text-muted">{{ $duty->instructions }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Assigned Members & Attendance List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="bi bi-people text-primary me-2"></i>{{ __('volunteers.assigned_members') }} ({{ $duty->assignedPeople->count() }})
                    </h5>
                    @if(auth()->user()->hasPermission('manage_duty_attendance') && $duty->status !== 'cancelled')
                        <a href="{{ route('volunteers.attendance.sheet', $duty->id) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-pencil-square me-1"></i> {{ __('volunteers.mark_attendance') }}
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>{{ __('common.name') }}</th>
                                    <th>{{ __('common.phone') }}</th>
                                    <th>{{ __('volunteers.attendance') }}</th>
                                    <th>{{ __('volunteers.check_in') }} / {{ __('volunteers.check_out') }}</th>
                                    <th>{{ __('volunteers.remarks') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($duty->assignedPeople as $person)
                                    @php
                                        $att = $attendancesByPerson->get($person->id);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $person->avatar_url }}" class="rounded-circle me-2" width="32" height="32" alt="">
                                                <div>
                                                    <a href="{{ route('volunteers.show', $person->volunteerProfile?->id ?? 1) }}" class="fw-semibold text-decoration-none">
                                                        {{ $person->name_en }}
                                                    </a>
                                                    <div class="small text-muted font-monospace">{{ $person->person_code }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $person->phone }}</td>
                                        <td>
                                            @if($att)
                                                <span class="badge {{ $att->status_badge_class }}">{{ $att->status_label }}</span>
                                            @else
                                                <span class="badge bg-light text-muted border">{{ __('common.pending') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($att && ($att->check_in_time || $att->check_out_time))
                                                <small class="text-muted">
                                                    {{ $att->check_in_time ?: '—' }} - {{ $att->check_out_time ?: '—' }}
                                                </small>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $att?->remarks ?: '—' }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Duty Modal -->
@if(auth()->user()->hasPermission('cancel_duty_assignments') && $duty->status !== 'cancelled' && $duty->status !== 'completed')
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('volunteers.duties.cancel', $duty->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-danger">{{ __('volunteers.cancel_duty') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            {{ __('volunteers.cancel_duty_confirm_text', ['code' => $duty->assignment_code]) }}
                        </p>
                        <div class="mb-3">
                            <label for="cancel_reason" class="form-label fw-bold">{{ __('volunteers.cancellation_reason') }} <span class="text-danger">*</span></label>
                            <textarea name="reason" id="cancel_reason" class="form-control" rows="3" required placeholder="Mandatory cancellation reason..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('volunteers.cancel_duty') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif

<!-- Complete Duty Modal -->
@if(auth()->user()->hasPermission('complete_duty_assignments') && $duty->status !== 'cancelled' && $duty->status !== 'completed')
    <div class="modal fade" id="completeModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('volunteers.duties.complete', $duty->id) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-success">{{ __('volunteers.complete_duty') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            {{ __('volunteers.complete_duty_confirm_text', ['code' => $duty->assignment_code]) }}
                        </p>
                        <div class="mb-3">
                            <label for="completion_notes" class="form-label fw-bold">{{ __('volunteers.completion_notes') }}</label>
                            <textarea name="completion_notes" id="completion_notes" class="form-control" rows="3" placeholder="Summary notes on duty execution, prasad counts, crowd flow..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                        <button type="submit" class="btn btn-success">{{ __('volunteers.complete_duty') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
