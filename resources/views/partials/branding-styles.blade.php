@php
    $branding = $appBranding ?? app(\App\Services\SoftwareSettingService::class)->current();

    $hexToRgb = static function (string $hex): string {
        $clean = ltrim($hex, '#');
        if (strlen($clean) !== 6 || ! ctype_xdigit($clean)) {
            return '117, 20, 28';
        }

        return hexdec(substr($clean, 0, 2)).', '.hexdec(substr($clean, 2, 2)).', '.hexdec(substr($clean, 4, 2));
    };

    $primaryRgb = $hexToRgb($branding->primary_color);
    $secondaryRgb = $hexToRgb($branding->secondary_color);
@endphp
<style id="dynamic-software-branding">
    :root {
        --temple-maroon: {{ $branding->primary_color }};
        --temple-maroon-dark: {{ $branding->primary_color_dark }};
        --temple-saffron: {{ $branding->secondary_color }};
        --temple-gold: {{ $branding->secondary_color }};
        --brand-primary: {{ $branding->primary_color }};
        --brand-primary-dark: {{ $branding->primary_color_dark }};
        --brand-secondary: {{ $branding->secondary_color }};
        --brand-primary-rgb: {{ $primaryRgb }};
        --brand-secondary-rgb: {{ $secondaryRgb }};
        --bs-primary: {{ $branding->primary_color }};
        --bs-primary-rgb: {{ $primaryRgb }};
        --bs-link-color: {{ $branding->primary_color }};
        --bs-link-hover-color: {{ $branding->primary_color_dark }};
    }

    /* Bootstrap Primary & Focus Harmonization across All Portals */
    .text-primary {
        color: var(--brand-primary) !important;
    }

    .bg-primary {
        background-color: var(--brand-primary) !important;
    }

    .bg-primary.bg-opacity-10 {
        background-color: rgba(var(--brand-primary-rgb), 0.10) !important;
    }

    .border-primary {
        border-color: var(--brand-primary) !important;
    }

    .btn-primary,
    .btn.btn-primary,
    .temple-btn-maroon,
    .btn-temple-maroon,
    .btn.temple-btn-maroon {
        --bs-btn-bg: var(--brand-primary);
        --bs-btn-border-color: var(--brand-primary);
        --bs-btn-hover-bg: var(--brand-primary-dark);
        --bs-btn-hover-border-color: var(--brand-primary-dark);
        --bs-btn-focus-shadow-rgb: var(--brand-primary-rgb);
        --bs-btn-active-bg: var(--brand-primary-dark);
        --bs-btn-active-border-color: var(--brand-primary-dark);
        background-color: var(--brand-primary) !important;
        border-color: var(--brand-primary) !important;
        color: #ffffff !important;
    }

    .btn-primary:hover,
    .btn.btn-primary:hover,
    .btn-primary:focus,
    .temple-btn-maroon:hover,
    .btn-temple-maroon:hover,
    .btn.temple-btn-maroon:hover {
        background-color: var(--brand-primary-dark) !important;
        border-color: var(--brand-primary-dark) !important;
        color: #ffffff !important;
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

    .btn-outline-primary:hover,
    .btn-outline-primary:focus,
    .btn-outline-primary.active {
        background-color: var(--brand-primary) !important;
        border-color: var(--brand-primary) !important;
        color: #ffffff !important;
    }

    .temple-btn-saffron,
    .btn-brand-secondary {
        background-color: var(--brand-secondary) !important;
        border-color: var(--brand-secondary) !important;
        color: #ffffff !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.18);
    }

    .temple-btn-saffron:hover,
    .btn-brand-secondary:hover {
        filter: brightness(0.92);
        color: #ffffff !important;
    }

    .progress-bar {
        background-color: var(--brand-primary);
    }

    .form-check-input:checked {
        background-color: var(--brand-primary);
        border-color: var(--brand-primary);
    }

    .form-control:focus,
    .form-select:focus,
    div.dataTables_wrapper div.dataTables_filter input:focus,
    div.dataTables_wrapper div.dataTables_length select:focus {
        border-color: var(--brand-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(var(--brand-primary-rgb), 0.18) !important;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: var(--brand-primary) !important;
        box-shadow: 0 0 0 0.25rem rgba(var(--brand-primary-rgb), 0.22) !important;
    }

    .pagination .page-item.active .page-link,
    div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-item.active .page-link {
        background-color: var(--brand-primary) !important;
        border-color: var(--brand-primary) !important;
        color: #ffffff !important;
    }

    .pagination .page-link,
    div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-link {
        color: var(--brand-primary);
    }

    /* Sidebar & Navbar & Avatar Theme Integration */
    .sidebar-header {
        background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-dark)) !important;
        border-bottom: 2px solid var(--brand-secondary) !important;
    }

    .sidebar-link i {
        color: var(--brand-secondary) !important;
    }

    .sidebar-link.active {
        background: linear-gradient(90deg, var(--brand-primary), rgba(var(--brand-primary-rgb), 0.85)) !important;
        border-left: 4px solid var(--brand-secondary) !important;
    }

    .sidebar-link.active i,
    .sidebar-link.active-parent i {
        color: #ffffff !important;
    }

    .sidebar-sublink:hover i {
        color: var(--brand-secondary) !important;
    }

    .sidebar-sublink.active {
        background: linear-gradient(90deg, var(--brand-primary), rgba(var(--brand-primary-rgb), 0.78)) !important;
        border-left: 3px solid var(--brand-secondary) !important;
    }

    .sidebar-sublink.active i {
        color: var(--brand-secondary) !important;
    }

    .temple-emblem {
        background: rgba(var(--brand-secondary-rgb), 0.16);
        color: var(--brand-secondary);
        border-color: rgba(var(--brand-secondary-rgb), 0.45);
    }

    .lang-badge.active {
        background-color: var(--brand-primary) !important;
        border-color: var(--brand-primary) !important;
        color: #ffffff !important;
    }

    .sidebar-profile-avatar,
    .header-profile-avatar {
        background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-primary-dark) 100%) !important;
        border-color: rgba(var(--brand-secondary-rgb), 0.72) !important;
    }

    .header-profile-trigger:hover .header-profile-chevron,
    .header-profile-trigger[aria-expanded="true"] .header-profile-chevron {
        color: var(--brand-primary) !important;
    }

    .header-profile-dropdown .dropdown-item:hover,
    .header-profile-dropdown .dropdown-item:focus {
        background-color: rgba(var(--brand-primary-rgb), 0.08) !important;
        color: var(--brand-primary) !important;
    }

    .header-profile-dropdown .dropdown-item:active {
        background-color: var(--brand-primary) !important;
        color: #ffffff !important;
    }
</style>
