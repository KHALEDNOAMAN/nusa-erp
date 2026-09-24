<?php

namespace App\Domains\Inventory\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\ProductCategory;
use App\Domains\Inventory\Models\ProductStock;
use App\Domains\Inventory\Models\ProductUnit;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Inventory\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk & stok.
     */
    public function index()
    {
        $products = Product::with(['category', 'unit', 'stocks'])
            ->orderBy('name')
            ->get();

        $categories = ProductCategory::orderBy('name')->get();
        $units = ProductUnit::orderBy('name')->get();

        return view('inventory.products.index', compact('products', 'categories', 'units'));
    }

    /**
     * Simpan produk baru beserta stok awal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|exists:product_categories,id',
            'unit_id' => 'required|exists:product_units,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'initial_stock' => 'required|numeric|min:0',
        ]);

        try {
            $newProduct = null;
            DB::transaction(function () use ($request, &$newProduct) {
                $tenantId = app('currentTenantId');
                
                // Get default warehouse
                $warehouse = Warehouse::where('is_default', true)->first();
                if (!$warehouse) {
                    throw new Exception('Gudang default tidak ditemukan. Harap atur gudang default terlebih dahulu.');
                }

                // Create Product
                $product = Product::create([
                    'tenant_id' => $tenantId,
                    'category_id' => $request->category_id,
                    'unit_id' => $request->unit_id,
                    'name' => $request->name,
                    'slug' => Str::slug($request->name),
                    'sku' => $request->sku,
                    'cost_price' => $request->cost_price,
                    'selling_price' => $request->selling_price,
                    'min_stock' => $request->min_stock,
                    'is_active' => true,
                ]);

                // Create initial Stock
                ProductStock::create([
                    'tenant_id' => $tenantId,
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'quantity' => $request->initial_stock,
                ]);

                // Record Movement if initial stock > 0
                if ($request->initial_stock > 0) {
                    StockMovement::create([
                        'tenant_id' => $tenantId,
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse->id,
                        'type' => 'in',
                        'quantity' => $request->initial_stock,
                        'notes' => 'Stok awal produk baru',
                        'created_by' => Auth::id(),
                    ]);
                }

                $newProduct = $product->load(['category', 'unit', 'stocks']);
            });

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Produk berhasil ditambahkan.', 'data' => $newProduct]);
            }
            return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Gagal menambahkan produk: ' . $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage());
        }
    }

    /**
     * Update detail produk.
     */
    public function update(Request $request, $tenant, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:product_categories,id',
            'unit_id' => 'required|exists:product_units,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        try {
            $product->update([
                'category_id' => $request->category_id,
                'unit_id' => $request->unit_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'sku' => $request->sku,
                'cost_price' => $request->cost_price,
                'selling_price' => $request->selling_price,
                'min_stock' => $request->min_stock,
            ]);

            return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
    }

    /**
     * Hapus produk (Soft Delete).
     */
    public function destroy(Request $request, $tenant, Product $product)
    {
        try {
            $product->delete();
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Produk berhasil dihapus.']);
            }
            return redirect()->back()->with('success', 'Produk berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    /**
     * Penyesuaian stok manual (Stok Masuk / Keluar).
     */
    public function adjustStock(Request $request, $tenant, Product $product)
    {
        $request->validate([
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($request, $product) {
                $tenantId = app('currentTenantId');
                
                // Get default warehouse
                $warehouse = Warehouse::where('is_default', true)->first();
                if (!$warehouse) {
                    throw new Exception('Gudang default tidak ditemukan.');
                }

                // Get product stock
                $stock = ProductStock::where('product_id', $product->id)
                    ->where('warehouse_id', $warehouse->id)
                    ->first();

                if (!$stock) {
                    $stock = ProductStock::create([
                        'tenant_id' => $tenantId,
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse->id,
                        'quantity' => 0.00,
                    ]);
                }

                $qty = (float) $request->quantity;

                if ($request->type === 'out') {
                    if ($stock->quantity < $qty) {
                        throw new Exception("Stok tidak mencukupi untuk melakukan penyesuaian keluar (Stok saat ini: {$stock->quantity}).");
                    }
                    $stock->quantity -= $qty;
                } else {
                    $stock->quantity += $qty;
                }
                
                $stock->save();

                // Record stock movement
                StockMovement::create([
                    'tenant_id' => $tenantId,
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'type' => $request->type,
                    'quantity' => $qty,
                    'notes' => $request->notes ?? 'Penyesuaian stok manual',
                    'created_by' => Auth::id(),
                ]);
            });

            // Reload fresh stock total
            $product->refresh()->load(['category', 'unit', 'stocks']);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Stok berhasil disesuaikan.', 'total_stock' => $product->total_stock]);
            }
            return redirect()->back()->with('success', 'Stok produk berhasil disesuaikan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal melakukan penyesuaian stok: ' . $e->getMessage());
        }
    }
}
