<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortalFeatureSetting extends Model
{
    protected $fillable = [
        'portal_key',
        'portal_feature_id',
        'is_enabled',
        'updated_by_system_admin_id',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(PortalFeature::class, 'portal_feature_id');
    }

    public function updatedBySystemAdmin(): BelongsTo
    {
        return $this->belongsTo(SystemAdmin::class, 'updated_by_system_admin_id');
    }
}
