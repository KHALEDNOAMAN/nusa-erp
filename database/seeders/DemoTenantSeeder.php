<?php

namespace Database\Seeders;

use App\Domains\Employee\Models\Department;
use App\Domains\Employee\Models\Employee;
use App\Domains\Finance\Models\Account;
use App\Domains\Inventory\Models\Warehouse;
use App\Domains\Tenant\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Roles and Permissions via PermissionSeeder
        $this->call(PermissionSeeder::class);

        // 2. Seed Super Admin User (null tenant_id)
        $superAdmin = User::create([
            'tenant_id' => null,
            'name' => 'NusaERP Super Admin',
            'email' => 'superadmin@nusaerp.id',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('super-admin');

        // 3. Seed Demo Tenant
        $tenant = Tenant::create([
            'name' => 'Toko Kopi Nusa',
            'slug' => 'toko-kopi',
            'email' => 'contact@tokokopi.com',
            'phone' => '08123456789',
            'address' => 'Jl. Nusantara No. 45, Jakarta',
            'status' => 'active',
            'trial_ends_at' => now()->addDays(30),
        ]);

        // Bind tenant context for HasTenant auto-injection
        app()->instance('currentTenantId', $tenant->id);
        app()->instance('currentTenant', $tenant);

        // 4. Seed default Warehouse
        $warehouse = Warehouse::create([
            'tenant_id' => $tenant->id,
            'name' => 'Gudang Utama',
            'location' => 'Jakarta Selatan',
            'is_default' => true,
            'is_active' => true,
        ]);

        // 5. Seed default Cash Account
        Account::create([
            'tenant_id' => $tenant->id,
            'name' => 'Kas Utama',
            'type' => 'cash',
            'balance' => 5000000.00, // Rp 5.000.000
            'is_active' => true,
        ]);

        // 6. Seed Demo Owner User
        $ownerUser = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Budi Kopi',
            'email' => 'owner@tokokopi.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $ownerUser->assignRole('owner');

        // 7. Seed default Department
        $dept = Department::create([
            'tenant_id' => $tenant->id,
            'name' => 'Manajemen',
            'description' => 'Departemen Manajemen Utama',
        ]);

        // 8. Seed default Employee profile for Owner
        Employee::create([
            'tenant_id' => $tenant->id,
            'user_id' => $ownerUser->id,
            'department_id' => $dept->id,
            'name' => 'Budi Kopi',
            'nik' => '3171012345678901',
            'employee_id' => 'EMP-2026-00001',
            'join_date' => now(),
            'salary' => 10000000.00, // Rp 10.000.000
            'status' => 'active',
        ]);

        // 9. Seed default Product Unit
        $unit = \App\Domains\Inventory\Models\ProductUnit::create([
            'tenant_id' => $tenant->id,
            'name' => 'Pcs',
            'abbreviation' => 'pcs',
        ]);

        // 10. Seed default Product Categories
        $catKopi = \App\Domains\Inventory\Models\ProductCategory::create([
            'tenant_id' => $tenant->id,
            'name' => 'Kopi',
            'slug' => 'kopi',
        ]);

        $catMakanan = \App\Domains\Inventory\Models\ProductCategory::create([
            'tenant_id' => $tenant->id,
            'name' => 'Makanan',
            'slug' => 'makanan',
        ]);

        // 11. Seed Products
        $p1 = \App\Domains\Inventory\Models\Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $catKopi->id,
            'unit_id' => $unit->id,
            'name' => 'Espresso Hot',
            'slug' => 'espresso-hot',
            'sku' => 'SKU-ESP-01',
            'selling_price' => 15000.00,
            'is_active' => true,
            'min_stock' => 5,
        ]);

        $p2 = \App\Domains\Inventory\Models\Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $catKopi->id,
            'unit_id' => $unit->id,
            'name' => 'Cafe Latte Ice',
            'slug' => 'cafe-latte-ice',
            'sku' => 'SKU-LAT-02',
            'selling_price' => 25000.00,
            'is_active' => true,
            'min_stock' => 5,
        ]);

        $p3 = \App\Domains\Inventory\Models\Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $catMakanan->id,
            'unit_id' => $unit->id,
            'name' => 'Butter Croissant',
            'slug' => 'butter-croissant',
            'sku' => 'SKU-CRO-03',
            'selling_price' => 20000.00,
            'is_active' => true,
            'min_stock' => 5,
        ]);

        // 12. Seed Product Stocks
        \App\Domains\Inventory\Models\ProductStock::create([
            'tenant_id' => $tenant->id,
            'product_id' => $p1->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 100.00,
        ]);

        \App\Domains\Inventory\Models\ProductStock::create([
            'tenant_id' => $tenant->id,
            'product_id' => $p2->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 120.00,
        ]);

        \App\Domains\Inventory\Models\ProductStock::create([
            'tenant_id' => $tenant->id,
            'product_id' => $p3->id,
            'warehouse_id' => $warehouse->id,
            'quantity' => 45.00,
        ]);

        // 13. Seed default Customer
        \App\Domains\Sales\Models\Customer::create([
            'tenant_id' => $tenant->id,
            'name' => 'Andi Susanto',
            'email' => 'andi@gmail.com',
            'phone' => '08987654321',
            'customer_type' => 'regular',
        ]);

        // 14. Seed default Supplier
        \App\Domains\Purchase\Models\Supplier::create([
            'tenant_id' => $tenant->id,
            'name' => 'Grosir Biji Kopi Nusantara',
            'email' => 'grosir@kopinusantara.com',
            'phone' => '081122334455',
            'address' => 'Kawasan Industri Kopi, Bandung',
        ]);

        // 15. Seed default Transaction Categories
        \App\Domains\Finance\Models\TransactionCategory::create([
            'tenant_id' => $tenant->id,
            'name' => 'Penjualan Toko',
            'type' => 'income',
            'color' => '#10b981',
        ]);

        \App\Domains\Finance\Models\TransactionCategory::create([
            'tenant_id' => $tenant->id,
            'name' => 'Operasional',
            'type' => 'expense',
            'color' => '#ef4444',
        ]);

        \App\Domains\Finance\Models\TransactionCategory::create([
            'tenant_id' => $tenant->id,
            'name' => 'Gaji Karyawan',
            'type' => 'expense',
            'color' => '#f59e0b',
        ]);

        \App\Domains\Finance\Models\TransactionCategory::create([
            'tenant_id' => $tenant->id,
            'name' => 'Sewa Tempat',
            'type' => 'expense',
            'color' => '#3b82f6',
        ]);

        // 16. Seed default Departments & Positions
        $d1 = \App\Domains\Employee\Models\Department::create([
            'tenant_id' => $tenant->id,
            'name' => 'Operasional Barista',
            'description' => 'Staf pembuat kopi, kasir outlet, dan pelayan meja.',
        ]);

        $d2 = \App\Domains\Employee\Models\Department::create([
            'tenant_id' => $tenant->id,
            'name' => 'Manajemen & Keuangan',
            'description' => 'Administrasi kantor, pembukuan keuangan, dan manajer operasional.',
        ]);

        $d3 = \App\Domains\Employee\Models\Department::create([
            'tenant_id' => $tenant->id,
            'name' => 'Gudang & Logistik',
            'description' => 'Staf pengadaan biji kopi, logistik restock, dan pengiriman.',
        ]);

        \App\Domains\Employee\Models\Position::create([
            'tenant_id' => $tenant->id,
            'name' => 'Store Manager',
            'description' => 'Penanggung jawab harian operasional outlet.',
        ]);

        \App\Domains\Employee\Models\Position::create([
            'tenant_id' => $tenant->id,
            'name' => 'Senior Barista',
            'description' => 'Staf barista penyaji racikan kopi premium.',
        ]);

        \App\Domains\Employee\Models\Position::create([
            'tenant_id' => $tenant->id,
            'name' => 'Staff Gudang',
            'description' => 'Pengawas bongkar muat logistik bahan baku.',
        ]);

        \App\Domains\Employee\Models\Position::create([
            'tenant_id' => $tenant->id,
            'name' => 'Kasir',
            'description' => 'Staf terminal kasir POS pembayaran.',
        ]);

        $this->command->info('Demo Tenant (toko-kopi) and Users seeded successfully!');
        $this->command->info('Owner: owner@tokokopi.com / password');
        $this->command->info('Super Admin: superadmin@nusaerp.id / password');
    }
}
