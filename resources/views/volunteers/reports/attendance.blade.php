@extends('layouts.app')

@section('title', __('volunteers.attendance_report'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.attendance_report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.attendance_report') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> {{ __('volunteers.print') }}
            </button>
            @if(auth()->user()->hasPermission('export_sevak_volunteer_reports'))
                <a href="{{ route('volunteers.reports.export', array_merge(request()->query(), ['type' => 'attendance'])) }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> {{ __('volunteers.export_csv') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Attendance Metrics Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-card-checklist fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('common.total_records') }}</div>
                        <div class="fs-4 fw-bold">{{ $totalRecorded }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.present_count') }}</div>
                        <div class="fs-4 fw-bold text-success">{{ $totalPresent }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.late_count') }}</div>
                        <div class="fs-4 fw-bold text-warning">{{ $totalLate }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle me-3">
                        <i class="bi bi-x-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.absent_count') }}</div>
                        <div class="fs-4 fw-bold text-danger">{{ $totalAbsent }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3">
                        <i class="bi bi-percent fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.attendance_rate') }}</div>
                        <div class="fs-4 fw-bold text-info">{{ $overallRate }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 d-print-none">
        <div class="card-body p-3">
            <form action="{{ route('volunteers.reports.attendance') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="event_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_events') }}</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ $eventId == $event->id ? 'selected' : '' }}>{{ $event->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_statuses') }}</option>
                        <option value="present" {{ $status === 'present' ? 'selected' : '' }}>{{ __('volunteers.attendance_present') }}</option>
                        <option value="late" {{ $status === 'late' ? 'selected' : '' }}>{{ __('volunteers.attendance_late') }}</option>
                        <option value="absent" {{ $status === 'absent' ? 'selected' : '' }}>{{ __('volunteers.attendance_absent') }}</option>
                        <option value="excused" {{ $status === 'excused' ? 'selected' : '' }}>{{ __('volunteers.attendance_excused') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-50">{{ __('common.filter') }}</button>
                    <a href="{{ route('volunteers.reports.attendance') }}" class="btn btn-sm btn-outline-secondary w-50">{{ __('common.reset') }}</a>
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
                            <th>{{ __('common.person') }}</th>
                            <th>{{ __('volunteers.duties') }}</th>
                            <th>{{ __('volunteers.event') }}</th>
                            <th>{{ __('volunteers.duty_date') }}</th>
                            <th>{{ __('volunteers.time_range') }}</th>
                            <th>{{ __('volunteers.attendance') }}</th>
                            <th>{{ __('volunteers.remarks') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $att->person->name_en }}</div>
                                    <small class="text-muted font-monospace">{{ $att->person->person_code }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $att->dutyAssignment->title }}</div>
                                    <small class="text-muted font-monospace">{{ $att->dutyAssignment->assignment_code }}</small>
                                </td>
                                <td>{{ $att->dutyAssignment->event?->name_en ?? '—' }}</td>
                                <td>{{ $att->dutyAssignment->duty_date->format('d M, Y') }}</td>
                                <td>
                                    <small class="text-muted">
                                        {{ $att->check_in_time ?: '—' }} to {{ $att->check_out_time ?: '—' }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge {{ $att->status_badge_class }}">{{ $att->status_label }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $att->remarks ?: '—' }}</small>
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
            <div class="p-3 d-print-none">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
