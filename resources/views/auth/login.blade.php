@extends('layouts.guest')

@section('title', __('auth.login_title'))

@push('styles')
<style>
    .login-sanctum-card {
        background: rgba(255, 253, 250, 0.90);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(var(--brand-secondary-rgb), 0.38) !important;
        box-shadow: 0 24px 55px -12px rgba(var(--brand-primary-rgb), 0.24), 0 10px 24px -8px rgba(var(--brand-secondary-rgb), 0.16) !important;
    }

    .login-card-header {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 85% 20%, rgba(var(--brand-secondary-rgb), 0.28) 0%, transparent 50%),
            linear-gradient(135deg, var(--brand-primary-dark) 0%, var(--brand-primary) 62%, #3c090e 100%);
        border-bottom: 2px solid rgba(var(--brand-secondary-rgb), 0.5);
    }

    .login-toran-trim {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 26px;
        pointer-events: none;
        opacity: 0.92;
    }

    .login-toran-svg {
        width: 100%;
        height: 26px;
        display: block;
    }

    .login-header-mandala {
        position: absolute;
        right: -40px;
        top: -36px;
        width: 165px;
        height: 165px;
        color: #ffffff;
        opacity: 0.10;
        pointer-events: none;
        animation: loginMandalaSpin 52s linear infinite;
    }

    .login-diya-mini {
        width: 24px;
        height: 24px;
        animation: loginDiyaFlicker 2.8s ease-in-out infinite alternate;
    }

    /* Unified Seamless Input & Password Toggle Styling */
    .auth-field-control {
        min-height: 46px;
        font-size: 0.95rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.65rem;
        background-color: rgba(255, 255, 255, 0.95);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .auth-field-control:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 0.22rem rgba(var(--brand-primary-rgb), 0.18);
        background-color: #ffffff;
    }

    .auth-password-group {
        min-height: 46px;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.65rem;
        overflow: hidden;
        background-color: rgba(255, 255, 255, 0.95);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .auth-password-group:focus-within {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 0.22rem rgba(var(--brand-primary-rgb), 0.18);
        background-color: #ffffff;
    }

    .auth-password-group.is-invalid-group {
        border-color: #dc3545;
    }

    .auth-password-group.is-invalid-group:focus-within {
        box-shadow: 0 0 0 0.22rem rgba(220, 53, 69, 0.20);
    }

    .auth-password-group .form-control {
        min-height: 44px;
        font-size: 0.95rem;
        border: 0 !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    .auth-password-toggle {
        width: 48px;
        border: 0 !important;
        border-left: 1px solid #e2e8f0 !important;
        border-radius: 0 !important;
        background-color: #f8fafc !important;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .auth-password-toggle:hover,
    .auth-password-toggle:focus {
        background-color: rgba(var(--brand-secondary-rgb), 0.16) !important;
        color: var(--brand-primary) !important;
        box-shadow: none !important;
    }

    .login-autofill-btn {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.42rem 0.65rem;
        border-radius: 0.6rem;
        white-space: nowrap;
        width: 100%;
    }

    @keyframes loginMandalaSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes loginDiyaFlicker {
        0% { transform: scale(1); filter: drop-shadow(0 0 3px rgba(251, 191, 36, 0.45)); }
        100% { transform: scale(1.07); filter: drop-shadow(0 0 8px rgba(251, 191, 36, 0.85)); }
    }

    @media (max-width: 575.98px) {
        .auth-field-control,
        .auth-password-group {
            min-height: 43px;
        }
        .auth-password-group .form-control,
        .auth-field-control {
            font-size: 0.9rem;
        }
        .login-submit-btn {
            font-size: 0.92rem !important;
            padding: 0.56rem 1.25rem !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .login-header-mandala,
        .login-diya-mini {
            animation: none !important;
        }
    }
</style>
@endpush

@section('content')
@include('partials.sacred-ambient-backdrop')

<div class="row justify-content-center position-relative" style="z-index: 1;">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <div class="card login-sanctum-card border-0 rounded-4 overflow-hidden">
            <div class="card-header login-card-header p-3 p-sm-4 pt-4 text-center text-white">
                <div class="login-toran-trim">
                    @include('partials.sacred-motif', ['symbol' => 'toran', 'class' => 'login-toran-svg'])
                </div>
                <div class="login-header-mandala">
                    @include('partials.sacred-motif', ['symbol' => 'om-mandala', 'class' => 'w-100 h-100'])
                </div>

                <div class="position-relative" style="z-index: 2;">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2 mt-1">
                        <div class="login-diya-mini">
                            @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                        </div>
                        @if(!empty($appBranding->logo_url))
                            <img src="{{ $appBranding->logo_url }}"
                                 alt="{{ $appBranding->software_name }}"
                                 class="rounded-circle object-fit-cover bg-white p-1 shadow-sm border border-warning border-opacity-50"
                                 style="width: 52px; height: 52px;">
                        @else
                            <span class="temple-emblem shadow-sm" style="width: 48px; height: 48px; font-size: 1.45rem; border: 1.5px solid rgba(var(--brand-secondary-rgb), 0.75);">ॐ</span>
                        @endif
                        <div class="login-diya-mini">
                            @include('partials.sacred-motif', ['symbol' => 'diya', 'class' => 'w-100 h-100'])
                        </div>
                    </div>

                    <h4 class="fw-bold mb-1 fs-5 fs-sm-4">{{ __('auth.login_title') }}</h4>
                    <p class="small text-light opacity-75 mb-0" style="font-size: 0.82rem;">{{ __('auth.login_subtitle') }}</p>
                </div>
            </div>

            <div class="card-body p-3 p-sm-4">
                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <!-- Phone / Email Input -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-secondary small mb-1">
                            <i class="bi bi-person-badge me-1 text-primary"></i> {{ __('auth.login_identifier_label') }}
                        </label>
                        <input type="text"
                               class="form-control auth-field-control @if($errors->has('email') || $errors->has('phone') || $errors->has('login')) is-invalid @endif"
                               id="email"
                               name="email"
                               value="{{ old('email', old('phone', old('login'))) }}"
                               placeholder="{{ __('auth.login_identifier_placeholder') }}"
                               required
                               autocomplete="username"
                               autofocus>
                        @if($errors->has('phone'))
                            <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                        @elseif($errors->has('email'))
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                        @elseif($errors->has('login'))
                            <div class="invalid-feedback">{{ $errors->first('login') }}</div>
                        @endif
                    </div>

                    <!-- Password Input with Seamless Eye Toggle -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-secondary small mb-1">
                            <i class="bi bi-shield-lock me-1 text-primary"></i> {{ __('auth.password_label') }}
                        </label>
                        <div class="input-group auth-password-group @error('password') is-invalid-group @enderror">
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="{{ __('auth.password_placeholder') }}"
                                   required
                                   autocomplete="current-password">
                            <button class="btn auth-password-toggle"
                                    type="button"
                                    id="togglePasswordBtn"
                                    aria-label="Toggle password visibility">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="d-flex align-items-center justify-content-between mb-3 mb-sm-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">
                                {{ __('auth.remember_me') }}
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-2">
                        <button type="submit"
                                class="btn temple-btn-maroon login-submit-btn py-2 fw-bold rounded-pill shadow-sm text-white">
                            <i class="bi bi-box-arrow-in-right me-2"></i> {{ __('auth.sign_in_btn') }}
                        </button>
                    </div>
                </form>

                <!-- Quick Test Credentials Helper (Phase 1 Testing Convenience) -->
                <div class="mt-3 mt-sm-4 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <small class="text-muted fw-bold">{{ __('auth.demo_accounts') }}</small>
                        <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.65rem;">Phase 1 Fast Switch</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button"
                                    class="btn btn-outline-danger login-autofill-btn autofill-btn"
                                    data-email="admin@temple.local"
                                    data-pass="Admin@123456">
                                <i class="bi bi-shield-shaded me-1"></i> Super Admin
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button"
                                    class="btn btn-outline-success login-autofill-btn autofill-btn"
                                    data-email="treasurer@temple.local"
                                    data-pass="Treasurer@123456">
                                <i class="bi bi-cash-stack me-1"></i> Treasurer
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button"
                                    class="btn btn-outline-primary login-autofill-btn autofill-btn"
                                    data-email="member@temple.local"
                                    data-pass="Member@123456">
                                <i class="bi bi-award me-1"></i> Committee
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button"
                                    class="btn btn-outline-secondary login-autofill-btn autofill-btn"
                                    data-email="devotee@temple.local"
                                    data-pass="Devotee@123456">
                                <i class="bi bi-person me-1"></i> Devotee
                            </button>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2 fst-italic" style="font-size: 0.72rem;">
                        {{ __('auth.demo_accounts_hint') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Toggle password visibility
        $('#togglePasswordBtn').on('click', function() {
            var pwdField = $('#password');
            var icon = $('#togglePasswordIcon');
            if (pwdField.attr('type') === 'password') {
                pwdField.attr('type', 'text');
                icon.removeClass('bi-eye').addClass('bi-eye-slash');
            } else {
                pwdField.attr('type', 'password');
                icon.removeClass('bi-eye-slash').addClass('bi-eye');
            }
        });

        // Demo autofill click
        $('.autofill-btn').on('click', function() {
            var email = $(this).data('email');
            var pass = $(this).data('pass');
            $('#email').val(email);
            $('#password').val(pass);
        });
    });
</script>
@endpush
