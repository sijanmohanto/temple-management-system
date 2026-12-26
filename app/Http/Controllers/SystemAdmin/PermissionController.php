<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemAdmin\StorePermissionRequest;
use App\Models\Permission;
use App\Services\PortalPermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function __construct(
        protected PortalPermissionService $permissionService
    ) {}

    public function index(Request $request): View
    {
        $permissions = Permission::query()
            ->orderBy('module')
            ->orderBy('name_en')
            ->get();

        $modules = $this->permissionService->getAvailableModules();

        return view('system_admin.permissions.index', compact('permissions', 'modules'));
    }

    public function create(): View
    {
        $modules = $this->permissionService->getAvailableModules();

        return view('system_admin.permissions.create', compact('modules'));
    }

    public function store(StorePermissionRequest $request): RedirectResponse
    {
        $admin = Auth::guard('system_admin')->user();
        $permission = $this->permissionService->createPermission($request->validated(), $admin);

        return redirect()->route('system_admin.permissions.index')
            ->with('success', __('system_admin.permission_created_success', ['key' => $permission->slug]));
    }

    public function toggleStatus(Request $request, Permission $permission): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $admin = Auth::guard('system_admin')->user();
        $updated = $this->permissionService->togglePermissionStatus(
            $permission,
            (bool) $validated['is_active'],
            $admin
        );

        $message = $updated->is_active
            ? __('system_admin.permission_activated_success', ['key' => $updated->slug])
            : __('system_admin.permission_deactivated_success', ['key' => $updated->slug]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $updated->is_active,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
