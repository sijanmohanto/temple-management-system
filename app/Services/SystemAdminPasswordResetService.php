<?php

namespace App\Services;

use App\Mail\SystemAdminPasswordResetMail;
use App\Models\SystemAdmin;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SystemAdminPasswordResetService
{
    public const EXPIRE_MINUTES = 30;

    public const TABLE = 'system_admin_password_reset_tokens';

    /**
     * Request a password reset link safely without disclosing account existence.
     *
     * @throws ValidationException
     */
    public function sendResetLink(string $email, string $ip): void
    {
        $normalizedEmail = strtolower(trim($email));
        $throttleKey = 'system-admin-reset:'.Str::lower($normalizedEmail).'|'.$ip;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        $admin = SystemAdmin::singleton();
        if (! $admin || strtolower(trim($admin->email)) !== $normalizedEmail) {
            // Do not reveal whether the entered email belongs to System Admin
            return;
        }

        $plainToken = Str::random(64);

        DB::transaction(function () use ($admin, $plainToken) {
            DB::table(self::TABLE)
                ->where('email', $admin->email)
                ->delete();

            DB::table(self::TABLE)->insert([
                'email' => $admin->email,
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]);
        });

        $resetUrl = route('system_admin.password.reset', [
            'token' => $plainToken,
            'email' => $admin->email,
        ]);

        Mail::to($admin->email)->send(new SystemAdminPasswordResetMail(
            admin: $admin,
            resetUrl: $resetUrl,
            expiryMinutes: self::EXPIRE_MINUTES
        ));

        AuditLogger::log(
            'system_admin.password_reset.requested',
            'Password reset link dispatched for the System Admin account.',
            $admin
        );
    }

    /**
     * Validate token and reset the System Admin password atomically.
     *
     * @throws ValidationException
     */
    public function resetPassword(string $email, string $token, string $newPassword): SystemAdmin
    {
        $normalizedEmail = strtolower(trim($email));
        $admin = SystemAdmin::singleton();

        if (! $admin || strtolower(trim($admin->email)) !== $normalizedEmail) {
            throw ValidationException::withMessages([
                'email' => __('system_admin.invalid_reset_token'),
            ]);
        }

        $record = DB::table(self::TABLE)
            ->where('email', $admin->email)
            ->first();

        if (! $record || ! Hash::check($token, $record->token)) {
            throw ValidationException::withMessages([
                'token' => __('system_admin.invalid_reset_token'),
            ]);
        }

        $createdAt = Carbon::parse($record->created_at);
        if ($createdAt->addMinutes(self::EXPIRE_MINUTES)->isPast()) {
            DB::table(self::TABLE)->where('email', $admin->email)->delete();

            throw ValidationException::withMessages([
                'token' => __('system_admin.expired_reset_token'),
            ]);
        }

        DB::transaction(function () use ($admin, $newPassword) {
            $admin->forceFill([
                'password' => Hash::make($newPassword),
                'remember_token' => Str::random(60),
            ])->save();

            // Single-use token invalidation immediately upon password reset
            DB::table(self::TABLE)
                ->where('email', $admin->email)
                ->delete();

            AuditLogger::log(
                'system_admin.password.reset_completed',
                'System Admin completed password reset via verified token.',
                $admin
            );
        });

        return $admin;
    }
}
