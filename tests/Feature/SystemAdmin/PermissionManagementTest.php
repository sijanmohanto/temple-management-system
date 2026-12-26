<?php

namespace Tests\Feature\SystemAdmin;

use App\Models\Permission;
use App\Models\Person;
use App\Models\SystemAdmin;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SystemAdminFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected SystemAdmin $systemAdmin;

    protected User $superAdmin;

    protected User $treasurer;

    protected User $committee;

    protected User $devotee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(SystemAdminFoundationSeeder::class);

        $this->systemAdmin = SystemAdmin::create([
            'name' => 'Central System Admin',
            'email' => 'sysadmin@temple.local',
            'password' => Hash::make('SysAdmin#Secure2026!'),
        ]);

        $this->superAdmin = User::factory()->create(['status' => 'active']);
        $this->superAdmin->assignRole('super_admin');

        $this->treasurer = User::factory()->create(['status' => 'active']);
        $this->treasurer->assignRole('treasurer');

        $this->committee = User::factory()->create(['status' => 'active']);
        $this->committee->assignRole('committee_member');

        $person = Person::create([
            'person_code' => 'DEV-77001',
            'name_en' => 'Devotee Permissions',
            'phone' => '01777000111',
            'status' => 'active',
            'created_by' => $this->superAdmin->id,
            'updated_by' => $this->superAdmin->id,
        ]);

        $this->devotee = User::factory()->create([
            'status' => 'active',
            'person_id' => $person->id,
        ]);
        $this->devotee->assignRole('devotee');
    }

    public function test_system_admin_can_register_new_permission_and_reject_invalid_or_duplicate_keys(): void
    {
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->post(route('system_admin.permissions.store'), [
                'name_en' => 'Export Annual Audit',
                'name_bn' => 'বার্ষিক অডিট এক্সপোর্ট',
                'slug' => 'export_annual_audit',
                'module' => 'finance',
                'description_en' => 'Export comprehensive annual audit bundle',
                'is_active' => 1,
            ])->assertRedirect(route('system_admin.permissions.index'));

        $this->assertDatabaseHas('permissions', [
            'slug' => 'export_annual_audit',
            'module' => 'finance',
            'is_active' => true,
        ]);

        // Newly created permission appears in portal assignment screen
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->get(route('system_admin.portal-permissions.index', 'treasurer'))
            ->assertOk()
            ->assertSee('export_annual_audit');

        // Duplicate slug rejected
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->post(route('system_admin.permissions.store'), [
                'name_en' => 'Duplicate Key',
                'slug' => 'export_annual_audit',
                'module' => 'finance',
            ])->assertSessionHasErrors('slug');

        // Invalid slug format rejected
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->post(route('system_admin.permissions.store'), [
                'name_en' => 'Bad Key',
                'slug' => 'Invalid Key With Spaces!',
                'module' => 'finance',
            ])->assertSessionHasErrors('slug');

        // Newly registered permission is denied until enabled for a portal
        $this->assertFalse($this->treasurer->fresh()->hasPermission('export_annual_audit'));
        $this->assertFalse($this->superAdmin->fresh()->hasPermission('export_annual_audit'));
    }

    public function test_portal_wise_permissions_are_independent_and_enforced_on_routes_and_ajax(): void
    {
        $viewFinancePerm = Permission::where('slug', 'view_finance_dashboard')->firstOrFail();

        // Disable view_finance_dashboard ONLY for committee portal
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'committee'), [
                'permission_id' => $viewFinancePerm->id,
                'enabled' => false,
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'enabled' => false]);

        // Committee member loses access (403)
        $this->actingAs($this->committee->fresh(), 'web')
            ->get(route('finance.dashboard'))
            ->assertForbidden();

        // Treasurer still retains independent access
        $this->actingAs($this->treasurer->fresh(), 'web')
            ->get(route('finance.dashboard'))
            ->assertOk();

        // Re-enable for committee
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'committee'), [
                'permission_id' => $viewFinancePerm->id,
                'enabled' => true,
            ])->assertOk();

        $this->actingAs($this->committee->fresh(), 'web')
            ->get(route('finance.dashboard'))
            ->assertOk();
    }

    public function test_disabling_admin_permission_blocks_super_admin_on_direct_route_and_ajax(): void
    {
        $viewPeoplePerm = Permission::where('slug', 'view_people')->firstOrFail();

        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'admin'), [
                'permission_id' => $viewPeoplePerm->id,
                'enabled' => false,
            ])->assertOk();

        // Direct route blocked
        $this->actingAs($this->superAdmin->fresh(), 'web')
            ->get(route('people.index'))
            ->assertForbidden();

        // AJAX endpoint blocked with JSON 403
        $this->actingAs($this->superAdmin->fresh(), 'web')
            ->getJson(route('people.search', ['q' => 'test']))
            ->assertStatus(403);

        // Sidebar hides People menu
        $this->actingAs($this->superAdmin->fresh(), 'web')
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('people.index'));
    }

    public function test_disabling_devotee_permission_blocks_devotee_routes_and_central_deactivation_blocks_all(): void
    {
        $complaintsPerm = Permission::where('slug', 'manage_devotee_complaints')->firstOrFail();

        // Disable for devotee portal
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'devotee'), [
                'permission_id' => $complaintsPerm->id,
                'enabled' => false,
            ])->assertOk();

        $this->actingAs($this->devotee->fresh(), 'web')
            ->get(route('public.complaints.index'))
            ->assertForbidden();

        $this->actingAs($this->devotee->fresh(), 'web')
            ->post(route('public.complaints.store'), [
                'complaint_type' => 'other',
                'description' => 'Should be blocked by permission middleware.',
            ])->assertForbidden();

        // Central permission deactivation (view_events) blocks every portal
        $viewEventsPerm = Permission::where('slug', 'view_events')->firstOrFail();
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.permissions.toggle-status', $viewEventsPerm), [
                'is_active' => false,
            ])->assertOk();

        $this->actingAs($this->superAdmin->fresh(), 'web')
            ->get(route('events.index'))
            ->assertForbidden();

        $this->actingAs($this->treasurer->fresh(), 'web')
            ->get(route('events.index'))
            ->assertForbidden();
    }

    public function test_hierarchical_portal_permissions_screen_and_parent_child_bulk_toggle_work(): void
    {
        $screen = $this->actingAs($this->systemAdmin, 'system_admin')
            ->get(route('system_admin.portal-permissions.index', 'admin'));

        $screen->assertOk();
        $screen->assertSee(__('system_admin.parent_permission_badge'));
        $screen->assertSee(__('system_admin.child_permission_badge'));
        $screen->assertSee(__('system_admin.module_master_toggle'));

        $viewEvents = Permission::where('slug', 'view_events')->firstOrFail();
        $manageEvents = Permission::where('slug', 'manage_events')->firstOrFail();
        $closeEvents = Permission::where('slug', 'close_events')->firstOrFail();

        // Bulk disable parent + children for admin portal
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'admin'), [
                'permission_ids' => [$viewEvents->id, $manageEvents->id, $closeEvents->id],
                'enabled' => false,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'enabled' => false,
                'count' => 3,
            ]);

        $freshAdmin = $this->superAdmin->fresh();
        $this->assertFalse($freshAdmin->hasPermission('view_events'));
        $this->assertFalse($freshAdmin->hasPermission('manage_events'));
        $this->assertFalse($freshAdmin->hasPermission('close_events'));

        // Bulk re-enable parent + children
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'admin'), [
                'permission_ids' => [$viewEvents->id, $manageEvents->id, $closeEvents->id],
                'enabled' => true,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'enabled' => true,
                'count' => 3,
            ]);

        $freshAdmin = $this->superAdmin->fresh();
        $this->assertTrue($freshAdmin->hasPermission('view_events'));
        $this->assertTrue($freshAdmin->hasPermission('manage_events'));
        $this->assertTrue($freshAdmin->hasPermission('close_events'));
    }
}
