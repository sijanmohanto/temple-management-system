@extends('layouts.system_admin')

@section('title', __('system_admin.software_settings_title'))

@section('content')
<div class="container-fluid px-0">
    <!-- Page Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-sliders text-primary me-2"></i> {{ __('system_admin.software_settings_title') }}
                </h3>
                <p class="text-muted small mb-0">{{ __('system_admin.software_settings_subtitle') }}</p>
            </div>
            <a href="{{ route('system_admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> {{ __('system_admin.nav_dashboard') }}
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('system_admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Software Name -->
                            <div class="col-md-6">
                                <label for="software_name" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.software_name') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('software_name') is-invalid @enderror"
                                       id="software_name"
                                       name="software_name"
                                       value="{{ old('software_name', $settings->software_name) }}"
                                       placeholder="{{ __('system_admin.software_name_placeholder') }}"
                                       required>
                                @error('software_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Software Subtitle -->
                            <div class="col-md-6">
                                <label for="software_subtitle" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.software_subtitle') }}
                                </label>
                                <input type="text"
                                       class="form-control @error('software_subtitle') is-invalid @enderror"
                                       id="software_subtitle"
                                       name="software_subtitle"
                                       value="{{ old('software_subtitle', $settings->software_subtitle) }}"
                                       placeholder="{{ __('system_admin.software_subtitle_placeholder') }}">
                                @error('software_subtitle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Primary Color -->
                            <div class="col-md-6">
                                <label for="primary_color" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.primary_color') }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="color"
                                           class="form-control form-control-color"
                                           id="primary_color_picker"
                                           value="{{ old('primary_color', $settings->primary_color) }}"
                                           title="{{ __('system_admin.primary_color') }}">
                                    <input type="text"
                                           class="form-control font-monospace @error('primary_color') is-invalid @enderror"
                                           id="primary_color"
                                           name="primary_color"
                                           value="{{ old('primary_color', $settings->primary_color) }}"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           required>
                                </div>
                                @error('primary_color')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Secondary Color -->
                            <div class="col-md-6">
                                <label for="secondary_color" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.secondary_color') }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="color"
                                           class="form-control form-control-color"
                                           id="secondary_color_picker"
                                           value="{{ old('secondary_color', $settings->secondary_color) }}"
                                           title="{{ __('system_admin.secondary_color') }}">
                                    <input type="text"
                                           class="form-control font-monospace @error('secondary_color') is-invalid @enderror"
                                           id="secondary_color"
                                           name="secondary_color"
                                           value="{{ old('secondary_color', $settings->secondary_color) }}"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           required>
                                </div>
                                @error('secondary_color')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i> {{ __('system_admin.color_hint') }}
                                </small>
                            </div>

                            <!-- Logo Upload -->
                            <div class="col-md-6 mt-3">
                                <label for="logoInput" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.logo_upload') }}
                                </label>
                                <input type="file"
                                       class="form-control @error('logo') is-invalid @enderror"
                                       id="logoInput"
                                       name="logo"
                                       accept="image/png,image/jpeg,image/webp">
                                <small class="text-muted d-block mt-1">{{ __('system_admin.logo_hint') }}</small>
                                @error('logo')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <div class="mt-2 p-2 border rounded-3 bg-light d-flex align-items-center gap-3">
                                    <img id="logoPreviewImg"
                                         src="{{ $settings->logo_url ?: '#' }}"
                                         alt="Logo Preview"
                                         class="rounded-circle object-fit-cover border bg-white {{ $settings->logo_url ? '' : 'd-none' }}"
                                         style="width: 48px; height: 48px;">
                                    <div id="logoFallbackEmblem"
                                         class="temple-emblem {{ $settings->logo_url ? 'd-none' : '' }}"
                                         style="width: 48px; height: 48px;">ॐ</div>
                                    <div class="small text-muted">
                                        @if($settings->logo_url)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogoChk">
                                                <label class="form-check-label text-danger" for="removeLogoChk">
                                                    {{ __('system_admin.remove_current_logo') }}
                                                </label>
                                            </div>
                                        @else
                                            <span>{{ __('system_admin.live_preview') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Favicon Upload -->
                            <div class="col-md-6 mt-3">
                                <label for="faviconInput" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.favicon_upload') }}
                                </label>
                                <input type="file"
                                       class="form-control @error('favicon') is-invalid @enderror"
                                       id="faviconInput"
                                       name="favicon"
                                       accept="image/png,image/x-icon,image/jpeg,image/webp,.ico">
                                <small class="text-muted d-block mt-1">{{ __('system_admin.favicon_hint') }}</small>
                                @error('favicon')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <div class="mt-2 p-2 border rounded-3 bg-light d-flex align-items-center gap-3">
                                    <img id="faviconPreviewImg"
                                         src="{{ $settings->favicon_url ?: '#' }}"
                                         alt="Favicon Preview"
                                         class="rounded border bg-white object-fit-contain {{ $settings->favicon_url ? '' : 'd-none' }}"
                                         style="width: 36px; height: 36px;">
                                    <span id="faviconFallbackIcon" class="text-muted {{ $settings->favicon_url ? 'd-none' : '' }}">
                                        <i class="bi bi-window fs-3"></i>
                                    </span>
                                    <div class="small text-muted">
                                        @if($settings->favicon_url)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remove_favicon" value="1" id="removeFaviconChk">
                                                <label class="form-check-label text-danger" for="removeFaviconChk">
                                                    {{ __('system_admin.remove_current_favicon') }}
                                                </label>
                                            </div>
                                        @else
                                            <span>{{ __('system_admin.live_preview') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-sysadmin rounded-pill px-4 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i> {{ __('common.save_changes') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Branding Preview Column -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-eye text-primary me-1"></i> {{ __('system_admin.live_preview') }}
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div id="brandingPreviewHeader"
                             class="p-3 rounded-4 text-white mb-3 d-flex align-items-center gap-3 shadow-sm"
                             style="background: {{ $settings->primary_color }}; border-bottom: 3px solid {{ $settings->secondary_color }};">
                            <img id="previewCardLogo"
                                 src="{{ $settings->logo_url ?: '#' }}"
                                 alt="Logo"
                                 class="rounded-circle object-fit-cover bg-white p-1 {{ $settings->logo_url ? '' : 'd-none' }}"
                                 style="width: 42px; height: 42px;">
                            <span id="previewCardEmblem"
                                  class="temple-emblem {{ $settings->logo_url ? 'd-none' : '' }}"
                                  style="width: 42px; height: 42px; background: {{ $settings->secondary_color }}; color: #fff;">ॐ</span>
                            <div class="min-width-0">
                                <div class="fw-bold text-truncate" id="previewCardName">{{ $settings->software_name }}</div>
                                <div class="small text-light text-opacity-75 text-truncate" id="previewCardSubtitle">{{ $settings->software_subtitle }}</div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="button"
                                    id="previewActionBtn"
                                    class="btn text-white fw-semibold rounded-pill"
                                    style="background-color: {{ $settings->primary_color }}; border-color: {{ $settings->primary_color }};">
                                <i class="bi bi-palette me-1"></i> {{ __('common.save_changes') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        function syncPreviewColors() {
            var p = $('#primary_color').val();
            var s = $('#secondary_color').val();
            if (/^#[0-9A-Fa-f]{6}$/.test(p)) {
                $('#primary_color_picker').val(p);
                $('#brandingPreviewHeader').css('background', p);
                $('#previewActionBtn').css({ 'background-color': p, 'border-color': p });
            }
            if (/^#[0-9A-Fa-f]{6}$/.test(s)) {
                $('#secondary_color_picker').val(s);
                $('#brandingPreviewHeader').css('border-bottom-color', s);
                $('#previewCardEmblem').css('background', s);
            }
        }

        $('#primary_color_picker').on('input', function() {
            $('#primary_color').val($(this).val());
            syncPreviewColors();
        });
        $('#secondary_color_picker').on('input', function() {
            $('#secondary_color').val($(this).val());
            syncPreviewColors();
        });
        $('#primary_color, #secondary_color').on('input', syncPreviewColors);

        $('#software_name').on('input', function() {
            $('#previewCardName').text($(this).val() || @json(__('common.app_name')));
        });
        $('#software_subtitle').on('input', function() {
            $('#previewCardSubtitle').text($(this).val() || @json(__('common.app_subtitle')));
        });

        $('#logoInput').on('change', function() {
            var file = this.files && this.files[0];
            if (file) {
                var url = URL.createObjectURL(file);
                $('#logoPreviewImg, #previewCardLogo').attr('src', url).removeClass('d-none');
                $('#logoFallbackEmblem, #previewCardEmblem').addClass('d-none');
                $('#removeLogoChk').prop('checked', false);
            }
        });

        $('#faviconInput').on('change', function() {
            var file = this.files && this.files[0];
            if (file) {
                var url = URL.createObjectURL(file);
                $('#faviconPreviewImg').attr('src', url).removeClass('d-none');
                $('#faviconFallbackIcon').addClass('d-none');
                $('#removeFaviconChk').prop('checked', false);
            }
        });
    });
</script>
@endpush
