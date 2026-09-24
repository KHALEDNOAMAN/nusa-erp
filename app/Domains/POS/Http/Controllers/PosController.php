<?php

namespace App\Domains\POS\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\Product;
use App\Domains\Sales\Models\Customer;
use App\Domains\Sales\Models\SaleOrder;
use App\Domains\POS\Services\PosService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class PosController extends Controller
{
    protected PosService $posService;

    public function __construct(PosService $posService)
    {
        $this->posService = $posService;
    }

    /**
     * Tampilkan halaman Kasir POS.
     */
    public function index()
    {
        $products = Product::with(['category', 'unit', 'stocks'])
            ->where('is_active', true)
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('pos.index', compact('products', 'customers'));
    }

    /**
     * Jalankan transaksi checkout POS.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,transfer,qris',
            'paid_amount' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        try {
            $order = $this->posService->processCheckout($request->all(), Auth::id());

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diselesaikan.',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'redirect_url' => route('tenant.pos.receipt', [
                    'tenant' => request()->route('tenant'),
                    'order' => $order->id
                ])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Tampilkan struk belanja thermal.
     */
    public function receipt($tenant, SaleOrder $order)
    {
        // Pastikan order ini belongs to tenant saat ini
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $order->load(['items.product', 'customer', 'user', 'warehouse']);

        return view('pos.receipt', compact('order'));
    }
}
