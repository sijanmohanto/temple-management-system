<?php

namespace Tests\Feature\SystemAdmin;

use App\Mail\SystemAdminPasswordResetMail;
use App\Models\AuditLog;
use App\Models\SystemAdmin;
use App\Models\User;
use App\Services\SystemAdminPasswordResetService;
use Database\Seeders\RoleAndPermissionSeeder;
use Database\Seeders\SystemAdminFoundationSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class SystemAdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected SystemAdmin $systemAdmin;

    protected string $plainPassword = 'SysAdmin#Secure2026!';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(SystemAdminFoundationSeeder::class);

        $this->systemAdmin = SystemAdmin::create([
            'name' => 'Central System Administrator',
            'email' => 'sysadmin@temple.local',
            'password' => Hash::make($this->plainPassword),
            'preferred_locale' => 'en',
        ]);
    }

    public function test_2090_login_screen_renders_without_any_registration_link_or_route(): void
    {
        $response = $this->get('/2090');

        $response->assertOk();
        $response->assertSee(__('system_admin.login_title'));
        $response->assertSee(__('system_admin.forgot_password_link'));
        $response->assertDontSee('register');

        $this->assertFalse(Route::has('register'));
        $this->assertFalse(Route::has('system_admin.register'));
        $this->get('/2090/register')->assertNotFound();
        $this->get('/system-admin/register')->assertNotFound();
    }

    public function test_system_admin_can_authenticate_and_logout_invalidating_session(): void
    {
        $loginResponse = $this->post('/2090', [
            'email' => 'sysadmin@temple.local',
            'password' => $this->plainPassword,
        ]);

        $loginResponse->assertRedirect(route('system_admin.dashboard'));
        $this->assertAuthenticatedAs($this->systemAdmin, 'system_admin');
        $this->assertDatabaseHas('audit_logs', [
            'system_admin_id' => $this->systemAdmin->id,
            'actor_type' => 'system_admin',
            'action' => 'system_admin.auth.login',
        ]);

        // Dashboard renders real metrics
        $dashResponse = $this->actingAs($this->systemAdmin, 'system_admin')
            ->get(route('system_admin.dashboard'));
        $dashResponse->assertOk();
        $dashResponse->assertSee(__('system_admin.dashboard_title'));

        // Logout invalidates session
        $logoutResponse = $this->actingAs($this->systemAdmin, 'system_admin')
            ->post(route('system_admin.logout'));

        $logoutResponse->assertRedirect(route('system_admin.login'));
        $this->assertGuest('system_admin');

        $this->get(route('system_admin.dashboard'))
            ->assertRedirect(route('system_admin.login'));
    }

    public function test_invalid_credentials_are_rejected_and_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $resp = $this->post('/2090', [
                'email' => 'sysadmin@temple.local',
                'password' => 'WrongPassword123',
            ]);
            $resp->assertSessionHasErrors('email');
            $this->assertGuest('system_admin');
        }

        // 6th attempt hits rate limiter
        $throttled = $this->post('/2090', [
            'email' => 'sysadmin@temple.local',
            'password' => $this->plainPassword,
        ]);
        $throttled->assertSessionHasErrors('email');
        $this->assertGuest('system_admin');
    }

    public function test_normal_portal_users_cannot_login_at_2090_or_access_system_admin_routes(): void
    {
        $roles = ['super_admin', 'temple_admin', 'treasurer', 'devotee', 'committee_member'];

        foreach ($roles as $roleSlug) {
            $user = User::factory()->create([
                'email' => "{$roleSlug}@temple.local",
                'password' => Hash::make('PortalPass@123'),
                'status' => 'active',
            ]);
            $user->assignRole($roleSlug);

            // Cannot login via /2090
            $this->post('/2090', [
                'email' => "{$roleSlug}@temple.local",
                'password' => 'PortalPass@123',
            ])->assertSessionHasErrors('email');
            $this->assertGuest('system_admin');

            // Even when authenticated on web guard, cannot reach system-admin routes
            $this->actingAs($user, 'web')
                ->get(route('system_admin.dashboard'))
                ->assertRedirect(route('system_admin.login'));

            $this->actingAs($user, 'web')
                ->get(route('system_admin.settings.edit'))
                ->assertRedirect(route('system_admin.login'));

            $this->actingAs($user, 'web')
                ->getJson(route('system_admin.dashboard'))
                ->assertStatus(401);
        }
    }

    public function test_single_system_admin_account_is_strictly_enforced_at_application_command_and_database_levels(): void
    {
        // 1. Model-level enforcement
        $modelException = false;
        try {
            SystemAdmin::create([
                'name' => 'Duplicate Admin',
                'email' => 'dup@temple.local',
                'password' => Hash::make('AnotherPass123!'),
            ]);
        } catch (RuntimeException $e) {
            $modelException = true;
        }
        $this->assertTrue($modelException, 'Model must block duplicate SystemAdmin creation.');

        // 2. Artisan CLI enforcement
        $this->artisan('system-admin:create', [
            '--name' => 'Second Admin',
            '--email' => 'second@temple.local',
            '--password' => 'StrongPass123!',
        ])->assertExitCode(1);

        // 3. Raw DB-level singleton constraint enforcement (simulating concurrent race bypassing Eloquent)
        $dbException = false;
        try {
            DB::table('system_admins')->insert([
                'singleton_key' => SystemAdmin::SINGLETON_KEY,
                'name' => 'Concurrent Race Admin',
                'email' => 'race@temple.local',
                'password' => Hash::make('RacePass123!'),
                'preferred_locale' => 'en',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (QueryException $e) {
            $dbException = true;
        }
        $this->assertTrue($dbException, 'Database unique singleton constraint must prevent concurrent duplicates.');
        $this->assertEquals(1, SystemAdmin::count());
    }

    public function test_artisan_recover_command_updates_credentials_securely(): void
    {
        $this->artisan('system-admin:recover', [
            '--email' => 'recovered@temple.local',
            '--password' => 'Recovered#2026!',
        ])->assertExitCode(0);

        $this->assertEquals('recovered@temple.local', SystemAdmin::singleton()->email);

        $this->post('/2090', [
            'email' => 'recovered@temple.local',
            'password' => 'Recovered#2026!',
        ])->assertRedirect(route('system_admin.dashboard'));
    }

    public function test_forgot_password_workflow_enforces_generic_response_expiry_and_single_use_tokens(): void
    {
        Mail::fake();

        // Arbitrary non-matching email still returns generic success without sending mail
        $this->post(route('system_admin.password.email'), [
            'email' => 'nobody@example.com',
        ])->assertSessionHas('status', __('system_admin.reset_link_sent_generic'));
        Mail::assertNothingSent();

        // Valid System Admin email sends reset mail with single-use token
        $this->post(route('system_admin.password.email'), [
            'email' => 'sysadmin@temple.local',
        ])->assertSessionHas('status', __('system_admin.reset_link_sent_generic'));

        $capturedUrl = null;
        Mail::assertSent(SystemAdminPasswordResetMail::class, function (SystemAdminPasswordResetMail $mail) use (&$capturedUrl) {
            $capturedUrl = $mail->resetUrl;

            return $mail->hasTo('sysadmin@temple.local');
        });

        $this->assertNotNull($capturedUrl);
        $parsed = parse_url($capturedUrl);
        $segments = explode('/', trim($parsed['path'], '/'));
        $token = end($segments);

        // Verify raw token is NOT logged in audit logs
        $auditPayloads = AuditLog::pluck('description')->implode(' ');
        $this->assertStringNotContainsString($token, $auditPayloads);

        // Expired token (> 30 min) is rejected
        DB::table(SystemAdminPasswordResetService::TABLE)
            ->where('email', 'sysadmin@temple.local')
            ->update(['created_at' => now()->subMinutes(45)]);

        $this->post(route('system_admin.password.update'), [
            'token' => $token,
            'email' => 'sysadmin@temple.local',
            'password' => 'NewSysAdminPass#99',
            'password_confirmation' => 'NewSysAdminPass#99',
        ])->assertSessionHasErrors('token');

        // Request a fresh reset link and reset password cleanly
        $this->post(route('system_admin.password.email'), [
            'email' => 'sysadmin@temple.local',
        ]);
        $freshUrl = null;
        Mail::assertSent(SystemAdminPasswordResetMail::class, function (SystemAdminPasswordResetMail $mail) use (&$freshUrl) {
            $freshUrl = $mail->resetUrl;

            return true;
        });
        $freshSegments = explode('/', trim(parse_url($freshUrl)['path'], '/'));
        $freshToken = end($freshSegments);

        $this->post(route('system_admin.password.update'), [
            'token' => $freshToken,
            'email' => 'sysadmin@temple.local',
            'password' => 'FreshSysAdminPass#2026',
            'password_confirmation' => 'FreshSysAdminPass#2026',
        ])->assertRedirect(route('system_admin.login'));

        // Token is deleted and cannot be reused
        $this->assertDatabaseMissing(SystemAdminPasswordResetService::TABLE, ['email' => 'sysadmin@temple.local']);
        $this->post(route('system_admin.password.update'), [
            'token' => $freshToken,
            'email' => 'sysadmin@temple.local',
            'password' => 'ReuseAttempt#2026',
            'password_confirmation' => 'ReuseAttempt#2026',
        ])->assertSessionHasErrors('token');

        // Login succeeds with new password
        $this->post('/2090', [
            'email' => 'sysadmin@temple.local',
            'password' => 'FreshSysAdminPass#2026',
        ])->assertRedirect(route('system_admin.dashboard'));
    }

    public function test_system_admin_profile_and_password_can_be_updated(): void
    {
        $this->actingAs($this->systemAdmin, 'system_admin')
            ->put(route('system_admin.profile.update'), [
                'name' => 'Updated Central Admin',
                'email' => 'updated.sysadmin@temple.local',
                'preferred_locale' => 'bn',
            ])->assertRedirect(route('system_admin.profile.edit'));

        $this->assertDatabaseHas('system_admins', [
            'id' => $this->systemAdmin->id,
            'name' => 'Updated Central Admin',
            'email' => 'updated.sysadmin@temple.local',
            'preferred_locale' => 'bn',
        ]);

        // Wrong current password rejected
        $this->actingAs($this->systemAdmin->fresh(), 'system_admin')
            ->put(route('system_admin.profile.password.update'), [
                'current_password' => 'WrongPass!',
                'password' => 'UpdatedPass#2026',
                'password_confirmation' => 'UpdatedPass#2026',
            ])->assertSessionHasErrors('current_password');

        // Correct current password succeeds
        $this->actingAs($this->systemAdmin->fresh(), 'system_admin')
            ->put(route('system_admin.profile.password.update'), [
                'current_password' => $this->plainPassword,
                'password' => 'UpdatedPass#2026',
                'password_confirmation' => 'UpdatedPass#2026',
            ])->assertRedirect(route('system_admin.profile.edit'));

        $this->assertTrue(Hash::check('UpdatedPass#2026', $this->systemAdmin->fresh()->password));
    }

    public function test_2090_login_always_redirects_to_system_admin_dashboard_even_when_web_intended_url_exists(): void
    {
        // Simulate a prior unauthenticated visit to a web-guard route setting url.intended
        $this->get('/dashboard')->assertRedirect(route('login'));

        $response = $this->post('/2090', [
            'email' => 'sysadmin@temple.local',
            'password' => $this->plainPassword,
        ]);

        $response->assertRedirect(route('system_admin.dashboard'));
        $this->assertAuthenticatedAs($this->systemAdmin, 'system_admin');
        $this->get(route('system_admin.dashboard'))->assertOk();
    }
}
