@extends('layouts.app')

@section('title', __('volunteers.edit_volunteer') . ' - ' . $volunteer->person->name_en)

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.edit_volunteer') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.index') }}">{{ __('volunteers.directory') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.show', $volunteer->id) }}">{{ $volunteer->person->person_code }}</a></li>
                    <li class="breadcrumb-item active">{{ __('common.edit') }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('volunteers.show', $volunteer->id) }}" class="btn btn-outline-secondary">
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

    <form action="{{ route('volunteers.update', $volunteer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex align-items-center">
                    <img src="{{ $volunteer->person->avatar_url }}" class="rounded-circle me-3 border" width="48" height="48" alt="">
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">{{ $volunteer->person->name_en }}</h5>
                        <small class="text-muted">{{ $volunteer->person->person_code }} | {{ $volunteer->person->phone }}</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <!-- Service Profile Attributes -->
                <h5 class="fw-bold text-dark mb-3">
                    <i class="bi bi-briefcase text-primary me-2"></i>{{ __('volunteers.service_status') }} & {{ __('volunteers.classifications') }}
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="registration_date" class="form-label fw-bold">{{ __('volunteers.registration_date') }} <span class="text-danger">*</span></label>
                        <input type="date" name="registration_date" id="registration_date" class="form-control" value="{{ old('registration_date', $volunteer->registration_date->toDateString()) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold d-block">{{ __('volunteers.classifications') }} <span class="text-danger">*</span></label>
                        @php
                            $currentSlugs = $volunteer->person->classifications->pluck('slug')->toArray();
                        @endphp
                        <div class="d-flex gap-3 pt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="classifications[]" value="volunteer" id="class_volunteer" {{ in_array('volunteer', old('classifications', $currentSlugs)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="class_volunteer">
                                    {{ __('volunteers.volunteer') }}
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="classifications[]" value="sevak" id="class_sevak" {{ in_array('sevak', old('classifications', $currentSlugs)) ? 'checked' : '' }}>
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
                    @php
                        $assignedSkillIds = $volunteer->skills->pluck('id')->toArray();
                    @endphp
                    <div class="row g-2">
                        @foreach($categories as $category)
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check p-2 border rounded bg-light">
                                    <input class="form-check-input ms-1" type="checkbox" name="skill_ids[]" value="{{ $category->id }}" id="cat_{{ $category->id }}" {{ in_array($category->id, old('skill_ids', $assignedSkillIds)) ? 'checked' : '' }}>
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
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="emergency_contact_name" class="form-label fw-bold">{{ __('volunteers.emergency_contact_name') }}</label>
                        <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $volunteer->emergency_contact_name) }}">
                    </div>
                    <div class="col-md-4">
                        <label for="emergency_contact_relation" class="form-label fw-bold">{{ __('volunteers.emergency_contact_relation') }}</label>
                        <input type="text" name="emergency_contact_relation" id="emergency_contact_relation" class="form-control" value="{{ old('emergency_contact_relation', $volunteer->emergency_contact_relation) }}">
                    </div>
                    <div class="col-md-4">
                        <label for="emergency_contact_phone" class="form-label fw-bold">{{ __('volunteers.emergency_contact_phone') }}</label>
                        <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $volunteer->emergency_contact_phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="availability_notes" class="form-label fw-bold">{{ __('volunteers.availability_notes') }}</label>
                        <textarea name="availability_notes" id="availability_notes" class="form-control" rows="2">{{ old('availability_notes', $volunteer->availability_notes) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="experience_notes" class="form-label fw-bold">{{ __('volunteers.experience_notes') }}</label>
                        <textarea name="experience_notes" id="experience_notes" class="form-control" rows="2">{{ old('experience_notes', $volunteer->experience_notes) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label for="remarks" class="form-label fw-bold">{{ __('volunteers.remarks') }}</label>
                        <textarea name="remarks" id="remarks" class="form-control" rows="2">{{ old('remarks', $volunteer->remarks) }}</textarea>
                    </div>
                </div>

                <!-- Basic Person Info Update (Optional) -->
                <h5 class="fw-bold text-dark mb-3">
                    <i class="bi bi-person text-secondary me-2"></i>{{ __('common.personal_information') }}
                </h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="person_name_en" class="form-label fw-bold">{{ __('common.name_en') }}</label>
                        <input type="text" name="person[name_en]" id="person_name_en" class="form-control" value="{{ old('person.name_en', $volunteer->person->name_en) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="person_name_bn" class="form-label fw-bold">{{ __('common.name_bn') }}</label>
                        <input type="text" name="person[name_bn]" id="person_name_bn" class="form-control" value="{{ old('person.name_bn', $volunteer->person->name_bn) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="person_phone" class="form-label fw-bold">{{ __('common.phone') }}</label>
                        <input type="text" name="person[phone]" id="person_phone" class="form-control" value="{{ old('person.phone', $volunteer->person->phone) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="person_email" class="form-label fw-bold">{{ __('common.email') }}</label>
                        <input type="email" name="person[email]" id="person_email" class="form-control" value="{{ old('person.email', $volunteer->person->email) }}">
                    </div>
                </div>

                <div class="text-end pt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i> {{ __('common.save_changes') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
