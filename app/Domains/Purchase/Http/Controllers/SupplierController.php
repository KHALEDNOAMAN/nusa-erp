<?php

namespace App\Domains\Purchase\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Purchase\Models\Supplier;
use Illuminate\Http\Request;
use Exception;

class SupplierController extends Controller
{
    /**
     * Tampilkan daftar supplier.
     */
    public function index(Request $request)
    {
        $suppliers = Supplier::latest()->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'suppliers' => $suppliers
            ]);
        }

        return view('purchase.suppliers.index', compact('suppliers'));
    }

    /**
     * Simpan supplier baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'payment_terms' => 'nullable|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        try {
            $tenantId = app('currentTenantId');
            $supplier = Supplier::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'payment_terms' => $request->payment_terms ?? 0,
                'credit_limit' => $request->credit_limit ?? 0.00,
            ]);

            if ($request->ajax()) {
                $freshSuppliers = Supplier::latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Supplier berhasil ditambahkan.',
                    'supplier' => $supplier,
                    'suppliers' => $freshSuppliers
                ]);
            }

            return redirect()->back()->with('success', 'Supplier berhasil ditambahkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan supplier: ' . $e->getMessage());
        }
    }

    /**
     * Perbarui supplier.
     */
    public function update(Request $request, $tenant, Supplier $supplier)
    {
        $tenantId = app('currentTenantId');
        if ($supplier->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'payment_terms' => 'nullable|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        try {
            $supplier->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'payment_terms' => $request->payment_terms ?? 0,
                'credit_limit' => $request->credit_limit ?? 0.00,
            ]);

            if ($request->ajax()) {
                $freshSuppliers = Supplier::latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Supplier berhasil diperbarui.',
                    'supplier' => $supplier,
                    'suppliers' => $freshSuppliers
                ]);
            }

            return redirect()->back()->with('success', 'Supplier berhasil diperbarui.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui supplier: ' . $e->getMessage());
        }
    }

    /**
     * Hapus supplier.
     */
    public function destroy(Request $request, $tenant, Supplier $supplier)
    {
        $tenantId = app('currentTenantId');
        if ($supplier->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            // Check if there are active purchase orders
            if ($supplier->orders()->exists()) {
                throw new Exception('Supplier tidak dapat dihapus karena memiliki riwayat transaksi pembelian.');
            }

            $supplier->delete();

            if ($request->ajax()) {
                $freshSuppliers = Supplier::latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Supplier berhasil dihapus.',
                    'suppliers' => $freshSuppliers
                ]);
            }

            return redirect()->back()->with('success', 'Supplier berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus supplier: ' . $e->getMessage());
        }
    }
}
