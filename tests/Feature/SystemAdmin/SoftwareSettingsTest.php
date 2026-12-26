<?php

namespace Tests\Feature\SystemAdmin;

use App\Models\Person;
use App\Models\SoftwareSetting;
use App\Models\SystemAdmin;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SystemAdminFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SoftwareSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected SystemAdmin $systemAdmin;

    protected User $templeAdmin;

    protected User $devotee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(SystemAdminFoundationSeeder::class);

        Storage::fake('public');

        $this->systemAdmin = SystemAdmin::create([
            'name' => 'Central System Admin',
            'email' => 'sysadmin@temple.local',
            'password' => Hash::make('SysAdmin#Secure2026!'),
        ]);

        $this->templeAdmin = User::factory()->create(['status' => 'active']);
        $this->templeAdmin->assignRole('temple_admin');

        $person = Person::create([
            'person_code' => 'DEV-55001',
            'name_en' => 'Devotee Branding',
            'phone' => '01755000111',
            'status' => 'active',
            'created_by' => $this->templeAdmin->id,
            'updated_by' => $this->templeAdmin->id,
        ]);

        $this->devotee = User::factory()->create([
            'status' => 'active',
            'person_id' => $person->id,
        ]);
        $this->devotee->assignRole('devotee');
    }

    public function test_unauthorized_portal_users_cannot_update_software_settings(): void
    {
        $this->actingAs($this->templeAdmin, 'web')
            ->put(route('system_admin.settings.update'), [
                'software_name' => 'Hijacked Name',
                'primary_color' => '#112233',
                'secondary_color' => '#445566',
            ])->assertRedirect(route('system_admin.login'));

        $this->assertDatabaseMissing('software_settings', [
            'software_name' => 'Hijacked Name',
        ]);
    }

    public function test_invalid_colors_and_unsafe_uploads_are_rejected(): void
    {
        $svgLogo = UploadedFile::fake()->create('evil.svg', 10, 'image/svg+xml');

        $response = $this->actingAs($this->systemAdmin, 'system_admin')
            ->put(route('system_admin.settings.update'), [
                'software_name' => 'Test Temple',
                'primary_color' => 'not-a-hex',
                'secondary_color' => '#ZZZZZZ',
                'logo' => $svgLogo,
            ]);

        $response->assertSessionHasErrors(['primary_color', 'secondary_color', 'logo']);
    }

    public function test_software_branding_updates_and_applies_dynamically_across_all_layouts(): void
    {
        $logo1 = UploadedFile::fake()->image('logo1.png', 200, 200);
        $favicon1 = UploadedFile::fake()->image('favicon1.png', 32, 32);

        $this->actingAs($this->systemAdmin, 'system_admin')
            ->put(route('system_admin.settings.update'), [
                'software_name' => 'Sri Sri Kalibari Portal',
                'software_subtitle' => 'Central Community Trust',
                'primary_color' => '#1d4ed8',
                'secondary_color' => '#059669',
                'logo' => $logo1,
                'favicon' => $favicon1,
            ])->assertRedirect(route('system_admin.settings.edit'));

        $setting = SoftwareSetting::where('singleton_key', SoftwareSetting::SINGLETON_KEY)->firstOrFail();
        $this->assertEquals('Sri Sri Kalibari Portal', $setting->software_name);
        $this->assertEquals('#1d4ed8', $setting->primary_color);
        $this->assertEquals('#059669', $setting->secondary_color);
        Storage::disk('public')->assertExists($setting->logo_path);
        Storage::disk('public')->assertExists($setting->favicon_path);

        $oldLogoPath = $setting->logo_path;

        // Replace logo and confirm obsolete asset is cleaned up
        $logo2 = UploadedFile::fake()->image('logo2.png', 200, 200);
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->put(route('system_admin.settings.update'), [
                'software_name' => 'Sri Sri Kalibari Portal',
                'software_subtitle' => 'Central Community Trust',
                'primary_color' => '#1d4ed8',
                'secondary_color' => '#059669',
                'logo' => $logo2,
            ])->assertRedirect(route('system_admin.settings.edit'));

        $setting->refresh();
        Storage::disk('public')->assertMissing($oldLogoPath);
        Storage::disk('public')->assertExists($setting->logo_path);

        // Verify branding renders dynamically across ALL layouts
        // 1. Admin / App layout
        $appResp = $this->actingAs($this->templeAdmin, 'web')->get(route('dashboard'));
        $appResp->assertOk();
        $appResp->assertSee('Sri Sri Kalibari Portal');
        $appResp->assertSee('Central Community Trust');
        $appResp->assertSee('#1d4ed8');
        $appResp->assertSee('#059669');
        $appResp->assertSee($setting->logo_path);
        $appResp->assertSee($setting->favicon_path);

        // 2. Devotee layout
        $devResp = $this->actingAs($this->devotee, 'web')->get(route('devotee.dashboard'));
        $devResp->assertOk();
        $devResp->assertSee('Sri Sri Kalibari Portal');
        $devResp->assertSee('#1d4ed8');

        // 3. Public Portal layout
        $pubResp = $this->get(route('home'));
        $pubResp->assertOk();
        $pubResp->assertSee('Sri Sri Kalibari Portal');
        $pubResp->assertSee('Central Community Trust');
        $pubResp->assertSee('#1d4ed8');

        // 4. Guest / Login layout
        auth()->guard('web')->logout();
        $guestResp = $this->get(route('login'));
        $guestResp->assertOk();
        $guestResp->assertSee('Sri Sri Kalibari Portal');
        $guestResp->assertSee('#1d4ed8');

        // 5. System Admin authenticated layout
        $sysResp = $this->actingAs($this->systemAdmin, 'system_admin')->get(route('system_admin.dashboard'));
        $sysResp->assertOk();
        $sysResp->assertSee('Sri Sri Kalibari Portal');
        $sysResp->assertSee('#1d4ed8');
        $sysResp->assertSee('#059669');
        $sysResp->assertSee($setting->logo_path);
        $sysResp->assertSee($setting->favicon_path);

        // 6. System Admin /2090 guest layout
        auth()->guard('system_admin')->logout();
        $sysGuestResp = $this->get(route('system_admin.login'));
        $sysGuestResp->assertOk();
        $sysGuestResp->assertSee('Sri Sri Kalibari Portal');
        $sysGuestResp->assertSee('#1d4ed8');
        $sysGuestResp->assertSee('#059669');
        $sysGuestResp->assertSee($setting->logo_path);
        $sysGuestResp->assertSee($setting->favicon_path);

        // 7. Direct SQL / DB update takes effect immediately without requiring cache:clear
        DB::table('software_settings')
            ->where('singleton_key', SoftwareSetting::SINGLETON_KEY)
            ->update([
                'software_name' => 'Direct DB Temple',
                'primary_color' => '#0f766e',
                'secondary_color' => '#f59e0b',
            ]);

        $directResp = $this->get(route('home'));
        $directResp->assertOk();
        $directResp->assertSee('Direct DB Temple');
        $directResp->assertSee('#0f766e');
        $directResp->assertSee('#f59e0b');
    }
}
