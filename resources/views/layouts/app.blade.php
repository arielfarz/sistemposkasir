<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Kasir') - {{ \App\Models\Setting::getValue('shop_name', 'Toko Berkah POS') }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
        }
    </style>
    @yield('styles')
</head>
<body class="h-full text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true" x-cloak>
        <div class="fixed inset-0 bg-slate-900/80 transition-opacity" x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"></div>

        <div class="fixed inset-0 flex">
            <!-- Mobile sidebar content -->
            <div class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-slate-900 pt-5 pb-4 transition-transform duration-300"
                 x-show="sidebarOpen"
                 x-transition:enter="transform transition ease-in-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in-out duration-300"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full">
                 
                <!-- Close button -->
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" @click="sidebarOpen = false" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                        <span class="sr-only">Close sidebar</span>
                        <i class="fa-solid fa-xmark text-white text-lg"></i>
                    </button>
                </div>

                <div class="flex flex-shrink-0 items-center px-4">
                    <div class="flex items-center space-x-2 text-white">
                        <div class="bg-primary-500 p-2 rounded-lg">
                            <i class="fa-solid fa-cash-register text-lg"></i>
                        </div>
                        <span class="font-bold text-lg tracking-wider">{{ \App\Models\Setting::getValue('shop_name', 'BERKAH POS') }}</span>
                    </div>
                </div>
                
                <!-- Mobile Navigation -->
                <div class="mt-8 h-0 flex-1 overflow-y-auto sidebar-scroll px-2 space-y-1">
                    @include('layouts.partials.sidebar-items')
                </div>
            </div>
        </div>
    </div>

    <!-- Static sidebar for desktop -->
    <div class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-64 lg:flex-col">
        <div class="flex flex-grow flex-col overflow-y-auto bg-slate-900 pt-5 sidebar-scroll">
            <div class="flex flex-shrink-0 items-center px-6">
                <div class="flex items-center space-x-3 text-white">
                    <div class="bg-primary-600 p-2.5 rounded-xl shadow-lg shadow-primary-500/20">
                        <i class="fa-solid fa-cash-register text-xl"></i>
                    </div>
                    <span class="font-extrabold text-xl tracking-wider uppercase text-slate-100">{{ \App\Models\Setting::getValue('shop_name', 'BERKAH POS') }}</span>
                </div>
            </div>
            <div class="mt-8 flex flex-grow flex-col">
                <nav class="flex-1 space-y-1 px-3 pb-4">
                    @include('layouts.partials.sidebar-items')
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex flex-1 flex-col lg:pl-64">
        <!-- Topbar -->
        <div class="sticky top-0 z-30 flex h-16 flex-shrink-0 bg-white shadow-sm border-b border-slate-100">
            <button type="button" @click="sidebarOpen = true" class="border-r border-slate-200 px-4 text-slate-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500 lg:hidden">
                <span class="sr-only">Open sidebar</span>
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
            
            <div class="flex flex-1 justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center">
                    <span class="hidden md:inline text-sm font-semibold text-slate-500" id="live-clock"></span>
                </div>
                
                <div class="ml-4 flex items-center md:ml-6 space-x-4">
                    <!-- POS Shortcut Quick Access -->
                    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
                        <a href="{{ route('kasir.pos') }}" class="inline-flex items-center space-x-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium shadow-md shadow-primary-500/20 transition-all">
                            <i class="fa-solid fa-desktop"></i>
                            <span>Kasir POS</span>
                        </a>
                    @endif

                    <!-- User menu -->
                    <div class="relative flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                            <div class="text-xs font-medium text-slate-400 capitalize">
                                @if(auth()->user()->role === 'admin')
                                    <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-1 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/10">Administrator</span>
                                @elseif(auth()->user()->role === 'manager')
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-600/20">Manager</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">Kasir</span>
                                @endif
                            </div>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-slate-100 flex items-center justify-center border border-slate-200">
                            <i class="fa-solid fa-user text-slate-500 text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Wrapper -->
        <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 max-w-[1600px] mx-auto w-full">
            @yield('content')
        </main>
    </div>

    <!-- Clock and Global scripts -->
    <script>
        // Real-time topbar clock
        function updateClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dayName = days[now.getDay()];
            const day = String(now.getDate()).padStart(2, '0');
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            const clockEl = document.getElementById('live-clock');
            if (clockEl) {
                clockEl.textContent = `${dayName}, ${day} ${monthName} ${year} | ${hours}:${minutes}:${seconds}`;
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Flash Messages with SweetAlert2
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            @endif
        });
    </script>
    @yield('scripts')
</body>
</html>
