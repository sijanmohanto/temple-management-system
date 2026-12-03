<?php

namespace Tests\Feature\Volunteers;

use App\Models\Classification;
use App\Models\DutyAssignment;
use App\Models\DutyAssignmentMember;
use App\Models\DutyAttendance;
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

class VolunteerReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected Person $volunteerPerson;

    protected Event $event;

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
            'event_category_id' => $category->id,
            'event_year' => 2026,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'status' => Event::STATUS_ACTIVE,
            'created_by' => $this->superAdmin->id,
        ]);

        $this->volunteerPerson = Person::factory()->create(['name_en' => 'Tapan Bhattacharjee']);
        $profile = VolunteerProfile::create([
            'person_id' => $this->volunteerPerson->id,
            'registration_date' => now(),
            'service_status' => 'active',
        ]);

        $sevakClass = Classification::where('slug', 'sevak')->firstOrFail();
        $this->volunteerPerson->classifications()->attach($sevakClass->id);

        $duty = DutyAssignment::create([
            'assignment_code' => 'DUTY-2026-00050',
            'event_id' => $this->event->id,
            'service_category_id' => ServiceCategory::firstOrFail()->id,
            'title_en' => 'Morning Aarti Assistance',
            'duty_date' => now()->toDateString(),
            'start_time' => '06:00',
            'end_time' => '08:00',
            'status' => 'completed',
            'priority' => 'normal',
        ]);

        DutyAssignmentMember::create([
            'duty_assignment_id' => $duty->id,
            'person_id' => $this->volunteerPerson->id,
            'role' => 'member',
            'status' => 'assigned',
        ]);

        DutyAttendance::create([
            'duty_assignment_id' => $duty->id,
            'person_id' => $this->volunteerPerson->id,
            'attendance_status' => 'present',
            'check_in_time' => '05:55',
            'check_out_time' => '08:05',
        ]);
    }

    public function test_can_view_summary_report(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.summary'));

        $response->assertOk()
            ->assertViewIs('volunteers.reports.summary')
            ->assertSee('Tapan Bhattacharjee');
    }

    public function test_can_view_event_duties_report(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.events', ['event_id' => $this->event->id]));

        $response->assertOk()
            ->assertViewIs('volunteers.reports.events')
            ->assertSee('Morning Aarti Assistance');
    }

    public function test_can_view_attendance_report(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.attendance'));

        $response->assertOk()
            ->assertViewIs('volunteers.reports.attendance')
            ->assertSee('Tapan Bhattacharjee');
    }

    public function test_can_view_individual_service_history(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.history', ['person_id' => $this->volunteerPerson->id]));

        $response->assertOk()
            ->assertViewIs('volunteers.reports.history')
            ->assertSee('Morning Aarti Assistance')
            ->assertSee('100%'); // 1 present out of 1
    }

    public function test_can_export_summary_report_to_csv(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.export', ['type' => 'summary']));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    /**
     * ADV-02: 1. Five past completed duties with five present/late results.
     */
    public function test_attendance_rate_for_five_past_completed_duties_with_present_and_late(): void
    {
        $person = Person::factory()->create(['name_en' => 'Subir Sen']);
        VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now()->subMonth(),
            'service_status' => 'active',
        ]);

        $category = ServiceCategory::firstOrFail();

        // 3 present, 2 late = 5 past completed duties
        for ($i = 1; $i <= 5; $i++) {
            $duty = DutyAssignment::create([
                'assignment_code' => "DUTY-TEST-00{$i}",
                'event_id' => $this->event->id,
                'service_category_id' => $category->id,
                'title_en' => "Past Completed Duty {$i}",
                'duty_date' => now()->subDays(15 - $i)->toDateString(),
                'start_time' => '08:00',
                'end_time' => '12:00',
                'status' => DutyAssignment::STATUS_COMPLETED,
                'priority' => 'normal',
            ]);

            DutyAssignmentMember::create([
                'duty_assignment_id' => $duty->id,
                'person_id' => $person->id,
                'role' => 'member',
                'status' => 'assigned',
            ]);

            DutyAttendance::create([
                'duty_assignment_id' => $duty->id,
                'person_id' => $person->id,
                'attendance_status' => $i <= 3 ? DutyAttendance::STATUS_PRESENT : DutyAttendance::STATUS_LATE,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.history', ['person_id' => $person->id]));

        $response->assertOk()
            ->assertSee('100%'); // 5 present/late out of 5 eligible duties
    }

    /**
     * ADV-02: 2. Five past duties plus five future scheduled duties.
     * Historical attendance rate must remain completely unaffected by future scheduled duties.
     */
    public function test_attendance_rate_unaffected_by_future_scheduled_duties(): void
    {
        $person = Person::factory()->create(['name_en' => 'Monojit Ghosh']);
        VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now()->subMonth(),
            'service_status' => 'active',
        ]);

        $category = ServiceCategory::firstOrFail();

        // 5 past completed duties (all present)
        for ($i = 1; $i <= 5; $i++) {
            $duty = DutyAssignment::create([
                'assignment_code' => "DUTY-PAST-00{$i}",
                'event_id' => $this->event->id,
                'service_category_id' => $category->id,
                'title_en' => "Past Duty {$i}",
                'duty_date' => now()->subDays(10 - $i)->toDateString(),
                'start_time' => '08:00',
                'end_time' => '12:00',
                'status' => DutyAssignment::STATUS_COMPLETED,
                'priority' => 'normal',
            ]);

            DutyAssignmentMember::create([
                'duty_assignment_id' => $duty->id,
                'person_id' => $person->id,
                'role' => 'member',
                'status' => 'assigned',
            ]);

            DutyAttendance::create([
                'duty_assignment_id' => $duty->id,
                'person_id' => $person->id,
                'attendance_status' => DutyAttendance::STATUS_PRESENT,
            ]);
        }

        // 5 future scheduled duties (scheduled next week, no attendance yet)
        for ($j = 1; $j <= 5; $j++) {
            $futureDuty = DutyAssignment::create([
                'assignment_code' => "DUTY-FUT-00{$j}",
                'event_id' => $this->event->id,
                'service_category_id' => $category->id,
                'title_en' => "Future Duty {$j}",
                'duty_date' => now()->addDays(5 + $j)->toDateString(),
                'start_time' => '10:00',
                'end_time' => '14:00',
                'status' => DutyAssignment::STATUS_SCHEDULED,
                'priority' => 'normal',
            ]);

            DutyAssignmentMember::create([
                'duty_assignment_id' => $futureDuty->id,
                'person_id' => $person->id,
                'role' => 'member',
                'status' => 'assigned',
            ]);
        }

        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.history', ['person_id' => $person->id]));

        $response->assertOk()
            ->assertSee('10') // Total assigned lifetime duties: 10
            ->assertSee('100%'); // Rate remains 100% (5/5 eligible), NOT 50% (5/10)!
    }

    /**
     * ADV-02: 3. Cancelled duties must be excluded from both numerator and denominator.
     */
    public function test_attendance_rate_excludes_cancelled_duties(): void
    {
        $person = Person::factory()->create(['name_en' => 'Biplob Roy']);
        VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now()->subMonth(),
            'service_status' => 'active',
        ]);

        $category = ServiceCategory::firstOrFail();

        // 1 completed past duty (present)
        $duty1 = DutyAssignment::create([
            'assignment_code' => 'DUTY-CANC-001',
            'event_id' => $this->event->id,
            'service_category_id' => $category->id,
            'title_en' => 'Completed Duty',
            'duty_date' => now()->subDays(3)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'status' => DutyAssignment::STATUS_COMPLETED,
            'priority' => 'normal',
        ]);
        DutyAssignmentMember::create([
            'duty_assignment_id' => $duty1->id,
            'person_id' => $person->id,
            'role' => 'member',
            'status' => 'assigned',
        ]);
        DutyAttendance::create([
            'duty_assignment_id' => $duty1->id,
            'person_id' => $person->id,
            'attendance_status' => DutyAttendance::STATUS_PRESENT,
        ]);

        // 2 cancelled duties
        for ($c = 1; $c <= 2; $c++) {
            $cancelledDuty = DutyAssignment::create([
                'assignment_code' => 'DUTY-CANC-00'.($c + 1),
                'event_id' => $this->event->id,
                'service_category_id' => $category->id,
                'title_en' => "Cancelled Duty {$c}",
                'duty_date' => now()->subDays($c)->toDateString(),
                'start_time' => '14:00',
                'end_time' => '18:00',
                'status' => DutyAssignment::STATUS_CANCELLED,
                'priority' => 'normal',
                'cancellation_reason' => 'Event shifted',
            ]);
            DutyAssignmentMember::create([
                'duty_assignment_id' => $cancelledDuty->id,
                'person_id' => $person->id,
                'role' => 'member',
                'status' => 'assigned',
            ]);
        }

        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.history', ['person_id' => $person->id]));

        $response->assertOk()
            ->assertSee('100%'); // 1 present out of 1 eligible (cancelled duties excluded)
    }

    /**
     * ADV-02: 4. Absent and Excused attendances count in denominator, but not in present/late numerator.
     */
    public function test_attendance_rate_counts_absent_and_excused_in_denominator_only(): void
    {
        $person = Person::factory()->create(['name_en' => 'Debabrata Pal']);
        VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now()->subMonth(),
            'service_status' => 'active',
        ]);

        $category = ServiceCategory::firstOrFail();

        // 5 duties: 2 Present, 1 Late, 1 Absent, 1 Excused
        // Numerator = 2 + 1 = 3. Denominator = 5. Rate = 60.0%
        $statuses = [
            DutyAttendance::STATUS_PRESENT,
            DutyAttendance::STATUS_PRESENT,
            DutyAttendance::STATUS_LATE,
            DutyAttendance::STATUS_ABSENT,
            DutyAttendance::STATUS_EXCUSED,
        ];

        foreach ($statuses as $idx => $status) {
            $duty = DutyAssignment::create([
                'assignment_code' => 'DUTY-MIX-'.($idx + 1),
                'event_id' => $this->event->id,
                'service_category_id' => $category->id,
                'title_en' => "Mixed Attendance Duty {$idx}",
                'duty_date' => now()->subDays(10 - $idx)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '13:00',
                'status' => DutyAssignment::STATUS_COMPLETED,
                'priority' => 'normal',
            ]);

            DutyAssignmentMember::create([
                'duty_assignment_id' => $duty->id,
                'person_id' => $person->id,
                'role' => 'member',
                'status' => 'assigned',
            ]);

            DutyAttendance::create([
                'duty_assignment_id' => $duty->id,
                'person_id' => $person->id,
                'attendance_status' => $status,
            ]);
        }

        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.history', ['person_id' => $person->id]));

        $response->assertOk()
            ->assertSee('60%'); // 3 (2 present + 1 late) out of 5 eligible = 60.0%
    }

    /**
     * ADV-02: 5. Zero eligible duties handled safely and displays N/A.
     */
    public function test_attendance_rate_with_zero_eligible_duties_displays_na(): void
    {
        $person = Person::factory()->create(['name_en' => 'New Volunteer No Past Duties']);
        VolunteerProfile::create([
            'person_id' => $person->id,
            'registration_date' => now(),
            'service_status' => 'active',
        ]);

        $category = ServiceCategory::firstOrFail();

        // Assign only future scheduled duties (none completed, none past)
        $futureDuty = DutyAssignment::create([
            'assignment_code' => 'DUTY-FUT-ONLY-1',
            'event_id' => $this->event->id,
            'service_category_id' => $category->id,
            'title_en' => 'Future Only Duty',
            'duty_date' => now()->addDays(10)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'status' => DutyAssignment::STATUS_SCHEDULED,
            'priority' => 'normal',
        ]);

        DutyAssignmentMember::create([
            'duty_assignment_id' => $futureDuty->id,
            'person_id' => $person->id,
            'role' => 'member',
            'status' => 'assigned',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('volunteers.reports.history', ['person_id' => $person->id]));

        $response->assertOk()
            ->assertSee('N/A'); // Safely displays N/A for 0 eligible duties
    }
}
