<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    /**
     * Record an audit event.
     */
    public static function log(string $action, string $description, ?Model $model = null, array $properties = []): AuditLog
    {
        $webUserId = Auth::guard('web')->check() ? Auth::guard('web')->id() : null;
        $systemAdminId = Auth::guard('system_admin')->check() ? Auth::guard('system_admin')->id() : null;

        $actorType = null;
        if ($systemAdminId !== null) {
            $actorType = 'system_admin';
        } elseif ($webUserId !== null) {
            $actorType = 'user';
        }

        return AuditLog::create([
            'user_id' => $webUserId,
            'system_admin_id' => $systemAdminId,
            'actor_type' => $actorType,
            'action' => $action,
            'description' => $description,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model?->getKey(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'properties' => ! empty($properties) ? $properties : null,
        ]);
    }
}
