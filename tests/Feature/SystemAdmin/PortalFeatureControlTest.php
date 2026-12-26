<?php

namespace Tests\Feature\SystemAdmin;

use App\Models\Permission;
use App\Models\Person;
use App\Models\PortalFeature;
use App\Models\SystemAdmin;
use App\Models\User;
use Database\Seeders\ChartOfAccountsSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SystemAdminFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalFeatureControlTest extends TestCase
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
        $this->seed(ChartOfAccountsSeeder::class);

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
            'person_code' => 'DEV-88001',
            'name_en' => 'Devotee Feature Test',
            'phone' => '01788000111',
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

    public function test_disabling_parent_feature_hides_sidebar_menu_and_blocks_direct_and_ajax_routes(): void
    {
        $volunteersParent = PortalFeature::where('feature_key', 'volunteers')->firstOrFail();

        // Disable Sevak & Volunteer Management parent menu ONLY for Admin portal
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portals.toggle', 'admin'), [
                'feature_id' => $volunteersParent->id,
                'enabled' => false,
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'enabled' => false]);

        // Sidebar hides entire Volunteers menu & submenus for Admin
        $dashResp = $this->actingAs($this->superAdmin, 'web')->get(route('dashboard'));
        $dashResp->assertOk();
        $dashResp->assertDontSee('#menuVolunteers', false);
        $dashResp->assertDontSee(route('volunteers.index'));
        $dashResp->assertDontSee(route('volunteers.duties.index'));

        // Direct route access blocked for Admin (parent inheritance)
        $this->actingAs($this->superAdmin, 'web')
            ->get(route('volunteers.index'))
            ->assertForbidden();
        $this->actingAs($this->superAdmin, 'web')
            ->get(route('volunteers.duties.schedule'))
            ->assertForbidden();

        // AJAX endpoint blocked with 403 JSON
        $this->actingAs($this->superAdmin, 'web')
            ->getJson(route('volunteers.active.search', ['q' => 'test']))
            ->assertStatus(403);

        // Treasurer portal remains unaffected because toggle is portal-independent
        $this->actingAs($this->treasurer, 'web')
            ->get(route('volunteers.index'))
            ->assertOk();
    }

    public function test_disabling_submenu_feature_blocks_specific_submenu_without_breaking_sibling_features(): void
    {
        $expensesFeature = PortalFeature::where('feature_key', 'finance.expenses')->firstOrFail();

        // Disable Expenses submenu for Treasurer portal
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portals.toggle', 'treasurer'), [
                'feature_id' => $expensesFeature->id,
                'enabled' => false,
            ])->assertOk();

        // Treasurer sidebar keeps Finance parent & Transfers, hides Expenses submenu
        $treasurerDash = $this->actingAs($this->treasurer, 'web')->get(route('dashboard'));
        $treasurerDash->assertOk();
        $treasurerDash->assertDontSee('#menuFinanceExpenses', false);
        $treasurerDash->assertSee('#menuFinanceTransfers', false);

        // Direct route to Expenses blocked for Treasurer
        $this->actingAs($this->treasurer, 'web')
            ->get(route('finance.expenses.index'))
            ->assertForbidden();

        // Sibling feature (Transfers) still works
        $this->actingAs($this->treasurer, 'web')
            ->get(route('finance.transfers.index'))
            ->assertOk();
    }

    public function test_devotee_feature_toggle_controls_both_sidebar_public_header_and_routes(): void
    {
        $complaintsFeature = PortalFeature::where('feature_key', 'devotee_portal.complaints')->firstOrFail();

        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portals.toggle', 'devotee'), [
                'feature_id' => $complaintsFeature->id,
                'enabled' => false,
            ])->assertOk();

        // Hidden in Devotee sidebar
        $this->actingAs($this->devotee, 'web')
            ->get(route('devotee.dashboard'))
            ->assertOk()
            ->assertDontSee('#menuDevoteeComplaints', false);

        // Hidden in Public layout top navbar for authenticated devotee
        $this->actingAs($this->devotee, 'web')
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('public.complaints.index'));

        // Direct route blocked
        $this->actingAs($this->devotee, 'web')
            ->get(route('public.complaints.index'))
            ->assertForbidden();
    }

    public function test_enabling_feature_restores_availability_without_bypassing_permissions(): void
    {
        $budgetsFeature = PortalFeature::where('feature_key', 'procurement.budgets')->firstOrFail();
        $viewBudgetsPerm = Permission::where('slug', 'view_budgets')->firstOrFail();

        // Disable both feature and permission for Committee portal
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portals.toggle', 'committee'), [
                'feature_id' => $budgetsFeature->id,
                'enabled' => false,
            ])->assertOk();

        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'committee'), [
                'permission_id' => $viewBudgetsPerm->id,
                'enabled' => false,
            ])->assertOk();

        // Re-enable feature ONLY while permission stays OFF
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portals.toggle', 'committee'), [
                'feature_id' => $budgetsFeature->id,
                'enabled' => true,
            ])->assertOk();

        // Feature is enabled, but missing permission still enforces 403!
        $this->actingAs($this->committee->fresh(), 'web')
            ->get(route('procurement.budgets.index'))
            ->assertForbidden();

        // Now enable permission -> access restored!
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->postJson(route('system_admin.portal-permissions.toggle', 'committee'), [
                'permission_id' => $viewBudgetsPerm->id,
                'enabled' => true,
            ])->assertOk();

        $this->actingAs($this->committee->fresh(), 'web')
            ->get(route('procurement.budgets.index'))
            ->assertOk();
    }
}
