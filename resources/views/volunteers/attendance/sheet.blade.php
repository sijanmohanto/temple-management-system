@extends('layouts.app')

@section('title', __('volunteers.attendance_sheet') . ' - ' . $duty->assignment_code)

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">{{ __('volunteers.attendance_sheet') }}</h1>
                <span class="badge bg-secondary font-monospace">{{ $duty->assignment_code }}</span>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.duties.index') }}">{{ __('volunteers.duties') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.duties.show', $duty->id) }}">{{ $duty->title }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.attendance') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('volunteers.duties.show', $duty->id) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('common.back') }}
            </a>
            <button type="button" id="btn_mark_all_present" class="btn btn-outline-success">
                <i class="bi bi-check-all me-1"></i> {{ __('volunteers.all_present') }}
            </button>
            <button type="button" id="btn_mark_all_absent" class="btn btn-outline-danger">
                <i class="bi bi-x me-1"></i> {{ __('volunteers.all_absent') }}
            </button>
        </div>
    </div>

    <!-- Duty Quick Context Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-light">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-3">
                    <small class="text-muted d-block">{{ __('volunteers.duty_title') }}</small>
                    <span class="fw-bold">{{ $duty->title }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">{{ __('volunteers.event') }}</small>
                    <span class="fw-semibold">{{ $duty->event?->name_en ?? '—' }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">{{ __('volunteers.duty_date') }}</small>
                    <span class="fw-semibold">{{ $duty->duty_date->format('d M, Y') }} ({{ $duty->time_range }})</span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">{{ __('volunteers.location') }}</small>
                    <span>{{ $duty->location ?: '—' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('volunteers.attendance.store', $duty->id) }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title fw-bold mb-0 text-dark">
                    <i class="bi bi-list-check text-primary me-2"></i>{{ __('volunteers.assigned_members') }} ({{ $duty->assignedPeople->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>{{ __('common.person') }}</th>
                                <th style="width: 320px;">{{ __('volunteers.attendance') }}</th>
                                <th style="width: 140px;">{{ __('volunteers.check_in') }}</th>
                                <th style="width: 140px;">{{ __('volunteers.check_out') }}</th>
                                <th>{{ __('volunteers.remarks') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($duty->assignedPeople as $index => $person)
                                @php
                                    $att = $attendancesByPerson->get($person->id);
                                    $currentStatus = $att ? $att->attendance_status : 'present';
                                    $checkIn = $att ? $att->check_in_time : substr($duty->start_time, 0, 5);
                                    $checkOut = $att ? $att->check_out_time : substr($duty->end_time, 0, 5);
                                    $remarks = $att ? $att->remarks : '';
                                @endphp
                                <tr>
                                    <td>
                                        <input type="hidden" name="records[{{ $index }}][person_id]" value="{{ $person->id }}">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $person->avatar_url }}" class="rounded-circle me-2" width="36" height="36" alt="">
                                            <div>
                                                <div class="fw-bold">{{ $person->name_en }}</div>
                                                <small class="text-muted font-monospace">{{ $person->person_code }} | {{ $person->phone }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm w-100" role="group">
                                            <input type="radio" class="btn-check att-status att-present" name="records[{{ $index }}][attendance_status]" id="status_{{ $person->id }}_present" value="present" {{ $currentStatus === 'present' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-success" for="status_{{ $person->id }}_present">
                                                {{ __('volunteers.attendance_present') }}
                                            </label>

                                            <input type="radio" class="btn-check att-status att-late" name="records[{{ $index }}][attendance_status]" id="status_{{ $person->id }}_late" value="late" {{ $currentStatus === 'late' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-warning" for="status_{{ $person->id }}_late">
                                                {{ __('volunteers.attendance_late') }}
                                            </label>

                                            <input type="radio" class="btn-check att-status att-absent" name="records[{{ $index }}][attendance_status]" id="status_{{ $person->id }}_absent" value="absent" {{ $currentStatus === 'absent' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-danger" for="status_{{ $person->id }}_absent">
                                                {{ __('volunteers.attendance_absent') }}
                                            </label>

                                            <input type="radio" class="btn-check att-status att-excused" name="records[{{ $index }}][attendance_status]" id="status_{{ $person->id }}_excused" value="excused" {{ $currentStatus === 'excused' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-info" for="status_{{ $person->id }}_excused">
                                                {{ __('volunteers.attendance_excused') }}
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="time" name="records[{{ $index }}][check_in_time]" class="form-control form-control-sm" value="{{ $checkIn }}">
                                    </td>
                                    <td>
                                        <input type="time" name="records[{{ $index }}][check_out_time]" class="form-control form-control-sm" value="{{ $checkOut }}">
                                    </td>
                                    <td>
                                        <input type="text" name="records[{{ $index }}][remarks]" class="form-control form-control-sm" value="{{ $remarks }}" placeholder="Optional notes...">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white border-0 py-3 text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i> {{ __('volunteers.save_attendance') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#btn_mark_all_present').on('click', function() {
            $('.att-present').prop('checked', true);
        });

        $('#btn_mark_all_absent').on('click', function() {
            $('.att-absent').prop('checked', true);
        });
    });
</script>
@endpush
