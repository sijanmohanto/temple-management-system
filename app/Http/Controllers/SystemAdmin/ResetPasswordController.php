<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Services\SystemAdminPasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    public function __construct(
        protected SystemAdminPasswordResetService $resetService
    ) {}

    public function showResetForm(Request $request, string $token): View
    {
        return view('system_admin.auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $this->resetService->resetPassword(
            $validated['email'],
            $validated['token'],
            $validated['password']
        );

        return redirect()->route('system_admin.login')
            ->with('success', __('system_admin.password_reset_success'));
    }
}
