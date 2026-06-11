<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Kasir\POSController;
use App\Http\Controllers\Kasir\TransactionController;

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'kasir' 
            ? redirect()->route('kasir.pos') 
            : redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    
    // Admin & Manager Group
    Route::middleware('role:admin,manager')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
        // Products CRUD & Manual Stock Adjustment
        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('products.adjust-stock');
        
        // Categories CRUD
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        
        // Customers CRUD & History
        Route::resource('customers', CustomerController::class);
        
        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
        Route::get('reports/pdf', [ReportController::class, 'exportPDF'])->name('reports.pdf');
        
        // Settings (Only Admin can edit settings, Manager can view)
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update')->middleware('role:admin');
    });

    // Cashier & Admin Group
    Route::middleware('role:admin,kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('pos', [POSController::class, 'index'])->name('pos');
        
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
        Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    });
});
