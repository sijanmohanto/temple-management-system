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
    <!-- Custom Temple Theme -->
    <link rel="stylesheet" href="{{ asset('assets/css/temple-theme.css') }}">
    @include('partials.branding-styles')

    <style>
        .guest-silk-navbar {
            background: linear-gradient(90deg, rgba(255, 250, 244, 0.94) 0%, rgba(255, 246, 235, 0.96) 50%, rgba(255, 250, 244, 0.94) 100%) !important;
            backdrop-filter: blur(12px);
            border-bottom: 2px solid rgba(var(--brand-secondary-rgb), 0.25) !important;
            box-shadow: 0 10px 28px -10px rgba(var(--brand-primary-rgb), 0.18) !important;
            z-index: 1020;
        }
        .guest-navbar-brand {
            min-width: 0;
            max-width: calc(100% - 110px);
        }
        .guest-brand-title {
            font-size: clamp(0.92rem, 3.6vw, 1.15rem);
        }
        @media (max-width: 575.98px) {
            .guest-navbar-brand {
                max-width: calc(100% - 96px);
            }
        }
    </style>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <!-- Top Bar -->
    <nav class="navbar navbar-expand-lg navbar-light guest-silk-navbar py-2 sticky-top">
        <div class="container flex-nowrap">
            <a class="navbar-brand guest-navbar-brand d-flex align-items-center gap-2 fw-bold text-dark text-decoration-none me-2" href="{{ route('home') }}">
                @if(!empty($appBranding->logo_url))
                    <img src="{{ $appBranding->logo_url }}" alt="{{ $appBranding->software_name }}" class="rounded-circle object-fit-cover shadow-sm flex-shrink-0" style="width: 34px; height: 34px;">
                @else
                    <span class="temple-emblem flex-shrink-0 shadow-sm" style="width: 34px; height: 34px; font-size: 1.05rem;">ॐ</span>
                @endif
                <span class="guest-brand-title text-truncate">{{ $appBranding->software_name }}</span>
            </a>

            <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0 ms-auto">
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

                @auth
                    @include('partials.header-profile-dropdown')
                @else
                    @if(!request()->routeIs('login'))
                        <a href="{{ route('login') }}" class="btn btn-sm temple-btn-maroon rounded-pill px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('nav.login') }}
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-grow-1 d-flex align-items-center py-3 py-md-4 position-relative" style="z-index: 1;">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- jQuery -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 5 Bundle JS -->
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- Toastr Notifications JS -->
    <script src="{{ asset('assets/vendor/toastr/toastr.min.js') }}"></script>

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
            }
        };
    </script>
    <script src="{{ asset('assets/js/temple-ui.js') }}"></script>

    @stack('scripts')
</body>
</html>
