<?php

namespace App\Core\Traits;

/**
 * HasAuditLog Trait
 *
 * Automatically logs model created/updated/deleted events
 * to the audit_logs table.
 */
trait HasAuditLog
{
    public static function bootHasAuditLog(): void
    {
        static::created(function ($model) {
            static::logActivity('created', $model, [], $model->toArray());
        });

        static::updated(function ($model) {
            static::logActivity('updated', $model, $model->getOriginal(), $model->getDirty());
        });

        static::deleted(function ($model) {
            static::logActivity('deleted', $model, $model->toArray(), []);
        });
    }

    protected static function logActivity(string $action, $model, array $oldValues, array $newValues): void
    {
        try {
            // Remove sensitive fields
            $sensitiveFields = ['password', 'remember_token', 'token'];
            $oldValues = array_diff_key($oldValues, array_flip($sensitiveFields));
            $newValues = array_diff_key($newValues, array_flip($sensitiveFields));

            \App\Support\Models\AuditLog::create([
                'tenant_id'    => $model->tenant_id ?? null,
                'user_id'      => auth()->id(),
                'action'       => $action,
                'model_type'   => get_class($model),
                'model_id'     => $model->getKey(),
                'old_values'   => $oldValues ?: null,
                'new_values'   => $newValues ?: null,
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // Never let audit logging break the main flow
            logger()->error('AuditLog error: ' . $e->getMessage());
        }
    }
}
