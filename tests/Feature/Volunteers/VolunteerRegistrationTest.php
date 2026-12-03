<?php

namespace Tests\Feature\Volunteers;

use App\Models\Person;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\VolunteerProfile;
use Database\Seeders\ClassificationSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\ServiceCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected User $unauthorizedUser;

    protected ServiceCategory $pujaPrepCategory;

    protected ServiceCategory $decorationCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(ClassificationSeeder::class);
        $this->seed(ServiceCategorySeeder::class);

        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_admin');

        $this->unauthorizedUser = User::factory()->create();
        $this->unauthorizedUser->assignRole('devotee');

        $this->pujaPrepCategory = ServiceCategory::where('slug', 'puja-preparation')->firstOrFail();
        $this->decorationCategory = ServiceCategory::where('slug', 'decoration-pandal')->firstOrFail();
    }

    public function test_guest_cannot_access_volunteer_module(): void
    {
        $this->get(route('volunteers.dashboard'))->assertRedirect(route('login'));
        $this->get(route('volunteers.index'))->assertRedirect(route('login'));
        $this->get(route('volunteers.create'))->assertRedirect(route('login'));
    }

    public function test_unauthorized_user_cannot_access_volunteer_routes(): void
    {
        $this->actingAs($this->unauthorizedUser)
            ->get(route('volunteers.dashboard'))
            ->assertForbidden();

        $this->actingAs($this->unauthorizedUser)
            ->get(route('volunteers.index'))
            ->assertForbidden();
    }

    public function test_option_a_can_register_existing_person_as_sevak_and_volunteer(): void
    {
        $person = Person::factory()->create([
            'name_en' => 'Subhashish Roy',
            'phone' => '01711000001',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.store'), [
                'registration_mode' => 'existing',
                'person_id' => $person->id,
                'registration_date' => now()->toDateString(),
                'service_status' => 'active',
                'classifications' => ['sevak', 'volunteer'],
                'skill_ids' => [$this->pujaPrepCategory->id, $this->decorationCategory->id],
                'availability_notes' => 'Available on weekends and puja days',
                'emergency_contact_name' => 'Dipika Roy',
                'emergency_contact_relation' => 'Spouse',
                'emergency_contact_phone' => '01711000002',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('volunteer_profiles', [
            'person_id' => $person->id,
            'service_status' => 'active',
            'emergency_contact_name' => 'Dipika Roy',
        ]);

        $this->assertDatabaseHas('volunteer_profile_skills', [
            'service_category_id' => $this->pujaPrepCategory->id,
        ]);

        // Check both classifications attached
        $this->assertTrue($person->fresh()->isSevak());
        $this->assertTrue($person->fresh()->isVolunteer());
    }

    public function test_cannot_register_same_person_twice_under_option_a(): void
    {
        $person = Person::factory()->create();

        VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now(),
            'service_status' => 'active',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.store'), [
                'registration_mode' => 'existing',
                'person_id' => $person->id,
                'registration_date' => now()->toDateString(),
                'service_status' => 'active',
                'classifications' => ['volunteer'],
            ]);

        $response->assertSessionHasErrors('person_id');
    }

    public function test_option_b_can_create_new_person_and_volunteer_profile_atomically(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.store'), [
                'registration_mode' => 'new',
                'name_en' => 'Biplab Das',
                'name_bn' => 'বিপ্লব দাস',
                'phone' => '01819999999',
                'email' => 'biplab@example.com',
                'gender' => 'male',
                'blood_group' => 'O+',
                'registration_date' => now()->toDateString(),
                'service_status' => 'active',
                'classifications' => ['sevak'],
                'skill_ids' => [$this->pujaPrepCategory->id],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('people', [
            'name_en' => 'Biplab Das',
            'phone' => '01819999999',
        ]);

        $createdPerson = Person::where('phone', '01819999999')->firstOrFail();
        $this->assertNotNull($createdPerson->person_code);

        $this->assertDatabaseHas('volunteer_profiles', [
            'person_id' => $createdPerson->id,
            'service_status' => 'active',
        ]);

        $this->assertTrue($createdPerson->isSevak());
    }

    public function test_can_update_volunteer_profile_and_skills(): void
    {
        $person = Person::factory()->create();
        $profile = VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now(),
            'service_status' => 'active',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->put(route('volunteers.update', $profile->id), [
                'registration_date' => now()->toDateString(),
                'classifications' => ['volunteer'],
                'skill_ids' => [$this->decorationCategory->id],
                'availability_notes' => 'Evening only',
                'person' => [
                    'name_en' => $person->name_en,
                    'phone' => '01700112233',
                ],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('volunteer_profiles', [
            'id' => $profile->id,
            'availability_notes' => 'Evening only',
        ]);

        $this->assertDatabaseHas('people', [
            'id' => $person->id,
            'phone' => '01700112233',
        ]);
    }

    public function test_can_update_volunteer_status_to_inactive_or_suspended(): void
    {
        $person = Person::factory()->create();
        $profile = VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now(),
            'service_status' => 'active',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.status.update', $profile->id), [
                'service_status' => 'suspended',
                'reason' => 'Disciplinary review in progress',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('volunteer_profiles', [
            'id' => $profile->id,
            'service_status' => 'suspended',
            'status_change_reason' => 'Disciplinary review in progress',
        ]);
    }

    public function test_datatables_endpoint_returns_json_and_filters_correctly(): void
    {
        $person = Person::factory()->create(['name_en' => 'Kamal Kumar']);
        $profile = VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now(),
            'service_status' => 'active',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->getJson(route('volunteers.index', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => 'Kamal'],
            ]));

        $response->assertOk()
            ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

        $this->assertStringContainsString('Kamal Kumar', $response->json('data.0.name'));
    }
}
