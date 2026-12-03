<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VolunteerProfile extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const STATUS_SUSPENDED = 'suspended';

    protected $table = 'volunteer_profiles';

    protected $fillable = [
        'person_id',
        'service_status',
        'registration_date',
        'availability_notes',
        'emergency_contact_name',
        'emergency_contact_relation',
        'emergency_contact_phone',
        'experience_notes',
        'remarks',
        'status_change_reason',
        'status_changed_by',
        'status_changed_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'registration_date' => 'date',
            'status_changed_at' => 'datetime',
        ];
    }

    /**
     * Parent Person record.
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    /**
     * Skills / Service Categories.
     */
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(ServiceCategory::class, 'volunteer_profile_skills', 'volunteer_profile_id', 'service_category_id')
            ->withTimestamps();
    }

    /**
     * Alias for skills.
     */
    public function serviceCategories(): BelongsToMany
    {
        return $this->skills();
    }

    /**
     * Status changer user.
     */
    public function statusChangedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_changed_by');
    }

    /**
     * Creator user.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Updater user.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Duty assignment members for this person.
     */
    public function dutyMembers(): HasMany
    {
        return $this->hasMany(DutyAssignmentMember::class, 'person_id', 'person_id');
    }

    /**
     * Attendances for this person.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(DutyAttendance::class, 'person_id', 'person_id');
    }

    /**
     * Scopes.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('service_status', self::STATUS_ACTIVE);
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('service_status', self::STATUS_INACTIVE);
    }

    public function scopeSuspended(Builder $query): Builder
    {
        return $query->where('service_status', self::STATUS_SUSPENDED);
    }

    /**
     * Check if volunteer is active.
     */
    public function isActive(): bool
    {
        return $this->service_status === self::STATUS_ACTIVE;
    }

    /**
     * Status badge class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->service_status) {
            self::STATUS_ACTIVE => 'bg-success',
            self::STATUS_INACTIVE => 'bg-secondary',
            self::STATUS_SUSPENDED => 'bg-danger',
            default => 'bg-dark',
        };
    }

    /**
     * Localized status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->service_status) {
            self::STATUS_ACTIVE => __('volunteers.status_active'),
            self::STATUS_INACTIVE => __('volunteers.status_inactive'),
            self::STATUS_SUSPENDED => __('volunteers.status_suspended'),
            default => ucfirst($this->service_status),
        };
    }
}
