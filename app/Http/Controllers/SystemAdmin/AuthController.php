<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemAdmin\SystemAdminLoginRequest;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('system_admin.auth.login');
    }

    public function login(SystemAdminLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $admin = Auth::guard('system_admin')->user();
        $admin->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        if ($admin->preferred_locale) {
            session(['locale' => $admin->preferred_locale]);
            app()->setLocale($admin->preferred_locale);
        }

        AuditLogger::log(
            'system_admin.auth.login',
            "System Admin ({$admin->email}) authenticated via /2090.",
            $admin
        );

        return redirect()->route('system_admin.dashboard')
            ->with('success', __('auth.login_success'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $admin = Auth::guard('system_admin')->user();

        if ($admin) {
            AuditLogger::log(
                'system_admin.auth.logout',
                "System Admin ({$admin->email}) signed out.",
                $admin
            );
        }

        Auth::guard('system_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('system_admin.login')
            ->with('info', __('auth.logout_success'));
    }
}
