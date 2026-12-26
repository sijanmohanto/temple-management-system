<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $appBranding->software_name) — {{ $appBranding->software_name }}</title>

    @if(!empty($appBranding->favicon_url))
        <link rel="icon" href="{{ $appBranding->favicon_url }}">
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
    <!-- Custom Temple Theme -->
    <link rel="stylesheet" href="{{ asset('assets/css/temple-theme.css') }}?v={{ file_exists(public_path('assets/css/temple-theme.css')) ? filemtime(public_path('assets/css/temple-theme.css')) : '1.0' }}">
    @include('partials.branding-styles')

    @php
        $appUser = Auth::user();
        $isDevoteePortalView = request()->routeIs('devotee.*')
            || ($appUser && $appUser->hasRole('devotee') && !$appUser->hasAnyRole(['super_admin', 'temple_admin', 'treasurer']));
    @endphp

    @if($isDevoteePortalView)
        @include('partials.sacred-ambient-backdrop-styles')
        <style>
            /* Devotee Portal — Frosted Sacred Canvas & 100% Mobile-First Shell */
            body.devotee-portal-theme .app-wrapper,
            body.devotee-portal-theme .app-main,
            body.devotee-portal-theme .app-content {
                background: transparent !important;
            }
            body.devotee-portal-theme .app-content {
                position: relative;
                z-index: 1;
            }
            body.devotee-portal-theme .app-navbar {
                background: linear-gradient(90deg, rgba(255, 250, 244, 0.94) 0%, rgba(255, 246, 235, 0.96) 50%, rgba(255, 250, 244, 0.94) 100%) !important;
                backdrop-filter: blur(12px);
                border-bottom: 1.5px solid rgba(var(--brand-secondary-rgb), 0.28) !important;
                box-shadow: 0 8px 24px -10px rgba(var(--brand-primary-rgb), 0.16) !important;
            }
            body.devotee-portal-theme .app-footer {
                background: rgba(255, 250, 244, 0.88) !important;
                backdrop-filter: blur(8px);
                border-top: 1px solid rgba(var(--brand-secondary-rgb), 0.26);
                position: relative;
                z-index: 2;
            }
            body.devotee-portal-theme .card:not(.devotee-hero-banner):not(.public-hero) {
                background: rgba(255, 255, 255, 0.74) !important;
                backdrop-filter: blur(14px);
                border: 1px solid rgba(var(--brand-primary-rgb), 0.08) !important;
                box-shadow: 0 8px 26px -8px rgba(var(--brand-primary-rgb), 0.09), 0 2px 8px -2px rgba(0, 0, 0, 0.03) !important;
            }
            body.devotee-portal-theme .card-header.bg-white {
                background: linear-gradient(90deg, rgba(255, 255, 255, 0.65) 0%, rgba(var(--brand-secondary-rgb), 0.05) 100%) !important;
                border-bottom: 1px solid rgba(var(--brand-primary-rgb), 0.07) !important;
            }
            body.devotee-portal-theme .card-footer.bg-white {
                background: rgba(255, 255, 255, 0.55) !important;
                border-top: 1px solid rgba(var(--brand-primary-rgb), 0.06) !important;
            }
            body.devotee-portal-theme .table {
                --bs-table-bg: transparent;
                --bs-table-hover-bg: rgba(var(--brand-secondary-rgb), 0.05);
            }
            body.devotee-portal-theme .table thead.table-light th {
                background-color: rgba(var(--brand-primary-rgb), 0.035) !important;
                color: #475569 !important;
                border-bottom: 1px solid rgba(var(--brand-primary-rgb), 0.08);
            }
            body.devotee-portal-theme .breadcrumb.bg-white {
                background: rgba(255, 255, 255, 0.74) !important;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(var(--brand-primary-rgb), 0.08) !important;
            }
            body.devotee-portal-theme .bg-light.border {
                background: rgba(255, 255, 255, 0.65) !important;
                border-color: rgba(var(--brand-primary-rgb), 0.08) !important;
            }

            @media (max-width: 767.98px) {
                body.devotee-portal-theme .app-navbar {
                    height: 58px;
                    padding: 0 0.75rem !important;
                }
                body.devotee-portal-theme .app-content {
                    padding: 0.9rem 0.75rem 1.25rem !important;
                }
                body.devotee-portal-theme .app-footer {
                    padding: 0.85rem 0.75rem;
                    font-size: 0.78rem;
                    text-align: center;
                }
                body.devotee-portal-theme .card-header {
                    flex-wrap: wrap;
                    gap: 0.5rem;
                }
                body.devotee-portal-theme .dataTables_wrapper .dataTables_length,
                body.devotee-portal-theme .dataTables_wrapper .dataTables_filter {
                    text-align: left !important;
                    margin-bottom: 0.5rem;
                }
                body.devotee-portal-theme .dataTables_wrapper .dataTables_filter input {
                    width: 100% !important;
                    margin-left: 0 !important;
                }
                body.devotee-portal-theme .breadcrumb {
                    font-size: 0.78rem;
                    flex-wrap: wrap;
                }
            }
        </style>
    @endif

    @stack('styles')
</head>
<body class="{{ $isDevoteePortalView ? 'devotee-portal-theme' : '' }}">
    @if($isDevoteePortalView)
        @include('partials.sacred-ambient-backdrop')
    @endif
    <div class="app-wrapper">
        <!-- Sidebar Navigation -->
        @include('partials.sidebar')

        <!-- Main Body -->
        <div class="app-main">
            <!-- Top Navbar -->
            @include('partials.navbar')

            <!-- Page Content -->
            <main class="app-content">
                <!-- Alerts / Notifications -->
                @include('partials.alerts')

                @yield('content')
            </main>

            <!-- Footer -->
            @include('partials.footer')
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 5 Bundle JS -->
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- Toastr Notifications JS -->
    <script src="{{ asset('assets/vendor/toastr/toastr.min.js') }}"></script>
    <!-- Select2 JS -->
    <script src="{{ asset('assets/vendor/select2/select2.min.js') }}"></script>
    <!-- DataTables JS & Responsive -->
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/responsive.bootstrap5.min.js') }}"></script>

    <!-- Global Temple Configuration -->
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

    <!-- Centralized Temple UI Module -->
    <script src="{{ asset('assets/js/temple-ui.js') }}"></script>

    <!-- Sidebar Responsive Toggle Script -->
    <script>
        $(document).ready(function() {
            $('#sidebarToggleBtn').on('click', function() {
                $('#appSidebar').toggleClass('show');
                $('#sidebarBackdrop').toggleClass('show');
            });

            $('#sidebarBackdrop').on('click', function() {
                $('#appSidebar').removeClass('show');
                $(this).removeClass('show');
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
