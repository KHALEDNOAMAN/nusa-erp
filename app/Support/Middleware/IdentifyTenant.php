<?php

namespace App\Support\Middleware;

use App\Domains\Tenant\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * IdentifyTenant Middleware
 *
 * Resolves the current tenant from the request and binds it
 * into the application container for the entire request lifecycle.
 *
 * Strategy: Path-based identification → /t/{slug}/...
 * (Can be extended to support subdomain in production)
 */
class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('tenant');

        if (!$slug) {
            abort(404, 'Tenant tidak ditemukan.');
        }

        $tenant = Tenant::withoutGlobalScopes()
            ->where('slug', $slug)
            ->first();

        if (!$tenant) {
            abort(404, 'Tenant tidak ditemukan.');
        }

        // Bind tenant into the app container
        app()->instance('currentTenant', $tenant);
        app()->instance('currentTenantId', $tenant->id);

        // Share with all views
        view()->share('currentTenant', $tenant);

        // Set cache prefix for this tenant
        config(['cache.prefix' => 'tenant_' . $tenant->id . '_']);

        return $next($request);
    }
}
