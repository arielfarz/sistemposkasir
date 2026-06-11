<!-- Dashboard Link (Admin & Manager) -->
@if(in_array(auth()->user()->role, ['admin', 'manager']))
    <a href="{{ route('admin.dashboard') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-chart-line mr-3 text-base {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Dashboard</span>
    </a>
@endif

<!-- Cashier POS (Admin & Kasir) -->
@if(in_array(auth()->user()->role, ['admin', 'kasir']))
    <a href="{{ route('kasir.pos') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('kasir.pos') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-desktop mr-3 text-base {{ request()->routeIs('kasir.pos') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Kasir POS</span>
    </a>

    <!-- Transactions History (Admin & Kasir) -->
    <a href="{{ route('kasir.transactions.index') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('kasir.transactions.*') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-history mr-3 text-base {{ request()->routeIs('kasir.transactions.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Riwayat Transaksi</span>
    </a>
@endif

<!-- Divider -->
<div class="h-px bg-slate-800 my-4 mx-4"></div>

<!-- Products & Categories (Admin & Manager) -->
@if(in_array(auth()->user()->role, ['admin', 'manager']))
    <div class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Katalog Produk</div>
    
    <a href="{{ route('admin.products.index') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-box mr-3 text-base {{ request()->routeIs('admin.products.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Manajemen Produk</span>
    </a>

    <a href="{{ route('admin.categories.index') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-tags mr-3 text-base {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Kategori Produk</span>
    </a>
@endif

<!-- Customers (Admin & Manager) -->
@if(in_array(auth()->user()->role, ['admin', 'manager']))
    <div class="h-px bg-slate-800 my-4 mx-4"></div>
    <div class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Mitra & Pelanggan</div>

    <a href="{{ route('admin.customers.index') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.customers.*') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-users mr-3 text-base {{ request()->routeIs('admin.customers.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Manajemen Pelanggan</span>
    </a>
@endif

<!-- Reports & Settings (Admin & Manager) -->
@if(in_array(auth()->user()->role, ['admin', 'manager']))
    <div class="h-px bg-slate-800 my-4 mx-4"></div>
    <div class="px-4 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Laporan & Pengaturan</div>

    <a href="{{ route('admin.reports.index') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.reports.*') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-file-invoice-dollar mr-3 text-base {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Laporan Keuangan</span>
    </a>

    <a href="{{ route('admin.settings.index') }}" 
       class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
        <i class="fa-solid fa-sliders mr-3 text-base {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100' }}"></i>
        <span>Pengaturan Toko</span>
    </a>
@endif

<!-- Divider -->
<div class="h-px bg-slate-800 my-4 mx-4"></div>

<!-- Logout -->
<form method="POST" action="{{ route('logout') }}" class="w-full">
    @csrf
    <button type="submit" 
            class="w-full group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-rose-400 hover:bg-rose-950/30 hover:text-rose-300 transition-all duration-200 text-left">
        <i class="fa-solid fa-right-from-bracket mr-3 text-base text-rose-400 group-hover:text-rose-300"></i>
        <span>Log Keluar</span>
    </button>
</form>
