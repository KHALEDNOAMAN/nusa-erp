<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Belanja #{{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background-color: #f4f4f5;
            padding: 20px;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .receipt-container {
            width: 300px;
            background: #fff;
            padding: 20px;
            border: 1px solid #e4e4e7;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #555;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .meta-info p {
            margin: 3px 0;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .items-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .totals-section {
            font-size: 11px;
            margin-top: 10px;
        }

        .totals-section p {
            margin: 4px 0;
            display: flex;
            justify-content: space-between;
        }

        .totals-section p.grand-total {
            font-weight: bold;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
        }

        /* Action Buttons Area */
        .actions-area {
            width: 300px;
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #18181b;
            transition: all 0.15s ease-in-out;
        }

        .btn-primary {
            background-color: #18181b;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #27272a;
        }

        .btn-secondary {
            background-color: #fff;
            color: #18181b;
        }

        .btn-secondary:hover {
            background-color: #f4f4f5;
        }

        /* Print Media styling */
        @media print {
            body {
                background-color: #fff;
                padding: 0;
            }
            .receipt-container {
                box-shadow: none;
                border: none;
                width: 100%;
                padding: 0;
            }
            .actions-area {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        
        <!-- Header -->
        <div class="header">
            <h2>{{ $currentTenant->name }}</h2>
            <p>{{ $order->warehouse->name ?? 'Gudang Utama' }}</p>
            <p>{{ $order->warehouse->location ?? 'Jakarta' }}</p>
        </div>

        <div class="divider"></div>

        <!-- Meta Information -->
        <div class="meta-info">
            <p><span>No. TRX:</span> <strong>{{ $order->order_number }}</strong></p>
            <p><span>Tanggal:</span> <span>{{ $order->order_date->format('d/m/Y') }} {{ $order->created_at->format('H:i') }}</span></p>
            <p><span>Kasir:</span> <span>{{ $order->user->name ?? 'Staf' }}</span></p>
            <p><span>Pelanggan:</span> <span>{{ $order->customer->name ?? 'Walk-in / Umum' }}</span></p>
        </div>

        <div class="divider"></div>

        <!-- Items list -->
        <table class="items-table">
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td style="width: 65%;">
                            {{ $item->product->name }}<br>
                            <span style="color: #555;">{{ number_format($item->quantity, 0) }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                        </td>
                        <td style="text-align: right; width: 35%; vertical-align: bottom;">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <!-- Totals Summary -->
        <div class="totals-section">
            <p><span>Subtotal</span> <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></p>
            <p><span>Diskon</span> <span>Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></p>
            <p><span>Pajak</span> <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span></p>
            <div class="divider"></div>
            <p class="grand-total"><span>TOTAL</span> <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></p>
            <p><span>Bayar ({{ strtoupper($order->payment_method) }})</span> <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span></p>
            @if($order->payment_method === 'cash')
                <p><span>Kembalian</span> <span>Rp {{ number_format($order->paid_amount - $order->total, 0, ',', '.') }}</span></p>
            @endif
        </div>

        <div class="divider"></div>

        @if($order->notes)
            <div style="font-size: 10px; margin-bottom: 10px; font-style: italic;">
                Catatan: {{ $order->notes }}
            </div>
            <div class="divider"></div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>Terima Kasih Atas Kunjungan Anda</p>
            <p>Layanan Pelanggan NusaERP</p>
        </div>

    </div>

    <!-- Actions Area -->
    <div class="actions-area">
        <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
        <a href="{{ route('tenant.pos.index', ['tenant' => request()->route('tenant')]) }}" class="btn btn-secondary">Kembali Kasir</a>
    </div>

</body>
</html>
