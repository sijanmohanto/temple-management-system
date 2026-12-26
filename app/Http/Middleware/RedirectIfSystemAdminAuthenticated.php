<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfSystemAdminAuthenticated
{
    /**
     * Redirect authenticated System Admin away from /2090 guest routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('system_admin')->check()) {
            return redirect()->route('system_admin.dashboard');
        }

        return $next($request);
    }
}
