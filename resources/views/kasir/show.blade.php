@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('kasir.transactions.index') }}" class="h-10 w-10 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 transition-colors shadow-sm">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Detail Invoice</h1>
                <p class="text-sm text-slate-500 mt-0.5">Rincian informasi barang terjual dan riwayat pembayaran.</p>
            </div>
        </div>
        <div>
            <a href="{{ route('kasir.transactions.print', $transaction->id) }}" target="_blank"
               class="bg-sky-650 hover:bg-sky-600 bg-sky-600 hover:bg-sky-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-sky-600/20 transition-all inline-flex items-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Struk Belanja</span>
            </a>
        </div>
    </div>

    <!-- Summary Details Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <div>
            <span class="block text-xs font-semibold text-slate-400 uppercase">No. Invoice</span>
            <span class="block text-lg font-extrabold text-primary-600 mt-1">{{ $transaction->invoice_number }}</span>
            <span class="block text-xs text-slate-450 text-slate-400 mt-0.5">Tanggal: {{ $transaction->created_at->format('d/m/Y H:i:s') }}</span>
        </div>

        <div>
            <span class="block text-xs font-semibold text-slate-400 uppercase">Kasir (User)</span>
            <span class="block text-base font-bold text-slate-800 mt-1.5"><i class="fa-solid fa-user-tie mr-1.5 text-slate-400"></i>{{ $transaction->user->name ?? '-' }}</span>
            <span class="block text-xs text-slate-400 capitalize mt-0.5">Role: {{ $transaction->user->role ?? '-' }}</span>
        </div>

        <div>
            <span class="block text-xs font-semibold text-slate-400 uppercase">Pelanggan</span>
            <span class="block text-base font-bold text-slate-800 mt-1.5"><i class="fa-solid fa-user mr-1.5 text-slate-400"></i>{{ $transaction->customer->name ?? 'Walk-in Customer' }}</span>
            <span class="block text-xs text-slate-400 mt-0.5">HP: {{ $transaction->customer->phone ?? '-' }}</span>
        </div>
    </div>

    <!-- Purchased Items Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800">Daftar Barang Belanjaan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">SKU</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Produk</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Harga Satuan</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Kuantitas</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Potongan</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @foreach($transaction->items as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-slate-500">
                                {{ $item->product->sku ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                {{ $item->product->name ?? 'Produk Dihapus' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-600 text-right">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-750 text-slate-800 text-center">
                                {{ $item->qty }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-rose-600 text-right">
                                Rp {{ number_format($item->discount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-slate-800 text-right">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Calculations details -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Notes box -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-3">
            <span class="block text-xs font-semibold text-slate-400 uppercase">Catatan Transaksi</span>
            <p class="text-sm text-slate-600 leading-relaxed min-h-[50px]">
                {{ $transaction->notes ?? 'Tidak ada catatan khusus.' }}
            </p>
        </div>

        <!-- Billing summary -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-3 font-semibold text-sm text-slate-500">
            <div class="flex justify-between">
                <span>Subtotal KOT/Belanja</span>
                <span class="text-slate-800" x-text="formatRupiah()">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between">
                <span>Diskon Transaksi</span>
                <span class="text-rose-600">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between">
                <span>Pajak (PPN)</span>
                <span class="text-slate-800">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between text-base font-extrabold text-slate-800 border-t border-slate-100 pt-3">
                <span>Total Bersih</span>
                <span class="text-primary-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between text-xs border-t border-slate-100 pt-3 uppercase">
                <span>Metode Bayar</span>
                <span class="font-bold text-slate-700">{{ $transaction->payment_method }}</span>
            </div>

            <div class="flex justify-between text-xs">
                <span>Jumlah Dibayar</span>
                <span class="font-bold text-slate-700">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between text-xs font-bold text-emerald-600">
                <span>Kembalian</span>
                <span>Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
