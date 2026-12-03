<?php

namespace App\Http\Requests\Volunteers;

use App\Models\DutyAssignment;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDutyAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('create_duty_assignments') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'event_id' => [
                'required',
                'integer',
                Rule::exists('events', 'id')->whereIn('status', [Event::STATUS_ACTIVE, Event::STATUS_UPCOMING]),
            ],
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'title_en' => ['required', 'string', 'max:200'],
            'title_bn' => ['nullable', 'string', 'max:200'],
            'duty_date' => ['required', 'date'],
            'start_time' => ['required', 'string'],
            'end_time' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', 'string', Rule::in([
                DutyAssignment::PRIORITY_NORMAL,
                DutyAssignment::PRIORITY_HIGH,
                DutyAssignment::PRIORITY_URGENT,
            ])],
            'member_ids' => ['required', 'array', 'min:1'],
            'member_ids.*' => ['integer', 'exists:people,id'],
            'override_conflict' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'event_id.exists' => __('volunteers.error_event_must_be_active_or_upcoming'),
        ];
    }
}
