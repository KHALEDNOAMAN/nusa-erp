<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
| These routes are for the NusaERP Super Admin panel only.
| Access requires 'super-admin' role.
*/

Route::middleware(['role:super-admin'])->group(function () {

    Route::get('/dashboard', [\App\Domains\SuperAdmin\Http\Controllers\SuperAdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Tenant Management
    Route::resource('tenants', \App\Domains\SuperAdmin\Http\Controllers\TenantManagementController::class);
    Route::post('tenants/{tenant}/suspend', [\App\Domains\SuperAdmin\Http\Controllers\TenantManagementController::class, 'suspend'])
        ->name('tenants.suspend');
    Route::post('tenants/{tenant}/activate', [\App\Domains\SuperAdmin\Http\Controllers\TenantManagementController::class, 'activate'])
        ->name('tenants.activate');

    // Subscription Plans
    Route::resource('plans', \App\Domains\SuperAdmin\Http\Controllers\PlanController::class);

    // Subscriptions
    Route::resource('subscriptions', \App\Domains\SuperAdmin\Http\Controllers\SubscriptionController::class);

    // System Settings
    Route::get('settings', [\App\Domains\SuperAdmin\Http\Controllers\SystemSettingController::class, 'index'])
        ->name('settings.index');
    Route::post('settings', [\App\Domains\SuperAdmin\Http\Controllers\SystemSettingController::class, 'update'])
        ->name('settings.update');

    // Audit Logs
    Route::get('logs', [\App\Domains\SuperAdmin\Http\Controllers\AuditLogController::class, 'index'])
        ->name('logs.index');

    // Announcements
    Route::resource('announcements', \App\Domains\SuperAdmin\Http\Controllers\AnnouncementController::class);

});
