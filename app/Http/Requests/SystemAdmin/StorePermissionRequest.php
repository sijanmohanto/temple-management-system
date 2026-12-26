<?php

namespace App\Http\Requests\SystemAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('system_admin')->check();
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $this->merge([
                'slug' => strtolower(trim((string) $this->input('slug'))),
            ]);
        }

        if ($this->has('module')) {
            $this->merge([
                'module' => strtolower(trim((string) $this->input('module'))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name_en' => ['required', 'string', 'max:120'],
            'name_bn' => ['nullable', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z][a-z0-9_]{1,78}$/', 'unique:permissions,slug'],
            'module' => ['required', 'string', 'max:50', 'regex:/^[a-z][a-z0-9_]{1,48}$/'],
            'description_en' => ['nullable', 'string', 'max:500'],
            'description_bn' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
