<?php

namespace App\Domains\POS\Services;

use App\Domains\Finance\Models\Account;
use App\Domains\Finance\Models\Transaction as FinanceTransaction;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\ProductStock;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Inventory\Models\Warehouse;
use App\Domains\Sales\Models\Customer;
use App\Domains\Sales\Models\SaleOrder;
use App\Domains\Sales\Models\SaleOrderItem;
use Illuminate\Support\Facades\DB;
use Exception;

class PosService
{
    /**
     * Jalankan checkout transaksi POS.
     *
     * @throws Exception
     */
    public function processCheckout(array $data, int $userId): SaleOrder
    {
        return DB::transaction(function () use ($data, $userId) {
            $tenantId = app('currentTenantId');

            // 1. Dapatkan Gudang Default
            $warehouse = Warehouse::where('is_default', true)->first();
            if (!$warehouse) {
                throw new Exception('Gudang default tidak ditemukan. Harap atur gudang default terlebih dahulu.');
            }

            // 2. Dapatkan Akun Kas Utama Default
            $account = Account::where('is_active', true)->where('type', 'cash')->first();
            if (!$account) {
                throw new Exception('Akun kas utama default tidak ditemukan.');
            }

            // 3. Generasikan Nomor Transaksi (Format: TRX-YYYYMMDD-XXXX)
            $datePrefix = 'TRX-' . now()->format('Ymd') . '-';
            $latestOrder = SaleOrder::where('order_number', 'LIKE', $datePrefix . '%')
                ->orderBy('id', 'desc')
                ->first();
            
            $nextNumber = 1;
            if ($latestOrder) {
                $lastNumber = (int) str_replace($datePrefix, '', $latestOrder->order_number);
                $nextNumber = $lastNumber + 1;
            }
            $orderNumber = $datePrefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // 4. Inisialisasi Kebutuhan Biaya
            $subtotal = 0;
            $itemsToCreate = [];

            // 5. Validasi Produk dan Stok
            foreach ($data['items'] as $itemData) {
                $product = Product::find($itemData['product_id']);
                if (!$product) {
                    throw new Exception("Produk dengan ID {$itemData['product_id']} tidak ditemukan.");
                }

                $qty = (float) $itemData['quantity'];
                if ($qty <= 0) {
                    throw new Exception("Jumlah kuantiti produk '{$product->name}' harus lebih dari 0.");
                }

                // Cek Stok Gudang
                $stock = ProductStock::where('product_id', $product->id)
                    ->where('warehouse_id', $warehouse->id)
                    ->first();
                
                $availableQty = $stock ? (float) $stock->quantity : 0;
                if ($availableQty < $qty) {
                    throw new Exception("Stok untuk produk '{$product->name}' tidak mencukupi (Tersedia: {$availableQty}, Diminta: {$qty}).");
                }

                // Hitung Subtotal Item
                $itemSubtotal = $product->selling_price * $qty;
                $subtotal += $itemSubtotal;

                $itemsToCreate[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $product->selling_price,
                    'subtotal' => $itemSubtotal,
                    'stock_model' => $stock
                ];
            }

            // Hitung Pajak/Diskon
            $discountAmount = isset($data['discount_amount']) ? (float)$data['discount_amount'] : 0.00;
            $taxAmount = 0.00;
            $total = max(0.00, $subtotal - $discountAmount + $taxAmount);

            // 6. Buat Record Penjualan (SaleOrder)
            $saleOrder = SaleOrder::create([
                'tenant_id' => $tenantId,
                'customer_id' => $data['customer_id'] ?? null,
                'warehouse_id' => $warehouse->id,
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'order_date' => now(),
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'paid_amount' => $data['paid_amount'] ?? $total,
                'notes' => $data['notes'] ?? null,
            ]);

            // 7. Simpan Item & Kurangi Stok
            foreach ($itemsToCreate as $item) {
                // Buat Item Penjualan
                SaleOrderItem::create([
                    'sale_order_id' => $saleOrder->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_amount' => 0.00,
                    'tax_amount' => 0.00,
                    'subtotal' => $item['subtotal']
                ]);

                // Kurangi Stok
                $stockModel = $item['stock_model'];
                $stockModel->quantity -= $item['quantity'];
                $stockModel->save();

                // Catat Pergerakan Stok (StockMovement)
                StockMovement::create([
                    'tenant_id' => $tenantId,
                    'product_id' => $item['product']->id,
                    'warehouse_id' => $warehouse->id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reference_type' => SaleOrder::class,
                    'reference_id' => $saleOrder->id,
                    'notes' => "POS checkout #{$orderNumber}",
                    'created_by' => $userId,
                ]);
            }

            // 8. Catat Transaksi Kas Masuk Keuangan
            FinanceTransaction::create([
                'tenant_id' => $tenantId,
                'account_id' => $account->id,
                'category_id' => null, // Kategori Kas Masuk Utama
                'type' => 'income',
                'amount' => $total,
                'description' => "Penjualan Kasir POS #{$orderNumber}",
                'reference_type' => SaleOrder::class,
                'reference_id' => $saleOrder->id,
                'transaction_date' => now(),
                'created_by' => $userId,
            ]);

            // Tambah Saldo Akun Kas
            $account->balance += $total;
            $account->save();

            // 9. Jika Customer Terpilih, Tambahkan Poin Loyalitas (1 poin per 10.000 rupiah)
            if ($saleOrder->customer_id) {
                $customer = Customer::find($saleOrder->customer_id);
                if ($customer) {
                    $earnedPoints = floor($total / 10000);
                    if ($earnedPoints > 0) {
                        $customer->loyalty_points += $earnedPoints;
                        $customer->save();
                    }
                }
            }

            return $saleOrder;
        });
    }
}
