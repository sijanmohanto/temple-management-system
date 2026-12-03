@extends('layouts.app')

@section('title', __('volunteers.duties'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.duties') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.duties') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('volunteers.duties.schedule') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar3 me-1"></i> {{ __('volunteers.duty_schedule') }}
            </a>
            @if(auth()->user()->hasPermission('create_duty_assignments'))
                <a href="{{ route('volunteers.duties.create') }}" class="btn btn-primary">
                    <i class="bi bi-calendar-plus me-1"></i> {{ __('volunteers.create_duty') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('common.total') }}</div>
                        <div class="fs-4 fw-bold">{{ $metrics['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3">
                        <i class="bi bi-clock fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.status_scheduled') }}</div>
                        <div class="fs-4 fw-bold text-info">{{ $metrics['scheduled'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-play-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.status_in_progress') }}</div>
                        <div class="fs-4 fw-bold text-primary">{{ $metrics['in_progress'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                        <i class="bi bi-check2-all fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.status_completed') }}</div>
                        <div class="fs-4 fw-bold text-success">{{ $metrics['completed'] }}</div>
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
                        <div class="text-muted small">{{ __('volunteers.status_cancelled') }}</div>
                        <div class="fs-4 fw-bold text-danger">{{ $metrics['cancelled'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select id="filter_event" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_events') }}</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="filter_category" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="filter_status" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_statuses') }}</option>
                        <option value="scheduled">{{ __('volunteers.status_scheduled') }}</option>
                        <option value="in_progress">{{ __('volunteers.status_in_progress') }}</option>
                        <option value="completed">{{ __('volunteers.status_completed') }}</option>
                        <option value="cancelled">{{ __('volunteers.status_cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="filter_priority" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.priority') }}</option>
                        <option value="normal">{{ __('volunteers.priority_normal') }}</option>
                        <option value="high">{{ __('volunteers.priority_high') }}</option>
                        <option value="urgent">{{ __('volunteers.priority_urgent') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" id="filter_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" id="btn_reset_filters" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table id="duties_table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('volunteers.duty') }}</th>
                            <th>{{ __('volunteers.event') }}</th>
                            <th>{{ __('volunteers.category') }}</th>
                            <th>{{ __('volunteers.time') }}</th>
                            <th>{{ __('volunteers.location') }}</th>
                            <th>{{ __('volunteers.sevak') }}</th>
                            <th>{{ __('volunteers.priority') }}</th>
                            <th>{{ __('common.status') }}</th>
                            <th class="text-end">{{ __('common.actions') }}</th>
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
        var table = TempleUI.initDataTable('#duties_table', {
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('volunteers.duties.index') }}",
                data: function(d) {
                    d.event_id = $('#filter_event').val();
                    d.service_category_id = $('#filter_category').val();
                    d.status = $('#filter_status').val();
                    d.priority = $('#filter_priority').val();
                    d.duty_date = $('#filter_date').val();
                }
            },
            columns: [
                { data: 'code_title', name: 'assignment_code' },
                { data: 'event', name: 'event.name_en' },
                { data: 'category', orderable: false, searchable: false },
                { data: 'schedule', name: 'duty_date' },
                { data: 'location', name: 'location' },
                { data: 'assigned', orderable: false, searchable: false },
                { data: 'priority', searchable: false },
                { data: 'status', searchable: false },
                { data: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            order: [],
            pageLength: 15
        });

        $('#filter_event, #filter_category, #filter_status, #filter_priority, #filter_date').on('change', function() {
            table.draw();
        });

        $('#btn_reset_filters').on('click', function() {
            $('#filter_event').val('');
            $('#filter_category').val('');
            $('#filter_status').val('');
            $('#filter_priority').val('');
            $('#filter_date').val('');
            table.draw();
        });
    });
</script>
@endpush
