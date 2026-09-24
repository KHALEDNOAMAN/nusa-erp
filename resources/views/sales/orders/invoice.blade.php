<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }} — {{ $currentTenant->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #111;
            background: #f5f5f5;
            padding: 20px;
        }
        .page {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 50px 60px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }

        /* Header */
        .inv-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; border-bottom: 3px solid #111; padding-bottom: 24px; }
        .company-info h1 { font-size: 22px; font-weight: 900; letter-spacing: -0.5px; color: #111; }
        .company-info p { font-size: 11px; color: #555; margin-top: 4px; line-height: 1.6; }
        .invoice-meta { text-align: right; }
        .invoice-meta .label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #888; }
        .invoice-meta .inv-number { font-size: 22px; font-weight: 900; color: #111; margin-top: 4px; }
        .invoice-meta .status-badge { display: inline-block; margin-top: 6px; padding: 3px 10px; border-radius: 4px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-partial { background: #fef3c7; color: #92400e; }
        .status-unpaid { background: #fee2e2; color: #991b1b; }

        /* Billing section */
        .billing-row { display: flex; justify-content: space-between; margin-bottom: 36px; }
        .billing-box { }
        .billing-box .sec-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #888; margin-bottom: 8px; }
        .billing-box .customer-name { font-size: 15px; font-weight: 800; color: #111; }
        .billing-box p { font-size: 12px; color: #555; margin-top: 3px; line-height: 1.5; }
        .billing-box .inv-dates { font-size: 11px; color: #444; line-height: 1.8; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        thead tr { background: #111; color: #fff; }
        thead th { padding: 11px 14px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #fafafa; }
        tbody td { padding: 12px 14px; font-size: 12px; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Totals */
        .totals-section { display: flex; justify-content: flex-end; }
        .totals-box { width: 280px; }
        .totals-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 12px; }
        .totals-row .label { color: #555; }
        .totals-row .value { font-weight: 600; }
        .totals-row.grand { border-top: 2px solid #111; margin-top: 6px; padding-top: 10px; }
        .totals-row.grand .label { font-weight: 800; font-size: 14px; color: #111; }
        .totals-row.grand .value { font-weight: 900; font-size: 16px; color: #111; }
        .totals-row.outstanding .label { color: #ef4444; }
        .totals-row.outstanding .value { color: #ef4444; font-weight: 800; }

        /* Payments history */
        .payments-section { margin-top: 30px; }
        .payments-section h4 { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #888; margin-bottom: 10px; }
        .payment-item { display: flex; justify-content: space-between; padding: 7px 10px; background: #f8f8f8; border-radius: 4px; font-size: 11px; margin-bottom: 4px; }
        .payment-item .pay-method { font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #333; }
        .payment-item .pay-amount { font-weight: 700; color: #065f46; }

        /* Footer */
        .inv-footer { margin-top: 50px; border-top: 1px solid #e5e5e5; padding-top: 20px; display: flex; justify-content: space-between; }
        .inv-footer .note { font-size: 11px; color: #888; line-height: 1.6; }
        .signature-box { text-align: center; }
        .signature-line { border-bottom: 1px solid #999; width: 160px; margin: 40px auto 6px; }
        .signature-box p { font-size: 11px; color: #555; font-weight: 600; }

        @media print {
            body { background: #fff; padding: 0; }
            .page { box-shadow: none; padding: 30px 40px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <!-- Print / Back buttons -->
    <div style="max-width:800px; margin:0 auto 12px; display:flex; gap:10px; justify-content:flex-end;" class="no-print">
        <a href="javascript:window.print()" 
           style="background:#111; color:#fff; padding:8px 20px; border-radius:6px; font-size:12px; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
            🖨️ Cetak Invoice
        </a>
        <a href="{{ url()->previous() }}" 
           style="border:1px solid #ccc; color:#555; padding:8px 20px; border-radius:6px; font-size:12px; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:1px;">
            ← Kembali
        </a>
    </div>

    <div class="page">
        <!-- Header -->
        <div class="inv-header">
            <div class="company-info">
                <h1>{{ $currentTenant->name ?? 'NusaERP' }}</h1>
                <p>
                    {{ $currentTenant->email ?? '-' }}<br>
                    {{ $currentTenant->phone ?? '-' }}<br>
                    {{ $currentTenant->address ?? '-' }}
                </p>
            </div>
            <div class="invoice-meta">
                <div class="label">Invoice</div>
                <div class="inv-number">{{ $order->order_number }}</div>
                @if($order->payment_status === 'paid')
                    <span class="status-badge status-paid">✓ Lunas</span>
                @elseif($order->payment_status === 'partial')
                    <span class="status-badge status-partial">⚠ Sebagian</span>
                @else
                    <span class="status-badge status-unpaid">✗ Belum Bayar</span>
                @endif
            </div>
        </div>

        <!-- Billing Info -->
        <div class="billing-row">
            <div class="billing-box">
                <div class="sec-label">Kepada Yth.</div>
                @if($order->customer)
                    <div class="customer-name">{{ $order->customer->name }}</div>
                    <p>{{ $order->customer->email ?? '' }}</p>
                    <p>{{ $order->customer->phone ?? '' }}</p>
                    <p>{{ $order->customer->address ?? '' }}</p>
                @else
                    <div class="customer-name">Walk-in / Umum</div>
                @endif
            </div>
            <div class="billing-box" style="text-align:right;">
                <div class="sec-label">Detail Invoice</div>
                <div class="inv-dates">
                    <div><strong>Tanggal Invoice</strong>: {{ $order->order_date->format('d F Y') }}</div>
                    @if($order->due_date)
                        <div><strong>Jatuh Tempo</strong>: {{ $order->due_date->format('d F Y') }}</div>
                    @endif
                    <div><strong>Metode Bayar</strong>: {{ strtoupper($order->payment_method) }}</div>
                    @if($order->warehouse)
                        <div><strong>Gudang</strong>: {{ $order->warehouse->name }}</div>
                    @endif
                    <div><strong>Diproses oleh</strong>: {{ $order->user?->name ?? 'Sistem' }}</div>
                </div>
            </div>
        </div>

        <!-- Line Items -->
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Harga Satuan</th>
                    @if($order->items->sum('discount_amount') > 0)
                        <th class="text-right">Diskon</th>
                    @endif
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                <tr>
                    <td style="color:#888;">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $item->product?->name ?? 'Produk Dihapus' }}</strong>
                        @if($item->product?->sku)
                            <br><span style="font-size:10px; color:#999;">SKU: {{ $item->product->sku }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->product?->unit?->name ?? 'pcs' }}</td>
                    <td class="text-right">{{ number_format($item->quantity, 0) }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    @if($order->items->sum('discount_amount') > 0)
                        <td class="text-right" style="color:#ef4444;">
                            {{ $item->discount_amount > 0 ? '- Rp ' . number_format($item->discount_amount, 0, ',', '.') : '-' }}
                        </td>
                    @endif
                    <td class="text-right"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <div class="totals-box">
                <div class="totals-row">
                    <span class="label">Subtotal</span>
                    <span class="value">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="totals-row">
                    <span class="label" style="color:#ef4444;">Diskon</span>
                    <span class="value" style="color:#ef4444;">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($order->tax_amount > 0)
                <div class="totals-row">
                    <span class="label">Pajak (PPN)</span>
                    <span class="value">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="totals-row grand">
                    <span class="label">Total Tagihan</span>
                    <span class="value">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
                @if($order->paid_amount > 0 && $order->paid_amount < $order->total)
                <div class="totals-row" style="margin-top:4px;">
                    <span class="label" style="color:#059669;">Sudah Dibayar</span>
                    <span class="value" style="color:#059669;">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="totals-row outstanding">
                    <span class="label">Sisa Tagihan</span>
                    <span class="value">Rp {{ number_format($order->outstanding_amount, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Payment History -->
        @if($order->payments && $order->payments->count() > 0)
        <div class="payments-section">
            <h4>Riwayat Pembayaran</h4>
            @foreach($order->payments as $payment)
            <div class="payment-item">
                <div>
                    <span class="pay-method">{{ strtoupper($payment->payment_method) }}</span>
                    &nbsp;·&nbsp;{{ $payment->payment_date->format('d M Y') }}
                    @if($payment->notes) &nbsp;·&nbsp; <span style="color:#888;">{{ $payment->notes }}</span> @endif
                </div>
                <span class="pay-amount">+ Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        @endif

        @if($order->notes)
        <div style="margin-top:30px; padding:14px; background:#fafafa; border-radius:6px; border-left:3px solid #ccc;">
            <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#888; margin-bottom:4px;">Catatan</div>
            <p style="font-size:12px; color:#555;">{{ $order->notes }}</p>
        </div>
        @endif

        <!-- Footer -->
        <div class="inv-footer">
            <div class="note">
                <strong>Terima kasih atas kepercayaan Anda.</strong><br>
                Harap melakukan pembayaran sebelum tanggal jatuh tempo.<br>
                Hubungi kami di {{ $currentTenant->email ?? '-' }} untuk pertanyaan.
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <p>Hormat Kami,</p>
                <p style="font-weight:800; margin-top:4px;">{{ $currentTenant->name }}</p>
            </div>
        </div>
    </div>
</body>
</html>
