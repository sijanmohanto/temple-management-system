@extends('layouts.system_admin_guest')

@section('title', __('system_admin.login_title'))

@section('content')
<div class="row g-0 flex-grow-1 w-100 m-0">
    <!-- Left Governance Showcase Panel (Full Height / Left Half) -->
    <div class="col-lg-6 sysadmin-brand-panel d-flex flex-column justify-content-center align-items-center p-4 p-sm-5 border-end border-white border-opacity-10">
        <div class="sysadmin-brand-inner">
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <div class="sysadmin-emblem-ring overflow-hidden">
                    @if(!empty($appBranding->logo_url))
                        <img src="{{ $appBranding->logo_url }}" alt="{{ $appBranding->software_name }}" class="w-100 h-100 object-fit-cover bg-white p-1">
                    @else
                        <i class="bi bi-shield-lock-fill fs-2" style="color: var(--brand-secondary);"></i>
                    @endif
                </div>
                <div class="sysadmin-status-badge">
                    <span class="sysadmin-status-dot"></span>
                    <span>{{ __('system_admin.auth_security_status') }}</span>
                </div>
            </div>

            <div class="mb-2">
                <span class="badge rounded-pill px-3 py-1 fw-semibold"
                      style="background: rgba(var(--brand-secondary-rgb), 0.18); color: var(--brand-secondary); border: 1px solid rgba(var(--brand-secondary-rgb), 0.4); font-size: 0.74rem;">
                    <i class="bi bi-cpu me-1"></i> {{ __('system_admin.portal_badge') }}
                </span>
            </div>

            <h1 class="h2 fw-bold text-white mb-2">{{ __('system_admin.auth_welcome_heading') }}</h1>
            <p class="text-light opacity-75 mb-4 lh-base" style="font-size: 0.96rem;">
                {{ __('system_admin.login_subtitle') }}
            </p>

            <div class="d-flex flex-column gap-3 mb-4">
                <div class="sysadmin-pillar-item">
                    <span class="sysadmin-pillar-icon" style="background: rgba(var(--brand-secondary-rgb), 0.18); color: var(--brand-secondary); border: 1px solid rgba(var(--brand-secondary-rgb), 0.35);">
                        <i class="bi bi-palette2 fs-5"></i>
                    </span>
                    <span class="fw-medium">{{ __('system_admin.auth_feature_branding') }}</span>
                </div>
                <div class="sysadmin-pillar-item">
                    <span class="sysadmin-pillar-icon" style="background: rgba(var(--brand-primary-rgb), 0.25); color: #ffffff; border: 1px solid rgba(var(--brand-secondary-rgb), 0.35);">
                        <i class="bi bi-key-fill fs-5"></i>
                    </span>
                    <span class="fw-medium">{{ __('system_admin.auth_feature_permissions') }}</span>
                </div>
                <div class="sysadmin-pillar-item">
                    <span class="sysadmin-pillar-icon" style="background: rgba(52, 211, 153, 0.16); color: #6ee7b7; border: 1px solid rgba(52, 211, 153, 0.28);">
                        <i class="bi bi-toggles fs-5"></i>
                    </span>
                    <span class="fw-medium">{{ __('system_admin.auth_feature_toggles') }}</span>
                </div>
            </div>

            <div class="pt-3 border-top border-white border-opacity-10">
                <div class="d-flex flex-wrap gap-2">
                    <span class="sysadmin-portal-chip"><i class="bi bi-shield-check text-info"></i> {{ __('system_admin.nav_admin_portal') }}</span>
                    <span class="sysadmin-portal-chip"><i class="bi bi-cash-coin text-warning"></i> {{ __('system_admin.nav_treasurer_portal') }}</span>
                    <span class="sysadmin-portal-chip"><i class="bi bi-people-fill text-primary"></i> {{ __('system_admin.nav_committee_portal') }}</span>
                    <span class="sysadmin-portal-chip"><i class="bi bi-heart-fill text-danger"></i> {{ __('system_admin.nav_devotee_portal') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sign-In Form Panel (Full Height / Right Half) -->
    <div class="col-lg-6 sysadmin-form-panel d-flex flex-column justify-content-center align-items-center p-4 p-sm-5">
        <div class="sysadmin-panel-inner">
            <div class="sysadmin-elevated-card">
                <div class="sysadmin-card-accent"></div>

                <div class="p-4 p-sm-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="sysadmin-form-icon flex-shrink-0">
                            <i class="bi bi-person-badge-fill fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h4 fw-bold text-dark mb-1">{{ __('system_admin.login_title') }}</h3>
                            <p class="text-muted small mb-0">{{ __('system_admin.auth_form_subtitle') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('system_admin.login.submit') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-secondary small">
                                {{ __('system_admin.email_label') }}
                            </label>
                            <div class="input-group sysadmin-input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope-at"></i>
                                </span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="{{ __('system_admin.email_placeholder') }}"
                                       required
                                       autocomplete="username"
                                       autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold text-secondary small">
                                {{ __('system_admin.password_label') }}
                            </label>
                            <div class="input-group sysadmin-input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="{{ __('system_admin.password_placeholder') }}"
                                       required
                                       autocomplete="current-password">
                                <button class="btn"
                                        type="button"
                                        id="toggleSysPasswordBtn"
                                        aria-label="Toggle password visibility">
                                    <i class="bi bi-eye" id="toggleSysPasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember & Forgot Password -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="remember">
                                    {{ __('system_admin.remember_me') }}
                                </label>
                            </div>

                            <a href="{{ route('system_admin.password.request') }}" class="small fw-semibold text-decoration-none" style="color: var(--brand-primary);">
                                {{ __('system_admin.forgot_password_link') }}
                            </a>
                        </div>

                        <!-- Submit CTA -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-lg btn-sysadmin-auth py-2 rounded-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> {{ __('system_admin.sign_in_btn') }}
                            </button>
                        </div>
                    </form>

                    <!-- Singleton Policy Notice -->
                    <div class="sysadmin-singleton-pill px-3 py-2 text-center d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-lock-fill flex-shrink-0" style="color: var(--brand-primary);"></i>
                        <span>{{ __('system_admin.singleton_notice') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#toggleSysPasswordBtn').on('click', function() {
            var field = $('#password');
            var icon = $('#toggleSysPasswordIcon');
            if (field.attr('type') === 'password') {
                field.attr('type', 'text');
                icon.removeClass('bi-eye').addClass('bi-eye-slash');
            } else {
                field.attr('type', 'password');
                icon.removeClass('bi-eye-slash').addClass('bi-eye');
            }
        });
    });
</script>
@endpush
