<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemAdmin\TogglePortalFeatureRequest;
use App\Models\PortalFeature;
use App\Services\PortalFeatureService;
use App\Services\PortalPermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalFeatureController extends Controller
{
    public function __construct(
        protected PortalFeatureService $featureService,
        protected PortalPermissionService $permissionService
    ) {}

    public function index(string $portal): View
    {
        $portalMeta = $this->permissionService->getPortal($portal);
        $features = $this->featureService->getFeaturesForPortal($portal);
        $parentFeatures = $features->whereNull('parent_key')->values();
        $childrenByParent = $features->whereNotNull('parent_key')->groupBy('parent_key');
        $allPortals = PortalPermissionService::PORTALS;

        return view('system_admin.portals.index', compact(
            'portal',
            'portalMeta',
            'features',
            'parentFeatures',
            'childrenByParent',
            'allPortals'
        ));
    }

    public function toggle(TogglePortalFeatureRequest $request, string $portal): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $feature = PortalFeature::findOrFail($validated['feature_id']);
        $enabled = (bool) $validated['enabled'];
        $admin = Auth::guard('system_admin')->user();

        $this->featureService->setPortalFeature($portal, $feature, $enabled, $admin);

        $portalMeta = $this->permissionService->getPortal($portal);
        $portalLabel = app()->getLocale() === 'bn' ? $portalMeta['label_bn'] : $portalMeta['label_en'];

        $message = $enabled
            ? __('system_admin.portal_feature_enabled', ['feature' => $feature->name, 'portal' => $portalLabel])
            : __('system_admin.portal_feature_disabled', ['feature' => $feature->name, 'portal' => $portalLabel]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'enabled' => $enabled,
                'feature_id' => $feature->id,
                'feature_key' => $feature->feature_key,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
