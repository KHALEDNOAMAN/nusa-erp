<?php

namespace App\Support\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureTenantActive Middleware
 *
 * Checks that the current tenant's subscription is valid
 * and that the tenant account is not suspended.
 */
class EnsureTenantActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = app('currentTenant');

        if (!$tenant) {
            return redirect()->route('login');
        }

        // Bypass check for logout route so users can exit expired/suspended states
        if ($request->routeIs('tenant.logout')) {
            return $next($request);
        }

        // Check if tenant is suspended
        if ($tenant->status === 'suspended') {
            return response()->view('errors.tenant-suspended', ['tenant' => $tenant], 403);
        }

        // Check if trial has expired (and no active subscription)
        if ($tenant->status === 'trial' && $tenant->trial_ends_at && $tenant->trial_ends_at->isPast()) {
            return response()->view('errors.trial-expired', ['tenant' => $tenant], 402);
        }

        // Check if subscription has expired
        if ($tenant->status === 'expired') {
            return response()->view('errors.subscription-expired', ['tenant' => $tenant], 402);
        }

        return $next($request);
    }
}
