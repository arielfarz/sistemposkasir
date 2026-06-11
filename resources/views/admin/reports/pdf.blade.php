<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .shop-name {
            font-size: 20px;
            font-weight: bold;
            color: #0c4a6e;
            text-transform: uppercase;
        }
        .shop-info {
            color: #666;
            margin-top: 5px;
            font-size: 10px;
        }
        .report-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .report-period {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            width: 25%;
        }
        .summary-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
        }
        .summary-val {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
            margin-top: 5px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th {
            background-color: #0f172a;
            color: white;
            padding: 8px 10px;
            text-align: left;
            font-weight: bold;
        }
        .data-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="shop-name">{{ $shopName }}</div>
                    <div class="shop-info">
                        {{ $shopAddress }}<br>
                        Telp: {{ $shopPhone }}
                    </div>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <div style="font-size: 12px; font-weight: bold; color: #666;">LAPORAN KEUANGAN</div>
                    <div style="font-size: 9px; color: #999; margin-top: 5px;">Dicetak: {{ date('d-m-Y H:i:s') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Title -->
    <div class="report-title">Laporan Penjualan & Laba Rugi</div>
    <div class="report-period">Periode: {{ date('d M Y', strtotime($startDate)) }} s/d {{ date('d M Y', strtotime($endDate)) }}</div>

    <!-- Summary Metrics -->
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Omset</div>
                <div class="summary-val">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Laba / Rugi Bersih</div>
                <div class="summary-val" style="color: {{ $totalProfit >= 0 ? '#10b981' : '#ef4444' }};">
                    Rp {{ number_format($totalProfit, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">Pajak PPN</div>
                <div class="summary-val">Rp {{ number_format($totalTax, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Diskon</div>
                <div class="summary-val">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">No. Invoice</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 15%;">Kasir</th>
                <th style="width: 15%;">Pelanggan</th>
                <th style="width: 12%; text-align: right;">Subtotal</th>
                <th style="width: 12%; text-align: right;">Diskon</th>
                <th style="width: 16%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td class="bold" style="color: #0284c7;">{{ $t->invoice_number }}</td>
                    <td>{{ $t->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td>{{ $t->customer->name ?? 'Walk-in Customer' }}</td>
                    <td class="text-right">Rp {{ number_format($t->subtotal, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($t->discount, 0, ',', '.') }}</td>
                    <td class="text-right bold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #999;">
                        Tidak ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
