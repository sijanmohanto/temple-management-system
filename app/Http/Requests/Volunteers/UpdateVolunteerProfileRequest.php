<?php

namespace App\Http\Requests\Volunteers;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVolunteerProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('edit_sevaks_volunteers') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'registration_date' => ['required', 'date'],
            'classifications' => ['required', 'array', 'min:1'],
            'classifications.*' => ['string', 'in:sevak,volunteer'],
            'skill_ids' => ['nullable', 'array'],
            'skill_ids.*' => ['exists:service_categories,id'],
            'availability_notes' => ['nullable', 'string', 'max:1000'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_relation' => ['nullable', 'string', 'max:50'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'experience_notes' => ['nullable', 'string', 'max:1000'],
            'remarks' => ['nullable', 'string', 'max:1000'],

            // Optional person details update
            'person.name_en' => ['sometimes', 'required', 'string', 'max:150'],
            'person.name_bn' => ['sometimes', 'nullable', 'string', 'max:150'],
            'person.phone' => ['sometimes', 'required', 'string', 'max:50'],
            'person.email' => ['sometimes', 'nullable', 'email', 'max:150'],
            'person.gender' => ['sometimes', 'nullable', 'string', 'in:male,female,other'],
            'person.blood_group' => ['sometimes', 'nullable', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'person.present_address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'person.permanent_address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'person.occupation' => ['sometimes', 'nullable', 'string', 'max:150'],
        ];
    }
}
