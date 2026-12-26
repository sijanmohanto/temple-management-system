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

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/temple-theme.css') }}">
    @include('partials.branding-styles')

    <style>
        :root {
            --bs-primary: var(--brand-primary);
            --bs-primary-rgb: var(--brand-primary-rgb);
            --bs-link-color: var(--brand-primary);
            --bs-link-hover-color: var(--brand-primary-dark);
        }

        body.sysadmin-auth-body {
            background-color: #12100e;
            background-image:
                radial-gradient(circle at 12% 18%, rgba(var(--brand-primary-rgb), 0.32) 0%, transparent 45%),
                radial-gradient(circle at 88% 82%, rgba(var(--brand-secondary-rgb), 0.20) 0%, transparent 45%),
                linear-gradient(140deg, #12100e 0%, #1c1917 55%, var(--brand-primary-dark) 100%);
            min-height: 100vh;
            position: relative;
        }

        /* Clean dark-mode language switcher (avoids white-on-white .lang-badge conflict) */
        .sysadmin-lang-switcher {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 9999px;
            padding: 0.25rem;
            backdrop-filter: blur(8px);
        }

        .sysadmin-lang-btn {
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            color: #cbd5e1;
            transition: all 0.2s ease;
            line-height: 1.25;
        }

        .sysadmin-lang-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sysadmin-lang-btn.active {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-dark));
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(var(--brand-primary-rgb), 0.45);
        }

        .sysadmin-brand-panel {
            background:
                radial-gradient(circle at 14% 20%, rgba(var(--brand-primary-rgb), 0.48) 0%, transparent 48%),
                radial-gradient(circle at 86% 80%, rgba(var(--brand-secondary-rgb), 0.26) 0%, transparent 50%),
                linear-gradient(155deg, #141110 0%, var(--brand-primary-dark) 52%, #1c1917 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .sysadmin-brand-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 38px 38px;
            pointer-events: none;
        }

        .sysadmin-form-panel {
            background-color: #f1f5f9;
            background-image:
                radial-gradient(circle at 85% 15%, rgba(var(--brand-primary-rgb), 0.08) 0%, transparent 45%),
                radial-gradient(circle at 15% 88%, rgba(var(--brand-secondary-rgb), 0.08) 0%, transparent 45%),
                radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 24px 24px;
            position: relative;
        }

        .sysadmin-panel-inner {
            width: 100%;
            max-width: 470px;
            position: relative;
            z-index: 1;
        }

        .sysadmin-brand-inner {
            width: 100%;
            max-width: 510px;
            position: relative;
            z-index: 1;
        }

        .sysadmin-elevated-card {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 1.25rem;
            box-shadow:
                0 22px 45px -15px rgba(15, 23, 42, 0.14),
                0 4px 14px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .sysadmin-card-accent {
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, var(--brand-primary-dark) 0%, var(--brand-primary) 55%, var(--brand-secondary) 100%);
        }

        .sysadmin-emblem-ring {
            width: 60px;
            height: 60px;
            border-radius: 1.1rem;
            background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.42), rgba(var(--brand-secondary-rgb), 0.28));
            border: 1px solid rgba(var(--brand-secondary-rgb), 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.45);
        }

        .sysadmin-form-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.85rem;
            background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.12), rgba(var(--brand-secondary-rgb), 0.12));
            border: 1px solid rgba(var(--brand-primary-rgb), 0.2);
            color: var(--brand-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sysadmin-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.38rem 0.85rem;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(52, 211, 153, 0.32);
            color: #6ee7b7;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .sysadmin-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background-color: #34d399;
            box-shadow: 0 0 8px #34d399;
        }

        .sysadmin-pillar-item {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.8rem 1rem;
            border-radius: 0.95rem;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            font-size: 0.9rem;
            color: #e2e8f0;
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .sysadmin-pillar-item:hover {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.09);
            border-color: rgba(var(--brand-secondary-rgb), 0.4);
        }

        .sysadmin-pillar-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.65rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sysadmin-portal-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.68rem;
            border-radius: 0.55rem;
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(148, 163, 184, 0.20);
            color: #cbd5e1;
            font-size: 0.74rem;
            font-weight: 500;
        }

        .sysadmin-input-group {
            border: 1.5px solid #cbd5e1;
            border-radius: 0.78rem;
            background-color: #ffffff;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .sysadmin-input-group:focus-within {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(var(--brand-primary-rgb), 0.12);
        }

        .sysadmin-input-group .input-group-text {
            background-color: #f8fafc;
            border: 0;
            border-right: 1px solid #e2e8f0;
            color: #64748b;
            padding-left: 0.9rem;
            padding-right: 0.9rem;
        }

        .sysadmin-input-group .form-control {
            border: 0;
            font-size: 0.95rem;
            padding: 0.74rem 0.9rem;
            box-shadow: none !important;
            background-color: #ffffff;
        }

        .sysadmin-input-group .btn {
            border: 0;
            color: #64748b;
            background-color: #ffffff;
            padding-right: 0.9rem;
            box-shadow: none !important;
        }

        .sysadmin-input-group .btn:hover {
            color: var(--brand-primary);
            background-color: #f8fafc;
        }

        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .btn-sysadmin-auth {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-primary-dark) 100%);
            border: 1px solid var(--brand-primary-dark);
            color: #ffffff !important;
            font-weight: 600;
            letter-spacing: 0.01em;
            box-shadow: 0 8px 20px rgba(var(--brand-primary-rgb), 0.32);
            transition: all 0.2s ease-in-out;
        }

        .btn-sysadmin-auth:hover,
        .btn-sysadmin-auth:focus {
            background: var(--brand-primary-dark);
            border-color: var(--brand-primary-dark);
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(var(--brand-primary-rgb), 0.42);
        }

        .sysadmin-singleton-pill {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            color: #475569;
            font-size: 0.79rem;
        }
    </style>

    @stack('styles')
</head>
<body class="d-flex flex-column sysadmin-auth-body">
    <nav class="navbar navbar-dark border-bottom border-white border-opacity-10 py-3 px-3 px-lg-4" style="background-color: rgba(18, 16, 14, 0.94);">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white text-decoration-none" href="{{ route('system_admin.login') }}">
                @if(!empty($appBranding->logo_url))
                    <img src="{{ $appBranding->logo_url }}" alt="{{ $appBranding->software_name }}" class="rounded-circle object-fit-cover bg-white p-1" style="width: 36px; height: 36px;">
                @else
                    <span class="temple-emblem">ॐ</span>
                @endif
                <div class="d-flex flex-column">
                    <span class="lh-1" style="font-size: 1rem;">{{ __('system_admin.portal_title') }}</span>
                    <small class="fw-normal opacity-90" style="font-size: 0.72rem; color: var(--brand-secondary);">{{ $appBranding->software_name }}</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                <div class="sysadmin-lang-switcher" role="group" aria-label="Language switcher">
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="sysadmin-lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                       title="Switch to English">
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'bn') }}"
                       class="sysadmin-lang-btn {{ app()->getLocale() === 'bn' ? 'active' : '' }}"
                       title="বাংলায় পরিবর্তন করুন">
                        বাং
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 d-flex flex-column p-0">
        @include('partials.alerts')
        @yield('content')
    </main>

    <footer class="py-3 px-3 px-lg-4 text-center text-light text-opacity-50 small border-top border-white border-opacity-10" style="background-color: #090d1a;">
        <div class="container-fluid">
            &copy; {{ date('Y') }} {{ $appBranding->software_name }} &middot; {{ __('system_admin.portal_short') }}
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/toastr/toastr.min.js') }}"></script>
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
