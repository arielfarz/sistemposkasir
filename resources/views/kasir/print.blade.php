<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaction->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            line-height: 1.3;
            margin: 0;
            padding: 10px;
            width: {{ $receiptFormat === 'detailed' ? '80mm' : '58mm' }};
            max-width: 100%;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .shop-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .shop-info {
            font-size: 10px;
            margin-bottom: 5px;
        }
        .invoice-details {
            font-size: 10px;
            margin-bottom: 10px;
        }
        .item-table {
            width: 100%;
            border-collapse: collapse;
        }
        .item-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .totals-table {
            width: 100%;
            margin-top: 5px;
        }
        .totals-table td {
            padding: 2px 0;
        }
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function() { window.close(); }">

    <div class="no-print" style="margin-bottom: 15px; padding: 5px; background: #eee; text-align: center; border-radius: 4px;">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer; font-weight: bold;">Cetak Struk</button>
        <button onclick="window.close()" style="padding: 5px 15px; cursor: pointer; margin-left: 5px;">Tutup</button>
    </div>

    <!-- Shop Info -->
    <div class="text-center">
        <div class="shop-title">{{ $shopName }}</div>
        <div class="shop-info">
            {{ $shopAddress }}<br>
            Telp: {{ $shopPhone }}
        </div>
    </div>

    <div class="divider"></div>

    <!-- Invoice Details -->
    <div class="invoice-details">
        No: {{ $transaction->invoice_number }}<br>
        Tgl: {{ $transaction->created_at->format('d-m-Y H:i:s') }}<br>
        Kasir: {{ $transaction->user->name ?? '-' }}<br>
        Plg: {{ $transaction->customer->name ?? 'Walk-in Customer' }}
    </div>

    <div class="divider"></div>

    <!-- Items list -->
    <table class="item-table">
        @foreach($transaction->items as $item)
            <tr>
                <td colspan="2" class="bold">{{ $item->product->name ?? 'Produk Dihapus' }}</td>
            </tr>
            <tr>
                <td style="color: #555;">
                    {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                    @if($item->discount > 0)
                        <br><small>Pot. Rp {{ number_format($item->discount, 0, ',', '.') }}</small>
                    @endif
                </td>
                <td class="text-right" style="vertical-align: bottom;">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <!-- Billing totals -->
    <table class="totals-table">
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($transaction->discount > 0)
            <tr>
                <td>Diskon:</td>
                <td class="text-right">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</td>
            </tr>
        @endif
        @if($transaction->tax > 0)
            <tr>
                <td>PPN ({{ Setting::getValue('tax_percentage', '11') }}%):</td>
                <td class="text-right">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="bold" style="font-size: 13px;">
            <td>TOTAL:</td>
            <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2"><div class="divider"></div></td>
        </tr>
        <tr>
            <td>Bayar ({{ strtoupper($transaction->payment_method) }}):</td>
            <td class="text-right">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
        </tr>
        <tr class="bold">
            <td>Kembalian:</td>
            <td class="text-right">Rp {{ number_format($transaction->change, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center" style="font-size: 10px; margin-top: 10px;">
        Terima Kasih atas Kunjungan Anda!<br>
        Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
    </div>

</body>
</html>
