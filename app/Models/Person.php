<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Person extends Model
{
    use HasFactory;

    public const VISIBILITY_PUBLIC = 'public';

    public const VISIBILITY_ANONYMOUS = 'anonymous';

    public const VISIBILITY_PRIVATE = 'private';

    protected $table = 'people';

    protected $fillable = [
        'person_code',
        'name_en',
        'name_bn',
        'phone',
        'email',
        'date_of_birth',
        'gender',
        'blood_group',
        'father_name',
        'mother_name',
        'spouse_name',
        'gotra',
        'occupation',
        'present_address',
        'permanent_address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'family_id',
        'family_relationship',
        'status',
        'photo_path',
        'visibility',
        'private_notes',
        'public_notes',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the URL for the devotee's photo or null if none uploaded.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! empty($this->photo_path)) {
            return asset('storage/'.$this->photo_path);
        }

        return null;
    }

    /**
     * Get the display avatar URL: uploaded photo, or gender-based avatar.
     */
    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->photo_path)) {
            return asset('storage/'.$this->photo_path);
        }

        if ($this->gender === 'female') {
            return asset('assets/images/avatars/avatar-female.svg');
        }

        if ($this->gender === 'male') {
            return asset('assets/images/avatars/avatar-male.svg');
        }

        return asset('assets/images/avatars/avatar-default.svg');
    }

    /**
     * Get person initials from name for avatar display (e.g. "sijan mohanto" => "SM").
     */
    public function getInitialsAttribute(): string
    {
        $name = app()->getLocale() === 'bn' && ! empty($this->name_bn)
            ? $this->name_bn
            : ($this->name_en ?? '');

        $name = trim($name);
        if (empty($name)) {
            return 'P';
        }

        $cleanName = preg_replace('/\s*\([^)]*\)/u', '', $name);
        $cleanName = trim($cleanName ?: $name);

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

        $first = mb_substr($words[0], 0, 1, 'UTF-8');
        $last = mb_substr($words[count($words) - 1], 0, 1, 'UTF-8');

        return mb_strtoupper($first.$last, 'UTF-8');
    }

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Family association.
     */
    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    /**
     * Associated devotee login account.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'person_id');
    }

    /**
     * Resolve user account (via direct foreign key or phone/email matching).
     */
    public function resolveUser(): ?User
    {
        if ($this->relationLoaded('user') && $this->user) {
            return $this->user;
        }

        $direct = $this->user()->first();
        if ($direct) {
            return $direct;
        }

        if (! empty($this->phone)) {
            $variants = User::getPhoneVariants($this->phone);
            $user = User::whereIn('phone', $variants)->first();
            if ($user) {
                return $user;
            }
        }

        if (! empty($this->email)) {
            return User::where('email', $this->email)->first();
        }

        return null;
    }

    /**
     * Person classifications (Resident, Donor, Committee Member, Volunteer).
     */
    public function classifications(): BelongsToMany
    {
        return $this->belongsToMany(Classification::class, 'person_classifications')
            ->withPivot(['assigned_at', 'notes'])
            ->withTimestamps();
    }

    /**
     * Pledges made by this person.
     */
    public function pledges(): HasMany
    {
        return $this->hasMany(Pledge::class);
    }

    /**
     * Collection payments made by this person.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(CollectionPayment::class, 'payer_person_id');
    }

    /**
     * Committee memberships (both active and historical terms).
     */
    public function committeeMemberships(): HasMany
    {
        return $this->hasMany(CommitteeMembership::class)->orderByDesc('start_date');
    }

    /**
     * Active committee memberships.
     */
    public function activeCommitteeMemberships(): HasMany
    {
        return $this->hasMany(CommitteeMembership::class)->where('status', 'active')->orderByDesc('start_date');
    }

    /**
     * Volunteer & Sevak service profile.
     */
    public function volunteerProfile(): HasOne
    {
        return $this->hasOne(VolunteerProfile::class, 'person_id');
    }

    /**
     * Duty assignments assigned to this person.
     */
    public function dutyMembers(): HasMany
    {
        return $this->hasMany(DutyAssignmentMember::class, 'person_id');
    }

    /**
     * Duties assigned to this person.
     */
    public function dutyAssignments(): BelongsToMany
    {
        return $this->belongsToMany(DutyAssignment::class, 'duty_assignment_members', 'person_id', 'duty_assignment_id')
            ->withPivot(['role', 'status'])
            ->withTimestamps();
    }

    /**
     * Duty attendances recorded for this person.
     */
    public function dutyAttendances(): HasMany
    {
        return $this->hasMany(DutyAttendance::class, 'person_id');
    }

    /**
     * Check if person has Sevak classification.
     */
    public function isSevak(): bool
    {
        return $this->classifications()->where('slug', 'sevak')->exists();
    }

    /**
     * Check if person has Volunteer classification.
     */
    public function isVolunteer(): bool
    {
        return $this->classifications()->where('slug', 'volunteer')->exists();
    }

    /**
     * Check if person is active in volunteer profile.
     */
    public function isActiveVolunteer(): bool
    {
        return $this->volunteerProfile && $this->volunteerProfile->isActive();
    }

    /**
     * Record creator.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Record updater.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Localized name accessor.
     */
    public function getNameAttribute(): string
    {
        if (app()->getLocale() === 'bn' && ! empty($this->name_bn)) {
            return $this->name_bn;
        }

        return $this->name_en;
    }

    /**
     * Sanitized public display name honoring visibility preference.
     */
    public function getPublicDisplayNameAttribute(): string
    {
        if ($this->visibility === self::VISIBILITY_ANONYMOUS) {
            return __('portal.public.anonymous_donor');
        }

        if ($this->visibility === self::VISIBILITY_PRIVATE) {
            return __('portal.public.private_donor');
        }

        return $this->name;
    }

    /**
     * Determine if person is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if person has a specific classification slug.
     */
    public function hasClassification(string $slug): bool
    {
        return $this->classifications->contains('slug', $slug);
    }

    /**
     * Assign a classification, preventing duplicate assignments.
     */
    public function assignClassification(Classification|int|string $classification, ?string $notes = null): void
    {
        $classificationId = $classification instanceof Classification
            ? $classification->id
            : (is_numeric($classification) ? (int) $classification : Classification::where('slug', $classification)->value('id'));

        if ($classificationId && ! $this->classifications->contains('id', $classificationId)) {
            $this->classifications()->attach($classificationId, [
                'assigned_at' => now(),
                'notes' => $notes,
            ]);
            $this->load('classifications');
        }
    }

    /**
     * Determine if a user is permitted to view private notes.
     */
    public function canViewPrivateNotes(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $user->hasRole('super_admin') || $user->hasPermission('manage_people');
    }

    /**
     * Scope for active people.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for searching people.
     */
    public function scopeSearch(Builder $query, string|array|null $term): Builder
    {
        if (is_array($term)) {
            $term = $term['value'] ?? '';
        }

        if (empty($term)) {
            return $query;
        }

        $clean = trim((string) $term);

        return $query->where(function (Builder $q) use ($clean) {
            $q->where('person_code', 'like', "%{$clean}%")
                ->orWhere('name_en', 'like', "%{$clean}%")
                ->orWhere('name_bn', 'like', "%{$clean}%")
                ->orWhere('phone', 'like', "%{$clean}%")
                ->orWhere('email', 'like', "%{$clean}%")
                ->orWhere('gotra', 'like', "%{$clean}%")
                ->orWhere('occupation', 'like', "%{$clean}%");
        });
    }

    /**
     * Filter query by search, classification, status, family.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['search'])) {
            $searchTerm = is_array($filters['search']) ? ($filters['search']['value'] ?? '') : $filters['search'];
            if (! empty($searchTerm)) {
                $query->search((string) $searchTerm);
            }
        }

        if (! empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['classification'])) {
            $query->whereHas('classifications', function (Builder $q) use ($filters) {
                $q->where('slug', $filters['classification'])
                    ->orWhere('classifications.id', $filters['classification']);
            });
        }

        if (! empty($filters['family_id'])) {
            $query->where('family_id', $filters['family_id']);
        }

        if (! empty($filters['gotra'])) {
            $query->where('gotra', 'like', '%'.trim($filters['gotra']).'%');
        }

        return $query;
    }

    /**
     * Generate unique sequential person code: TMP-P-00001
     */
    public static function generatePersonCode(): string
    {
        return DB::transaction(function () {
            $last = static::orderByDesc('id')->lockForUpdate()->first();
            $nextId = $last ? ($last->id + 1) : 1;

            return sprintf('DEV-%05d', $nextId);
        });
    }
}
