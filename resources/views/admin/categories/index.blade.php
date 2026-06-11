@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="space-y-6" x-data="{ isEdit: false, actionUrl: '{{ route('admin.categories.store') }}', categoryName: '', formTitle: 'Tambah Kategori Baru', methodField: 'POST' }">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kategori Produk</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola pembagian kategori produk untuk memudahkan pengorganisasian menu dan filter kasir.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List Pane (Left, takes 2 cols on desktop) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 font-semibold">Daftar Kategori</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Kategori</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Slug</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Jumlah Produk</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800">
                                    {{ $category->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-mono">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-600 text-center">
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-800">
                                        {{ $category->products_count }} Produk
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                                    <!-- Edit Trigger -->
                                    <button type="button" 
                                            @click="isEdit = true; 
                                                    actionUrl = '{{ route('admin.categories.update', $category->id) }}';
                                                    categoryName = '{{ addslashes($category->name) }}';
                                                    formTitle = 'Ubah Kategori';
                                                    methodField = 'PUT';"
                                            class="bg-amber-50 hover:bg-amber-100 text-amber-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i> Ubah
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                            <i class="fa-solid fa-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-medium">
                                    Belum ada kategori terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

        <!-- Form Pane (Right, takes 1 col on desktop) -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 h-fit">
            <h3 class="text-lg font-bold text-slate-800 mb-4" x-text="formTitle">Tambah Kategori Baru</h3>
            
            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                <!-- Dynamic Method Field -->
                <input type="hidden" name="_method" :value="methodField">

                <div>
                    <label for="category_name_input" class="block text-sm font-semibold text-slate-700">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="category_name_input" required x-model="categoryName"
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border border-slate-200 focus:ring-primary-500 focus:border-primary-500 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all"
                           placeholder="Contoh: Makanan Penutup">
                </div>

                <div class="pt-4 flex space-x-2">
                    <!-- Cancel Edit Button -->
                    <button type="button" x-show="isEdit" @click="isEdit = false; actionUrl = '{{ route('admin.categories.store') }}'; categoryName = ''; formTitle = 'Tambah Kategori Baru'; methodField = 'POST';"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all flex-1 text-center" x-cloak>
                        Batal
                    </button>
                    
                    <button type="submit" class="bg-primary-600 hover:bg-primary-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-primary-600/20 transition-all flex-1">
                        <span x-text="isEdit ? 'Simpan' : 'Tambah'">Tambah</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
