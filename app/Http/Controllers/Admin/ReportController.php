<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\TransactionRepositoryInterface;
use App\Exports\SalesReportExport;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    protected TransactionRepositoryInterface $transactionRepo;

    public function __construct(TransactionRepositoryInterface $transactionRepo)
    {
        $this->transactionRepo = $transactionRepo;
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));

        // Retrieve report transactions
        $transactions = $this->transactionRepo->getReportData($startDate, $endDate);

        // Core aggregate stats
        $totalSales = $transactions->sum('total');
        $totalDiscount = $transactions->sum('discount');
        $totalTax = $transactions->sum('tax');
        $transactionCount = $transactions->count();

        // Calculate Cost Price & Profit/Loss
        $profitData = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->selectRaw('SUM(transaction_items.qty * products.cost_price) as total_cost')
            ->first();
        
        $totalCost = $profitData->total_cost ?? 0;
        // Simple Profit/Loss: Revenue minus Cost Price of sold items
        $totalProfit = $totalSales - $totalCost;

        // Top Selling Products
        $bestSellers = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('products.name', 'products.sku', DB::raw('SUM(transaction_items.qty) as total_qty'), DB::raw('SUM(transaction_items.subtotal) as total_revenue'))
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('admin.reports.index', compact(
            'transactions',
            'startDate',
            'endDate',
            'totalSales',
            'totalDiscount',
            'totalTax',
            'totalCost',
            'totalProfit',
            'transactionCount',
            'bestSellers'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));
        $transactions = $this->transactionRepo->getReportData($startDate, $endDate);

        $filename = "laporan_penjualan_{$startDate}_to_{$endDate}.xlsx";
        return Excel::download(new SalesReportExport($transactions), $filename);
    }

    public function exportPDF(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));
        $transactions = $this->transactionRepo->getReportData($startDate, $endDate);

        // Core stats
        $totalSales = $transactions->sum('total');
        $totalDiscount = $transactions->sum('discount');
        $totalTax = $transactions->sum('tax');

        // Profit calculations
        $profitData = DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->selectRaw('SUM(transaction_items.qty * products.cost_price) as total_cost')
            ->first();
        
        $totalCost = $profitData->total_cost ?? 0;
        $totalProfit = $totalSales - $totalCost;

        $shopName = Setting::getValue('shop_name', 'Toko Berkah POS');
        $shopAddress = Setting::getValue('shop_address', '');
        $shopPhone = Setting::getValue('shop_phone', '');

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

        return $pdf->download("laporan_penjualan_{$startDate}_to_{$endDate}.pdf");
    }
}
