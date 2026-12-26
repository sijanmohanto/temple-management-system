<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemAdmin\TogglePortalPermissionRequest;
use App\Models\Permission;
use App\Services\PortalPermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalPermissionController extends Controller
{
    public function __construct(
        protected PortalPermissionService $permissionService
    ) {}

    public function index(string $portal): View
    {
        $portalMeta = $this->permissionService->getPortal($portal);
        $permissions = $this->permissionService->getPermissionsForPortal($portal);
        $groupedPermissions = $permissions->groupBy('module');
        $moduleTrees = $groupedPermissions->map(
            fn ($modulePerms) => $this->permissionService->buildModuleHierarchy($modulePerms)
        );
        $modules = $this->permissionService->getAvailableModules();
        $allPortals = PortalPermissionService::PORTALS;

        return view('system_admin.permissions.portal', compact(
            'portal',
            'portalMeta',
            'permissions',
            'groupedPermissions',
            'moduleTrees',
            'modules',
            'allPortals'
        ));
    }

    public function toggle(TogglePortalPermissionRequest $request, string $portal): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $enabled = (bool) $validated['enabled'];
        $admin = Auth::guard('system_admin')->user();

        $portalMeta = $this->permissionService->getPortal($portal);
        $portalLabel = app()->getLocale() === 'bn' ? $portalMeta['label_bn'] : $portalMeta['label_en'];

        if (! empty($validated['permission_ids'])) {
            $count = $this->permissionService->setPortalPermissionsBulk(
                $portal,
                $validated['permission_ids'],
                $enabled,
                $admin
            );

            $message = $enabled
                ? __('system_admin.portal_permissions_bulk_enabled', ['count' => $count, 'portal' => $portalLabel])
                : __('system_admin.portal_permissions_bulk_disabled', ['count' => $count, 'portal' => $portalLabel]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'enabled' => $enabled,
                    'permission_ids' => array_map('intval', $validated['permission_ids']),
                    'count' => $count,
                    'message' => $message,
                ]);
            }

            return back()->with('success', $message);
        }

        $permission = Permission::findOrFail($validated['permission_id']);
        $this->permissionService->setPortalPermission($portal, $permission, $enabled, $admin);

        $message = $enabled
            ? __('system_admin.portal_permission_enabled', ['permission' => $permission->name, 'portal' => $portalLabel])
            : __('system_admin.portal_permission_disabled', ['permission' => $permission->name, 'portal' => $portalLabel]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'enabled' => $enabled,
                'permission_id' => $permission->id,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
