<?php

namespace App\Http\Middleware;

use App\Services\PortalFeatureService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPortalFeature
{
    /**
     * Enforce portal-wise feature availability on routes and AJAX endpoints.
     */
    public function handle(Request $request, Closure $next, ?string $explicitFeatureKey = null): Response
    {
        if (! Auth::guard('web')->check()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        // Never interfere with System Admin routes, logout, or language switching
        if ($routeName && (
            str_starts_with($routeName, 'system_admin.')
            || in_array($routeName, ['logout', 'lang.switch'], true)
        )) {
            return $next($request);
        }

        $user = Auth::guard('web')->user();
        $featureService = app(PortalFeatureService::class);

        $allowed = $explicitFeatureKey
            ? $featureService->isUserFeatureEnabled($user, $explicitFeatureKey)
            : $featureService->isRouteAllowedForUser($user, $routeName);

        if (! $allowed) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => __('system_admin.feature_disabled_error'),
                ], 403);
            }

            abort(403, __('system_admin.feature_disabled_error'));
        }

        return $next($request);
    }
}
