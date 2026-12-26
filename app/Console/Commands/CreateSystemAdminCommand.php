<?php

namespace App\Console\Commands;

use App\Models\SystemAdmin;
use App\Services\AuditLogger;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class CreateSystemAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system-admin:create
                            {--name= : Full display name for the System Admin}
                            {--email= : Unique email address for the System Admin}
                            {--password= : Strong initial password (will prompt securely if omitted)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the single System Admin account securely (enforces strict singleton limit)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (SystemAdmin::query()->exists()) {
            $this->error('A System Admin account already exists. Only one System Admin account is permitted.');

            return self::FAILURE;
        }

        $name = $this->option('name') ?: $this->ask('System Admin Name', 'System Administrator');
        $email = $this->option('email') ?: $this->ask('System Admin Email');
        $password = $this->option('password');

        if (! $password) {
            $password = $this->secret('System Admin Password (min 10 characters)');
            $confirm = $this->secret('Confirm Password');

            if ($password !== $confirm) {
                $this->error('Password confirmation does not match.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make([
            'name' => trim((string) $name),
            'email' => strtolower(trim((string) $email)),
            'password' => (string) $password,
        ], [
            'name' => ['required', 'string', 'min:2', 'max:150'],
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

        try {
            $admin = DB::transaction(function () use ($validated) {
                $record = SystemAdmin::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'preferred_locale' => 'en',
                ]);

                AuditLogger::log(
                    'system_admin.account_created',
                    "Initial singleton System Admin account ({$record->email}) provisioned via Artisan CLI.",
                    $record
                );

                return $record;
            });
        } catch (QueryException|RuntimeException $e) {
            $this->error('Failed to create System Admin account: duplicate or singleton constraint violation.');

            return self::FAILURE;
        }

        $this->info("System Admin account created successfully for {$admin->email}.");

        return self::SUCCESS;
    }
}
