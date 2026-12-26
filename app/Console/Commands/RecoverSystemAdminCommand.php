<?php

namespace App\Console\Commands;

use App\Models\SystemAdmin;
use App\Services\AuditLogger;
use App\Services\SystemAdminPasswordResetService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RecoverSystemAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system-admin:recover
                            {--email= : New email address for the System Admin (optional)}
                            {--password= : New recovery password (will prompt securely if omitted)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Secure server-side recovery for the single System Admin account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $admin = SystemAdmin::singleton();
        if (! $admin) {
            $this->error('No System Admin account exists yet. Run php artisan system-admin:create first.');

            return self::FAILURE;
        }

        $email = $this->option('email') ?: $admin->email;
        $password = $this->option('password');

        if (! $password) {
            $password = $this->secret('New System Admin Password (min 10 characters)');
            $confirm = $this->secret('Confirm New Password');

            if ($password !== $confirm) {
                $this->error('Password confirmation does not match.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make([
            'email' => strtolower(trim((string) $email)),
            'password' => (string) $password,
        ], [
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:10'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();

        DB::transaction(function () use ($admin, $validated) {
            $oldEmail = $admin->email;

            $admin->forceFill([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'remember_token' => Str::random(60),
            ])->save();

            DB::table(SystemAdminPasswordResetService::TABLE)
                ->whereIn('email', [$oldEmail, $admin->email])
                ->delete();

            AuditLogger::log(
                'system_admin.account_recovered',
                "System Admin credentials recovered via secure server-side Artisan CLI for {$admin->email}.",
                $admin
            );
        });

        $this->info("System Admin credentials recovered successfully for {$admin->email}.");

        return self::SUCCESS;
    }
}
