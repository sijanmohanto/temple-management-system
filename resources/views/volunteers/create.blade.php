@extends('layouts.app')

@section('title', __('volunteers.register_volunteer'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.register_volunteer') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.index') }}">{{ __('volunteers.directory') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.register_volunteer') }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('volunteers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('common.back') }}
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> {{ __('common.validation_error') }}</h6>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('volunteers.store') }}" method="POST" id="volunteer_form">
        @csrf

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <ul class="nav nav-pills card-header-pills" id="registration_tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold" id="tab-existing-btn" data-bs-toggle="pill" data-bs-target="#tab-existing" type="button" role="tab">
                            <i class="bi bi-person-check me-1"></i> {{ __('volunteers.tab_existing_person') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="tab-new-btn" data-bs-toggle="pill" data-bs-target="#tab-new" type="button" role="tab">
                            <i class="bi bi-person-plus me-1"></i> {{ __('volunteers.tab_new_person') }}
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-4">
                <input type="hidden" name="registration_mode" id="registration_mode" value="existing">

                <!-- Tab Content -->
                <div class="tab-content" id="registration_tabs_content">
                    <!-- Option A: Existing Person -->
                    <div class="tab-pane fade show active" id="tab-existing" role="tabpanel">
                        <div class="mb-4">
                            <label for="person_id" class="form-label fw-bold">{{ __('volunteers.select_person') }} <span class="text-danger">*</span></label>
                            <select name="person_id" id="person_id" class="form-select select2-ajax" data-placeholder="{{ __('volunteers.select_person_placeholder') }}">
                                <option value=""></option>
                            </select>
                            <div class="form-text text-muted">
                                {{ __('volunteers.select_person_placeholder') }}
                            </div>
                        </div>
                    </div>

                    <!-- Option B: New Person -->
                    <div class="tab-pane fade" id="tab-new" role="tabpanel">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name_en" class="form-label fw-bold">{{ __('common.name_en') }} <span class="text-danger">*</span></label>
                                <input type="text" name="name_en" id="name_en" class="form-control" value="{{ old('name_en') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="name_bn" class="form-label fw-bold">{{ __('common.name_bn') }}</label>
                                <input type="text" name="name_bn" id="name_bn" class="form-control" value="{{ old('name_bn') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="phone" class="form-label fw-bold">{{ __('common.phone') }} <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="email" class="form-label fw-bold">{{ __('common.email') }}</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="gender" class="form-label fw-bold">{{ __('common.gender') }}</label>
                                <select name="gender" id="gender" class="form-select">
                                    <option value="">{{ __('common.select') }}</option>
                                    <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>{{ __('common.male') }}</option>
                                    <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>{{ __('common.female') }}</option>
                                    <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>{{ __('common.other') }}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="blood_group" class="form-label fw-bold">{{ __('common.blood_group') }}</label>
                                <select name="blood_group" id="blood_group" class="form-select">
                                    <option value="">{{ __('common.select') }}</option>
                                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                        <option value="{{ $bg }}" {{ old('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="occupation" class="form-label fw-bold">{{ __('common.occupation') }}</label>
                                <input type="text" name="occupation" id="occupation" class="form-control" value="{{ old('occupation') }}">
                            </div>
                            <div class="col-md-4">
                                <label for="father_name" class="form-label fw-bold">{{ __('common.father_name') }}</label>
                                <input type="text" name="father_name" id="father_name" class="form-control" value="{{ old('father_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="present_address" class="form-label fw-bold">{{ __('common.present_address') }}</label>
                                <textarea name="present_address" id="present_address" class="form-control" rows="2">{{ old('present_address') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="permanent_address" class="form-label fw-bold">{{ __('common.permanent_address') }}</label>
                                <textarea name="permanent_address" id="permanent_address" class="form-control" rows="2">{{ old('permanent_address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Service Profile Attributes (Common to both modes) -->
                <h5 class="fw-bold text-dark mb-3">
                    <i class="bi bi-briefcase text-primary me-2"></i>{{ __('volunteers.service_status') }} & {{ __('volunteers.classifications') }}
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="registration_date" class="form-label fw-bold">{{ __('volunteers.registration_date') }} <span class="text-danger">*</span></label>
                        <input type="date" name="registration_date" id="registration_date" class="form-control" value="{{ old('registration_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="service_status" class="form-label fw-bold">{{ __('volunteers.service_status') }} <span class="text-danger">*</span></label>
                        <select name="service_status" id="service_status" class="form-select" required>
                            <option value="active" {{ old('service_status', 'active') === 'active' ? 'selected' : '' }}>{{ __('volunteers.status_active') }}</option>
                            <option value="inactive" {{ old('service_status') === 'inactive' ? 'selected' : '' }}>{{ __('volunteers.status_inactive') }}</option>
                            <option value="suspended" {{ old('service_status') === 'suspended' ? 'selected' : '' }}>{{ __('volunteers.status_suspended') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold d-block">{{ __('volunteers.classifications') }} <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 pt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="classifications[]" value="volunteer" id="class_volunteer" checked>
                                <label class="form-check-label" for="class_volunteer">
                                    {{ __('volunteers.volunteer') }}
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="classifications[]" value="sevak" id="class_sevak" {{ in_array('sevak', old('classifications', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="class_sevak">
                                    {{ __('volunteers.sevak') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skills & Service Categories -->
                <div class="mb-4">
                    <label class="form-label fw-bold d-block">{{ __('volunteers.skills') }}</label>
                    <div class="row g-2">
                        @foreach($categories as $category)
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input ms-1" type="checkbox" name="skill_ids[]" value="{{ $category->id }}" id="cat_{{ $category->id }}" {{ in_array($category->id, old('skill_ids', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label ms-2" for="cat_{{ $category->id }}">
                                        {{ $category->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Emergency Contact & Notes -->
                <h5 class="fw-bold text-dark mb-3">
                    <i class="bi bi-shield-plus text-danger me-2"></i>{{ __('volunteers.emergency_contact') }} & {{ __('volunteers.remarks') }}
                </h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="emergency_contact_name" class="form-label fw-bold">{{ __('volunteers.emergency_contact_name') }}</label>
                        <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="emergency_contact_relation" class="form-label fw-bold">{{ __('volunteers.emergency_contact_relation') }}</label>
                        <input type="text" name="emergency_contact_relation" id="emergency_contact_relation" class="form-control" value="{{ old('emergency_contact_relation') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="emergency_contact_phone" class="form-label fw-bold">{{ __('volunteers.emergency_contact_phone') }}</label>
                        <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="availability_notes" class="form-label fw-bold">{{ __('volunteers.availability_notes') }}</label>
                        <textarea name="availability_notes" id="availability_notes" class="form-control" rows="2" placeholder="e.g. Weekends only, Evening shifts...">{{ old('availability_notes') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="experience_notes" class="form-label fw-bold">{{ __('volunteers.experience_notes') }}</label>
                        <textarea name="experience_notes" id="experience_notes" class="form-control" rows="2" placeholder="e.g. Prior Durga Puja volunteer, sound operator...">{{ old('experience_notes') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="remarks" class="form-label fw-bold">{{ __('volunteers.remarks') }}</label>
                        <textarea name="remarks" id="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
                    </div>
                </div>

                <div class="text-end pt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i> {{ __('common.save') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Tab switching updates hidden registration_mode
        $('#tab-existing-btn').on('shown.bs.tab', function() {
            $('#registration_mode').val('existing');
        });
        $('#tab-new-btn').on('shown.bs.tab', function() {
            $('#registration_mode').val('new');
        });

        // Initialize Select2 AJAX for Option A
        $('#person_id').select2({
            theme: 'bootstrap-5',
            ajax: {
                url: "{{ route('people.search') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return { q: params.term };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.id,
                                text: item.name_en + ' (' + item.person_code + ') - ' + (item.phone || '')
                            };
                        })
                    };
                },
                cache: true
            },
            minimumInputLength: 1
        });
    });
</script>
@endpush
