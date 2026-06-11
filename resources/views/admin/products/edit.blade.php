@extends('layouts.app')

@section('title', 'Ubah Produk')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center space-x-3">
        <a href="{{ route('admin.products.index') }}" class="h-10 w-10 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 transition-colors shadow-sm">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Ubah Produk</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ubah rincian informasi produk, kategori, harga jual, dan harga beli.</p>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Produk <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                       class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border @error('name') border-rose-400 focus:ring-rose-500 @else border-slate-200 focus:ring-primary-500 @enderror rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all"
                       placeholder="Contoh: Nasi Goreng Spesial">
                @error('name')
                    <span class="text-xs text-rose-500 font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- SKU -->
            <div>
                <label for="sku" class="block text-sm font-semibold text-slate-700">SKU / Kode Barcode <span class="text-rose-500">*</span></label>
                <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" required
                       class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border @error('sku') border-rose-400 focus:ring-rose-500 @else border-slate-200 focus:ring-primary-500 @enderror rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all font-mono"
                       placeholder="Contoh: MKN-001">
                @error('sku')
                    <span class="text-xs text-rose-500 font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori Produk <span class="text-rose-500">*</span></label>
                <select name="category_id" id="category_id" required
                        class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border @error('category_id') border-rose-400 focus:ring-rose-500 @else border-slate-200 focus:ring-primary-500 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 text-slate-800 transition-all">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="text-xs text-rose-500 font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Active Status -->
            <div>
                <label class="block text-sm font-semibold text-slate-700">Status Produk</label>
                <div class="mt-3 flex space-x-4">
                    <label class="flex items-center space-x-2 cursor-pointer text-sm font-semibold text-slate-700">
                        <input type="radio" name="is_active" value="1" {{ old('is_active', $product->is_active ? '1' : '0') == '1' ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-500 border-slate-300">
                        <span>Aktif (Dapat Dijual)</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer text-sm font-semibold text-slate-700">
                        <input type="radio" name="is_active" value="0" {{ old('is_active', $product->is_active ? '1' : '0') == '0' ? 'checked' : '' }} class="text-slate-500 focus:ring-slate-400 border-slate-300">
                        <span>Nonaktif (Disembunyikan)</span>
                    </label>
                </div>
            </div>

            <!-- Prices -->
            <div>
                <label for="cost_price" class="block text-sm font-semibold text-slate-700">Harga Beli (Modal) <span class="text-rose-500">*</span></label>
                <div class="mt-1.5 relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 text-sm font-semibold">
                        Rp
                    </div>
                    <input type="number" name="cost_price" id="cost_price" value="{{ old('cost_price', intval($product->cost_price)) }}" required min="0" step="any"
                           class="block w-full pl-9 pr-3 py-2.5 bg-slate-50 border @error('cost_price') border-rose-400 focus:ring-rose-500 @else border-slate-200 focus:ring-primary-500 @enderror rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all font-bold"
                           placeholder="0">
                </div>
                @error('cost_price')
                    <span class="text-xs text-rose-500 font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-semibold text-slate-700">Harga Jual <span class="text-rose-500">*</span></label>
                <div class="mt-1.5 relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 text-sm font-semibold">
                        Rp
                    </div>
                    <input type="number" name="price" id="price" value="{{ old('price', intval($product->price)) }}" required min="0" step="any"
                           class="block w-full pl-9 pr-3 py-2.5 bg-slate-50 border @error('price') border-rose-400 focus:ring-rose-500 @else border-slate-200 focus:ring-primary-500 @enderror rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all font-bold"
                           placeholder="0">
                </div>
                @error('price')
                    <span class="text-xs text-rose-500 font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Stock (Readonly) and Min Stock -->
            <div>
                <label for="stock_display" class="block text-sm font-semibold text-slate-700">Stok Barang (Gunakan Menu "Stok" di Daftar untuk Mutasi)</label>
                <input type="text" id="stock_display" value="{{ $product->stock }} (Terkunci)" readonly disabled
                       class="block w-full mt-1.5 px-3 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm text-slate-500 font-bold cursor-not-allowed">
            </div>

            <div>
                <label for="min_stock" class="block text-sm font-semibold text-slate-700">Stok Minimum (Alert) <span class="text-rose-500">*</span></label>
                <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required min="0"
                       class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border @error('min_stock') border-rose-400 focus:ring-rose-500 @else border-slate-200 focus:ring-primary-500 @enderror rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all font-bold"
                       placeholder="0">
                @error('min_stock')
                    <span class="text-xs text-rose-500 font-medium mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Image Upload -->
            <div class="sm:col-span-2">
                <label for="image" class="block text-sm font-semibold text-slate-700">Gambar Produk</label>
                <div class="mt-2 flex items-center gap-4">
                    <div class="h-20 w-20 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 overflow-hidden" id="preview-container">
                        @if($product->image)
                            <img id="preview-img" src="{{ asset($product->image) }}" class="h-full w-full object-cover">
                            <i class="fa-solid fa-image text-3xl hidden" id="preview-placeholder"></i>
                        @else
                            <i class="fa-solid fa-image text-3xl" id="preview-placeholder"></i>
                            <img id="preview-img" class="h-full w-full object-cover hidden">
                        @endif
                    </div>
                    <div class="flex-grow">
                        <input type="file" name="image" id="image" accept="image/*" onchange="previewFile()"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer">
                        <span class="text-xs text-slate-400 mt-1 block">Biarkan kosong jika tidak ingin mengubah gambar. Maks: 2MB.</span>
                    </div>
                </div>
                @error('image')
                    <span class="text-xs text-rose-500 font-medium mt-2 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3">
            <a href="{{ route('admin.products.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-2.5 rounded-xl text-sm font-semibold transition-all">
                Batal
            </a>
            <button type="submit" class="bg-primary-600 hover:bg-primary-500 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 transition-all">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function previewFile() {
        const previewImg = document.getElementById('preview-img');
        const placeholder = document.getElementById('preview-placeholder');
        const file = document.getElementById('image').files[0];
        const reader = new FileReader();

        reader.onloadend = function () {
            previewImg.src = reader.result;
            previewImg.classList.remove('hidden');
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        }

        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
