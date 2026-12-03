@extends('layouts.app')

@section('title', __('volunteers.summary_report'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.summary_report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.summary_report') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> {{ __('volunteers.print') }}
            </button>
            @if(auth()->user()->hasPermission('export_sevak_volunteer_reports'))
                <a href="{{ route('volunteers.reports.export', array_merge(request()->query(), ['type' => 'summary'])) }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> {{ __('volunteers.export_csv') }}
                </a>
            @endif
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 d-print-none">
        <div class="card-body p-3">
            <form action="{{ route('volunteers.reports.summary') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_statuses') }}</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>{{ __('volunteers.status_active') }}</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>{{ __('volunteers.status_inactive') }}</option>
                        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>{{ __('volunteers.status_suspended') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="classification" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_classifications') }}</option>
                        @foreach($classifications as $c)
                            <option value="{{ $c->slug }}" {{ $classification === $c->slug ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('volunteers.all_categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <a href="{{ route('volunteers.reports.summary') }}" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('common.reset') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Table Card -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle mb-0 w-100" id="summaryReportTable">
                    <thead class="table-light small">
                        <tr>
                            <th>{{ __('volunteers.sevak_volunteer') }}</th>
                            <th>{{ __('volunteers.classifications') }}</th>
                            <th>{{ __('volunteers.skills') }}</th>
                            <th>{{ __('volunteers.registration_date') }}</th>
                            <th>{{ __('volunteers.total_assigned') }}</th>
                            <th>{{ __('volunteers.completed_duties') }}</th>
                            <th>{{ __('common.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($volunteers as $v)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $v->person->name_en }}</div>
                                    <small class="text-muted font-monospace">{{ $v->person->person_code }} | {{ $v->person->phone }}</small>
                                </td>
                                <td>
                                    @foreach($v->person->classifications as $c)
                                        <span class="badge {{ $c->slug === 'sevak' ? 'bg-primary' : 'bg-info text-dark' }} me-1">
                                            {{ $c->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>
                                    <small>
                                        {{ $v->skills->pluck('name')->implode(', ') ?: '—' }}
                                    </small>
                                </td>
                                <td>{{ $v->registration_date->format('d M, Y') }}</td>
                                <td><span class="badge bg-secondary">{{ $v->total_duties_count }}</span></td>
                                <td><span class="badge bg-success">{{ $v->completed_duties_count }}</span></td>
                                <td>
                                    <span class="badge {{ $v->status_badge_class }}">{{ $v->status_label }}</span>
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
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        TempleUI.initDataTable('#summaryReportTable', {
            pageLength: 10,
            searching: true,
            paging: true,
            info: true,
            order: []
        });
    });
</script>
@endpush
