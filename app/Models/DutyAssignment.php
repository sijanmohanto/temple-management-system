<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class DutyAssignment extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PRIORITY_NORMAL = 'normal';

    public const PRIORITY_HIGH = 'high';

    public const PRIORITY_URGENT = 'urgent';

    protected $table = 'duty_assignments';

    protected $fillable = [
        'assignment_code',
        'event_id',
        'service_category_id',
        'title_en',
        'title_bn',
        'duty_date',
        'start_time',
        'end_time',
        'location',
        'instructions',
        'priority',
        'status',
        'cancellation_reason',
        'cancelled_by',
        'cancelled_at',
        'completion_notes',
        'completed_by',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'duty_date' => 'date',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Localized title accessor.
     */
    public function getTitleAttribute(): string
    {
        $locale = app()->getLocale();

        return ($locale === 'bn' && ! empty($this->title_bn)) ? $this->title_bn : $this->title_en;
    }

    /**
     * Event relationship.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Service Category relationship.
     */
    public function serviceCategory(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Assigned members.
     */
    public function members(): HasMany
    {
        return $this->hasMany(DutyAssignmentMember::class, 'duty_assignment_id');
    }

    /**
     * Assigned people through pivot.
     */
    public function assignedPeople(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'duty_assignment_members', 'duty_assignment_id', 'person_id')
            ->withPivot(['role', 'status'])
            ->withTimestamps();
    }

    /**
     * Attendances recorded for this duty.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(DutyAttendance::class, 'duty_assignment_id');
    }

    /**
     * Creator.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Updater.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Canceller.
     */
    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /**
     * Completer.
     */
    public function completer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    /**
     * Scopes.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SCHEDULED);
    }

    public function scopeInProgress(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_IN_PROGRESS);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeForEvent(Builder $query, int $eventId): Builder
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->where('duty_date', $date);
    }

    /**
     * Status badge class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_SCHEDULED => 'bg-info',
            self::STATUS_IN_PROGRESS => 'bg-primary',
            self::STATUS_COMPLETED => 'bg-success',
            self::STATUS_CANCELLED => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    /**
     * Priority badge class.
     */
    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            self::PRIORITY_URGENT => 'bg-danger',
            self::PRIORITY_HIGH => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }

    /**
     * Formatted time range.
     */
    public function getTimeRangeAttribute(): string
    {
        $start = substr($this->start_time, 0, 5);
        $end = substr($this->end_time, 0, 5);

        return "{$start} - {$end}";
    }

    /**
     * Generate unique sequential assignment code: DUTY-YYYY-XXXXX
     */
    public static function generateAssignmentCode(?Carbon $date = null): string
    {
        $year = ($date ?? Carbon::now())->format('Y');

        return DB::transaction(function () use ($year) {
            $last = static::withTrashed()
                ->where('assignment_code', 'like', "DUTY-{$year}-%")
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $sequence = 1;
            if ($last && preg_match("/DUTY-{$year}-(\d+)/", $last->assignment_code, $matches)) {
                $sequence = (int) $matches[1] + 1;
            }

            return sprintf('DUTY-%s-%05d', $year, $sequence);
        });
    }
}
