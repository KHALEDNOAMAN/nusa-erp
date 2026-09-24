<?php

namespace App\Domains\Tenant\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Tenant\Models\TenantSetting;
use Illuminate\Http\Request;
use Exception;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan toko.
     */
    public function index()
    {
        $tenant = app('currentTenant');
        $tenant->load('settings');

        // Load tax settings dari key-value store
        $taxEnabled = $tenant->settings->firstWhere('key', 'tax_enabled')?->value ?? '0';
        $taxRate    = $tenant->settings->firstWhere('key', 'tax_rate')?->value ?? '11';

        return view('tenant.settings.index', compact('tenant', 'taxEnabled', 'taxRate'));
    }

    /**
     * Update detail/pengaturan toko.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        try {
            $tenant = app('currentTenant');
            
            $tenant->update([
                'name'    => $request->name,
                'email'   => $request->email,
                'phone'   => $request->phone,
                'address' => $request->address,
            ]);

            // Save tax settings to key-value store
            $tenantId = $tenant->id;
            TenantSetting::updateOrCreate(
                ['tenant_id' => $tenantId, 'key' => 'tax_enabled'],
                ['value' => $request->boolean('tax_enabled') ? '1' : '0', 'group' => 'finance']
            );
            TenantSetting::updateOrCreate(
                ['tenant_id' => $tenantId, 'key' => 'tax_rate'],
                ['value' => (string) max(0, min(100, (float) ($request->tax_rate ?? 11))), 'group' => 'finance']
            );

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Pengaturan toko berhasil diperbarui.',
                    'tenant'  => $tenant,
                    'tax_enabled' => $request->boolean('tax_enabled') ? '1' : '0',
                    'tax_rate'    => $request->tax_rate ?? '11',
                ]);
            }

            return redirect()->back()->with('success', 'Pengaturan toko berhasil diperbarui.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal memperbarui pengaturan: ' . $e->getMessage());
        }
    }
}
