@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Laporan Transaksi & Laba Rugi</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau performa penjualan, hitung profit bersih, dan export data laporan harian, mingguan, atau bulanan.</p>
        </div>
        <div class="flex space-x-2">
            <!-- Export Excel -->
            <a href="{{ route('admin.reports.excel') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" 
               class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-emerald-600/20 transition-all inline-flex items-center space-x-2">
                <i class="fa-solid fa-file-excel"></i>
                <span>Export Excel</span>
            </a>

            <!-- Export PDF -->
            <a href="{{ route('admin.reports.pdf') }}?start_date={{ $startDate }}&end_date={{ $endDate }}" 
               class="bg-rose-600 hover:bg-rose-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-rose-600/20 transition-all inline-flex items-center space-x-2">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Date Range Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="start_date" class="block text-xs font-semibold text-slate-400 uppercase">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                       class="block w-full mt-1 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 transition-all">
            </div>

            <div>
                <label for="end_date" class="block text-xs font-semibold text-slate-400 uppercase">Tanggal Akhir</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                       class="block w-full mt-1 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 transition-all">
            </div>

            <!-- Pre-defined date shortcuts -->
            <div class="flex gap-2">
                <button type="submit" class="bg-slate-850 hover:bg-slate-800 text-slate-100 px-5 py-2.5 rounded-xl text-sm font-semibold bg-slate-800 hover:bg-slate-700 transition-all">
                    Tampilkan
                </button>
                <a href="{{ route('admin.reports.index') }}?start_date={{ date('Y-m-d') }}&end_date={{ date('Y-m-d') }}" 
                   class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-center">
                    Hari Ini
                </a>
                <a href="{{ route('admin.reports.index') }}?start_date={{ date('Y-m-d', strtotime('-7 days')) }}&end_date={{ date('Y-m-d') }}" 
                   class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-center">
                    Minggu Ini
                </a>
                <a href="{{ route('admin.reports.index') }}?start_date={{ date('Y-m-01') }}&end_date={{ date('Y-m-d') }}" 
                   class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-center">
                    Bulan Ini
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Sales -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5">
            <div class="p-4 rounded-2xl bg-indigo-50 text-indigo-600">
                <i class="fa-solid fa-chart-simple text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Total Omset Penjualan</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Profit / Loss -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5">
            <div class="p-4 rounded-2xl {{ $totalProfit >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                <i class="fa-solid fa-scale-balanced text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Laba / Rugi Bersih</p>
                <p class="text-xl sm:text-2xl font-extrabold {{ $totalProfit >= 0 ? 'text-emerald-650 text-emerald-600' : 'text-rose-600' }} mt-1">
                    Rp {{ number_format($totalProfit, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- PPN (Tax) Collected -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5">
            <div class="p-4 rounded-2xl bg-amber-50 text-amber-600">
                <i class="fa-solid fa-landmark text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Total Pajak PPN</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($totalTax, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Discounts Given -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center space-x-5">
            <div class="p-4 rounded-2xl bg-rose-50 text-rose-600">
                <i class="fa-solid fa-percent text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-400">Total Diskon Diberikan</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Transactions Log (Takes 2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">Log Rincian Transaksi ({{ $transactionCount }} transaksi)</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">No. Invoice</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Kasir</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Subtotal</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Total</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($transactions as $t)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-primary-600">
                                    <a href="{{ route('kasir.transactions.show', $t->id) }}">{{ $t->invoice_number }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    {{ $t->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-600">
                                    {{ $t->user->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-500 text-right">
                                    Rp {{ number_format($t->subtotal, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-slate-800 text-right">
                                    Rp {{ number_format($t->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-500 text-center uppercase">
                                    {{ $t->payment_method }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-medium">
                                    Tidak ada transaksi dalam rentang tanggal terpilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Best Sellers Panel (Takes 1 col) -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">5 Produk Terlaris</h3>
            </div>
            
            <div class="p-6 space-y-4 flex-grow">
                @forelse($bestSellers as $index => $product)
                    <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-200/50 rounded-2xl">
                        <div class="flex items-center space-x-3">
                            <span class="h-8 w-8 bg-primary-100 text-primary-700 font-extrabold text-sm rounded-xl flex items-center justify-center border border-primary-200">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <span class="block text-sm font-bold text-slate-800 truncate max-w-[150px]">{{ $product->name }}</span>
                                <span class="block text-xs font-semibold text-slate-400 tracking-wider font-mono">{{ $product->sku }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="block text-sm font-extrabold text-slate-800">{{ $product->total_qty }} Unit</span>
                            <span class="block text-xs text-slate-450 text-slate-400 font-semibold">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-slate-400 font-medium py-12">
                        Belum ada penjualan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
