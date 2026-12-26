<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemAdmin\UpdateSystemAdminPasswordRequest;
use App\Http\Requests\SystemAdmin\UpdateSystemAdminProfileRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $admin = Auth::guard('system_admin')->user();

        return view('system_admin.profile.edit', compact('admin'));
    }

    public function update(UpdateSystemAdminProfileRequest $request): RedirectResponse
    {
        $admin = Auth::guard('system_admin')->user();
        $validated = $request->validated();

        $before = [
            'name' => $admin->name,
            'email' => $admin->email,
            'preferred_locale' => $admin->preferred_locale,
        ];

        $admin->fill([
            'name' => trim((string) $validated['name']),
            'email' => strtolower(trim((string) $validated['email'])),
            'preferred_locale' => $validated['preferred_locale'],
        ])->save();

        session(['locale' => $admin->preferred_locale]);
        app()->setLocale($admin->preferred_locale);

        AuditLogger::log(
            'system_admin.profile.updated',
            "System Admin updated account profile ({$admin->email}).",
            $admin,
            [
                'before' => $before,
                'after' => [
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'preferred_locale' => $admin->preferred_locale,
                ],
            ]
        );

        return redirect()->route('system_admin.profile.edit')
            ->with('success', __('common.profile_updated'));
    }

    public function updatePassword(UpdateSystemAdminPasswordRequest $request): RedirectResponse
    {
        $admin = Auth::guard('system_admin')->user();
        $validated = $request->validated();

        if (! Hash::check($validated['current_password'], $admin->password)) {
            return back()->withErrors([
                'current_password' => __('auth.password'),
            ]);
        }

        $admin->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        AuditLogger::log(
            'system_admin.password.changed',
            'System Admin changed account password.',
            $admin
        );

        return redirect()->route('system_admin.profile.edit')
            ->with('success', __('common.password_updated'));
    }
}
