<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoftwareSetting extends Model
{
    public const SINGLETON_KEY = 'DEFAULT_SETTINGS';

    public const DEFAULT_PRIMARY_COLOR = '#75141c';

    public const DEFAULT_SECONDARY_COLOR = '#d97706';

    protected $fillable = [
        'singleton_key',
        'software_name',
        'software_subtitle',
        'primary_color',
        'secondary_color',
        'logo_path',
        'favicon_path',
        'updated_by_system_admin_id',
    ];

    public function updatedBySystemAdmin(): BelongsTo
    {
        return $this->belongsTo(SystemAdmin::class, 'updated_by_system_admin_id');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! empty($this->logo_path)) {
            return asset('storage/'.$this->logo_path);
        }

        return null;
    }

    public function getFaviconUrlAttribute(): ?string
    {
        if (! empty($this->favicon_path)) {
            return asset('storage/'.$this->favicon_path);
        }

        return null;
    }
}
