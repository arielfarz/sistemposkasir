<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $transactions;

    public function __construct($transactions)
    {
        $this->transactions = $transactions;
    }

    public function collection()
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'No. Invoice',
            'Tanggal',
            'Kasir',
            'Pelanggan',
            'Subtotal',
            'Diskon',
            'Pajak (PPN)',
            'Total',
            'Metode Pembayaran',
            'Status',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->invoice_number,
            $transaction->created_at->format('d-m-Y H:i:s'),
            $transaction->user->name ?? '-',
            $transaction->customer->name ?? 'Walk-in Customer',
            'Rp ' . number_format($transaction->subtotal, 0, ',', '.'),
            'Rp ' . number_format($transaction->discount, 0, ',', '.'),
            'Rp ' . number_format($transaction->tax, 0, ',', '.'),
            'Rp ' . number_format($transaction->total, 0, ',', '.'),
            strtoupper($transaction->payment_method),
            strtoupper($transaction->status),
        ];
    }
}
