<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        $middleware->redirectTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('t/*')) {
                $segments = $request->segments();
                if (count($segments) >= 2 && $segments[0] === 't') {
                    $slug = $segments[1];
                    return route('tenant.login', ['tenant' => $slug]);
                }
            }
            return route('login');
        });

        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            $user = $request->user();
            if ($user) {
                if ($user->hasRole('super-admin')) {
                    return route('superadmin.dashboard');
                }
                return route('tenant.dashboard', ['tenant' => $user->tenant->slug]);
            }
            return route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
