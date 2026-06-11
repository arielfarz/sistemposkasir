@extends('layouts.app')

@section('title', 'Pengaturan Toko')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pengaturan Toko</h1>
        <p class="text-sm text-slate-500 mt-1">Konfigurasikan informasi struk belanja, persentase pajak (PPN), alamat toko, dan logo.</p>
    </div>

    <!-- Manager Alert -->
    @if(auth()->user()->role !== 'admin')
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-sm text-amber-800 flex items-start space-x-3">
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-base text-amber-500"></i>
            <div>
                <span class="font-bold">Akses Terbatas:</span> Anda masuk sebagai Manager. Anda hanya diperbolehkan melihat konfigurasi. Perubahan data pengaturan hanya dapat dilakukan oleh akun Administrator.
            </div>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden p-6 sm:p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Shop Name -->
                <div>
                    <label for="shop_name" class="block text-sm font-semibold text-slate-700">Nama Toko <span class="text-rose-500">*</span></label>
                    <input type="text" name="shop_name" id="shop_name" 
                           value="{{ old('shop_name', $settings['shop_name']) }}" 
                           {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }} required
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 disabled:bg-slate-100 disabled:text-slate-400 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 font-bold transition-all">
                </div>

                <!-- Shop Phone -->
                <div>
                    <label for="shop_phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon Toko <span class="text-rose-500">*</span></label>
                    <input type="text" name="shop_phone" id="shop_phone" 
                           value="{{ old('shop_phone', $settings['shop_phone']) }}" 
                           {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }} required
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 disabled:bg-slate-100 disabled:text-slate-400 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 transition-all"
                           placeholder="Contoh: 0812XXXXXXXX">
                </div>

                <!-- Shop Address (takes full width) -->
                <div class="sm:col-span-2">
                    <label for="shop_address" class="block text-sm font-semibold text-slate-700">Alamat Lengkap Toko <span class="text-rose-500">*</span></label>
                    <textarea name="shop_address" id="shop_address" rows="3" 
                              {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }} required
                              class="block w-full mt-1.5 px-3 py-2 bg-slate-50 disabled:bg-slate-100 disabled:text-slate-400 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 transition-all">{{ old('shop_address', $settings['shop_address']) }}</textarea>
                </div>

                <!-- Tax Percentage (PPN) -->
                <div>
                    <label for="tax_percentage" class="block text-sm font-semibold text-slate-700">Pajak (PPN) <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5 relative rounded-xl shadow-sm">
                        <input type="number" name="tax_percentage" id="tax_percentage" 
                               value="{{ old('tax_percentage', $settings['tax_percentage']) }}" 
                               {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }} required min="0" max="100" step="any"
                               class="block w-full pr-10 pl-3 py-2.5 bg-slate-50 disabled:bg-slate-100 disabled:text-slate-400 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-slate-800 font-bold transition-all">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-500 text-sm font-semibold">
                            %
                        </div>
                    </div>
                </div>

                <!-- Receipt Format -->
                <div>
                    <label for="receipt_format" class="block text-sm font-semibold text-slate-700">Format Cetak Struk <span class="text-rose-500">*</span></label>
                    <select name="receipt_format" id="receipt_format" 
                            {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }} required
                            class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 disabled:bg-slate-100 disabled:text-slate-400 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 text-slate-800 transition-all">
                        <option value="simple" {{ old('receipt_format', $settings['receipt_format']) === 'simple' ? 'selected' : '' }}>Struk Sederhana (Lebar 58mm)</option>
                        <option value="detailed" {{ old('receipt_format', $settings['receipt_format']) === 'detailed' ? 'selected' : '' }}>Struk Detail (Lebar 80mm)</option>
                    </select>
                </div>

                <!-- Shop Logo -->
                <div class="sm:col-span-2">
                    <label for="shop_logo" class="block text-sm font-semibold text-slate-700">Logo Toko (Opsional)</label>
                    <div class="mt-2 flex items-center gap-4">
                        <div class="h-20 w-20 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 overflow-hidden" id="preview-container">
                            @if($settings['shop_logo'])
                                <img id="preview-img" src="{{ asset($settings['shop_logo']) }}" class="h-full w-full object-cover">
                                <i class="fa-solid fa-store text-3xl hidden" id="preview-placeholder"></i>
                            @else
                                <i class="fa-solid fa-store text-3xl" id="preview-placeholder"></i>
                                <img id="preview-img" class="h-full w-full object-cover hidden">
                            @endif
                        </div>
                        <div class="flex-grow">
                            <input type="file" name="shop_logo" id="shop_logo" accept="image/*" onchange="previewFile()"
                                   {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }}
                                   class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 disabled:opacity-50 cursor-pointer">
                            <span class="text-xs text-slate-400 mt-1 block font-medium">Format: JPG, PNG, WEBP. Maks: 1MB.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            @if(auth()->user()->role === 'admin')
                <div class="pt-6 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="bg-primary-600 hover:bg-primary-500 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewFile() {
        const previewImg = document.getElementById('preview-img');
        const placeholder = document.getElementById('preview-placeholder');
        const file = document.getElementById('shop_logo').files[0];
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
