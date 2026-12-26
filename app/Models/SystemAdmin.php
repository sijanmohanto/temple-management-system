<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use RuntimeException;

class SystemAdmin extends Authenticatable
{
    use HasFactory, Notifiable;

    public const SINGLETON_KEY = 'SYSTEM_ADMIN_SINGLETON';

    protected $table = 'system_admins';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'preferred_locale',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $systemAdmin): void {
            // Enforce singleton identity key before DB unique constraint check
            $systemAdmin->singleton_key = self::SINGLETON_KEY;

            if (self::query()->exists()) {
                throw new RuntimeException('Only one System Admin account is permitted in the application.');
            }
        });

        static::updating(function (self $systemAdmin): void {
            $systemAdmin->singleton_key = self::SINGLETON_KEY;
        });
    }

    /**
     * Retrieve the single System Admin account if configured.
     */
    public static function singleton(): ?self
    {
        return self::query()->where('singleton_key', self::SINGLETON_KEY)->first();
    }

    /**
     * Compute uppercase initials for avatar display.
     */
    public function getInitialsAttribute(): string
    {
        $name = trim((string) $this->name);
        if ($name === '') {
            return 'SA';
        }

        $words = preg_split('/[\s\-_]+/u', $name, -1, PREG_SPLIT_NO_EMPTY);
        if (empty($words)) {
            return 'SA';
        }

        if (count($words) === 1) {
            return mb_strtoupper(mb_substr($words[0], 0, 2, 'UTF-8'), 'UTF-8');
        }

        $first = mb_substr($words[0], 0, 1, 'UTF-8');
        $last = mb_substr($words[count($words) - 1], 0, 1, 'UTF-8');

        return mb_strtoupper($first.$last, 'UTF-8');
    }
}
