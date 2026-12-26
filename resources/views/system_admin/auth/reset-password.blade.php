@extends('layouts.system_admin_guest')

@section('title', __('system_admin.reset_password_title'))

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

            <h1 class="h2 fw-bold text-white mb-2">{{ __('system_admin.reset_password_title') }}</h1>
            <p class="text-light opacity-75 mb-4 lh-base" style="font-size: 0.96rem;">
                {{ __('system_admin.reset_password_subtitle') }}
            </p>

            <div class="pt-3 border-top border-white border-opacity-10 small text-light opacity-75 d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-info"></i>
                <span>{{ $appBranding->software_name }}</span>
            </div>
        </div>
    </div>

    <!-- Right Reset Form Panel -->
    <div class="col-lg-6 sysadmin-form-panel d-flex flex-column justify-content-center align-items-center p-4 p-sm-5">
        <div class="sysadmin-panel-inner">
            <div class="sysadmin-elevated-card">
                <div class="sysadmin-card-accent"></div>

                <div class="p-4 p-sm-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="sysadmin-form-icon flex-shrink-0">
                            <i class="bi bi-key-fill fs-4"></i>
                        </div>
                        <div>
                            <h3 class="h4 fw-bold text-dark mb-1">{{ __('system_admin.reset_password_title') }}</h3>
                            <p class="text-muted small mb-0">{{ __('system_admin.reset_password_subtitle') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('system_admin.password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        @error('token')
                            <div class="alert alert-danger border-0 small mb-3">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $message }}
                            </div>
                        @enderror

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-secondary small">
                                {{ __('system_admin.email_label') }}
                            </label>
                            <div class="input-group sysadmin-input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $email) }}"
                                       required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold text-secondary small">
                                {{ __('common.new_password') }}
                            </label>
                            <div class="input-group sysadmin-input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required
                                       minlength="10"
                                       autofocus>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold text-secondary small">
                                {{ __('common.confirm_password') }}
                            </label>
                            <div class="input-group sysadmin-input-group">
                                <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required
                                       minlength="10">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg btn-sysadmin-auth py-2 rounded-3">
                                <i class="bi bi-check-circle-fill me-2"></i> {{ __('system_admin.reset_password_btn') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
