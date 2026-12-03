<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderProfileDropdownTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected User $devoteeUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $devoteeRole = Role::where('slug', 'devotee')->first();

        $this->adminUser = User::factory()->create([
            'name' => 'sijan mohanto',
            'email' => 'sijan@temple.local',
            'status' => 'active',
        ]);
        $this->adminUser->roles()->attach($superAdminRole);

        $person = Person::create([
            'person_code' => 'DEV-99001',
            'name_en' => 'Rahul Roy',
            'phone' => '01700112233',
            'status' => 'active',
            'created_by' => $this->adminUser->id,
            'updated_by' => $this->adminUser->id,
        ]);

        $this->devoteeUser = User::factory()->create([
            'name' => 'Rahul Roy',
            'email' => 'rahul@temple.local',
            'status' => 'active',
            'person_id' => $person->id,
        ]);
        $this->devoteeUser->roles()->attach($devoteeRole);
    }

    public function test_header_profile_dropdown_trigger_renders_only_avatar_and_chevron_without_name_or_role(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('header-profile-trigger', false);
        $response->assertSee('header-profile-avatar', false);
        $response->assertSee('header-profile-chevron', false);

        // Header trigger button itself must NOT display user name or role badge as text inside the trigger
        $content = $response->getContent();
        preg_match('/<button[^>]*class="[^"]*header-profile-trigger[^"]*"[^>]*>(.*?)<\/button>/s', $content, $triggerMatch);
        $this->assertNotEmpty($triggerMatch, 'Header profile trigger button was not found');
        $triggerHtml = $triggerMatch[1];

        // Should contain chevron
        $this->assertStringContainsString('header-profile-chevron', $triggerHtml);
        // Should contain avatar
        $this->assertStringContainsString('header-profile-avatar', $triggerHtml);
        // Must NOT contain user name text inside the trigger body
        $this->assertStringNotContainsString('>sijan mohanto<', $triggerHtml);
        // Must NOT contain role badge text inside the trigger body
        $this->assertStringNotContainsString('badge-role-', $triggerHtml);
        $this->assertStringNotContainsString('Super Admin', $triggerHtml);
    }

    public function test_header_profile_dropdown_trigger_renders_avatar_initials_when_no_photo(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('header-profile-initials', false);
        // Initials of "sijan mohanto" is "SM"
        $response->assertSee('SM');
    }

    public function test_header_profile_dropdown_trigger_renders_photo_img_when_photo_exists(): void
    {
        $personWithPhoto = Person::create([
            'person_code' => 'ADM-00888',
            'name_en' => 'Sijan Mohanto',
            'phone' => '01999888777',
            'photo_path' => 'photos/sijan_profile.jpg',
            'status' => 'active',
            'created_by' => $this->adminUser->id,
            'updated_by' => $this->adminUser->id,
        ]);

        $this->adminUser->update(['person_id' => $personWithPhoto->id]);
        $this->adminUser->refresh();

        $response = $this->actingAs($this->adminUser)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('storage/photos/sijan_profile.jpg');
        $response->assertSee('header-avatar-img', false);
    }

    public function test_header_profile_dropdown_menu_contains_user_name_profile_and_logout_in_order(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('header-profile-dropdown', false);
        $response->assertSee('header-profile-identity', false);
        // User Name inside dropdown header
        $response->assertSee('sijan mohanto');
        $response->assertSee('sijan@temple.local');
        // My Profile action
        $response->assertSee(route('profile.edit'));
        $response->assertSee(__('nav.my_profile'));
        // Logout action with POST and CSRF
        $response->assertSee(route('logout'));
        $response->assertSee(__('nav.logout'));

        // Settings link must NOT exist as dummy/broken link since route doesn't exist
        $response->assertDontSee('href="/settings"');
        $response->assertDontSee('href="http://localhost/settings"');
    }

    public function test_header_profile_dropdown_works_across_all_layouts(): void
    {
        // 1. App Layout (Dashboard)
        $appResp = $this->actingAs($this->adminUser)->get(route('dashboard'));
        $appResp->assertOk();
        $appResp->assertSee('header-profile-dropdown-wrapper', false);
        $appResp->assertSee('header-profile-trigger', false);

        // 2. Public Layout (Home)
        $publicResp = $this->actingAs($this->adminUser)->get(route('home'));
        $publicResp->assertOk();
        $publicResp->assertSee('header-profile-dropdown-wrapper', false);
        $publicResp->assertSee('header-profile-trigger', false);
    }

    public function test_header_profile_dropdown_routes_for_devotee(): void
    {
        $response = $this->actingAs($this->devoteeUser)
            ->get(route('devotee.dashboard'));

        $response->assertOk();
        $response->assertSee('header-profile-dropdown-wrapper', false);
        $response->assertSee('Rahul Roy');
        // Devotee profile route
        $response->assertSee(route('devotee.profile'));
    }

    public function test_header_profile_dropdown_bengali_localization(): void
    {
        $this->adminUser->update(['preferred_locale' => 'bn']);

        $response = $this->actingAs($this->adminUser->fresh())
            ->withSession(['locale' => 'bn'])
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('আমার প্রোফাইল'); // My Profile in Bengali
        $response->assertSee('প্রস্থান করুন'); // Logout in Bengali
    }
}
