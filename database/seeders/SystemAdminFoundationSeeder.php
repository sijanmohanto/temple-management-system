<?php

namespace Database\Seeders;

use App\Models\SoftwareSetting;
use App\Services\PortalFeatureService;
use App\Services\SoftwareSettingService;
use Illuminate\Database\Seeder;

class SystemAdminFoundationSeeder extends Seeder
{
    /**
     * Seed default software branding settings and portal feature registry idempotently.
     */
    public function run(): void
    {
        SoftwareSetting::firstOrCreate(
            ['singleton_key' => SoftwareSetting::SINGLETON_KEY],
            [
                'primary_color' => SoftwareSetting::DEFAULT_PRIMARY_COLOR,
                'secondary_color' => SoftwareSetting::DEFAULT_SECONDARY_COLOR,
            ]
        );

        app(SoftwareSettingService::class)->clearCache();
        app(PortalFeatureService::class)->syncRegistry();
    }
}
