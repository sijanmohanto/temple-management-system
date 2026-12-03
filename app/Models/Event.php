<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    // Allowed lifecycle statuses
    public const STATUS_DRAFT = 'draft';

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_CLOSING = 'closing';

    public const STATUS_CLOSED = 'closed';

    // Closing modes
    public const MODE_CLOSE_AND_LOCK = 'close_and_lock';

    public const MODE_CLOSE_WITH_ADJUSTMENTS = 'close_with_authorized_adjustments';

    // Public portal publication statuses
    public const PUB_STATUS_DRAFT = 'draft';

    public const PUB_STATUS_PUBLISHED = 'published';

    public const PUB_STATUS_UNPUBLISHED = 'unpublished';

    protected $fillable = [
        'event_code',
        'slug',
        'name_en',
        'name_bn',
        'event_category_id',
        'event_year',
        'short_description_en',
        'short_description_bn',
        'description_en',
        'description_bn',
        'venue',
        'banner_image_path',
        'start_date',
        'end_date',
        'collection_start_date',
        'collection_end_date',
        'status',
        'publication_status',
        'published_at',
        'published_by',
        'unpublished_at',
        'unpublished_by',
        'closing_mode',
        'closing_reason',
        'closed_by',
        'closed_at',
        'reopened_by',
        'reopened_at',
        'reopen_reason',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'collection_start_date' => 'date',
        'collection_end_date' => 'date',
        'closed_at' => 'datetime',
        'reopened_at' => 'datetime',
        'published_at' => 'datetime',
        'unpublished_at' => 'datetime',
        'event_year' => 'integer',
    ];

    /**
     * Category of the event.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

    /**
     * User who created the event.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User who last updated the event.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * User who closed the event.
     */
    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    /**
     * User who reopened the event.
     */
    public function reopenedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }

    /**
     * User who published the event for public view.
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    /**
     * User who unpublished the event from public view.
     */
    public function unpublisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unpublished_by');
    }

    /**
     * Public transparency documents attached to this event.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(EventDocument::class)->orderByDesc('created_at');
    }

    /**
     * Duty assignments scheduled for this event.
     */
    public function dutyAssignments(): HasMany
    {
        return $this->hasMany(DutyAssignment::class, 'event_id');
    }

    /**
     * Lifecycle and audit logs for this event.
     */
    public function lifecycleLogs(): HasMany
    {
        return $this->hasMany(EventLifecycleLog::class)->orderByDesc('created_at');
    }

    /**
     * Pledges made for this event.
     */
    public function pledges(): HasMany
    {
        return $this->hasMany(Pledge::class);
    }

    /**
     * Payments collected for this event.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(CollectionPayment::class);
    }

    /**
     * Financial settlement record for this event upon closing.
     */
    public function settlement(): HasOne
    {
        return $this->hasOne(EventSettlement::class);
    }

    /**
     * Localized name attribute.
     */
    public function getNameAttribute(): string
    {
        if (app()->getLocale() === 'bn' && ! empty($this->name_bn)) {
            return $this->name_bn;
        }

        return $this->name_en;
    }

    public function getTitleEnAttribute(): string
    {
        return $this->name_en;
    }

    public function getTitleBnAttribute(): ?string
    {
        return $this->name_bn;
    }

    /**
     * Localized description attribute.
     */
    public function getDescriptionAttribute(): ?string
    {
        if (app()->getLocale() === 'bn' && ! empty($this->description_bn)) {
            return $this->description_bn;
        }

        return $this->description_en;
    }

    // Status helpers
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isUpcoming(): bool
    {
        return $this->status === self::STATUS_UPCOMING;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isClosing(): bool
    {
        return $this->status === self::STATUS_CLOSING;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function isLocked(): bool
    {
        return $this->isClosed() && $this->closing_mode === self::MODE_CLOSE_AND_LOCK;
    }

    public function allowsAuthorizedAdjustments(): bool
    {
        return $this->isClosed() && $this->closing_mode === self::MODE_CLOSE_WITH_ADJUSTMENTS;
    }

    // Publication status helpers
    public function isPublished(): bool
    {
        return $this->publication_status === self::PUB_STATUS_PUBLISHED;
    }

    public function isUnpublished(): bool
    {
        return $this->publication_status === self::PUB_STATUS_UNPUBLISHED;
    }

    public function isPublicationDraft(): bool
    {
        return $this->publication_status === self::PUB_STATUS_DRAFT;
    }

    /**
     * Determine if this event is currently eligible and running to accept devotee payments.
     * Enforces:
     * 1. Published publication status.
     * 2. Running lifecycle status (STATUS_ACTIVE only; upcoming, completed, closed, draft rejected).
     * 3. Current date within collection start and end dates (if configured).
     */
    public function isRunningForPayment(): bool
    {
        if (! $this->isPublished()) {
            return false;
        }

        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        $today = now(config('app.timezone'))->startOfDay();

        if ($this->collection_start_date && $today->lt($this->collection_start_date->copy()->startOfDay())) {
            return false;
        }

        if ($this->collection_end_date && $today->gt($this->collection_end_date->copy()->endOfDay())) {
            return false;
        }

        return true;
    }

    /**
     * Scope for currently eligible running events accepting devotee payments.
     */
    public function scopeRunningForPayment(Builder $query): Builder
    {
        $today = now(config('app.timezone'))->startOfDay();

        return $query->where('publication_status', self::PUB_STATUS_PUBLISHED)
            ->where('status', self::STATUS_ACTIVE)
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('collection_start_date')
                    ->orWhere('collection_start_date', '<=', $today);
            })
            ->where(function (Builder $q) use ($today) {
                $q->whereNull('collection_end_date')
                    ->orWhere('collection_end_date', '>=', $today);
            });
    }

    /**
     * Check if event has a collection period configured.
     */
    public function hasCollectionPeriod(): bool
    {
        return ! empty($this->collection_start_date) && ! empty($this->collection_end_date);
    }

    /**
     * Localized short description attribute.
     */
    public function getShortDescriptionAttribute(): ?string
    {
        if (app()->getLocale() === 'bn' && ! empty($this->short_description_bn)) {
            return $this->short_description_bn;
        }

        return $this->short_description_en;
    }

    /**
     * URL for banner image.
     */
    public function getBannerUrlAttribute(): string
    {
        return $this->getFeaturedImageUrlAttribute();
    }

    /**
     * Resolve appropriate deity banner image based on event name and category.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->banner_image_path) {
            return asset('storage/'.$this->banner_image_path);
        }

        $haystack = mb_strtolower(
            ($this->name_en ?? '').' '.
            ($this->name_bn ?? '').' '.
            ($this->slug ?? '').' '.
            ($this->category?->name_en ?? '').' '.
            ($this->category?->name_bn ?? '')
        );

        // Kali / Shyama / Deepavali / Diwali
        if (preg_match('/(kali|shyama|deepavali|diwali|mahakali|কালী|শ্যামা|দীপাবলি|দেওয়ালি|মহাকালী)/u', $haystack)) {
            return asset('assets/images/events/kali-puja.jpg');
        }

        // Durga Puja / Sharodiya / Durgotsav / Chandi / Basanti
        if (preg_match('/(durga|sharodiya|durgotsav|chandi|basanti|দুর্গা|শারদীয়|শারদীয়া|দুর্গাপূজা|দুর্গোৎসব|চণ্ডী|বাসন্তী)/u', $haystack)) {
            return asset('assets/images/events/durga-puja.jpg');
        }

        // Lord Shiva / Shivaratri / Mahadev / Neel Puja / Bholenath / Rudra
        if (preg_match('/(shiva|shiv|mahadev|shivaratri|neel|bholenath|rudra|শিব|মহাদেব|শিবরাত্রি|মহাশিবরাত্রি|নীলপূজা|ভোলানাথ|রুদ্র)/u', $haystack)) {
            return asset('assets/images/events/shiva-ratri.jpg');
        }

        // Sri Krishna / Janmashtami / Radhakrishna / Jhulan / Raas / Dole / Govinda
        if (preg_match('/(krishna|janmashtami|radha|jhulan|raas|dole|govinda|কৃষ্ণ|শ্রীকৃষ্ণ|জন্মাষ্টমী|ঝুলন|রাস|রাধাকৃষ্ণ|দোল|গোবিন্দ)/u', $haystack)) {
            return asset('assets/images/events/krishna-janmashtami.jpg');
        }

        // Maa Saraswati / Vasant Panchami / Veena
        if (preg_match('/(saraswati|vasant|basant|panchami|সরস্বতী|সরস্বতীপূজা|বসন্ত পঞ্চমী|বীণাপাণি|বাগদেবী)/u', $haystack)) {
            return asset('assets/images/events/saraswati-puja.jpg');
        }

        // Maa Lakshmi / Kojagari
        if (preg_match('/(lakshmi|laxmi|kojagari|লক্ষ্মী|মা লক্ষ্মী|কোজাগরী|লক্ষ্মীপূজা)/u', $haystack)) {
            return asset('assets/images/events/lakshmi-puja.jpg');
        }

        // Default Bengali Temple Sanctum
        return asset('assets/images/events/temple-default.jpg');
    }

    /**
     * Scopes.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('publication_status', self::PUB_STATUS_PUBLISHED);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UPCOMING);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    public function scopeYear(Builder $query, ?int $year): Builder
    {
        if ($year) {
            return $query->where('event_year', $year);
        }

        return $query;
    }

    public function scopeCategory(Builder $query, ?int $catId): Builder
    {
        if ($catId) {
            return $query->where('event_category_id', $catId);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $clean = trim($term);

        return $query->where(function (Builder $q) use ($clean) {
            $q->where('event_code', 'like', "%{$clean}%")
                ->orWhere('name_en', 'like', "%{$clean}%")
                ->orWhere('name_bn', 'like', "%{$clean}%")
                ->orWhere('venue', 'like', "%{$clean}%")
                ->orWhereHas('category', function (Builder $cq) use ($clean) {
                    $cq->where('name_en', 'like', "%{$clean}%")
                        ->orWhere('name_bn', 'like', "%{$clean}%");
                });
        });
    }

    /**
     * Filter query by search, category, year, status.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['search'])) {
            $searchTerm = is_array($filters['search']) ? ($filters['search']['value'] ?? '') : $filters['search'];
            if (! empty($searchTerm)) {
                $query->search((string) $searchTerm);
            }
        }

        if (! empty($filters['event_category_id'])) {
            $query->where('event_category_id', $filters['event_category_id']);
        }

        if (! empty($filters['event_year'])) {
            $query->where('event_year', (int) $filters['event_year']);
        }

        if (! empty($filters['status']) && in_array($filters['status'], [
            self::STATUS_DRAFT,
            self::STATUS_UPCOMING,
            self::STATUS_ACTIVE,
            self::STATUS_CLOSING,
            self::STATUS_CLOSED,
        ])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['start_date'])) {
            $query->where('start_date', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->where('end_date', '<=', $filters['end_date']);
        }

        return $query;
    }

    /**
     * Generate unique event code: EVT-YYYY-0001
     */
    public static function generateEventCode(int $year): string
    {
        return DB::transaction(function () use ($year) {
            $prefix = sprintf('EVT-%d-', $year);

            // Fetch the highest sequence for this year
            $latestEvent = static::withTrashed()
                ->where('event_code', 'like', "{$prefix}%")
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $nextSequence = 1;
            if ($latestEvent && preg_match('/^EVT-\d{4}-(\d+)$/', $latestEvent->event_code, $matches)) {
                $nextSequence = (int) $matches[1] + 1;
            }

            return sprintf('EVT-%d-%04d', $year, $nextSequence);
        });
    }

    /**
     * Generate a unique, URL-safe slug for the event.
     */
    public static function generateSlug(string $name, ?int $year = null, ?int $excludeId = null): string
    {
        $base = Str::slug($name);
        if (empty($base)) {
            $base = 'event';
        }
        if ($year) {
            $base .= "-{$year}";
        }

        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
