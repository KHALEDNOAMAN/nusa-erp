<?php

namespace App\Domains\CRM\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Sales\Models\Customer;
use Illuminate\Http\Request;
use Exception;

class CrmCustomerController extends Controller
{
    /**
     * Tampilkan daftar pelanggan CRM dengan statistika loyalitas.
     */
    public function index()
    {
        $customers = Customer::withCount('orders')
            ->latest()
            ->get();

        // Statistika ringkasan
        $totalCount = $customers->count();
        $vipCount = $customers->where('customer_type', 'vip')->count();
        $memberCount = $customers->where('customer_type', 'member')->count();
        $totalLoyaltyPoints = $customers->sum('loyalty_points');

        return view('crm.customers.index', compact(
            'customers', 'totalCount', 'vipCount', 'memberCount', 'totalLoyaltyPoints'
        ));
    }

    /**
     * Tambah pelanggan baru ke CRM.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'customer_type' => 'required|in:regular,member,vip',
        ]);

        try {
            $tenantId = app('currentTenantId');

            $customer = Customer::create([
                'tenant_id' => $tenantId,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'customer_type' => $request->customer_type,
                'loyalty_points' => 0,
            ]);

            if ($request->ajax()) {
                $customer->loadCount('orders');
                return response()->json(['success' => true, 'message' => 'Pelanggan baru berhasil didaftarkan ke CRM.', 'data' => $customer]);
            }
            return redirect()->back()->with('success', 'Pelanggan baru berhasil didaftarkan ke CRM.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftarkan pelanggan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus pelanggan dari CRM (Soft Delete).
     */
    public function destroy(Request $request, $tenant, Customer $customer)
    {
        $tenantId = app('currentTenantId');
        if ($customer->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            $customer->delete();
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Data pelanggan berhasil dihapus.']);
            }
            return redirect()->back()->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus pelanggan: ' . $e->getMessage());
        }
    }
}
