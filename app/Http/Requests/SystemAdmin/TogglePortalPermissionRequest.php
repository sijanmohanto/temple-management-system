<?php

namespace App\Http\Requests\SystemAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class TogglePortalPermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('system_admin')->check();
    }

    public function rules(): array
    {
        return [
            'permission_id' => ['required_without:permission_ids', 'integer', 'exists:permissions,id'],
            'permission_ids' => ['nullable', 'array', 'min:1'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
            'enabled' => ['required', 'boolean'],
        ];
    }
}
