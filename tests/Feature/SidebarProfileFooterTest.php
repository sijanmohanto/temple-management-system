<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarProfileFooterTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected User $devotee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $devoteeRole = Role::where('slug', 'devotee')->first();

        $this->superAdmin = User::factory()->create([
            'name' => 'Dr. Anupam Mukherjee',
            'email' => 'admin@temple.local',
            'status' => 'active',
        ]);
        $this->superAdmin->roles()->attach($superAdminRole);

        $person = Person::create([
            'person_code' => 'DEV-00777',
            'name_en' => 'Sujan Sharma',
            'phone' => '01711223344',
            'status' => 'active',
            'created_by' => $this->superAdmin->id,
            'updated_by' => $this->superAdmin->id,
        ]);

        $this->devotee = User::factory()->create([
            'name' => 'Sujan Sharma',
            'email' => 'devotee@temple.local',
            'status' => 'active',
            'person_id' => $person->id,
        ]);
        $this->devotee->roles()->attach($devoteeRole);
    }

    public function test_sidebar_footer_renders_authenticated_user_profile_card_with_name_and_role(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('sidebar-footer', false);
        $response->assertSee('sidebar-profile-card', false);
        $response->assertSee('Dr. Anupam Mukherjee');
        $response->assertSee('Super Admin');
        $response->assertSee('sidebar-profile-dropdown', false);
    }

    public function test_sidebar_footer_renders_avatar_initials_fallback_when_no_photo(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('dashboard'));

        $response->assertOk();
        // Initials of Dr. Anupam Mukherjee (title ignored) is AM
        $response->assertSee('sidebar-profile-avatar', false);
        $response->assertSee('sidebar-profile-initials', false);
        $response->assertSee('AM');
    }

    public function test_sidebar_footer_renders_two_letter_initials_for_two_word_name_such_as_sijan_mohanto(): void
    {
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $user = User::factory()->create([
            'name' => 'sijan mohanto',
            'email' => 'sijan@temple.local',
            'status' => 'active',
        ]);
        $user->roles()->attach($superAdminRole);

        $response = $this->actingAs($user)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('sidebar-profile-initials', false);
        $response->assertSee('SM');
    }

    public function test_user_initials_accessor_generates_correct_initials(): void
    {
        $u1 = new User(['name' => 'sijan mohanto']);
        $this->assertEquals('SM', $u1->initials);

        $u2 = new User(['name' => 'Sijan Mohanto']);
        $this->assertEquals('SM', $u2->initials);

        $u3 = new User(['name' => 'sijan']);
        $this->assertEquals('S', $u3->initials);

        $u4 = new User(['name' => 'Dr. Anupam Mukherjee (Committee Member)']);
        $this->assertEquals('AM', $u4->initials);

        $u5 = new User(['name' => 'Pradhan Sebak (Super Admin)']);
        $this->assertEquals('PS', $u5->initials);

        $u6 = new User(['name' => 'সিজন মোহন্ত']);
        $this->assertEquals('সম', $u6->initials);
    }

    public function test_sidebar_footer_renders_photo_img_when_user_has_photo(): void
    {
        $personWithPhoto = Person::create([
            'person_code' => 'ADM-00100',
            'name_en' => 'Dr. Anupam Mukherjee',
            'phone' => '01888999000',
            'photo_path' => 'photos/anupam.jpg',
            'status' => 'active',
            'created_by' => $this->superAdmin->id,
            'updated_by' => $this->superAdmin->id,
        ]);

        $this->superAdmin->update(['person_id' => $personWithPhoto->id]);
        $this->superAdmin->refresh();

        $response = $this->actingAs($this->superAdmin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('storage/photos/anupam.jpg');
        $response->assertSee('sidebar-avatar-img', false);
    }

    public function test_sidebar_footer_renders_dropup_menu_with_my_profile_and_change_password(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('id="sidebarProfileDropdownBtn"', false);
        $response->assertSee('data-bs-toggle="dropdown"', false);
        $response->assertSee(route('profile.edit'));
        $response->assertSee(route('profile.edit').'#passwordSection');
        // Must NOT render any fake or placeholder Account Settings route
        $response->assertDontSee('href="/settings"');
    }

    public function test_sidebar_footer_renders_logout_form_with_csrf_protection(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('id="sidebarFooterLogoutForm"', false);
        $response->assertSee('action="'.route('logout').'"', false);
        $response->assertSee('method="POST"', false);
    }

    public function test_sidebar_footer_renders_bengali_localization_properly(): void
    {
        $this->superAdmin->update(['preferred_locale' => 'bn']);

        $response = $this->actingAs($this->superAdmin->fresh())
            ->withSession(['locale' => 'bn'])
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('প্রধান প্রশাসক'); // Bengali primary role title from seeder
        $response->assertSee('আমার প্রোফাইল'); // Bengali My Profile
        $response->assertSee('পাসওয়ার্ড পরিবর্তন'); // Bengali Change Password
        $response->assertSee('প্রস্থান করুন'); // Bengali Logout
    }

    public function test_sidebar_footer_profile_dropdown_routes_for_devotee(): void
    {
        $response = $this->actingAs($this->devotee)
            ->get(route('devotee.dashboard'));

        $response->assertOk();
        $response->assertSee('Sujan Sharma');
        $response->assertSee(route('devotee.profile'));
        $response->assertSee(route('devotee.profile').'#password');
    }
}
