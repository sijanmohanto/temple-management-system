<?php

namespace Tests\Feature\Volunteers;

use App\Models\DutyAssignment;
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

class DutyAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected Event $event;

    protected ServiceCategory $serviceCategory;

    protected Person $activePerson1;

    protected Person $activePerson2;

    protected Person $inactivePerson;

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
        $this->event = Event::create([
            'event_code' => 'EVT-2026-00001',
            'slug' => 'durga-puja-2026',
            'name_en' => 'Sharodiya Durga Puja 2026',
            'name_bn' => 'শারদীয় দুর্গোৎসব ২০২৬',
            'event_category_id' => $category->id,
            'event_year' => 2026,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'status' => Event::STATUS_ACTIVE,
            'created_by' => $this->superAdmin->id,
        ]);

        $this->serviceCategory = ServiceCategory::firstOrFail();

        // Active volunteer 1
        $this->activePerson1 = Person::factory()->create(['name_en' => 'Anil Sharma']);
        VolunteerProfile::create([
            'person_id' => $this->activePerson1->id,
            'registration_date' => now(),
            'service_status' => VolunteerProfile::STATUS_ACTIVE,
        ]);

        // Active volunteer 2
        $this->activePerson2 = Person::factory()->create(['name_en' => 'Sunil Das']);
        VolunteerProfile::create([
            'person_id' => $this->activePerson2->id,
            'registration_date' => now(),
            'service_status' => VolunteerProfile::STATUS_ACTIVE,
        ]);

        // Inactive volunteer
        $this->inactivePerson = Person::factory()->create(['name_en' => 'Rahul Sen']);
        VolunteerProfile::create([
            'person_id' => $this->inactivePerson->id,
            'registration_date' => now(),
            'service_status' => VolunteerProfile::STATUS_INACTIVE,
        ]);
    }

    public function test_can_create_duty_assignment_with_members(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), [
                'event_id' => $this->event->id,
                'service_category_id' => $this->serviceCategory->id,
                'title_en' => 'Prasad Distribution Counter',
                'title_bn' => 'প্রসাদ বিতরণ কাউন্টার',
                'duty_date' => now()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '14:00',
                'location' => 'Main Dining Hall',
                'priority' => 'high',
                'member_ids' => [$this->activePerson1->id, $this->activePerson2->id],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('duty_assignments', [
            'event_id' => $this->event->id,
            'title_en' => 'Prasad Distribution Counter',
            'priority' => 'high',
            'status' => 'scheduled',
        ]);

        $duty = DutyAssignment::where('title_en', 'Prasad Distribution Counter')->firstOrFail();
        $this->assertNotNull($duty->assignment_code);
        $this->assertCount(2, $duty->assignedPeople);
    }

    public function test_duty_assignment_rejects_end_time_before_or_equal_to_start_time(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), [
                'event_id' => $this->event->id,
                'service_category_id' => $this->serviceCategory->id,
                'title_en' => 'Invalid Timing Duty',
                'duty_date' => now()->toDateString(),
                'start_time' => '14:00',
                'end_time' => '10:00',
                'priority' => 'normal',
                'member_ids' => [$this->activePerson1->id],
            ]);

        $response->assertSessionHasErrors('end_time');
    }

    public function test_cannot_assign_inactive_or_suspended_volunteers(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), [
                'event_id' => $this->event->id,
                'service_category_id' => $this->serviceCategory->id,
                'title_en' => 'Kitchen Cleaning Duty',
                'duty_date' => now()->toDateString(),
                'start_time' => '08:00',
                'end_time' => '12:00',
                'priority' => 'normal',
                'member_ids' => [$this->inactivePerson->id],
            ]);

        $response->assertSessionHasErrors('member_ids');
    }

    public function test_detects_schedule_conflict_for_overlapping_shifts(): void
    {
        // First duty: 10:00 - 14:00 for activePerson1
        $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), [
                'event_id' => $this->event->id,
                'service_category_id' => $this->serviceCategory->id,
                'title_en' => 'Shift One',
                'duty_date' => now()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '14:00',
                'priority' => 'normal',
                'member_ids' => [$this->activePerson1->id],
            ]);

        // Second duty: overlaps 12:00 - 16:00 on the same date for activePerson1
        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), [
                'event_id' => $this->event->id,
                'service_category_id' => $this->serviceCategory->id,
                'title_en' => 'Overlapping Shift Two',
                'duty_date' => now()->toDateString(),
                'start_time' => '12:00',
                'end_time' => '16:00',
                'priority' => 'normal',
                'member_ids' => [$this->activePerson1->id],
                'override_conflict' => false,
            ]);

        $response->assertSessionHasErrors('schedule_conflict');

        // With override_conflict = 1, authorized admin can override
        $overrideResponse = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), [
                'event_id' => $this->event->id,
                'service_category_id' => $this->serviceCategory->id,
                'title_en' => 'Authorized Overlapping Shift',
                'duty_date' => now()->toDateString(),
                'start_time' => '12:00',
                'end_time' => '16:00',
                'priority' => 'normal',
                'member_ids' => [$this->activePerson1->id],
                'override_conflict' => true,
            ]);

        $overrideResponse->assertRedirect();
        $this->assertDatabaseHas('duty_assignments', [
            'title_en' => 'Authorized Overlapping Shift',
        ]);
    }

    public function test_can_cancel_duty_assignment_with_reason(): void
    {
        $duty = DutyAssignment::create([
            'assignment_code' => 'DUTY-2026-00099',
            'event_id' => $this->event->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Gate Security Support',
            'duty_date' => now()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '22:00',
            'status' => 'scheduled',
            'priority' => 'normal',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.cancel', $duty->id), [
                'reason' => 'Inclement weather, outdoor shift cancelled',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('duty_assignments', [
            'id' => $duty->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'Inclement weather, outdoor shift cancelled',
        ]);
    }

    public function test_can_complete_duty_assignment_with_notes(): void
    {
        $duty = DutyAssignment::create([
            'assignment_code' => 'DUTY-2026-00100',
            'event_id' => $this->event->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Flower Decoration',
            'duty_date' => now()->toDateString(),
            'start_time' => '07:00',
            'end_time' => '11:00',
            'status' => 'scheduled',
            'priority' => 'normal',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.complete', $duty->id), [
                'completion_notes' => 'Floral garlands and altar completed gracefully.',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('duty_assignments', [
            'id' => $duty->id,
            'status' => 'completed',
            'completion_notes' => 'Floral garlands and altar completed gracefully.',
        ]);
    }

    public function test_schedule_view_renders_cleanly(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.duties.schedule', ['date' => now()->toDateString()]));

        $response->assertOk()
            ->assertViewIs('volunteers.duties.schedule');
    }

    /**
     * ADV-03: 1. Active Event accepted for duty assignment.
     */
    public function test_active_event_accepted_for_duty_assignment(): void
    {
        $activeEvent = Event::create([
            'event_code' => 'EVT-ACT-001',
            'slug' => 'active-event-test',
            'name_en' => 'Active Test Event',
            'event_category_id' => EventCategory::firstOrFail()->id,
            'event_year' => 2026,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'status' => Event::STATUS_ACTIVE,
            'created_by' => $this->superAdmin->id,
        ]);

        $payload = [
            'event_id' => $activeEvent->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Duty on Active Event',
            'duty_date' => now()->toDateString(),
            'start_time' => '13:00',
            'end_time' => '17:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('duty_assignments', [
            'event_id' => $activeEvent->id,
            'title_en' => 'Duty on Active Event',
        ]);
    }

    /**
     * ADV-03: 2. Upcoming Event accepted for duty assignment.
     */
    public function test_upcoming_event_accepted_for_duty_assignment(): void
    {
        $upcomingEvent = Event::create([
            'event_code' => 'EVT-UPC-001',
            'slug' => 'upcoming-event-test',
            'name_en' => 'Upcoming Test Event',
            'event_category_id' => EventCategory::firstOrFail()->id,
            'event_year' => 2026,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'status' => Event::STATUS_UPCOMING,
            'created_by' => $this->superAdmin->id,
        ]);

        $payload = [
            'event_id' => $upcomingEvent->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Duty on Upcoming Event',
            'duty_date' => now()->addDays(10)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('duty_assignments', [
            'event_id' => $upcomingEvent->id,
            'title_en' => 'Duty on Upcoming Event',
        ]);
    }

    /**
     * ADV-03: 3. Completed / Closed Event rejected by backend validation and service layer.
     */
    public function test_completed_or_closed_event_rejected_for_duty_assignment(): void
    {
        $closedEvent = Event::create([
            'event_code' => 'EVT-CLS-001',
            'slug' => 'closed-event-test',
            'name_en' => 'Closed Test Event',
            'event_category_id' => EventCategory::firstOrFail()->id,
            'event_year' => 2026,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(8)->toDateString(),
            'status' => Event::STATUS_CLOSED,
            'created_by' => $this->superAdmin->id,
        ]);

        $payload = [
            'event_id' => $closedEvent->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Duty on Closed Event',
            'duty_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), $payload);

        $response->assertSessionHasErrors(['event_id']);
        $this->assertDatabaseMissing('duty_assignments', [
            'title_en' => 'Duty on Closed Event',
        ]);
    }

    /**
     * ADV-03: 4. Cancelled / Draft Event rejected for duty assignment.
     */
    public function test_draft_or_cancelled_event_rejected_for_duty_assignment(): void
    {
        $draftEvent = Event::create([
            'event_code' => 'EVT-DFT-001',
            'slug' => 'draft-event-test',
            'name_en' => 'Draft Test Event',
            'event_category_id' => EventCategory::firstOrFail()->id,
            'event_year' => 2026,
            'start_date' => now()->addDays(20)->toDateString(),
            'end_date' => now()->addDays(22)->toDateString(),
            'status' => Event::STATUS_DRAFT,
            'created_by' => $this->superAdmin->id,
        ]);

        $payload = [
            'event_id' => $draftEvent->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Duty on Draft Event',
            'duty_date' => now()->addDays(20)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), $payload);

        $response->assertSessionHasErrors(['event_id']);
        $this->assertDatabaseMissing('duty_assignments', [
            'title_en' => 'Duty on Draft Event',
        ]);
    }

    /**
     * ADV-03: 5. Invalid / Non-existent Event ID rejected.
     */
    public function test_invalid_event_id_rejected_for_duty_assignment(): void
    {
        $payload = [
            'event_id' => 999999,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Duty on Invalid Event',
            'duty_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), $payload);

        $response->assertSessionHasErrors(['event_id']);
    }

    /**
     * ADV-03: 6. Directly submitted / tampered Event ID rejected even with conflict override.
     */
    public function test_tampered_ineligible_event_id_rejected_even_with_conflict_override(): void
    {
        $closedEvent = Event::create([
            'event_code' => 'EVT-CLS-002',
            'slug' => 'closed-event-tampered',
            'name_en' => 'Closed Event Tampered',
            'event_category_id' => EventCategory::firstOrFail()->id,
            'event_year' => 2026,
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date' => now()->subDays(3)->toDateString(),
            'status' => Event::STATUS_CLOSED,
            'created_by' => $this->superAdmin->id,
        ]);

        $payload = [
            'event_id' => $closedEvent->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Duty Tampered Event With Override',
            'duty_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
            'override_conflict' => true,
        ];

        $response = $this->actingAs($this->superAdmin)
            ->post(route('volunteers.duties.store'), $payload);

        $response->assertSessionHasErrors(['event_id']);
        $this->assertDatabaseMissing('duty_assignments', [
            'title_en' => 'Duty Tampered Event With Override',
        ]);
    }

    /**
     * ADV-03: 7. Assignment update cannot bypass event eligibility.
     */
    public function test_assignment_update_cannot_bypass_event_eligibility(): void
    {
        $duty = DutyAssignment::create([
            'assignment_code' => 'DUTY-UPD-001',
            'event_id' => $this->event->id, // Active event
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Original Valid Duty',
            'duty_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'status' => 'scheduled',
            'priority' => 'normal',
        ]);

        $closedEvent = Event::create([
            'event_code' => 'EVT-CLS-003',
            'slug' => 'closed-event-update-test',
            'name_en' => 'Closed Event For Update',
            'event_category_id' => EventCategory::firstOrFail()->id,
            'event_year' => 2026,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(8)->toDateString(),
            'status' => Event::STATUS_CLOSED,
            'created_by' => $this->superAdmin->id,
        ]);

        $updatePayload = [
            'event_id' => $closedEvent->id,
            'service_category_id' => $this->serviceCategory->id,
            'title_en' => 'Updated Duty with Closed Event',
            'duty_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'priority' => 'normal',
            'member_ids' => [$this->activePerson1->id],
        ];

        $response = $this->actingAs($this->superAdmin)
            ->put(route('volunteers.duties.update', $duty->id), $updatePayload);

        $response->assertSessionHasErrors(['event_id']);

        // Assert duty assignment still references original active event
        $this->assertEquals($this->event->id, $duty->fresh()->event_id);
        $this->assertEquals('Original Valid Duty', $duty->fresh()->title_en);
    }
}
