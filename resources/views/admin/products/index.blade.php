@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="space-y-6" x-data="{ adjustModalOpen: false, adjustUrl: '', productName: '', currentStock: 0 }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog & Stok Produk</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data produk, harga jual, harga beli, stok minimum, dan mutasi barang.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center space-x-2 bg-primary-600 hover:bg-primary-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 transition-all">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Produk Baru</span>
            </a>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-6">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Search Keyword -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="keyword" value="{{ request('keyword') }}"
                       class="block w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 transition-all"
                       placeholder="Cari SKU atau nama produk...">
            </div>

            <!-- Filter Category -->
            <div>
                <select name="category_id"
                        class="block w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-700 transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action buttons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all flex-1">
                    <i class="fa-solid fa-filter mr-2"></i> Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Gambar</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">SKU & Nama</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Harga Beli</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Harga Jual</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Stok / Min</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Status</th>
                        <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="h-12 w-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 flex items-center justify-center text-slate-400">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" class="h-full w-full object-cover">
                                    @else
                                        <i class="fa-solid fa-image text-xl"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="block text-xs font-semibold text-slate-400 tracking-wider uppercase">{{ $product->sku }}</span>
                                <span class="block text-sm font-bold text-slate-800 mt-0.5">{{ $product->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-medium">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-600 text-right">
                                Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-slate-800 text-right">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center rounded-md px-2.5 py-1 text-sm font-bold ring-1 ring-inset {{ $product->stock < $product->min_stock ? 'bg-rose-50 text-rose-700 ring-rose-600/10' : 'bg-slate-50 text-slate-700 ring-slate-600/10' }}">
                                    {{ $product->stock }} <span class="text-xs text-slate-400 font-medium ml-1">/ {{ $product->min_stock }}</span>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                @if($product->is_active)
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10">Aktif</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-400 ring-1 ring-inset ring-slate-600/10">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-1.5">
                                <!-- Adjust Stock Button -->
                                <button type="button" 
                                        @click="adjustModalOpen = true; 
                                                adjustUrl = '{{ route('admin.products.adjust-stock', $product->id) }}';
                                                productName = '{{ addslashes($product->name) }}';
                                                currentStock = {{ $product->stock }};"
                                        class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center space-x-1">
                                    <i class="fa-solid fa-arrows-up-down"></i>
                                    <span>Stok</span>
                                </button>
                                
                                <!-- Edit Button -->
                                <a href="{{ route('admin.products.edit', $product->id) }}" 
                                   class="bg-amber-50 hover:bg-amber-100 text-amber-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center space-x-1">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Ubah</span>
                                </a>

                                <!-- Delete Button -->
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center space-x-1">
                                        <i class="fa-solid fa-trash"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400 font-medium">
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Stock Mutation / Adjustment Modal (Alpine.js) -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-show="adjustModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
         
        <div class="relative bg-white rounded-3xl shadow-xl w-full max-w-md overflow-hidden border border-slate-100"
             @click.away="adjustModalOpen = false">
             
            <!-- Header -->
            <div class="px-6 py-5 bg-slate-900 text-white flex items-center justify-between">
                <h3 class="font-bold text-lg">Sesuaikan Stok Produk</h3>
                <button type="button" @click="adjustModalOpen = false" class="text-slate-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Form -->
            <form :action="adjustUrl" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <span class="block text-xs font-semibold text-slate-400 uppercase">Nama Produk</span>
                    <span class="block font-bold text-slate-800 text-lg" x-text="productName"></span>
                </div>

                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded-2xl border border-slate-200/50">
                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase">Stok Saat Ini</span>
                        <span class="block font-extrabold text-slate-800 text-lg" x-text="currentStock"></span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase">Arah Penyesuaian</span>
                        <div class="mt-1 flex space-x-2">
                            <label class="flex items-center space-x-1.5 cursor-pointer text-sm font-semibold text-emerald-600">
                                <input type="radio" name="type" value="in" checked class="text-emerald-500 focus:ring-emerald-400 border-slate-300">
                                <span>Masuk</span>
                            </label>
                            <label class="flex items-center space-x-1.5 cursor-pointer text-sm font-semibold text-rose-600">
                                <input type="radio" name="type" value="out" class="text-rose-500 focus:ring-rose-400 border-slate-300">
                                <span>Keluar</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase">Jumlah Barang</label>
                    <input type="number" name="qty" required min="1"
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 font-bold"
                           placeholder="Masukkan kuantitas">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase">Keterangan / Catatan</label>
                    <textarea name="notes" rows="2"
                              class="block w-full mt-1.5 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800"
                              placeholder="Contoh: Barang datang, Penyesuaian stok rusak, dll"></textarea>
                </div>

                <!-- Footer buttons -->
                <div class="pt-4 flex space-x-3">
                    <button type="button" @click="adjustModalOpen = false" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all flex-1 text-center">
                        Batal
                    </button>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 transition-all flex-1">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
