<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateSystemAdmin
{
    /**
     * Handle an incoming request exclusively for the authenticated System Admin guard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('system_admin')->check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => __('system_admin.unauthenticated'),
                ], 401);
            }

            return redirect()->route('system_admin.login');
        }

        return $next($request);
    }
}
