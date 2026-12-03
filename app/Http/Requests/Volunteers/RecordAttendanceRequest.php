<?php

namespace App\Http\Requests\Volunteers;

use App\Models\DutyAttendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecordAttendanceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('manage_duty_attendance') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'records' => ['required', 'array', 'min:1'],
            'records.*.person_id' => ['required', 'integer', 'exists:people,id'],
            'records.*.attendance_status' => [
                'required',
                'string',
                Rule::in([
                    DutyAttendance::STATUS_PRESENT,
                    DutyAttendance::STATUS_ABSENT,
                    DutyAttendance::STATUS_LATE,
                    DutyAttendance::STATUS_EXCUSED,
                ]),
            ],
            'records.*.check_in_time' => ['nullable', 'string'],
            'records.*.check_out_time' => ['nullable', 'string'],
            'records.*.remarks' => ['nullable', 'string', 'max:500'],
        ];
    }
}
