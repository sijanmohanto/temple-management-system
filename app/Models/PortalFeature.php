<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PortalFeature extends Model
{
    protected $fillable = [
        'feature_key',
        'parent_key',
        'name_en',
        'name_bn',
        'description_en',
        'description_bn',
        'route_patterns',
        'default_enabled',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'route_patterns' => 'array',
            'default_enabled' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function settings(): HasMany
    {
        return $this->hasMany(PortalFeatureSetting::class, 'portal_feature_id');
    }

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'bn' && ! empty($this->name_bn)
            ? $this->name_bn
            : $this->name_en;
    }

    public function getDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'bn' && ! empty($this->description_bn)
            ? $this->description_bn
            : $this->description_en;
    }
}
