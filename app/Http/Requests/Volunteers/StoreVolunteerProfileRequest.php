<?php

namespace App\Http\Requests\Volunteers;

use App\Models\VolunteerProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVolunteerProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('create_sevaks_volunteers') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $mode = $this->input('registration_mode', 'existing');

        $rules = [
            'registration_mode' => ['required', 'string', 'in:existing,new'],
            'registration_date' => ['required', 'date'],
            'service_status' => ['required', 'string', Rule::in([
                VolunteerProfile::STATUS_ACTIVE,
                VolunteerProfile::STATUS_INACTIVE,
                VolunteerProfile::STATUS_SUSPENDED,
            ])],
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
        ];

        if ($mode === 'existing') {
            $rules['person_id'] = [
                'required',
                'integer',
                'exists:people,id',
                Rule::unique('volunteer_profiles', 'person_id')->whereNull('deleted_at'),
            ];
        } else {
            $rules['name_en'] = ['required', 'string', 'max:150'];
            $rules['name_bn'] = ['nullable', 'string', 'max:150'];
            $rules['phone'] = ['required', 'string', 'max:50'];
            $rules['email'] = ['nullable', 'email', 'max:150'];
            $rules['gender'] = ['nullable', 'string', 'in:male,female,other'];
            $rules['blood_group'] = ['nullable', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'];
            $rules['present_address'] = ['nullable', 'string', 'max:500'];
            $rules['permanent_address'] = ['nullable', 'string', 'max:500'];
            $rules['father_name'] = ['nullable', 'string', 'max:150'];
            $rules['mother_name'] = ['nullable', 'string', 'max:150'];
            $rules['occupation'] = ['nullable', 'string', 'max:150'];
        }

        return $rules;
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'person_id.unique' => __('volunteers.error_person_already_registered_as_volunteer'),
        ];
    }
}
