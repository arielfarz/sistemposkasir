@extends('layouts.app')

@section('title', 'Manajemen Pelanggan')

@section('content')
<div class="space-y-6" x-data="{ isEdit: false, actionUrl: '{{ route('admin.customers.store') }}', name: '', phone: '', email: '', address: '', formTitle: 'Tambah Pelanggan Baru', methodField: 'POST' }">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Manajemen Pelanggan</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar pelanggan loyalitas toko Anda. Hitung poin loyalty secara otomatis dari setiap transaksi POS.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List Pane (Left, takes 2 cols on desktop) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">Daftar Pelanggan</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Kontak</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Loyalty Poin</th>
                            <th scope="col" class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="block text-sm font-bold text-slate-800">{{ $customer->name }}</span>
                                    <span class="block text-xs text-slate-400 mt-0.5 max-w-[200px] truncate" title="{{ $customer->address }}">{{ $customer->address ?? 'Tidak ada alamat' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium">
                                    <span class="block"><i class="fa-solid fa-phone text-xs text-slate-400 mr-1.5"></i>{{ $customer->phone ?? '-' }}</span>
                                    <span class="block text-xs text-slate-400 mt-0.5"><i class="fa-solid fa-envelope text-xs text-slate-400 mr-1.5"></i>{{ $customer->email ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2.5 py-1 text-sm font-bold text-amber-700 ring-1 ring-inset ring-amber-600/15">
                                        <i class="fa-solid fa-star text-xs mr-1 text-amber-500"></i> {{ $customer->points }} Poin
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-1.5">
                                    <!-- View History Button -->
                                    <a href="{{ route('admin.customers.show', $customer->id) }}" 
                                       class="bg-sky-50 hover:bg-sky-100 text-sky-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center">
                                        <i class="fa-solid fa-eye mr-1"></i> Riwayat
                                    </a>

                                    <!-- Edit Trigger -->
                                    <button type="button" 
                                            @click="isEdit = true; 
                                                    actionUrl = '{{ route('admin.customers.update', $customer->id) }}';
                                                    name = '{{ addslashes($customer->name) }}';
                                                    phone = '{{ addslashes($customer->phone ?? '') }}';
                                                    email = '{{ addslashes($customer->email ?? '') }}';
                                                    address = '{{ addslashes($customer->address ?? '') }}';
                                                    formTitle = 'Ubah Pelanggan';
                                                    methodField = 'PUT';"
                                            class="bg-amber-50 hover:bg-amber-100 text-amber-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i> Ubah
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-all inline-flex items-center">
                                            <i class="fa-solid fa-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-medium">
                                    Belum ada pelanggan terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($customers->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

        <!-- Form Pane (Right, takes 1 col on desktop) -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 h-fit">
            <h3 class="text-lg font-bold text-slate-800 mb-4" x-text="formTitle">Tambah Pelanggan Baru</h3>
            
            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                <!-- Dynamic Method Field -->
                <input type="hidden" name="_method" :value="methodField">

                <div>
                    <label for="cust_name" class="block text-sm font-semibold text-slate-700">Nama Pelanggan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="cust_name" required x-model="name"
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border border-slate-200 focus:ring-primary-500 focus:border-primary-500 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all"
                           placeholder="Contoh: Budi Santoso">
                </div>

                <div>
                    <label for="cust_phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon</label>
                    <input type="text" name="phone" id="cust_phone" x-model="phone"
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border border-slate-200 focus:ring-primary-500 focus:border-primary-500 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all"
                           placeholder="Contoh: 0812XXXXXXXX">
                </div>

                <div>
                    <label for="cust_email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="email" id="cust_email" x-model="email"
                           class="block w-full mt-1.5 px-3 py-2.5 bg-slate-50 border border-slate-200 focus:ring-primary-500 focus:border-primary-500 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all"
                           placeholder="Contoh: budi@gmail.com">
                </div>

                <div>
                    <label for="cust_address" class="block text-sm font-semibold text-slate-700">Alamat</label>
                    <textarea name="address" id="cust_address" rows="3" x-model="address"
                              class="block w-full mt-1.5 px-3 py-2 bg-slate-50 border border-slate-200 focus:ring-primary-500 focus:border-primary-500 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 text-slate-800 transition-all"
                              placeholder="Masukkan alamat lengkap pelanggan"></textarea>
                </div>

                <div class="pt-4 flex space-x-2">
                    <!-- Cancel Edit Button -->
                    <button type="button" x-show="isEdit" @click="isEdit = false; actionUrl = '{{ route('admin.customers.store') }}'; name = ''; phone = ''; email = ''; address = ''; formTitle = 'Tambah Pelanggan Baru'; methodField = 'POST';"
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
