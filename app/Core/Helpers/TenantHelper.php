<?php

namespace App\Core\Helpers;

use App\Domains\Tenant\Models\Tenant;

/**
 * TenantHelper
 *
 * Helpers for resolving and managing tenant context.
 */
class TenantHelper
{
    /**
     * Get the currently active tenant from the app container.
     */
    public static function current(): ?Tenant
    {
        try {
            return app('currentTenant');
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Get the current tenant's ID.
     */
    public static function currentId(): ?int
    {
        return static::current()?->id;
    }

    /**
     * Get the storage path for the current tenant.
     */
    public static function storagePath(string $path = ''): string
    {
        $tenantId = static::currentId();

        if (!$tenantId) {
            return storage_path('app/' . $path);
        }

        return storage_path("app/tenants/{$tenantId}/" . ltrim($path, '/'));
    }

    /**
     * Get the storage URL for the current tenant.
     */
    public static function storageUrl(string $path = ''): string
    {
        $tenantId = static::currentId();

        if (!$tenantId) {
            return asset('storage/' . $path);
        }

        return asset("storage/tenants/{$tenantId}/" . ltrim($path, '/'));
    }

    /**
     * Get a tenant setting by key.
     */
    public static function setting(string $key, mixed $default = null): mixed
    {
        $tenant = static::current();

        if (!$tenant) {
            return $default;
        }

        return $tenant->settings()->where('key', $key)->value('value') ?? $default;
    }

    /**
     * Resolve tenant from slug.
     */
    public static function findBySlug(string $slug): ?Tenant
    {
        return Tenant::withoutGlobalScopes()->where('slug', $slug)->first();
    }
}
