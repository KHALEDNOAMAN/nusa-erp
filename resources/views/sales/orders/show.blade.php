<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Action Buttons top -->
        <div class="flex justify-between items-center select-none">
            <a href="{{ route('tenant.sales.orders.index', ['tenant' => request()->route('tenant')]) }}" 
               class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 bg-white dark:bg-zinc-900 px-4 py-2 rounded text-xs font-bold uppercase tracking-wider transition-colors">
                ← Kembali ke Daftar
            </a>
            <button onclick="window.print()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 px-6 rounded transition-colors shadow-2xs">
                🖨️ Cetak Invoice / Faktur
            </button>
        </div>

        <!-- Printable Invoice Container -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-8 rounded-lg shadow-3xs receipt-print-area">
            <!-- Kop Invoice Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-zinc-100 dark:border-zinc-850 pb-6 gap-4">
                <div>
                    <h1 class="text-xl font-black uppercase tracking-wider text-zinc-900 dark:text-white">{{ $currentTenant->name }}</h1>
                    <p class="text-xs text-zinc-450 mt-1">{{ $order->warehouse->name ?? 'Gudang Utama' }}</p>
                    <p class="text-xs text-zinc-400 mt-0.5">{{ $order->warehouse->location ?? 'Jakarta' }}</p>
                </div>
                <div class="text-left md:text-right">
                    <h2 class="text-lg font-black text-zinc-900 dark:text-white uppercase tracking-widest">FAKTUR PENJUALAN</h2>
                    <p class="text-xs text-zinc-500 font-bold mt-1">No: <span class="text-zinc-800 dark:text-zinc-200">{{ $order->order_number }}</span></p>
                    <p class="text-xs text-zinc-450 mt-0.5">Tanggal: {{ $order->order_date->format('d M Y') }}</p>
                </div>
            </div>

            <!-- Client & Cashier Billing Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6 text-xs border-b border-zinc-100 dark:border-zinc-850 font-semibold text-zinc-500">
                <div>
                    <span class="text-[9px] uppercase tracking-wider font-bold text-zinc-400 block mb-1">Ditujukan Kepada:</span>
                    <strong class="text-zinc-800 dark:text-zinc-250 text-sm block">{{ $order->customer->name ?? 'Walk-in / Umum' }}</strong>
                    @if($order->customer)
                        <p class="mt-1">Telp: {{ $order->customer->phone ?? '-' }}</p>
                        <p class="mt-0.5">Email: {{ $order->customer->email ?? '-' }}</p>
                        <p class="mt-0.5">Alamat: {{ $order->customer->address ?? '-' }}</p>
                    @else
                        <p class="mt-1">Pelanggan Umum Retail</p>
                    @endif
                </div>
                <div class="text-left md:text-right">
                    <span class="text-[9px] uppercase tracking-wider font-bold text-zinc-400 block mb-1">Diproses Oleh:</span>
                    <strong class="text-zinc-800 dark:text-zinc-250 text-sm block">{{ $order->user->name ?? 'Staf / Operator' }}</strong>
                    <p class="mt-1">Metode Pembayaran: <strong class="text-zinc-900 dark:text-white uppercase font-black">{{ $order->payment_method }}</strong></p>
                    <p class="mt-0.5">Status Pembayaran: 
                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $order->payment_status === 'paid' ? 'bg-zinc-900 text-white dark:bg-white dark:text-black' : 'border border-zinc-200 text-zinc-500' }}">
                            {{ $order->payment_status }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Items Table -->
            <div class="py-6">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-3">Item Produk</th>
                            <th class="p-3 text-right">Harga Satuan</th>
                            <th class="p-3 text-center">Qty</th>
                            <th class="p-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-850 font-medium">
                        @foreach($order->items as $item)
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-850/20 transition">
                                <td class="p-3">
                                    <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm">{{ $item->product->name }}</span>
                                    <span class="text-[10px] text-zinc-400 font-bold">SKU: {{ $item->product->sku }}</span>
                                </td>
                                <td class="p-3 text-right font-semibold">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="p-3 text-center font-bold">{{ number_format($item->quantity, 0) }}</td>
                                <td class="p-3 text-right font-black text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Cost Calculation Totals -->
            <div class="border-t border-zinc-150 dark:border-zinc-800 pt-6 flex justify-end">
                <div class="w-full md:w-80 text-xs font-semibold text-zinc-500 space-y-2 border-zinc-100 dark:border-zinc-850 pb-4">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span class="text-zinc-800 dark:text-zinc-200">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Diskon</span>
                        <span class="text-zinc-800 dark:text-zinc-200">Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak</span>
                        <span class="text-zinc-800 dark:text-zinc-200">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-zinc-200 dark:border-zinc-800 pt-2 flex justify-between text-sm font-black text-zinc-900 dark:text-white">
                        <span>Grand Total</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-1 font-bold text-zinc-800 dark:text-zinc-200">
                        <span>Bayar</span>
                        <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($order->payment_method === 'cash')
                        <div class="flex justify-between pt-1 font-bold text-zinc-800 dark:text-zinc-200">
                            <span>Kembalian</span>
                            <span>Rp {{ number_format($order->paid_amount - $order->total, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Notes Section -->
            @if($order->notes)
                <div class="border-t border-zinc-100 dark:border-zinc-850 pt-6 mt-6 text-xs text-zinc-500">
                    <span class="text-[9px] uppercase tracking-wider font-bold text-zinc-400 block mb-1">Catatan Struk:</span>
                    <p class="italic text-zinc-650">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

    </div>

    <!-- Print Custom styles -->
    <style>
        @media print {
            body {
                background: #white !important;
                color: #black !important;
            }
            .sidebar, header, .sidebar-nav, .actions-area, nav, button, a {
                display: none !important;
            }
            .main-content {
                padding: 0 !important;
                margin: 0 !important;
            }
            .receipt-print-area {
                border: none !important;
                box-shadow: none !important;
                width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</x-app-layout>
