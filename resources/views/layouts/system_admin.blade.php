<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('system_admin.portal_title')) — {{ $appBranding->software_name }}</title>

    @if(!empty($appBranding->favicon_url))
        <link rel="icon" href="{{ $appBranding->favicon_url }}">
        <link rel="shortcut icon" href="{{ $appBranding->favicon_url }}">
    @endif

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap-icons.min.css') }}">
    <!-- Toastr Notifications CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/toastr/toastr.min.css') }}">
    <!-- Select2 CSS with Bootstrap 5 Theme -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/select2/select2-bootstrap-5-theme.min.css') }}">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/responsive.bootstrap5.min.css') }}">
    <!-- Base Theme -->
    <link rel="stylesheet" href="{{ asset('assets/css/temple-theme.css') }}?v={{ file_exists(public_path('assets/css/temple-theme.css')) ? filemtime(public_path('assets/css/temple-theme.css')) : '1.0' }}">
    @include('partials.branding-styles')

    <style>
        /* Dynamic Branding Theme for System Admin Control Center */
        :root {
            --sysadmin-bg: #1e1b18;
            --sysadmin-bg-deep: #141210;
            --sysadmin-accent: var(--brand-primary);
            --sysadmin-accent-hover: var(--brand-primary-dark);
            --sysadmin-sky: var(--brand-secondary);
            --bs-primary: var(--brand-primary);
            --bs-primary-rgb: var(--brand-primary-rgb);
            --bs-link-color: var(--brand-primary);
            --bs-link-hover-color: var(--brand-primary-dark);
        }

        .text-primary {
            color: var(--brand-primary) !important;
        }

        .bg-primary {
            background-color: var(--brand-primary) !important;
        }

        .bg-primary.bg-opacity-10 {
            background-color: rgba(var(--brand-primary-rgb), 0.1) !important;
        }

        .btn-outline-primary {
            --bs-btn-color: var(--brand-primary);
            --bs-btn-border-color: var(--brand-primary);
            --bs-btn-hover-bg: var(--brand-primary);
            --bs-btn-hover-border-color: var(--brand-primary);
            --bs-btn-active-bg: var(--brand-primary-dark);
            --bs-btn-active-border-color: var(--brand-primary-dark);
            color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .sysadmin-sidebar {
            width: var(--sidebar-width, 270px);
            height: 100vh;
            max-height: 100vh;
            background: linear-gradient(180deg, var(--sysadmin-bg) 0%, var(--sysadmin-bg-deep) 100%);
            color: #e5e7eb;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: transform 0.25s ease-in-out;
            z-index: 1040;
            overflow: hidden;
            border-right: 1px solid rgba(148, 163, 184, 0.14);
        }

        .sysadmin-sidebar .sidebar-header {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-primary-dark) 100%);
            border-bottom: 2px solid var(--brand-secondary);
            padding: 1.15rem 1.25rem;
        }

        .sysadmin-sidebar .sidebar-heading {
            color: #9ca3af;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
        }

        .sysadmin-sidebar .sidebar-link {
            color: #d1d5db;
        }

        .sysadmin-sidebar .sidebar-link i {
            color: var(--brand-secondary);
        }

        .sysadmin-sidebar .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .sysadmin-sidebar .sidebar-link.active {
            background: linear-gradient(90deg, var(--brand-primary), rgba(var(--brand-primary-rgb), 0.85));
            color: #ffffff;
            border-left: 4px solid var(--brand-secondary);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .sysadmin-sidebar .sidebar-link.active i,
        .sysadmin-sidebar .sidebar-link.active-parent i {
            color: #ffffff;
        }

        .sysadmin-sidebar .sidebar-link.active-parent {
            background-color: rgba(var(--brand-primary-rgb), 0.22);
            color: #ffffff;
        }

        .sysadmin-sidebar .sidebar-sublink.active {
            background-color: rgba(var(--brand-secondary-rgb), 0.16);
            color: var(--brand-secondary);
            border-left-color: var(--brand-secondary);
        }

        .sysadmin-navbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            flex-shrink: 0;
        }

        .btn-sysadmin {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-dark));
            border: 1px solid var(--brand-primary-dark);
            color: #ffffff !important;
            font-weight: 600;
        }

        .btn-sysadmin:hover,
        .btn-sysadmin:focus {
            background: var(--brand-primary-dark);
            border-color: var(--brand-primary-dark);
            color: #ffffff !important;
        }

        .sysadmin-badge {
            background-color: rgba(var(--brand-primary-rgb), 0.1);
            color: var(--brand-primary);
            border: 1px solid rgba(var(--brand-primary-rgb), 0.25);
        }

        /* Clean Enterprise Table & DataTables Styling for System Admin */
        .sysadmin-table thead th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
            vertical-align: middle;
            border-top: 1px solid #e2e8f0;
            border-bottom: 2px solid #e2e8f0 !important;
            padding: 0.85rem 1rem !important;
        }

        .sysadmin-table tbody td {
            padding: 0.85rem 1rem !important;
            vertical-align: middle;
            border-bottom-color: #f1f5f9;
        }

        .sysadmin-table tbody tr:hover {
            background-color: #f8fafc !important;
        }

        .sysadmin-code-pill {
            display: inline-block;
            background-color: rgba(var(--brand-primary-rgb), 0.08);
            color: var(--brand-primary);
            border: 1px solid rgba(var(--brand-primary-rgb), 0.2);
            border-radius: 0.45rem;
            padding: 0.2rem 0.55rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .sysadmin-table-card div.dataTables_wrapper div.dataTables_length,
        .sysadmin-table-card div.dataTables_wrapper div.dataTables_filter {
            padding: 0.25rem 0 0.85rem;
        }

        .sysadmin-table-card div.dataTables_wrapper div.dataTables_filter input:focus,
        .sysadmin-table-card div.dataTables_wrapper div.dataTables_length select:focus {
            border-color: var(--brand-primary) !important;
            box-shadow: 0 0 0 0.2rem rgba(var(--brand-primary-rgb), 0.15) !important;
        }

        .sysadmin-table-card div.dataTables_wrapper div.dataTables_info,
        .sysadmin-table-card div.dataTables_wrapper div.dataTables_paginate {
            padding-top: 0.9rem;
        }

        .sysadmin-table-card div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-item.active .page-link {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: #ffffff !important;
        }

        .sysadmin-table-card div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-link {
            color: var(--brand-primary);
        }

        /* Modern Hierarchical Permission & Feature Tree Controls */
        .sysadmin-portal-hero {
            border-radius: 1.15rem;
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.09);
            overflow: hidden;
            background: #ffffff;
        }

        .sysadmin-accent-bar {
            height: 4px;
            background: linear-gradient(90deg, var(--brand-primary-dark) 0%, var(--brand-primary) 55%, var(--brand-secondary) 100%);
        }

        .sysadmin-portal-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.14), rgba(var(--brand-secondary-rgb), 0.14));
            border: 1px solid rgba(var(--brand-primary-rgb), 0.2);
            color: var(--brand-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sysadmin-toolbar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .sysadmin-filter-pills .btn {
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 0.9rem;
        }

        .sysadmin-filter-pills .btn.active {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .sysadmin-tree-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.1rem;
            box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            transition: box-shadow 0.2s ease;
        }

        .sysadmin-tree-card:hover {
            box-shadow: 0 10px 26px -10px rgba(var(--brand-primary-rgb), 0.14);
        }

        .sysadmin-tree-card-header {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.35rem;
        }

        .sysadmin-module-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.75rem;
            background: rgba(var(--brand-primary-rgb), 0.1);
            color: var(--brand-primary);
            border: 1px solid rgba(var(--brand-primary-rgb), 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sysadmin-master-toggle-box {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .sysadmin-parent-node {
            padding: 1rem 1.35rem;
            border-left: 3.5px solid var(--brand-primary);
            background-color: #ffffff;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .sysadmin-parent-node:hover {
            background-color: #fafbff;
        }

        .sysadmin-parent-node.is-parent-off {
            border-left-color: #94a3b8;
            background-color: #f8fafc;
        }

        .sysadmin-children-branch {
            margin: 0.25rem 1.35rem 1rem 2.15rem;
            padding-left: 1.25rem;
            border-left: 2px dashed #cbd5e1;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .sysadmin-child-node {
            position: relative;
            padding: 0.75rem 1rem;
            border-radius: 0.85rem;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            transition: background-color 0.2s ease, opacity 0.2s ease, border-color 0.2s ease;
        }

        .sysadmin-child-node::before {
            content: "";
            position: absolute;
            left: -1.35rem;
            top: 50%;
            width: 1.25rem;
            height: 0;
            border-top: 2px dashed #cbd5e1;
        }

        .sysadmin-child-node:hover:not(.sysadmin-node-blocked) {
            border-color: rgba(var(--brand-primary-rgb), 0.3);
            background-color: #fcfcff;
        }

        .sysadmin-node-blocked {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            opacity: 0.68;
        }

        .sysadmin-switch .form-check-input {
            width: 2.75em;
            height: 1.45em;
            cursor: pointer;
            border-color: #cbd5e1;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .sysadmin-switch .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            box-shadow: 0 2px 8px rgba(var(--brand-primary-rgb), 0.3);
        }

        .sysadmin-switch .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(var(--brand-primary-rgb), 0.18);
        }

        .sysadmin-switch .form-check-input:disabled {
            cursor: not-allowed;
            opacity: 0.55;
        }

        .sysadmin-parent-tag {
            background: rgba(var(--brand-primary-rgb), 0.1);
            color: var(--brand-primary);
            border: 1px solid rgba(var(--brand-primary-rgb), 0.22);
            font-size: 0.7rem;
            font-weight: 700;
        }

        .sysadmin-child-tag {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            font-size: 0.68rem;
            font-weight: 600;
        }

        .sysadmin-notes-accordion .accordion-button {
            font-size: 0.88rem;
            font-weight: 600;
            color: #1e293b;
            background-color: #ffffff;
            padding: 0.9rem 1.15rem;
            box-shadow: none;
        }

        .sysadmin-notes-accordion .accordion-button:not(.collapsed) {
            color: var(--brand-primary);
            background-color: #f8fafc;
        }

        .sysadmin-notes-accordion .accordion-body {
            font-size: 0.83rem;
            color: #475569;
            line-height: 1.55;
            padding: 0.85rem 1.15rem;
        }

        .sysadmin-pagination .page-link {
            color: var(--brand-primary);
            border-color: #e2e8f0;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.42rem 0.82rem;
        }

        .sysadmin-pagination .page-item.active .page-link {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .sysadmin-pagination .page-item.disabled .page-link {
            color: #94a3b8;
        }

        @media (max-width: 991.98px) {
            .sysadmin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                transform: translateX(-100%);
            }
            .sysadmin-sidebar.show {
                transform: translateX(0);
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $sysAdmin = Auth::guard('system_admin')->user();
        $isPermSection = request()->routeIs('system_admin.permissions.*') || request()->routeIs('system_admin.portal-permissions.*');
        $isPortalSection = request()->routeIs('system_admin.portals.*');
    @endphp

    <div class="app-wrapper">
        <!-- System Admin Sidebar -->
        <aside class="sysadmin-sidebar" id="sysAdminSidebar">
            <div class="sidebar-header">
                <a href="{{ route('system_admin.dashboard') }}" class="sidebar-brand">
                    @if(!empty($appBranding->logo_url))
                        <img src="{{ $appBranding->logo_url }}" alt="{{ $appBranding->software_name }}" class="rounded-circle object-fit-cover bg-white p-1 flex-shrink-0" style="width: 36px; height: 36px;">
                    @else
                        <span class="temple-emblem">ॐ</span>
                    @endif
                    <div class="min-width-0">
                        <div class="lh-1 text-truncate" style="font-size: 0.98rem;">{{ __('system_admin.portal_short') }}</div>
                        <small class="fw-normal d-block text-truncate" style="font-size: 0.72rem; color: var(--brand-secondary);">{{ $appBranding->software_name }}</small>
                    </div>
                </a>
            </div>

            <div class="sidebar-menu" id="sysAdminSidebarMenu">
                <a href="{{ route('system_admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('system_admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>{{ __('system_admin.nav_dashboard') }}</span>
                </a>

                <a href="{{ route('system_admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('system_admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i>
                    <span>{{ __('system_admin.nav_software_settings') }}</span>
                </a>

                <div class="sidebar-heading">{{ __('system_admin.portal_badge') }}</div>

                <!-- Permission Management -->
                <a class="sidebar-link sidebar-parent {{ $isPermSection ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuSysPermissions"
                   role="button"
                   aria-expanded="{{ $isPermSection ? 'true' : 'false' }}"
                   aria-controls="menuSysPermissions">
                    <i class="bi bi-key-fill"></i>
                    <span>{{ __('system_admin.nav_permission_management') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isPermSection ? 'show' : '' }}" id="menuSysPermissions">
                    <div class="sidebar-submenu">
                        <a href="{{ route('system_admin.permissions.index') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.permissions.index') ? 'active' : '' }}">
                            <i class="bi bi-list-check"></i>
                            <span>{{ __('system_admin.nav_all_permissions') }}</span>
                        </a>
                        <a href="{{ route('system_admin.permissions.create') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.permissions.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i>
                            <span>{{ __('system_admin.nav_add_permission') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portal-permissions.index', 'admin') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portal-permissions.index') && request()->route('portal') === 'admin' ? 'active' : '' }}">
                            <i class="bi bi-shield-lock"></i>
                            <span>{{ __('system_admin.nav_admin_permissions') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portal-permissions.index', 'treasurer') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portal-permissions.index') && request()->route('portal') === 'treasurer' ? 'active' : '' }}">
                            <i class="bi bi-cash-coin"></i>
                            <span>{{ __('system_admin.nav_treasurer_permissions') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portal-permissions.index', 'devotee') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portal-permissions.index') && request()->route('portal') === 'devotee' ? 'active' : '' }}">
                            <i class="bi bi-person-heart"></i>
                            <span>{{ __('system_admin.nav_devotee_permissions') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portal-permissions.index', 'committee') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portal-permissions.index') && request()->route('portal') === 'committee' ? 'active' : '' }}">
                            <i class="bi bi-award"></i>
                            <span>{{ __('system_admin.nav_committee_permissions') }}</span>
                        </a>
                    </div>
                </div>

                <!-- Portal & Feature Control -->
                <a class="sidebar-link sidebar-parent {{ $isPortalSection ? 'active-parent' : '' }}"
                   data-bs-toggle="collapse"
                   href="#menuSysPortals"
                   role="button"
                   aria-expanded="{{ $isPortalSection ? 'true' : 'false' }}"
                   aria-controls="menuSysPortals">
                    <i class="bi bi-toggles"></i>
                    <span>{{ __('system_admin.nav_portal_control') }}</span>
                    <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                </a>
                <div class="collapse {{ $isPortalSection ? 'show' : '' }}" id="menuSysPortals">
                    <div class="sidebar-submenu">
                        <a href="{{ route('system_admin.portals.index', 'admin') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portals.index') && request()->route('portal') === 'admin' ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i>
                            <span>{{ __('system_admin.nav_admin_portal') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portals.index', 'treasurer') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portals.index') && request()->route('portal') === 'treasurer' ? 'active' : '' }}">
                            <i class="bi bi-bank"></i>
                            <span>{{ __('system_admin.nav_treasurer_portal') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portals.index', 'devotee') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portals.index') && request()->route('portal') === 'devotee' ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>{{ __('system_admin.nav_devotee_portal') }}</span>
                        </a>
                        <a href="{{ route('system_admin.portals.index', 'committee') }}" class="sidebar-sublink {{ request()->routeIs('system_admin.portals.index') && request()->route('portal') === 'committee' ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>{{ __('system_admin.nav_committee_portal') }}</span>
                        </a>
                    </div>
                </div>

                <div class="sidebar-heading">{{ __('nav.my_profile') }}</div>

                <a href="{{ route('system_admin.profile.edit') }}" class="sidebar-link {{ request()->routeIs('system_admin.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>{{ __('system_admin.nav_my_profile') }}</span>
                </a>

                <form method="POST" action="{{ route('system_admin.logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-danger text-start">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>{{ __('system_admin.nav_logout') }}</span>
                    </button>
                </form>
            </div>

            <!-- Singleton Identity Footer -->
            @if($sysAdmin)
                <div class="sidebar-footer px-3 py-3 border-top border-secondary border-opacity-25">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                             style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-dark)); border: 1.5px solid var(--brand-secondary); font-size: 0.82rem;">
                            {{ $sysAdmin->initials }}
                        </div>
                        <div class="min-width-0">
                            <div class="text-white fw-semibold text-truncate" style="font-size: 0.85rem;">{{ $sysAdmin->name }}</div>
                            <div class="small text-truncate" style="font-size: 0.7rem; color: var(--brand-secondary);">{{ __('system_admin.portal_short') }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </aside>
        <div class="sidebar-backdrop" id="sysAdminBackdrop"></div>

        <!-- Main Body -->
        <div class="app-main">
            <header class="sysadmin-navbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" id="sysAdminToggleBtn" aria-label="Toggle Sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <div class="d-flex align-items-center gap-2">
                        <span class="badge sysadmin-badge rounded-pill px-3 py-1">
                            <i class="bi bi-shield-lock-fill me-1"></i> {{ __('system_admin.portal_title') }}
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Language Switcher -->
                    <div class="d-flex align-items-center bg-light rounded-pill p-1 border">
                        <a href="{{ route('lang.switch', 'en') }}"
                           class="lang-badge {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                           title="Switch to English">
                            EN
                        </a>
                        <a href="{{ route('lang.switch', 'bn') }}"
                           class="lang-badge {{ app()->getLocale() === 'bn' ? 'active' : '' }}"
                           title="বাংলায় পরিবর্তন করুন">
                            বাং
                        </a>
                    </div>

                    @if($sysAdmin)
                        <div class="dropdown">
                            <button class="header-profile-trigger btn p-1 d-flex align-items-center border-0 bg-transparent rounded-pill"
                                    type="button"
                                    id="sysAdminHeaderProfileBtn"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    title="{{ $sysAdmin->name }}">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-dark)); font-size: 0.82rem;">
                                    {{ $sysAdmin->initials }}
                                </div>
                                <i class="bi bi-chevron-down header-profile-chevron ms-1"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm header-profile-dropdown" aria-labelledby="sysAdminHeaderProfileBtn">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.875rem;">{{ $sysAdmin->name }}</div>
                                    <div class="text-muted small text-truncate" style="font-size: 0.75rem;">{{ $sysAdmin->email }}</div>
                                    <div class="mt-1">
                                        <span class="badge sysadmin-badge rounded-pill" style="font-size: 0.68rem;">
                                            {{ __('system_admin.portal_short') }}
                                        </span>
                                    </div>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('system_admin.profile.edit') }}">
                                        <i class="bi bi-person text-primary"></i>
                                        <span>{{ __('system_admin.nav_my_profile') }}</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('system_admin.settings.edit') }}">
                                        <i class="bi bi-gear text-secondary"></i>
                                        <span>{{ __('system_admin.nav_software_settings') }}</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form method="POST" action="{{ route('system_admin.logout') }}" class="m-0 p-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2 w-100 border-0 bg-transparent text-start">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>{{ __('system_admin.nav_logout') }}</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </header>

            <main class="app-content">
                @include('partials.alerts')
                @yield('content')
            </main>

            @include('partials.footer')
        </div>
    </div>

    <!-- jQuery & Bootstrap 5 -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/responsive.bootstrap5.min.js') }}"></script>

    <script>
        window.TempleConfig = {
            locale: "{{ app()->getLocale() }}",
            flashes: {
                success: @json(session('success')),
                error: @json(session('error')),
                warning: @json(session('warning')),
                info: @json(session('info'))
            },
            validationErrors: @json($errors->all()),
            i18n: {
                loading: @json(__('common.loading')),
                processing: @json(__('common.processing')),
                validationError: @json(__('common.validation_error_occurred'))
            },
            select2i18n: {
                placeholder: @json(__('select2.placeholder')),
                noResults: @json(__('select2.no_results')),
                searching: @json(__('select2.searching'))
            },
            datatablesLanguage: @json(trans('datatables'))
        };
    </script>
    <script src="{{ asset('assets/js/temple-ui.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#sysAdminToggleBtn').on('click', function() {
                $('#sysAdminSidebar').toggleClass('show');
                $('#sysAdminBackdrop').toggleClass('show');
            });
            $('#sysAdminBackdrop').on('click', function() {
                $('#sysAdminSidebar').removeClass('show');
                $(this).removeClass('show');
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
