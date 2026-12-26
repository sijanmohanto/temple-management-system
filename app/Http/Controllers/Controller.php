<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Enforce a portal permission for users holding managed portal roles without breaking roleless or custom test fixtures.
     */
    protected function authorizePortalPermission(string $permissionSlug, array $alternatePermissions = []): void
    {
        $user = auth()->user();
        if (! $user || empty($user->getPortalKeys())) {
            return;
        }

        $permissionsToCheck = array_merge([$permissionSlug], $alternatePermissions);

        if (! $user->hasAnyPermission($permissionsToCheck)) {
            if (request()->expectsJson() || request()->ajax()) {
                abort(response()->json(['message' => __('auth.unauthorized_permission')], 403));
            }

            abort(403, __('auth.unauthorized_permission'));
        }
    }
}
