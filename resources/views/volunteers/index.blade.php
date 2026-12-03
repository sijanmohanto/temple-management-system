@extends('layouts.app')

@section('title', __('volunteers.directory'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.directory') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.directory') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @if(auth()->user()->hasPermission('create_sevaks_volunteers'))
                <a href="{{ route('volunteers.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i> {{ __('volunteers.register_volunteer') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('common.total') }}</div>
                        <div class="fs-4 fw-bold">{{ $metrics['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.status_active') }}</div>
                        <div class="fs-4 fw-bold text-success">{{ $metrics['active'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-secondary bg-opacity-10 text-secondary p-3 rounded-circle me-3">
                        <i class="bi bi-pause-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.status_inactive') }}</div>
                        <div class="fs-4 fw-bold text-secondary">{{ $metrics['inactive'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle me-3">
                        <i class="bi bi-slash-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('volunteers.status_suspended') }}</div>
                        <div class="fs-4 fw-bold text-danger">{{ $metrics['suspended'] }}</div>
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
                    <select id="filter_status" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_statuses') }}</option>
                        <option value="active">{{ __('volunteers.status_active') }}</option>
                        <option value="inactive">{{ __('volunteers.status_inactive') }}</option>
                        <option value="suspended">{{ __('volunteers.status_suspended') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filter_classification" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_classifications') }}</option>
                        @foreach($classifications as $c)
                            <option value="{{ $c->slug }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filter_skill" class="form-select form-select-sm">
                        <option value="">{{ __('volunteers.all_categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <button type="button" id="btn_reset_filters" class="btn btn-sm btn-outline-secondary">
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
                <table id="volunteers_table" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('common.name') }}</th>
                            <th>{{ __('volunteers.classifications') }}</th>
                            <th>{{ __('volunteers.skills') }}</th>
                            <th>{{ __('volunteers.scheduled_duties') }}</th>
                            <th>{{ __('volunteers.completed_duties') }}</th>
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
        var table = TempleUI.initDataTable('#volunteers_table', {
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('volunteers.index') }}",
                data: function(d) {
                    d.status = $('#filter_status').val();
                    d.classification = $('#filter_classification').val();
                    d.skill_id = $('#filter_skill').val();
                }
            },
            columns: [
                { data: 'name', name: 'person.name_en' },
                { data: 'classifications', orderable: false, searchable: false },
                { data: 'skills', orderable: false, searchable: false },
                { data: 'assigned_duties', searchable: false },
                { data: 'completed_duties', searchable: false },
                { data: 'status', orderable: false, searchable: false },
                { data: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            order: [],
            pageLength: 15
        });

        $('#filter_status, #filter_classification, #filter_skill').on('change', function() {
            table.draw();
        });

        $('#btn_reset_filters').on('click', function() {
            $('#filter_status').val('');
            $('#filter_classification').val('');
            $('#filter_skill').val('');
            table.draw();
        });
    });
</script>
@endpush
