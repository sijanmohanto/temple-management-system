@extends('layouts.system_admin')

@section('title', __('system_admin.create_permission_title'))

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 48px; height: 48px; background: linear-gradient(135deg, rgba(var(--brand-primary-rgb), 0.14), rgba(var(--brand-secondary-rgb), 0.14)); color: var(--brand-primary);">
                    <i class="bi bi-key-fill fs-4"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1 text-dark">{{ __('system_admin.create_permission_title') }}</h3>
                    <p class="text-muted small mb-0">{{ __('system_admin.create_permission_subtitle') }}</p>
                </div>
            </div>
            <a href="{{ route('system_admin.permissions.index') }}" class="btn btn-outline-secondary rounded-pill px-4 text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> {{ __('system_admin.nav_all_permissions') }}
            </a>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Main Form Column -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div style="height: 4px; background: linear-gradient(90deg, var(--brand-primary-dark) 0%, var(--brand-primary) 55%, var(--brand-secondary) 100%);"></div>

                <form method="POST" action="{{ route('system_admin.permissions.store') }}">
                    @csrf

                    <div class="card-body p-4 p-md-5">
                        <!-- Section 1: Identity -->
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge rounded-3 p-2" style="background: rgba(var(--brand-primary-rgb), 0.12); color: var(--brand-primary);">
                                <i class="bi bi-fingerprint"></i>
                            </span>
                            <h6 class="fw-bold text-dark mb-0">{{ __('system_admin.permission_section_identity') }}</h6>
                        </div>

                        <div class="row g-3 mb-4 pb-3 border-bottom">
                            <!-- Title EN -->
                            <div class="col-md-6">
                                <label for="name_en" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.permission_title_en') }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-type"></i></span>
                                    <input type="text"
                                           class="form-control @error('name_en') is-invalid @enderror"
                                           id="name_en"
                                           name="name_en"
                                           value="{{ old('name_en') }}"
                                           placeholder="{{ __('system_admin.permission_title_en_placeholder') }}"
                                           required
                                           autofocus>
                                </div>
                                @error('name_en')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Title BN -->
                            <div class="col-md-6">
                                <label for="name_bn" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.permission_title_bn') }}
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-translate"></i></span>
                                    <input type="text"
                                           class="form-control @error('name_bn') is-invalid @enderror"
                                           id="name_bn"
                                           name="name_bn"
                                           value="{{ old('name_bn') }}"
                                           placeholder="{{ __('system_admin.permission_title_bn_placeholder') }}">
                                </div>
                                @error('name_bn')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Key / Slug -->
                            <div class="col-md-6">
                                <label for="slug" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.permission_key') }} <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i class="bi bi-code-slash"></i></span>
                                    <input type="text"
                                           class="form-control font-monospace @error('slug') is-invalid @enderror"
                                           id="slug"
                                           name="slug"
                                           value="{{ old('slug') }}"
                                           placeholder="e.g. export_annual_reports"
                                           pattern="^[a-z][a-z0-9_]{1,78}$"
                                           required>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.78rem;">
                                    {{ __('system_admin.permission_key_hint') }}
                                </small>
                                @error('slug')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Module -->
                            <div class="col-md-6">
                                <label for="module" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.permission_module') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select select2 @error('module') is-invalid @enderror"
                                        id="module"
                                        name="module"
                                        required>
                                    <option value="">{{ __('common.select') }}</option>
                                    @foreach($modules as $modKey => $modLabel)
                                        <option value="{{ $modKey }}" data-label="{{ $modLabel }}" {{ old('module') === $modKey ? 'selected' : '' }}>
                                            {{ $modLabel }} ({{ $modKey }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('module')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section 2: Details & Availability -->
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge rounded-3 p-2" style="background: rgba(var(--brand-secondary-rgb), 0.14); color: var(--brand-secondary);">
                                <i class="bi bi-card-text"></i>
                            </span>
                            <h6 class="fw-bold text-dark mb-0">{{ __('system_admin.permission_section_details') }}</h6>
                        </div>

                        <div class="row g-3">
                            <!-- Description EN -->
                            <div class="col-md-6">
                                <label for="description_en" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.permission_description_en') }}
                                </label>
                                <textarea class="form-control @error('description_en') is-invalid @enderror"
                                          id="description_en"
                                          name="description_en"
                                          placeholder="{{ __('system_admin.permission_desc_placeholder') }}"
                                          rows="3">{{ old('description_en') }}</textarea>
                                @error('description_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description BN -->
                            <div class="col-md-6">
                                <label for="description_bn" class="form-label fw-semibold text-secondary small">
                                    {{ __('system_admin.permission_description_bn') }}
                                </label>
                                <textarea class="form-control @error('description_bn') is-invalid @enderror"
                                          id="description_bn"
                                          name="description_bn"
                                          placeholder="{{ __('system_admin.permission_desc_placeholder') }}"
                                          rows="3">{{ old('description_bn') }}</textarea>
                                @error('description_bn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Card -->
                            <div class="col-12 mt-3">
                                <div class="rounded-3 border bg-light bg-opacity-75 p-3 d-flex align-items-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success-subtle text-success flex-shrink-0"
                                              style="width: 38px; height: 38px;">
                                            <i class="bi bi-toggle-on fs-5"></i>
                                        </span>
                                        <div>
                                            <label class="fw-semibold text-dark mb-0 d-block" for="is_active" style="cursor: pointer;">
                                                {{ __('system_admin.active_status') }}
                                            </label>
                                            <small class="text-muted">{{ __('system_admin.permission_active_hint') }}</small>
                                        </div>
                                    </div>

                                    <div class="form-check form-switch mb-0 flex-shrink-0">
                                        <input type="hidden" name="is_active" value="0">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               id="is_active"
                                               name="is_active"
                                               value="1"
                                               style="width: 3em; height: 1.5em; cursor: pointer;"
                                               {{ old('is_active', '1') ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light bg-opacity-50 px-4 py-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('system_admin.permissions.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            {{ __('common.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-sysadmin rounded-pill px-4">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ __('common.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Context Column: Live Preview & Guidelines -->
        <div class="col-lg-4">
            <!-- Live Preview -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-eye-fill text-primary me-2"></i> {{ __('system_admin.live_preview') }}
                    </h6>
                    <span class="badge rounded-pill px-2 py-1" id="previewStatusBadge"
                          style="font-size: 0.72rem;"></span>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-3">{{ __('system_admin.permission_preview_hint') }}</p>

                    <div class="border rounded-4 p-3 bg-light bg-opacity-50">
                        <div class="fw-bold text-dark mb-2" id="previewTitle">
                            {{ old('name_en') ?: __('system_admin.permission_title_en_placeholder') }}
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <code class="sysadmin-code-pill" id="previewSlug">
                                {{ old('slug') ?: 'export_annual_reports' }}
                            </code>
                            <span class="badge bg-white text-secondary border rounded-pill px-2 py-1 fw-medium" id="previewModule">
                                {{ __('system_admin.permission_module_short') }}
                            </span>
                        </div>
                        <p class="small text-muted mb-0" id="previewDesc">
                            {{ old('description_en') ?: __('system_admin.permission_desc_placeholder') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Key Naming Guidelines -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-check text-primary me-2"></i> {{ __('system_admin.permission_guidelines_title') }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-3 small text-secondary">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1 flex-shrink-0"></i>
                            <span>{{ __('system_admin.permission_guideline_1') }}</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-lock-fill text-primary mt-1 flex-shrink-0"></i>
                            <span>{{ __('system_admin.permission_guideline_2') }}</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-diagram-3-fill text-info mt-1 flex-shrink-0"></i>
                            <span>{{ __('system_admin.permission_guideline_3') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var slugManuallyEdited = $('#slug').val().trim() !== '';

        function toSnakeCase(str) {
            return (str || '').toLowerCase().trim()
                .replace(/[^a-z0-9]+/g, '_')
                .replace(/^_+|_+$/g, '');
        }

        function refreshPreview() {
            var title = $('#name_en').val().trim() || @json(__('system_admin.permission_title_en_placeholder'));
            var slug = $('#slug').val().trim() || 'export_annual_reports';
            var desc = $('#description_en').val().trim() || @json(__('system_admin.permission_desc_placeholder'));
            var $selectedMod = $('#module option:selected');
            var modLabel = ($selectedMod.val() && $selectedMod.data('label')) ? $selectedMod.data('label') : @json(__('system_admin.permission_module_short'));
            var isActive = $('#is_active').is(':checked');

            $('#previewTitle').text(title);
            $('#previewSlug').text(slug);
            $('#previewModule').text(modLabel);
            $('#previewDesc').text(desc);

            var $badge = $('#previewStatusBadge');
            if (isActive) {
                $badge.removeClass('bg-secondary-subtle text-secondary border border-secondary-subtle')
                      .addClass('bg-success-subtle text-success border border-success-subtle')
                      .text(@json(__('system_admin.active_status')));
            } else {
                $badge.removeClass('bg-success-subtle text-success border border-success-subtle')
                      .addClass('bg-secondary-subtle text-secondary border border-secondary-subtle')
                      .text(@json(__('system_admin.inactive_status')));
            }
        }

        $('#slug').on('input', function() {
            slugManuallyEdited = $(this).val().trim() !== '';
            refreshPreview();
        });

        $('#name_en').on('input blur', function() {
            if (!slugManuallyEdited) {
                $('#slug').val(toSnakeCase($(this).val()));
            }
            refreshPreview();
        });

        $('#description_en, #module, #is_active').on('input change', refreshPreview);

        refreshPreview();
    });
</script>
@endpush
