<?php

namespace App\Http\Requests\SystemAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class TogglePortalFeatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('system_admin')->check();
    }

    public function rules(): array
    {
        return [
            'feature_id' => ['required', 'integer', 'exists:portal_features,id'],
            'enabled' => ['required', 'boolean'],
        ];
    }
}
