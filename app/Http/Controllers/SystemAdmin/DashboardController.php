<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Person;
use App\Models\PortalFeature;
use App\Models\User;
use App\Services\PortalFeatureService;
use App\Services\PortalPermissionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected PortalPermissionService $permissionService,
        protected PortalFeatureService $featureService
    ) {}

    public function index(): View
    {
        $admin = Auth::guard('system_admin')->user();

        $totalPersons = Person::count();
        $totalAdminAccounts = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['super_admin', 'temple_admin']))->count();
        $totalTreasurerAccounts = User::whereHas('roles', fn ($q) => $q->where('slug', 'treasurer'))->count();
        $totalDevoteeAccounts = User::whereHas('roles', fn ($q) => $q->where('slug', 'devotee'))->count();
        $totalCommitteeAccounts = User::whereHas('roles', fn ($q) => $q->where('slug', 'committee_member'))->count();
        $totalPermissions = Permission::count();
        $activePermissions = Permission::where('is_active', true)->count();

        $allFeatures = PortalFeature::where('is_active', true)->get();
        $totalRegisteredFeatures = $allFeatures->count();

        $portalSummary = [];
        foreach (PortalPermissionService::PORTALS as $portalKey => $portalMeta) {
            $enabledFeaturesCount = 0;
            foreach ($allFeatures as $feature) {
                if ($this->featureService->isFeatureEnabledForPortal($portalKey, $feature->feature_key)) {
                    $enabledFeaturesCount++;
                }
            }

            $portalPermissions = $this->permissionService->getPermissionsForPortal($portalKey);
            $assignedPermissionsCount = $portalPermissions->where('is_assigned_to_portal', true)->count();

            $portalSummary[$portalKey] = [
                'meta' => $portalMeta,
                'enabled_features' => $enabledFeaturesCount,
                'total_features' => $totalRegisteredFeatures,
                'assigned_permissions' => $assignedPermissionsCount,
                'total_permissions' => $totalPermissions,
            ];
        }

        $stats = [
            'total_persons' => $totalPersons,
            'total_admins' => $totalAdminAccounts,
            'total_treasurers' => $totalTreasurerAccounts,
            'total_devotees' => $totalDevoteeAccounts,
            'total_committee' => $totalCommitteeAccounts,
            'total_permissions' => $totalPermissions,
            'active_permissions' => $activePermissions,
            'total_features' => $totalRegisteredFeatures,
        ];

        $recentLogs = AuditLog::with('systemAdmin')
            ->where(function ($q) {
                $q->where('actor_type', 'system_admin')
                    ->orWhere('action', 'like', 'system_admin.%');
            })
            ->latest()
            ->take(8)
            ->get();

        return view('system_admin.dashboard', compact('admin', 'stats', 'portalSummary', 'recentLogs'));
    }
}
