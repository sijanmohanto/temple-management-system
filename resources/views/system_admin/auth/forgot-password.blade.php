@extends('layouts.system_admin_guest')

@section('title', __('system_admin.forgot_password_title'))

@section('content')
<div class="row g-0 flex-grow-1 w-100 m-0">
    <!-- Left Governance Context Panel -->
    <div class="col-lg-6 sysadmin-brand-panel d-flex flex-column justify-content-center align-items-center p-4 p-sm-5 border-end border-white border-opacity-10">
        <div class="sysadmin-brand-inner">
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <div class="sysadmin-emblem-ring overflow-hidden">
                    @if(!empty($appBranding->logo_url))
                        <img src="{{ $appBranding->logo_url }}" alt="{{ $appBranding->software_name }}" class="w-100 h-100 object-fit-cover bg-white p-1">
                    @else
                        <i class="bi bi-envelope-check-fill fs-2" style="color: var(--brand-secondary);"></i>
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

            <h1 class="h2 fw-bold text-white mb-2">{{ __('system_admin.forgot_password_title') }}</h1>
            <p class="text-light opacity-75 mb-4 lh-base" style="font-size: 0.96rem;">
                {{ __('system_admin.forgot_password_subtitle') }}
            </p>

            <div class="pt-3 border-top border-white border-opacity-10 small text-light opacity-75 d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-info"></i>
                <span>{{ $appBranding->software_name }}</span>
            </div>
        </div>
    </div>

    <!-- Right Recovery Form Panel -->
    <div class="col-lg-6 sysadmin-form-panel d-flex flex-column justify-content-center align-items-center p-4 p-sm-5">
        <div class="sysadmin-panel-inner">
            <div class="sysadmin-elevated-card">
                <div class="sysadmin-card-accent"></div>

                <div class="p-4 p-sm-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="sysadmin-form-icon flex-shrink-0">
                            <i class="bi bi-envelope-paper-fill fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h4 fw-bold text-dark mb-1">{{ __('system_admin.forgot_password_title') }}</h3>
                            <p class="text-muted small mb-0">{{ __('system_admin.forgot_password_subtitle') }}</p>
                        </div>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success border-0 shadow-sm small mb-4">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('system_admin.password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-secondary small">
                                {{ __('system_admin.email_label') }}
                            </label>
                            <div class="input-group sysadmin-input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="{{ __('system_admin.email_placeholder') }}"
                                       required
                                       autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-lg btn-sysadmin-auth py-2 rounded-3">
                                <i class="bi bi-send-fill me-2"></i> {{ __('system_admin.send_reset_link_btn') }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('system_admin.login') }}" class="small fw-semibold text-decoration-none" style="color: var(--brand-primary);">
                            <i class="bi bi-arrow-left me-1"></i> {{ __('system_admin.back_to_login') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
