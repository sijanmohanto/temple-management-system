<?php

namespace Tests\Feature\Volunteers;

use App\Models\DutyAssignment;
use App\Models\DutyAssignmentMember;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Person;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\VolunteerProfile;
use Database\Seeders\ClassificationSeeder;
use Database\Seeders\EventCategorySeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\ServiceCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DutyAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected DutyAssignment $duty;

    protected Person $person1;

    protected Person $person2;

    protected Person $unassignedPerson;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(ClassificationSeeder::class);
        $this->seed(EventCategorySeeder::class);
        $this->seed(ServiceCategorySeeder::class);

        $this->superAdmin = User::factory()->create();
        $this->superAdmin->assignRole('super_admin');

        $category = EventCategory::firstOrFail();
        $event = Event::create([
            'event_code' => 'EVT-2026-00001',
            'slug' => 'durga-puja-2026',
            'name_en' => 'Sharodiya Durga Puja 2026',
            'event_category_id' => $category->id,
            'event_year' => 2026,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'status' => Event::STATUS_ACTIVE,
            'created_by' => $this->superAdmin->id,
        ]);

        $serviceCat = ServiceCategory::firstOrFail();

        $this->person1 = Person::factory()->create(['name_en' => 'Pritam Ray']);
        VolunteerProfile::create(['person_id' => $this->person1->id, 'registration_date' => now(), 'service_status' => 'active']);

        $this->person2 = Person::factory()->create(['name_en' => 'Debashis Roy']);
        VolunteerProfile::create(['person_id' => $this->person2->id, 'registration_date' => now(), 'service_status' => 'active']);

        $this->unassignedPerson = Person::factory()->create(['name_en' => 'Gouranga Das']);
        VolunteerProfile::create(['person_id' => $this->unassignedPerson->id, 'registration_date' => now(), 'service_status' => 'active']);

        $this->duty = DutyAssignment::create([
            'assignment_code' => 'DUTY-2026-00010',
            'event_id' => $event->id,
            'service_category_id' => $serviceCat->id,
            'title_en' => 'Bhog Distribution Line',
            'duty_date' => now()->toDateString(),
            'start_time' => '12:00',
            'end_time' => '15:00',
            'status' => 'scheduled',
            'priority' => 'normal',
        ]);

        DutyAssignmentMember::create([
            'duty_assignment_id' => $this->duty->id,
            'person_id' => $this->person1->id,
            'role' => 'member',
            'status' => 'assigned',
        ]);

        DutyAssignmentMember::create([
            'duty_assignment_id' => $this->duty->id,
            'person_id' => $this->person2->id,
            'role' => 'member',
            'status' => 'assigned',
        ]);
    }

    public function test_can_record_bulk_attendance_for_duty_members(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.attendance.store', $this->duty->id), [
                'records' => [
                    [
                        'person_id' => $this->person1->id,
                        'attendance_status' => 'present',
                        'check_in_time' => '11:55',
                        'check_out_time' => '15:10',
                        'remarks' => 'Served dedicatedly',
                    ],
                    [
                        'person_id' => $this->person2->id,
                        'attendance_status' => 'late',
                        'check_in_time' => '12:45',
                        'check_out_time' => '15:00',
                        'remarks' => 'Traffic delay',
                    ],
                ],
            ]);

        $response->assertRedirect(route('volunteers.duties.show', $this->duty->id));

        $this->assertDatabaseHas('duty_attendances', [
            'duty_assignment_id' => $this->duty->id,
            'person_id' => $this->person1->id,
            'attendance_status' => 'present',
            'check_in_time' => '11:55',
        ]);

        $this->assertDatabaseHas('duty_attendances', [
            'duty_assignment_id' => $this->duty->id,
            'person_id' => $this->person2->id,
            'attendance_status' => 'late',
            'check_in_time' => '12:45',
        ]);
    }

    public function test_attendance_service_ignores_unassigned_persons(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('volunteers.attendance.store', $this->duty->id), [
                'records' => [
                    [
                        'person_id' => $this->unassignedPerson->id,
                        'attendance_status' => 'present',
                    ],
                ],
            ]);

        $this->assertDatabaseMissing('duty_attendances', [
            'duty_assignment_id' => $this->duty->id,
            'person_id' => $this->unassignedPerson->id,
        ]);
    }

    public function test_quick_single_attendance_ajax_endpoint_updates_state(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->postJson(route('volunteers.attendance.quick', $this->duty->id), [
                'person_id' => $this->person1->id,
                'attendance_status' => 'excused',
                'remarks' => 'Prior medical excuse approved',
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'excused',
            ]);

        $this->assertDatabaseHas('duty_attendances', [
            'duty_assignment_id' => $this->duty->id,
            'person_id' => $this->person1->id,
            'attendance_status' => 'excused',
        ]);
    }

    public function test_cannot_record_attendance_for_cancelled_duty(): void
    {
        $this->duty->update(['status' => 'cancelled']);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.attendance.sheet', $this->duty->id));

        $response->assertRedirect(route('volunteers.duties.show', $this->duty->id));
    }
}
