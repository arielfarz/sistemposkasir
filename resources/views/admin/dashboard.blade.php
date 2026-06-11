@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ auth()->user()->name }}!</h1>
            <p class="text-slate-400 mt-1.5 text-sm sm:text-base">Berikut adalah ringkasan performa toko Anda untuk hari ini.</p>
        </div>
        <div class="flex space-x-3">
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.settings.index') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700/60 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all">
                    <i class="fa-solid fa-sliders mr-2"></i> Pengaturan
                </a>
            @endif
            <a href="{{ route('admin.reports.index') }}" class="bg-primary-600 hover:bg-primary-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 transition-all">
                <i class="fa-solid fa-file-invoice-dollar mr-2"></i> Laporan Keuangan
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Sales Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5 hover:shadow-md transition-all duration-300">
            <div class="p-4 rounded-2xl bg-emerald-50 text-emerald-600">
                <i class="fa-solid fa-money-bill-wave text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Penjualan Hari Ini</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($todaySales, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Transactions Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5 hover:shadow-md transition-all duration-300">
            <div class="p-4 rounded-2xl bg-indigo-50 text-indigo-600">
                <i class="fa-solid fa-receipt text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Transaksi Hari Ini</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">{{ $todayTransactionsCount }} Transaksi</p>
            </div>
        </div>

        <!-- Low Stock Card -->
        <a href="{{ route('admin.products.index') }}?keyword=&category_id=" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5 hover:shadow-md transition-all duration-300 group">
            <div class="p-4 rounded-2xl {{ $lowStockCount > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-600' }}">
                <i class="fa-solid fa-circle-exclamation text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Stok Kritis / Rendah</p>
                <p class="text-xl sm:text-2xl font-extrabold {{ $lowStockCount > 0 ? 'text-rose-600' : 'text-slate-800' }} mt-1 group-hover:underline">{{ $lowStockCount }} Produk</p>
            </div>
        </a>

        <!-- Customers Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5 hover:shadow-md transition-all duration-300">
            <div class="p-4 rounded-2xl bg-sky-50 text-sky-600">
                <i class="fa-solid fa-users text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Total Pelanggan</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">{{ $totalCustomers }} Pelanggan</p>
            </div>
        </div>
    </div>

    <!-- Main Grid: Recent Transactions & Alerts -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Recent Transactions Table -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800">Transaksi Terbaru</h3>
                <a href="{{ route('kasir.transactions.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-semibold hover:underline">Lihat Semua</a>
            </div>
            <div class="flex-grow overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">No. Invoice</th>
                            <th scope="col" class="px-6 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Pelanggan</th>
                            <th scope="col" class="px-6 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Total</th>
                            <th scope="col" class="px-6 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Pembayaran</th>
                            <th scope="col" class="px-6 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($recentTransactions as $transaction)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-primary-600">
                                    <a href="{{ route('kasir.transactions.show', $transaction->id) }}">{{ $transaction->invoice_number }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-600">
                                    {{ $transaction->customer->name ?? 'Walk-in Customer' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-500 capitalize">
                                    {{ $transaction->payment_method }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10 uppercase">
                                        {{ $transaction->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400 text-sm font-medium">
                                    Belum ada transaksi hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Access panel -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800">Menu Navigasi Cepat</h3>
            <div class="grid grid-cols-2 gap-4 flex-grow">
                <a href="{{ route('admin.products.create') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 hover:bg-primary-50 rounded-2xl text-slate-700 hover:text-primary-600 border border-slate-200/50 hover:border-primary-200 transition-all text-center">
                    <i class="fa-solid fa-circle-plus text-2xl mb-2 text-primary-500"></i>
                    <span class="text-xs font-bold">Produk Baru</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 hover:bg-indigo-50 rounded-2xl text-slate-700 hover:text-indigo-600 border border-slate-200/50 hover:border-indigo-200 transition-all text-center">
                    <i class="fa-solid fa-tags text-2xl mb-2 text-indigo-500"></i>
                    <span class="text-xs font-bold">Kategori</span>
                </a>
                <a href="{{ route('admin.customers.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 hover:bg-sky-50 rounded-2xl text-slate-700 hover:text-sky-600 border border-slate-200/50 hover:border-sky-200 transition-all text-center">
                    <i class="fa-solid fa-user-plus text-2xl mb-2 text-sky-500"></i>
                    <span class="text-xs font-bold">Tambah Pelanggan</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 hover:bg-amber-50 rounded-2xl text-slate-700 hover:text-amber-600 border border-slate-200/50 hover:border-amber-200 transition-all text-center">
                    <i class="fa-solid fa-sliders text-2xl mb-2 text-amber-500"></i>
                    <span class="text-xs font-bold">Pengaturan Toko</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
