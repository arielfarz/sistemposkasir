<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\Setting;
use App\Exports\SalesReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class DailyReportCommand extends Command
{
    protected $signature = 'pos:daily-report {date? : Tanggal laporan dengan format YYYY-MM-DD (Default: Hari ini)}';
    protected $description = 'Generate laporan penjualan harian dalam format Excel & PDF dan simpan ke file storage';

    public function handle(): int
    {
        $date = $this->argument('date') ?: date('Y-m-d');
        
        $this->info("Mengumpulkan data transaksi untuk tanggal: {$date}...");

        $transactions = Transaction::with(['user', 'customer', 'items.product'])
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->get();

        if ($transactions->isEmpty()) {
            $this->warn("Tidak ada transaksi selesai pada tanggal {$date}.");
            return self::FAILURE;
        }

        $totalSales = $transactions->sum('total');
        $totalDiscount = $transactions->sum('discount');
        $totalTax = $transactions->sum('tax');
        $count = $transactions->count();

        // Calculate cost of items sold for profit/loss
        $profitData = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->where('transactions.status', 'completed')
            ->whereDate('transactions.created_at', $date)
            ->selectRaw('SUM(transaction_items.qty * products.cost_price) as total_cost')
            ->first();
        
        $totalCost = $profitData->total_cost ?? 0;
        $totalProfit = $totalSales - $totalCost;

        // Ensure directory exists
        $reportsPath = storage_path('app/public/reports');
        File::ensureDirectoryExists($reportsPath);

        // Generate files names
        $excelFilename = "laporan_{$date}.xlsx";
        $pdfFilename = "laporan_{$date}.pdf";

        // 1. Export Excel
        $this->info("Mengekspor laporan ke Excel...");
        Excel::store(new SalesReportExport($transactions), "public/reports/{$excelFilename}", 'local');

        // 2. Export PDF
        $this->info("Mengekspor laporan ke PDF...");
        $shopName = Setting::getValue('shop_name', 'Toko Berkah POS');
        $shopAddress = Setting::getValue('shop_address', '');
        $shopPhone = Setting::getValue('shop_phone', '');
        $startDate = $date;
        $endDate = $date;

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'transactions',
            'startDate',
            'endDate',
            'totalSales',
            'totalDiscount',
            'totalTax',
            'totalCost',
            'totalProfit',
            'shopName',
            'shopAddress',
            'shopPhone'
        ));
        $pdf->save($reportsPath . '/' . $pdfFilename);

        // Print Summary to Terminal
        $this->newLine();
        $this->info("=============================================");
        $this->info("      RINGKASAN PENJUALAN KASIR - {$date}     ");
        $this->info("=============================================");
        $this->line("Jumlah Transaksi : {$count}");
        $this->line("Total Omset      : Rp " . number_format($totalSales, 0, ',', '.'));
        $this->line("Total Diskon     : Rp " . number_format($totalDiscount, 0, ',', '.'));
        $this->line("Total Pajak PPN  : Rp " . number_format($totalTax, 0, ',', '.'));
        $this->line("Total Laba Bersih: Rp " . number_format($totalProfit, 0, ',', '.'));
        $this->info("=============================================");
        $this->info("Laporan Excel disimpan ke: storage/app/public/reports/{$excelFilename}");
        $this->info("Laporan PDF disimpan ke: storage/app/public/reports/{$pdfFilename}");
        $this->info("=============================================");

        return self::SUCCESS;
    }
}
