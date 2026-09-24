<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| NusaERP Web Routes
|--------------------------------------------------------------------------
|
| Routes are organized into groups:
| 1. Public routes (landing, login, register)
| 2. Tenant routes (prefixed with /t/{tenant})
| 3. Super Admin routes (prefixed with /superadmin)
|
*/

// -------------------------------------------------------
// Landing Page (Welcome / Marketing)
// -------------------------------------------------------
Route::get('/', function () {
    return view('welcome');
})->name('home');

// -------------------------------------------------------
// Tenant Routes
// All tenant routes are scoped to /t/{tenant}/...
// Middleware: IdentifyTenant → EnsureTenantActive → auth
// -------------------------------------------------------
Route::prefix('t/{tenant}')
    ->middleware([
        'web',
        \App\Support\Middleware\IdentifyTenant::class,
        \App\Support\Middleware\EnsureTenantActive::class,
    ])
    ->name('tenant.')
    ->group(function () {

        // ---- Auth routes (guest only inside tenant) ----
        Route::middleware('guest')->group(function () {
            Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])
                ->name('login');
            Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store'])
                ->name('login.post');
        });

        Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
            ->name('logout')
            ->middleware('auth');

        // ---- Authenticated tenant routes ----
        Route::middleware(['auth', 'verified'])->group(function () {

            // Dashboard
            Route::get('/dashboard', [\App\Domains\Tenant\Http\Controllers\DashboardController::class, 'index'])
                ->name('dashboard');

            // Profile
            Route::prefix('profile')->name('profile.')->group(function () {
                Route::get('/', [ProfileController::class, 'edit'])->name('edit');
                Route::patch('/', [ProfileController::class, 'update'])->name('update');
                Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
            });

            // ---- POS ----
            Route::prefix('pos')->name('pos.')->group(function () {
                Route::get('/', [\App\Domains\POS\Http\Controllers\PosController::class, 'index'])->name('index');
                Route::post('/transaction', [\App\Domains\POS\Http\Controllers\PosController::class, 'store'])->name('store');
                Route::get('/receipt/{order}', [\App\Domains\POS\Http\Controllers\PosController::class, 'receipt'])->name('receipt');
            });

            // ---- Inventory ----
            Route::prefix('inventory')->name('inventory.')->group(function () {
                Route::resource('products', \App\Domains\Inventory\Http\Controllers\ProductController::class);
                Route::post('products/{product}/adjust-stock', [\App\Domains\Inventory\Http\Controllers\ProductController::class, 'adjustStock'])->name('products.adjust-stock');
            });

            // ---- Sales ----
            Route::prefix('sales')->name('sales.')->group(function () {
                Route::resource('orders', \App\Domains\Sales\Http\Controllers\SaleOrderController::class)->only(['index', 'show', 'store', 'destroy']);
                Route::get('orders/{order}/invoice', [\App\Domains\Sales\Http\Controllers\SaleOrderController::class, 'invoice'])->name('orders.invoice');
                Route::post('orders/{order}/payments', [\App\Domains\Sales\Http\Controllers\SaleOrderController::class, 'recordPayment'])->name('orders.payments.store');
                Route::resource('returns', \App\Domains\Sales\Http\Controllers\SaleReturnController::class)->only(['index', 'store', 'destroy']);
            });

            // ---- Purchase ----
            Route::prefix('purchase')->name('purchase.')->group(function () {
                Route::resource('orders', \App\Domains\Purchase\Http\Controllers\PurchaseOrderController::class)->only(['index', 'show', 'store', 'destroy']);
                Route::get('orders/{order}/print', [\App\Domains\Purchase\Http\Controllers\PurchaseOrderController::class, 'printView'])->name('orders.print');
                Route::resource('suppliers', \App\Domains\Purchase\Http\Controllers\SupplierController::class);
                Route::resource('returns', \App\Domains\Purchase\Http\Controllers\PurchaseReturnController::class)->only(['index', 'store', 'destroy']);
            });


            // ---- Finance ----
            Route::prefix('finance')->name('finance.')->group(function () {
                Route::resource('transactions', \App\Domains\Finance\Http\Controllers\TransactionController::class)->only(['index', 'store', 'destroy']);
                
                Route::post('accounts', ['App\Domains\Finance\Http\Controllers\TransactionController', 'storeAccount'])->name('accounts.store');
                Route::put('accounts/{account}', ['App\Domains\Finance\Http\Controllers\TransactionController', 'updateAccount'])->name('accounts.update');
                Route::delete('accounts/{account}', ['App\Domains\Finance\Http\Controllers\TransactionController', 'destroyAccount'])->name('accounts.destroy');
                Route::post('categories', ['App\Domains\Finance\Http\Controllers\TransactionController', 'storeCategory'])->name('categories.store');
                Route::delete('categories/{category}', ['App\Domains\Finance\Http\Controllers\TransactionController', 'destroyCategory'])->name('categories.destroy');
            });

            // ---- CRM ----
            Route::prefix('crm')->name('crm.')->group(function () {
                Route::resource('customers', \App\Domains\CRM\Http\Controllers\CrmCustomerController::class)->only(['index', 'store', 'destroy']);
            });

            // ---- Employee ----
            Route::prefix('employee')->name('employee.')->group(function () {
                Route::resource('employees', \App\Domains\Employee\Http\Controllers\EmployeeController::class)->only(['index', 'store', 'destroy']);
                Route::resource('payroll', \App\Domains\Employee\Http\Controllers\PayrollController::class)->only(['index', 'store', 'show', 'destroy']);
                Route::post('payroll/{payroll}/finalize', [\App\Domains\Employee\Http\Controllers\PayrollController::class, 'finalize'])->name('payroll.finalize');
                Route::get('payroll/{payroll}/slip/{slip}', [\App\Domains\Employee\Http\Controllers\PayrollController::class, 'slip'])->name('payroll.slip');
            });

            // ---- Stock Opname ----
            Route::prefix('inventory')->name('inventory.')->group(function () {
                Route::resource('opname', \App\Domains\Inventory\Http\Controllers\StockOpnameController::class)->only(['index', 'store', 'show', 'destroy']);
                Route::post('opname/{opname}/finalize', [\App\Domains\Inventory\Http\Controllers\StockOpnameController::class, 'finalize'])->name('opname.finalize');
                Route::put('opname/{opname}/items/{item}', [\App\Domains\Inventory\Http\Controllers\StockOpnameController::class, 'updateItem'])->name('opname.items.update');
            });

            // ---- Reports ----
            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('sales', [\App\Domains\Reports\Http\Controllers\ReportController::class, 'sales'])->name('sales');
                Route::get('purchase', [\App\Domains\Reports\Http\Controllers\ReportController::class, 'purchase'])->name('purchase');
                Route::get('inventory', [\App\Domains\Reports\Http\Controllers\ReportController::class, 'inventory'])->name('inventory');
                Route::get('finance', [\App\Domains\Reports\Http\Controllers\ReportController::class, 'finance'])->name('finance');
                Route::get('{type}/export', [\App\Domains\Reports\Http\Controllers\ReportController::class, 'export'])->name('export');
            });

            // ---- Settings ----
            Route::prefix('settings')->name('settings.')->group(function () {
                Route::get('/', [\App\Domains\Tenant\Http\Controllers\SettingController::class, 'index'])->name('index');
                Route::post('/', [\App\Domains\Tenant\Http\Controllers\SettingController::class, 'update'])->name('update');
                
                // User & Role Management
                Route::resource('users', \App\Domains\Tenant\Http\Controllers\UserManagementController::class)->except(['create', 'edit']);
            });

        });

    });

// -------------------------------------------------------
// Super Admin Routes
// -------------------------------------------------------
/*
Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['web', 'auth'])
    ->group(base_path('routes/superadmin.php'));
*/

// Include auth routes (Breeze generated)
require __DIR__ . '/auth.php';
