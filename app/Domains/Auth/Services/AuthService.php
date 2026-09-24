<?php

namespace App\Domains\Auth\Services;

use App\Core\Abstracts\BaseService;
use App\Domains\Employee\Models\Department;
use App\Domains\Employee\Models\Employee;
use App\Domains\Employee\Models\Position;
use App\Domains\Finance\Models\Account;
use App\Domains\Inventory\Models\Warehouse;
use App\Domains\Tenant\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AuthService extends BaseService
{
    /**
     * Register a new Tenant along with its Owner, default Warehouse, and default Account.
     */
    public function registerTenant(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // 1. Create the Tenant
            $tenant = Tenant::create([
                'name' => $data['company_name'],
                'slug' => $data['company_slug'],
                'email' => $data['email'],
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(config('nusaerp.tenant.trial_days', 14)),
            ]);

            // Temporarily set tenant ID in request context for auto-injection by HasTenant models
            app()->instance('currentTenantId', $tenant->id);
            app()->instance('currentTenant', $tenant);

            // 2. Create Default Warehouse
            Warehouse::create([
                'tenant_id' => $tenant->id,
                'name' => 'Gudang Utama',
                'location' => 'Pusat',
                'is_default' => true,
                'is_active' => true,
            ]);

            // 3. Create Default Cash Account
            Account::create([
                'tenant_id' => $tenant->id,
                'name' => 'Kas Utama',
                'type' => 'cash',
                'balance' => 0,
                'is_active' => true,
            ]);

            // 4. Create the User (Owner)
            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);

            // 5. Ensure Spatie Tenant-aware Roles exist and assign 'owner' to this User
            // Note: Since Spatie Permissions are global or scoped, we scope by setting guard_name.
            // Let's create the 'owner' role if it doesn't exist
            $ownerRole = Role::findOrCreate('owner', 'web');
            $user->assignRole($ownerRole);

            // Create default departments
            Department::create([
                'tenant_id' => $tenant->id,
                'name' => 'Manajemen',
                'description' => 'Departemen Manajemen Utama',
            ]);

            // Create default employee profile for the owner
            Employee::create([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'name' => $user->name,
                'status' => 'active',
            ]);

            return $user;
        });
    }
}
