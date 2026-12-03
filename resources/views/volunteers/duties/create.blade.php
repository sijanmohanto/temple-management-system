@extends('layouts.app')

@section('title', __('volunteers.create_duty'))

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">{{ __('volunteers.create_duty') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('common.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.dashboard') }}">{{ __('volunteers.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('volunteers.duties.index') }}">{{ __('volunteers.duties') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('volunteers.create_duty') }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('volunteers.duties.index') }}" class="btn btn-outline-secondary">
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

    <!-- Conflict Warning Alert Box -->
    <div id="conflict_alert" class="alert alert-warning alert-dismissible d-none" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-octagon-fill fs-4 me-3 text-warning"></i>
            <div>
                <h6 class="fw-bold mb-1">{{ __('volunteers.schedule_conflict_warning') }}</h6>
                <div id="conflict_details" class="small mb-2"></div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="override_conflict" value="1" id="override_conflict_checkbox">
                    <label class="form-check-label fw-semibold text-dark" for="override_conflict_checkbox">
                        {{ __('volunteers.override_conflict') }}
                    </label>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('volunteers.duties.store') }}" method="POST" id="duty_form">
        @csrf

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold mb-0 text-dark">
                    <i class="bi bi-calendar2-plus text-primary me-2"></i>{{ __('volunteers.create_duty') }}
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="event_id" class="form-label fw-bold">{{ __('volunteers.event') }} <span class="text-danger">*</span></label>
                        <select name="event_id" id="event_id" class="form-select select2" required>
                            <option value="">{{ __('volunteers.select_event') }}</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->name_en }} ({{ $event->start_date->format('d M') }} - {{ $event->end_date->format('d M, Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="service_category_id" class="form-label fw-bold">{{ __('volunteers.service_category') }} <span class="text-danger">*</span></label>
                        <select name="service_category_id" id="service_category_id" class="form-select select2" required>
                            <option value="">{{ __('volunteers.select_category') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('service_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="title_en" class="form-label fw-bold">{{ __('volunteers.title_en') }} <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en') }}" required placeholder="e.g. Altar Decoration & Flower Setup">
                    </div>
                    <div class="col-md-6">
                        <label for="title_bn" class="form-label fw-bold">{{ __('volunteers.title_bn') }}</label>
                        <input type="text" name="title_bn" id="title_bn" class="form-control" value="{{ old('title_bn') }}" placeholder="যেমন: বেদি পুষ্পসজ্জা ও আল্পনা">
                    </div>
                </div>

                <!-- Timing & Location -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="duty_date" class="form-label fw-bold">{{ __('volunteers.duty_date') }} <span class="text-danger">*</span></label>
                        <input type="date" name="duty_date" id="duty_date" class="form-control" value="{{ old('duty_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="start_time" class="form-label fw-bold">{{ __('volunteers.start_time') }} <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" id="start_time" class="form-control" value="{{ old('start_time', '09:00') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="end_time" class="form-label fw-bold">{{ __('volunteers.end_time') }} <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" id="end_time" class="form-control" value="{{ old('end_time', '13:00') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="location" class="form-label fw-bold">{{ __('volunteers.location') }}</label>
                        <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}" placeholder="{{ __('volunteers.location_placeholder') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="priority" class="form-label fw-bold">{{ __('volunteers.priority') }} <span class="text-danger">*</span></label>
                        <select name="priority" id="priority" class="form-select" required>
                            <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>{{ __('volunteers.priority_normal') }}</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>{{ __('volunteers.priority_high') }}</option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>{{ __('volunteers.priority_urgent') }}</option>
                        </select>
                    </div>
                </div>

                <!-- Assigned Members & Instructions -->
                <div class="mb-4">
                    <label for="member_ids" class="form-label fw-bold">{{ __('volunteers.assigned_members') }} <span class="text-danger">*</span></label>
                    <select name="member_ids[]" id="member_ids" class="form-select select2-ajax-members" multiple required data-placeholder="{{ __('volunteers.assign_members_placeholder') }}">
                        @if($preselectedPerson)
                            <option value="{{ $preselectedPerson->id }}" selected>
                                {{ $preselectedPerson->name_en }} ({{ $preselectedPerson->person_code }}) - {{ $preselectedPerson->phone }}
                            </option>
                        @endif
                    </select>
                    <div class="form-text text-muted">
                        {{ __('volunteers.assign_members_placeholder') }} (Multi-select)
                    </div>
                </div>

                <div class="mb-4">
                    <label for="instructions" class="form-label fw-bold">{{ __('volunteers.instructions') }}</label>
                    <textarea name="instructions" id="instructions" class="form-control" rows="3" placeholder="Provide guidelines, shift coordinator contacts, or dress code...">{{ old('instructions') }}</textarea>
                </div>

                <div class="text-end pt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-calendar-check me-1"></i> {{ __('common.save') }}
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
        // Initialize standard Select2
        $('.select2').select2({ theme: 'bootstrap-5' });

        // Initialize Select2 AJAX for members
        $('.select2-ajax-members').select2({
            theme: 'bootstrap-5',
            ajax: {
                url: "{{ route('volunteers.active.search') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term,
                        category_id: $('#service_category_id').val()
                    };
                },
                processResults: function(data) {
                    return { results: data.results };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Trigger conflict check when members, date, or times change
        function triggerConflictCheck() {
            var memberIds = $('#member_ids').val();
            var dutyDate = $('#duty_date').val();
            var startTime = $('#start_time').val();
            var endTime = $('#end_time').val();

            if (!memberIds || memberIds.length === 0 || !dutyDate || !startTime || !endTime) {
                $('#conflict_alert').addClass('d-none');
                return;
            }

            $.ajax({
                url: "{{ route('volunteers.duties.check-conflict') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    member_ids: memberIds,
                    duty_date: dutyDate,
                    start_time: startTime,
                    end_time: endTime
                },
                success: function(response) {
                    if (response.has_conflict) {
                        var detailsHtml = '<ul class="mb-0">';
                        $.each(response.conflicts, function(personId, duties) {
                            var personName = duties[0].name_en;
                            var dutyList = $.map(duties, function(d) {
                                return d.title_en + ' (' + d.start_time + ' - ' + d.end_time + ')';
                            }).join(', ');
                            detailsHtml += '<li><strong>' + personName + '</strong>: ' + dutyList + '</li>';
                        });
                        detailsHtml += '</ul>';

                        $('#conflict_details').html(detailsHtml);
                        $('#conflict_alert').removeClass('d-none');
                    } else {
                        $('#conflict_alert').addClass('d-none');
                    }
                }
            });
        }

        $('#member_ids, #duty_date, #start_time, #end_time').on('change', triggerConflictCheck);
    });
</script>
@endpush
