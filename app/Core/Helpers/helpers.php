<?php

use App\Core\Helpers\CurrencyHelper;
use App\Core\Helpers\NumberHelper;
use App\Core\Helpers\TenantHelper;

/**
 * Global helper functions for NusaERP.
 * Loaded via composer autoload files.
 */

if (! function_exists('format_currency')) {
    /**
     * Format a value as Indonesian Rupiah.
     */
    function format_currency(float|int $amount, bool $withSymbol = true): string
    {
        return CurrencyHelper::format($amount, $withSymbol);
    }
}

if (! function_exists('compact_currency')) {
    /**
     * Format currency in compact form (e.g., Rp 1.5jt).
     */
    function compact_currency(float|int $amount): string
    {
        return CurrencyHelper::compact($amount);
    }
}

if (! function_exists('current_tenant')) {
    /**
     * Get the currently active tenant.
     */
    function current_tenant(): ?\App\Domains\Tenant\Models\Tenant
    {
        return TenantHelper::current();
    }
}

if (! function_exists('current_tenant_id')) {
    /**
     * Get the current tenant's ID.
     */
    function current_tenant_id(): ?int
    {
        return TenantHelper::currentId();
    }
}

if (! function_exists('tenant_setting')) {
    /**
     * Get a setting value for the current tenant.
     */
    function tenant_setting(string $key, mixed $default = null): mixed
    {
        return TenantHelper::setting($key, $default);
    }
}

if (! function_exists('tenant_storage_url')) {
    /**
     * Get the storage URL for a tenant asset.
     */
    function tenant_storage_url(string $path = ''): string
    {
        return TenantHelper::storageUrl($path);
    }
}

if (! function_exists('generate_order_number')) {
    /**
     * Generate a unique document number with prefix.
     */
    function generate_order_number(string $prefix = 'INV'): string
    {
        return NumberHelper::generateOrderNumber($prefix);
    }
}

if (! function_exists('redirect_to_dashboard')) {
    /**
     * Redirect authenticated user to their respective dashboard (Tenant or SuperAdmin).
     */
    function redirect_to_dashboard(string $queryParams = ''): \Illuminate\Http\RedirectResponse
    {
        $user = auth()->user();
        if ($user) {
            if ($user->hasRole('super-admin')) {
                return redirect()->intended(route('superadmin.dashboard') . $queryParams);
            }
            if ($user->tenant) {
                return redirect()->intended(route('tenant.dashboard', ['tenant' => $user->tenant->slug]) . $queryParams);
            }
        }
        return redirect()->intended('/');
    }
}
