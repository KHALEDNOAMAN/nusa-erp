<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define Granular Permissions grouped by module
        $permissionsByModule = [
            'inventory' => [
                'product.view', 'product.create', 'product.edit', 'product.delete', 'product.export',
                'category.view', 'category.create', 'category.edit', 'category.delete',
                'brand.view', 'brand.create', 'brand.edit', 'brand.delete',
                'stock.view', 'stock.adjust', 'stock.transfer', 'stock.opname',
            ],
            'pos' => [
                'pos.access', 'pos.create', 'pos.discount', 'pos.refund', 'pos.print',
            ],
            'sales' => [
                'sale.view', 'sale.create', 'sale.edit', 'sale.delete', 'sale.export',
                'customer.view', 'customer.create', 'customer.edit', 'customer.delete',
                'invoice.view', 'invoice.create', 'invoice.send',
            ],
            'purchase' => [
                'purchase.view', 'purchase.create', 'purchase.edit', 'purchase.delete', 'purchase.approve',
                'supplier.view', 'supplier.create', 'supplier.edit', 'supplier.delete',
            ],
            'finance' => [
                'finance.view', 'finance.create', 'finance.edit', 'finance.delete', 'finance.export',
                'account.view', 'account.manage',
            ],
            'employee' => [
                'employee.view', 'employee.create', 'employee.edit', 'employee.delete',
                'attendance.view', 'attendance.manage',
                'payroll.view', 'payroll.process',
            ],
            'reports' => [
                'report.sales', 'report.purchase', 'report.inventory', 'report.finance',
            ],
            'settings' => [
                'setting.view', 'setting.manage',
                'user.view', 'user.create', 'user.edit', 'user.delete',
                'role.view', 'role.manage',
            ],
        ];

        // Flatten permissions and create them
        $allPermissions = [];
        foreach ($permissionsByModule as $module => $perms) {
            foreach ($perms as $perm) {
                Permission::findOrCreate($perm, 'web');
                $allPermissions[] = $perm;
            }
        }

        // Clear cache again so newly created permissions are registered
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Setup Roles and assign permissions
        
        // Owner - Full Access to everything
        $owner = Role::findOrCreate('owner', 'web');
        $owner->syncPermissions($allPermissions);

        // Admin - Most operations except critical billing/deletes
        $admin = Role::findOrCreate('admin', 'web');
        $adminPermissions = array_diff($allPermissions, [
            'payroll.process', 'setting.manage', 'user.delete', 'role.manage', 'product.delete', 'finance.delete'
        ]);
        $admin->syncPermissions($adminPermissions);

        // Cashier - Strictly POS and basic customer tracking
        $cashier = Role::findOrCreate('cashier', 'web');
        $cashier->syncPermissions([
            'pos.access', 'pos.create', 'pos.print', 'pos.discount',
            'customer.view', 'customer.create',
            'product.view', 'stock.view',
        ]);

        // Warehouse Staff - Inventory and stock adjustment
        $warehouse = Role::findOrCreate('warehouse', 'web');
        $warehouse->syncPermissions([
            'product.view', 'product.create', 'product.edit',
            'category.view', 'brand.view',
            'stock.view', 'stock.adjust', 'stock.transfer', 'stock.opname',
            'report.inventory',
        ]);

        // HR - Employee management & payroll
        $hr = Role::findOrCreate('hr', 'web');
        $hr->syncPermissions([
            'employee.view', 'employee.create', 'employee.edit', 'employee.delete',
            'attendance.view', 'attendance.manage',
            'payroll.view', 'payroll.process',
        ]);

        // Finance Staff - Cash flow ledger & financial accounts
        $finance = Role::findOrCreate('finance', 'web');
        $finance->syncPermissions([
            'finance.view', 'finance.create', 'finance.edit', 'finance.export',
            'account.view', 'account.manage',
            'report.finance', 'report.sales', 'report.purchase',
        ]);

        // Marketing Staff - Customer relations
        $marketing = Role::findOrCreate('marketing', 'web');
        $marketing->syncPermissions([
            'customer.view', 'customer.create', 'customer.edit', 'customer.delete',
            'report.sales',
        ]);

        // Viewer - Read only access across modules
        $viewer = Role::findOrCreate('viewer', 'web');
        $viewerPermissions = array_filter($allPermissions, function ($perm) {
            return str_contains($perm, '.view') || str_contains($perm, 'report.');
        });
        $viewer->syncPermissions($viewerPermissions);

        // Super Admin - Explicit access to all just in case, though bypassed in AppServiceProvider
        $superAdmin = Role::findOrCreate('super-admin', 'web');
        $superAdmin->syncPermissions($allPermissions);

        $this->command->info('Roles and permissions seeded successfully!');
    }
}
