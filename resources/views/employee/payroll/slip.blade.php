<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji — {{ $slip->employee?->name }} — {{ $payroll->period }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 12px; background: #f5f5f5; padding: 20px; color: #111; }
        .page { max-width: 600px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 2px 15px rgba(0,0,0,.08); }
        .header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 20px; border-bottom: 3px solid #111; margin-bottom: 24px; }
        .company h2 { font-size: 18px; font-weight: 900; }
        .company p { font-size: 10px; color: #666; margin-top: 3px; }
        .title-box { text-align: right; }
        .title-box h1 { font-size: 14px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; }
        .title-box p { font-size: 11px; color: #555; margin-top: 4px; }
        .employee-box { background: #f8f8f8; border-radius: 6px; padding: 16px; margin-bottom: 20px; }
        .employee-box .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .employee-box .field label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #888; }
        .employee-box .field span { display: block; font-size: 12px; font-weight: 600; margin-top: 2px; }
        .section-title { font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; color: #555; margin: 16px 0 8px; }
        table { width: 100%; border-collapse: collapse; }
        tr.income td, tr.deduction td { padding: 6px 0; border-bottom: 1px solid #f0f0f0; font-size: 11px; }
        tr.income td:last-child { text-align: right; color: #059669; font-weight: 700; }
        tr.deduction td:last-child { text-align: right; color: #dc2626; font-weight: 700; }
        .totals { margin-top: 16px; background: #111; color: #fff; padding: 16px; border-radius: 8px; }
        .totals-row { display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 4px; }
        .totals-row.final { font-size: 16px; font-weight: 900; padding-top: 10px; border-top: 1px solid rgba(255,255,255,.2); margin-top: 8px; }
        .footer { margin-top: 30px; display: flex; justify-content: space-between; }
        .sign-box { text-align: center; }
        .sign-line { border-bottom: 1px solid #999; width: 140px; margin: 35px auto 6px; }
        .sign-box p { font-size: 10px; color: #555; }
        .no-print { max-width: 600px; margin: 0 auto 12px; display: flex; justify-content: flex-end; gap: 10px; }
        @media print { .no-print { display: none; } body { background: #fff; padding: 0; } .page { box-shadow: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="javascript:window.print()" style="background:#111;color:#fff;padding:7px 18px;border-radius:5px;font-size:11px;font-weight:700;text-decoration:none;">🖨️ Cetak Slip</a>
        <a href="{{ url()->previous() }}" style="border:1px solid #ccc;color:#555;padding:7px 18px;border-radius:5px;font-size:11px;font-weight:700;text-decoration:none;">← Kembali</a>
    </div>

    <div class="page">
        <div class="header">
            <div class="company">
                <h2>{{ $currentTenant->name }}</h2>
                <p>{{ $currentTenant->address ?? '' }}</p>
                <p>{{ $currentTenant->email ?? '' }} · {{ $currentTenant->phone ?? '' }}</p>
            </div>
            <div class="title-box">
                <h1>Slip Gaji</h1>
                <p>Periode: <strong>{{ $payroll->period }}</strong></p>
                <p>Dibayar: <strong>{{ $payroll->pay_date->format('d M Y') }}</strong></p>
            </div>
        </div>

        <div class="employee-box">
            <div class="grid">
                <div class="field"><label>Nama Karyawan</label><span>{{ $slip->employee?->name }}</span></div>
                <div class="field"><label>ID Karyawan</label><span>{{ $slip->employee?->employee_id ?? '-' }}</span></div>
                <div class="field"><label>Departemen</label><span>{{ $slip->employee?->department?->name ?? '-' }}</span></div>
                <div class="field"><label>Jabatan</label><span>{{ $slip->employee?->position?->name ?? '-' }}</span></div>
                <div class="field"><label>Hari Kerja</label><span>{{ $slip->working_days }} hari</span></div>
                <div class="field"><label>Hari Absen</label><span>{{ $slip->absent_days }} hari</span></div>
            </div>
        </div>

        <div class="section-title">Komponen Penghasilan</div>
        <table>
            <tr class="income">
                <td>Gaji Pokok</td>
                <td style="text-align:right;color:#059669;font-weight:700;">Rp {{ number_format($slip->base_salary, 0, ',', '.') }}</td>
            </tr>
            @if($slip->component_details)
                @foreach($slip->component_details as $comp)
                    @if($comp['type'] === 'allowance')
                    <tr class="income">
                        <td>{{ $comp['name'] }}</td>
                        <td>Rp {{ number_format($comp['amount'], 0, ',', '.') }}</td>
                    </tr>
                    @endif
                @endforeach
            @endif
        </table>

        @if($slip->total_deductions > 0)
        <div class="section-title">Potongan</div>
        <table>
            @if($slip->component_details)
                @foreach($slip->component_details as $comp)
                    @if($comp['type'] === 'deduction')
                    <tr class="deduction">
                        <td>{{ $comp['name'] }}</td>
                        <td>Rp {{ number_format($comp['amount'], 0, ',', '.') }}</td>
                    </tr>
                    @endif
                @endforeach
            @endif
        </table>
        @endif

        <div class="totals">
            <div class="totals-row"><span>Total Gaji Bruto</span><span>Rp {{ number_format($slip->gross_salary, 0, ',', '.') }}</span></div>
            <div class="totals-row"><span>Total Potongan</span><span>− Rp {{ number_format($slip->total_deductions, 0, ',', '.') }}</span></div>
            <div class="totals-row final"><span>Gaji yang Diterima</span><span>Rp {{ number_format($slip->net_salary, 0, ',', '.') }}</span></div>
        </div>

        <div class="footer">
            <div class="sign-box">
                <div class="sign-line"></div>
                <p><strong>{{ $slip->employee?->name }}</strong></p>
                <p>Tanda Tangan Karyawan</p>
            </div>
            <div class="sign-box">
                <div class="sign-line"></div>
                <p><strong>{{ $currentTenant->name }}</strong></p>
                <p>Manajemen / HRD</p>
            </div>
        </div>
    </div>
</body>
</html>
