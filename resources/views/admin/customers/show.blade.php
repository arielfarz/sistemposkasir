@extends('layouts.app')

@section('title', 'Riwayat Pelanggan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center space-x-3">
        <a href="{{ route('admin.customers.index') }}" class="h-10 w-10 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 transition-colors shadow-sm">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Riwayat Transaksi Pelanggan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Lihat biodata dan riwayat pembelian pelanggan.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customer Info Card -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6 h-fit">
            <div class="flex items-center space-x-4">
                <div class="h-14 w-14 rounded-2xl bg-primary-50 text-primary-600 flex items-center justify-center border border-primary-100">
                    <i class="fa-solid fa-user text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-800">{{ $customer->name }}</h3>
                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/10 mt-1">
                        Pelanggan Terdaftar
                    </span>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5 space-y-4">
                <div>
                    <span class="block text-xs font-semibold text-slate-400 uppercase">Loyalty Poin</span>
                    <span class="block text-xl font-extrabold text-amber-600 mt-0.5">
                        <i class="fa-solid fa-star text-base mr-1"></i> {{ $customer->points }} Poin
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-slate-400 uppercase">Nomor Telepon</span>
                    <span class="block text-sm font-semibold text-slate-700 mt-0.5">{{ $customer->phone ?? 'Tidak ada nomor telepon' }}</span>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-slate-400 uppercase">Alamat Email</span>
                    <span class="block text-sm font-semibold text-slate-700 mt-0.5">{{ $customer->email ?? 'Tidak ada email' }}</span>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-slate-400 uppercase">Alamat Lengkap</span>
                    <span class="block text-sm font-semibold text-slate-700 mt-0.5 leading-relaxed">{{ $customer->address ?? 'Tidak ada alamat' }}</span>
                </div>
            </div>
        </div>

        <!-- Transactions History Table (Takes 2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">Riwayat Pembelian</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">No. Invoice</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Total Belanja</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Metode</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($transactions as $transaction)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-primary-600">
                                    {{ $transaction->invoice_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    {{ $transaction->created_at->format('d-m-Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800 text-right">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-500 text-center uppercase">
                                    {{ $transaction->payment_method }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <a href="{{ route('kasir.transactions.show', $transaction->id) }}" 
                                       class="bg-slate-50 hover:bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-medium">
                                    Belum ada riwayat transaksi untuk pelanggan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
