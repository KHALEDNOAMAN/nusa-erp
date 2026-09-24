<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind a default null tenant into the container
        // This will be overridden by IdentifyTenant middleware
        $this->app->bind('currentTenant', fn () => null);
        $this->app->bind('currentTenantId', fn () => null);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Eloquent safety settings
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());

        // Use Tailwind CSS pagination by default
        Paginator::useTailwind();

        // Super Admin bypasses all Gates
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });

        // Blade directives
        $this->registerBladeDirectives();
    }

    /**
     * Register custom Blade directives.
     */
    private function registerBladeDirectives(): void
    {
        // @tenant — check if inside a tenant context
        Blade::if('tenant', function () {
            return app('currentTenant') !== null;
        });

        // @superadmin — check if user is super admin
        Blade::if('superadmin', function () {
            return auth()->check() && auth()->user()->hasRole('super-admin');
        });

        // @role('owner') — check role
        Blade::if('role', function (string $role) {
            return auth()->check() && auth()->user()->hasRole($role);
        });

        // @can('product.create') — already provided by Laravel, but adding alias
        // @money($amount) — format as Rupiah
        Blade::directive('money', function ($expression) {
            return "<?php echo format_currency($expression); ?>";
        });

        // @compactMoney($amount)
        Blade::directive('compactMoney', function ($expression) {
            return "<?php echo compact_currency($expression); ?>";
        });
    }
}
