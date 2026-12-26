<?php

namespace App\Models;

use App\Services\PortalPermissionService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'person_id',
        'name',
        'email',
        'phone',
        'password',
        'status',
        'preferred_locale',
        'address',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Roles belonging to user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    /**
     * Audit logs associated with this user.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Check if user has a specific role by slug.
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return $this->hasAnyRole($roles);
        }

        return $this->roles->contains('slug', $roles);
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles->whereIn('slug', $roles)->isNotEmpty();
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        $permMap = app(PortalPermissionService::class)->getActivePermissionMap();

        if (array_key_exists($permissionSlug, $permMap)) {
            if (! $permMap[$permissionSlug]) {
                return false;
            }

            foreach ($this->roles as $role) {
                if ($role->permissions->where('is_active', true)->contains('slug', $permissionSlug)) {
                    return true;
                }
            }

            return false;
        }

        // Unregistered/legacy ability fallback for super_admin
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return false;
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve managed portal keys belonging to this user based on assigned roles.
     *
     * @return array<int, string>
     */
    public function getPortalKeys(): array
    {
        $portals = [];

        foreach ($this->roles as $role) {
            match ($role->slug) {
                'super_admin', 'temple_admin' => $portals[] = 'admin',
                'treasurer' => $portals[] = 'treasurer',
                'devotee' => $portals[] = 'devotee',
                'committee_member' => $portals[] = 'committee',
                default => null,
            };
        }

        return array_values(array_unique($portals));
    }

    /**
     * Assign a role to user.
     */
    public function assignRole(Role|string $role): void
    {
        $roleModel = is_string($role) ? Role::where('slug', $role)->firstOrFail() : $role;

        if (! $this->roles->contains('id', $roleModel->id)) {
            $this->roles()->attach($roleModel->id, ['created_at' => now()]);
            $this->load('roles');
        }
    }

    /**
     * Remove a role from user.
     */
    public function removeRole(Role|string $role): void
    {
        $roleModel = is_string($role) ? Role::where('slug', $role)->first() : $role;

        if ($roleModel) {
            $this->roles()->detach($roleModel->id);
            $this->load('roles');
        }
    }

    /**
     * Determine if account is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get user primary role display title according to locale.
     */
    public function getPrimaryRoleTitleAttribute(): string
    {
        $firstRole = $this->roles->first();
        if (! $firstRole) {
            return app()->getLocale() === 'bn' ? 'ব্যবহারকারী' : 'User';
        }

        return app()->getLocale() === 'bn' ? $firstRole->name_bn : $firstRole->name_en;
    }

    /**
     * Get user photo URL from linked Person profile or directly.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->person?->photo_url;
    }

    /**
     * Get user initials from name for avatar display (e.g. "sijan mohanto" => "SM").
     */
    public function getInitialsAttribute(): string
    {
        $name = trim($this->name ?? '');
        if (empty($name)) {
            return 'U';
        }

        // 1. Remove parenthetical suffixes e.g. " (Super Admin)", " (Committee Member)"
        $cleanName = preg_replace('/\s*\([^)]*\)/u', '', $name);
        $cleanName = trim($cleanName ?: $name);

        // 2. Split into words by whitespace or common delimiters
        $rawWords = preg_split('/[\s\-_]+/u', $cleanName, -1, PREG_SPLIT_NO_EMPTY);

        $words = [];
        foreach ($rawWords as $w) {
            $cleaned = trim($w, " \t\n\r\0\x0B.,:;!?\"'()[]{}");
            if ($cleaned !== '') {
                $words[] = $cleaned;
            }
        }

        if (empty($words)) {
            return mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
        }

        // 3. Remove common titles/honorifics if followed by actual name words
        $titles = [
            'dr', 'mr', 'mrs', 'ms', 'md', 'prof', 'shri', 'sri', 'smt', 'er', 'adv',
            'ডা', 'ডঃ', 'মোঃ', 'শ্রী', 'শ্রীমতি', 'প্রফেসর',
        ];
        if (count($words) >= 2 && in_array(mb_strtolower($words[0], 'UTF-8'), $titles, true)) {
            array_shift($words);
        }

        if (empty($words)) {
            return mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
        }

        if (count($words) === 1) {
            return mb_strtoupper(mb_substr($words[0], 0, 1, 'UTF-8'), 'UTF-8');
        }

        // First letter of first word + first letter of last word
        $first = mb_substr($words[0], 0, 1, 'UTF-8');
        $last = mb_substr($words[count($words) - 1], 0, 1, 'UTF-8');

        return mb_strtoupper($first.$last, 'UTF-8');
    }

    /**
     * Generate normalized phone number variants (raw, 11-digit BD, +880, 880).
     *
     * @return array<int, string>
     */
    public static function getPhoneVariants(?string $phone): array
    {
        if (empty($phone)) {
            return [];
        }

        $trimmed = trim($phone);
        $variants = [$trimmed];

        $digits = preg_replace('/\D+/', '', $trimmed);
        if (! empty($digits)) {
            if (str_starts_with($digits, '8801') && strlen($digits) === 13) {
                $std = substr($digits, 2); // 01XXXXXXXXX
                $variants[] = $std;
                $variants[] = '+88'.$std;
                $variants[] = '88'.$std;
            } elseif (str_starts_with($digits, '01') && strlen($digits) === 11) {
                $variants[] = $digits;
                $variants[] = '+88'.$digits;
                $variants[] = '88'.$digits;
            } else {
                $variants[] = $digits;
            }
        }

        return array_values(array_unique($variants));
    }

    /**
     * Direct relationship to Person.
     */
    public function personRelation(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    /**
     * Devotee encrypted credentials.
     */
    public function devoteeCredential(): HasOne
    {
        return $this->hasOne(DevoteeCredential::class);
    }

    /**
     * Email OTP requests.
     */
    public function emailOtps(): HasMany
    {
        return $this->hasMany(EmailOtp::class);
    }

    /**
     * Check if user is a devotee.
     */
    public function isDevotee(): bool
    {
        return $this->hasRole('devotee');
    }

    /**
     * Resolve the linked registered Person profile in the temple directory.
     * Enforces active status, unambiguous candidate matching, and prevents
     * conflicting phone/email matches across different people.
     */
    public function person(): ?Person
    {
        if ($this->person_id) {
            $linked = $this->personRelation;
            if ($linked && $linked->status === 'active') {
                return $linked;
            }
        }

        if (empty($this->phone) && empty($this->email)) {
            return null;
        }

        $phoneMatches = collect();
        if (! empty($this->phone)) {
            $phoneVariants = self::getPhoneVariants($this->phone);
            $phoneMatches = Person::where('status', 'active')
                ->whereIn('phone', $phoneVariants)
                ->get();
        }

        $emailMatches = collect();
        if (! empty($this->email)) {
            $normalizedEmail = strtolower(trim($this->email));
            $emailMatches = Person::where('status', 'active')
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->get();
        }

        // If multiple active Person records share the same phone number, deny ambiguous resolution
        if ($phoneMatches->count() > 1) {
            Log::warning("Ambiguous devotee match: multiple active Person profiles matched phone for User ID {$this->id}");

            return null;
        }

        // If multiple active Person records share the same email, deny ambiguous resolution
        if ($emailMatches->count() > 1) {
            Log::warning("Ambiguous devotee match: multiple active Person profiles matched email for User ID {$this->id}");

            return null;
        }

        // If both matched, ensure they point to the exact same Person record
        if ($phoneMatches->isNotEmpty() && $emailMatches->isNotEmpty()) {
            if ($phoneMatches->first()->id !== $emailMatches->first()->id) {
                Log::warning("Conflicting devotee match: phone and email matched different Person profiles for User ID {$this->id}");

                return null;
            }

            return $phoneMatches->first();
        }

        // If only phone matched exactly one active Person
        if ($phoneMatches->isNotEmpty()) {
            return $phoneMatches->first();
        }

        // If only email matched exactly one active Person
        if ($emailMatches->isNotEmpty()) {
            return $emailMatches->first();
        }

        return null;
    }

    /**
     * Accessor for linked Person profile.
     */
    public function getPersonAttribute(): ?Person
    {
        return $this->person();
    }
}
