<?php

namespace App\Http\Requests\Volunteers;

use App\Models\VolunteerProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVolunteerStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('manage_sevak_volunteer_status') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'service_status' => [
                'required',
                'string',
                Rule::in([
                    VolunteerProfile::STATUS_ACTIVE,
                    VolunteerProfile::STATUS_INACTIVE,
                    VolunteerProfile::STATUS_SUSPENDED,
                ]),
            ],
            'reason' => [
                'nullable',
                'string',
                'max:500',
                Rule::requiredIf(fn () => in_array($this->input('service_status'), [
                    VolunteerProfile::STATUS_INACTIVE,
                    VolunteerProfile::STATUS_SUSPENDED,
                ])),
            ],
        ];
    }
}
