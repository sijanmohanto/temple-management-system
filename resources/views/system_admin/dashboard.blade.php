@extends('layouts.system_admin')

@section('title', __('system_admin.dashboard_title'))

@section('content')
<div class="container-fluid px-0">
    <!-- Executive Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-4 text-white" style="background: linear-gradient(135deg, #181615 0%, var(--brand-primary-dark) 52%, var(--brand-primary) 100%); border-bottom: 3px solid var(--brand-secondary);">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill px-3" style="background: rgba(var(--brand-secondary-rgb), 0.22); color: var(--brand-secondary); border: 1px solid rgba(var(--brand-secondary-rgb), 0.45);">
                            <i class="bi bi-shield-check me-1"></i> {{ __('system_admin.singleton_account_verified') }}
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1">{{ __('system_admin.dashboard_title') }}</h3>
                    <p class="mb-0 text-light text-opacity-75 small">{{ __('system_admin.dashboard_subtitle') }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('system_admin.settings.edit') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-dark">
                        <i class="bi bi-sliders me-1"></i> {{ __('system_admin.nav_software_settings') }}
                    </a>
                    <a href="{{ route('system_admin.permissions.create') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i> {{ __('system_admin.add_permission_btn') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-Time System Metrics Grid -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.total_persons') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_persons']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.total_admin_accounts') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_admins']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.total_treasurer_accounts') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_treasurers']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.total_devotee_accounts') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_devotees']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-person-heart fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.total_committee_accounts') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_committee']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.total_permissions') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">
                            {{ number_format($stats['active_permissions']) }}
                            <small class="text-muted fs-6 fw-normal">/ {{ number_format($stats['total_permissions']) }}</small>
                        </div>
                    </div>
                    <div class="rounded-3 p-3" style="background-color: rgba(var(--brand-primary-rgb), 0.1); color: var(--brand-primary);">
                        <i class="bi bi-key-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">{{ __('system_admin.active_features') }}</div>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($stats['total_features']) }}</div>
                    </div>
                    <div class="rounded-3 p-3 bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-toggles2 fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Portal Availability Summary -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-diagram-3-fill text-primary me-2"></i> {{ __('system_admin.portal_availability_summary') }}
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sysadmin-table">
                    <thead>
                        <tr>
                            <th class="ps-4">{{ __('system_admin.portal_label') }}</th>
                            <th>{{ __('system_admin.enabled_features_count') }}</th>
                            <th>{{ __('system_admin.assigned_permissions_count') }}</th>
                            <th class="pe-4 text-end">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($portalSummary as $portalKey => $summary)
                            @php
                                $label = app()->getLocale() === 'bn' ? $summary['meta']['label_bn'] : $summary['meta']['label_en'];
                                $featurePct = $summary['total_features'] > 0 ? round(($summary['enabled_features'] / $summary['total_features']) * 100) : 100;
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary flex-shrink-0"
                                              style="width: 34px; height: 34px;">
                                            <i class="bi {{ $summary['meta']['icon'] }}"></i>
                                        </span>
                                        <span class="fw-semibold text-dark text-nowrap">{{ $label }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px; max-width: 120px; min-width: 70px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $featurePct }}%"></div>
                                        </div>
                                        <span class="small fw-semibold text-dark text-nowrap">{{ $summary['enabled_features'] }} / {{ $summary['total_features'] }}</span>
                                        <span class="badge sysadmin-badge rounded-pill">{{ $featurePct }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-semibold">
                                        {{ $summary['assigned_permissions'] }} / {{ $summary['total_permissions'] }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end text-nowrap">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('system_admin.portal-permissions.index', $portalKey) }}"
                                           class="btn btn-sm btn-outline-primary rounded-pill px-3 text-nowrap">
                                            <i class="bi bi-key me-1"></i> {{ __('system_admin.manage_permissions') }}
                                        </a>
                                        <a href="{{ route('system_admin.portals.index', $portalKey) }}"
                                           class="btn btn-sm btn-sysadmin rounded-pill px-3 text-nowrap">
                                            <i class="bi bi-toggles me-1"></i> {{ __('system_admin.manage_features') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent System Admin Audit Activity -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 px-4 border-bottom">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-clock-history text-primary me-2"></i> {{ __('system_admin.recent_system_audit') }}
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sysadmin-table">
                    <thead>
                        <tr>
                            <th class="ps-4">{{ __('dashboard.activity_time') }}</th>
                            <th>{{ __('dashboard.activity_action') }}</th>
                            <th>{{ __('dashboard.activity_desc') }}</th>
                            <th class="pe-4">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogs as $log)
                            <tr>
                                <td class="ps-4 text-nowrap small text-muted">
                                    {{ $log->created_at->timezone(config('app.timezone'))->format('Y-m-d H:i:s') }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $log->action }}</span>
                                </td>
                                <td class="small">{{ $log->description }}</td>
                                <td class="pe-4 small text-muted font-monospace">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">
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
