<?php

namespace App\Core\Traits;

use App\Core\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Builder;

/**
 * HasTenant Trait
 *
 * Apply this trait to all Models that belong to a tenant.
 * It automatically:
 * 1. Applies TenantScope to all queries
 * 2. Injects tenant_id on create
 * 3. Provides helper methods
 */
trait HasTenant
{
    /**
     * Boot the trait — register global scope and creating observer.
     */
    public static function bootHasTenant(): void
    {
        // Apply tenant scope globally
        static::addGlobalScope(new TenantScope());

        // Auto-inject tenant_id on create
        static::creating(function ($model) {
            if (empty($model->tenant_id)) {
                $tenantId = app('currentTenantId');
                if ($tenantId) {
                    $model->tenant_id = $tenantId;
                }
            }
        });
    }

    /**
     * Disable tenant scope for this query (use with caution).
     */
    public static function withoutTenantScope(): Builder
    {
        return static::withoutGlobalScope(TenantScope::class);
    }

    /**
     * Scope a query to a specific tenant.
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->withoutGlobalScope(TenantScope::class)
                     ->where('tenant_id', $tenantId);
    }

    /**
     * Get the tenant relationship.
     */
    public function tenant()
    {
        return $this->belongsTo(\App\Domains\Tenant\Models\Tenant::class);
    }
}
