<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = date('Y-m-d');
        
        $todaySales = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');

        $todayTransactionsCount = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        $lowStockCount = Product::where('is_active', true)
            ->whereColumn('stock', '<', 'min_stock')
            ->count();

        $totalCustomers = Customer::count();

        $recentTransactions = Transaction::with(['user', 'customer'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales',
            'todayTransactionsCount',
            'lowStockCount',
            'totalCustomers',
            'recentTransactions'
        ));
    }
}
