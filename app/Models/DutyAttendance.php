<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DutyAttendance extends Model
{
    use HasFactory;

    public const STATUS_PRESENT = 'present';

    public const STATUS_ABSENT = 'absent';

    public const STATUS_LATE = 'late';

    public const STATUS_EXCUSED = 'excused';

    protected $table = 'duty_attendances';

    protected $fillable = [
        'duty_assignment_id',
        'person_id',
        'attendance_status',
        'check_in_time',
        'check_out_time',
        'remarks',
        'recorded_by',
        'updated_by',
    ];

    /**
     * Parent Duty Assignment.
     */
    public function dutyAssignment(): BelongsTo
    {
        return $this->belongsTo(DutyAssignment::class, 'duty_assignment_id');
    }

    /**
     * Devotee / Volunteer person.
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    /**
     * Recorder user.
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Status badge class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->attendance_status) {
            self::STATUS_PRESENT => 'bg-success',
            self::STATUS_LATE => 'bg-warning text-dark',
            self::STATUS_EXCUSED => 'bg-info',
            self::STATUS_ABSENT => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    /**
     * Localized status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->attendance_status) {
            self::STATUS_PRESENT => __('volunteers.attendance_present'),
            self::STATUS_LATE => __('volunteers.attendance_late'),
            self::STATUS_EXCUSED => __('volunteers.attendance_excused'),
            self::STATUS_ABSENT => __('volunteers.attendance_absent'),
            default => ucfirst($this->attendance_status),
        };
    }

    /**
     * Scopes.
     */
    public function scopePresent(Builder $query): Builder
    {
        return $query->whereIn('attendance_status', [self::STATUS_PRESENT, self::STATUS_LATE]);
    }

    public function scopeAbsent(Builder $query): Builder
    {
        return $query->where('attendance_status', self::STATUS_ABSENT);
    }
}
