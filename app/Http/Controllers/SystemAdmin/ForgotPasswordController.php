<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Services\SystemAdminPasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function __construct(
        protected SystemAdminPasswordResetService $resetService
    ) {}

    public function showLinkRequestForm(): View
    {
        return view('system_admin.auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
        ]);

        $this->resetService->sendResetLink($validated['email'], (string) $request->ip());

        return back()->with('status', __('system_admin.reset_link_sent_generic'));
    }
}
