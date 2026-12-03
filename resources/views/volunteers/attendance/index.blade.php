@extends('layouts.app')

@section('title', __('volunteers.attendance'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.attendance') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.attendance') }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('volunteers.duties.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar-check me-1"></i> {{ __('volunteers.duties') }}
            </a>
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
                        <div class="fs-4 fw-bold">{{ $metrics['total'] }}</div>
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
                        <div class="text-muted small">{{ __('volunteers.attendance_present') }}</div>
                        <div class="fs-4 fw-bold text-success">{{ $metrics['present'] }}</div>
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
                        <div class="text-muted small">{{ __('volunteers.attendance_late') }}</div>
                        <div class="fs-4 fw-bold text-warning">{{ $metrics['late'] }}</div>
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
                        <div class="text-muted small">{{ __('volunteers.attendance_absent') }}</div>
                        <div class="fs-4 fw-bold text-danger">{{ $metrics['absent'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3">
                        <i class="bi bi-info-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.attendance_excused') }}</div>
                        <div class="fs-4 fw-bold text-info">{{ $metrics['excused'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select id="filter_event" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_events') }}</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filter_status" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_statuses') }}</option>
                        <option value="present">{{ __('volunteers.attendance_present') }}</option>
                        <option value="late">{{ __('volunteers.attendance_late') }}</option>
                        <option value="absent">{{ __('volunteers.attendance_absent') }}</option>
                        <option value="excused">{{ __('volunteers.attendance_excused') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" id="filter_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" id="btn_reset_filters" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('common.reset') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table id="attendance_table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('common.person') }}</th>
                            <th>{{ __('volunteers.duties') }}</th>
                            <th>{{ __('volunteers.event') }}</th>
                            <th>{{ __('volunteers.duty_date') }}</th>
                            <th>{{ __('volunteers.time_range') }}</th>
                            <th>{{ __('volunteers.attendance') }}</th>
                            <th>{{ __('volunteers.remarks') }}</th>
                            <th>{{ __('volunteers.recorded_by') }}</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var table = TempleUI.initDataTable('#attendance_table', {
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('volunteers.attendance.index') }}",
                data: function(d) {
                    d.event_id = $('#filter_event').val();
                    d.status = $('#filter_status').val();
                    d.date = $('#filter_date').val();
                }
            },
            columns: [
                { data: 'person', name: 'person.name_en' },
                { data: 'duty', name: 'dutyAssignment.assignment_code' },
                { data: 'event', orderable: false, searchable: false },
                { data: 'date', name: 'dutyAssignment.duty_date' },
                { data: 'timing', orderable: false, searchable: false },
                { data: 'status', searchable: false },
                { data: 'remarks', searchable: false },
                { data: 'recorded_by', orderable: false, searchable: false }
            ],
            order: [],
            pageLength: 20
        });

        $('#filter_event, #filter_status, #filter_date').on('change', function() {
            table.draw();
        });

        $('#btn_reset_filters').on('click', function() {
            $('#filter_event').val('');
            $('#filter_status').val('');
            $('#filter_date').val('');
            table.draw();
        });
    });
</script>
@endpush
