<?php

namespace App\Http\Requests\SystemAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateSystemAdminProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('system_admin')->check();
    }

    public function rules(): array
    {
        $admin = Auth::guard('system_admin')->user();

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('system_admins', 'email')->ignore($admin?->id),
            ],
            'preferred_locale' => ['required', 'string', 'in:en,bn'],
        ];
    }
}
