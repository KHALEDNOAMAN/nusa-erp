<?php

namespace App\Domains\Tenant\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class UserManagementController extends Controller
{
    /**
     * Tampilkan daftar user & role.
     */
    public function index(Request $request)
    {
        // Load users belonging to the current tenant with their roles
        $users = User::with('roles')->latest()->get();
        $roles = Role::orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'users' => $users
            ]);
        }

        return view('tenant.users.index', compact('users', 'roles'));
    }

    /**
     * Daftarkan user baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'role' => 'required|exists:roles,name',
        ]);

        try {
            $user = DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');
                
                $user = User::create([
                    'tenant_id' => $tenantId,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => Hash::make($request->password),
                    'is_active' => true,
                ]);

                $user->assignRole($request->role);

                return $user;
            });

            if ($request->ajax()) {
                $freshUsers = User::with('roles')->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil ditambahkan.',
                    'user' => $user,
                    'users' => $freshUsers
                ]);
            }

            return redirect()->back()->with('success', 'User berhasil ditambahkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user: ' . $e->getMessage());
        }
    }

    /**
     * Perbarui detail user.
     */
    public function update(Request $request, $tenant, User $user)
    {
        $tenantId = app('currentTenantId');
        if ($user->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'role' => 'required|exists:roles,name',
            'is_active' => 'required|boolean',
        ]);

        try {
            DB::transaction(function () use ($request, $user) {
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'is_active' => $request->is_active,
                ]);

                if ($request->filled('password')) {
                    $user->update([
                        'password' => Hash::make($request->password)
                    ]);
                }

                // Sync Role
                $user->syncRoles([$request->role]);
            });

            if ($request->ajax()) {
                $freshUsers = User::with('roles')->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil diperbarui.',
                    'user' => $user,
                    'users' => $freshUsers
                ]);
            }

            return redirect()->back()->with('success', 'User berhasil diperbarui.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    /**
     * Hapus user.
     */
    public function destroy(Request $request, $tenant, User $user)
    {
        $tenantId = app('currentTenantId');
        if ($user->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        // Prevent self deletion
        if (Auth::id() === $user->id) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Anda tidak bisa menghapus akun Anda sendiri.'], 422);
            }
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        try {
            $user->delete();

            if ($request->ajax()) {
                $freshUsers = User::with('roles')->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil dihapus.',
                    'users' => $freshUsers
                ]);
            }

            return redirect()->back()->with('success', 'User berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }
}
