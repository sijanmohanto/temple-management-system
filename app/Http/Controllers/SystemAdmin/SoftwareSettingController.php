<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SystemAdmin\UpdateSoftwareSettingsRequest;
use App\Services\SoftwareSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SoftwareSettingController extends Controller
{
    public function __construct(
        protected SoftwareSettingService $settingService
    ) {}

    public function edit(): View
    {
        $settings = $this->settingService->current();

        return view('system_admin.settings.edit', compact('settings'));
    }

    public function update(UpdateSoftwareSettingsRequest $request): RedirectResponse
    {
        $admin = Auth::guard('system_admin')->user();

        $this->settingService->update(
            validated: $request->validated(),
            logoFile: $request->file('logo'),
            faviconFile: $request->file('favicon'),
            removeLogo: $request->boolean('remove_logo'),
            removeFavicon: $request->boolean('remove_favicon'),
            actor: $admin
        );

        return redirect()->route('system_admin.settings.edit')
            ->with('success', __('system_admin.settings_updated_success'));
    }
}
