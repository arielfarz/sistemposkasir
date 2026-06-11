<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk - POS Kasir</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-tr from-slate-950 via-slate-900 to-slate-800">
    
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="flex justify-center">
            <div class="bg-sky-500 p-4 rounded-2xl shadow-xl shadow-sky-500/20 text-white animate-bounce">
                <i class="fa-solid fa-cash-register text-3xl"></i>
            </div>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-white">
            Log Masuk Sistem POS
        </h2>
        <p class="mt-2 text-center text-sm text-slate-400">
            Aplikasi Point of Sale Kasir Pintar Berkah Toko
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-slate-800/80 backdrop-blur-md py-8 px-4 shadow-2xl rounded-3xl sm:px-10 border border-slate-700/50">
            
            <!-- Global error -->
            @if($errors->any())
                <div class="mb-4 bg-rose-500/10 border border-rose-500/20 rounded-xl p-3 text-sm text-rose-400 flex items-start space-x-2">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-300">
                        Alamat Email
                    </label>
                    <div class="mt-1.5 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required 
                               value="{{ old('email') }}"
                               class="block w-full pl-10 pr-3 py-3 bg-slate-900/50 border border-slate-700 rounded-2xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm transition-all" 
                               placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-300">
                        Password
                    </label>
                    <div class="mt-1.5 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                               class="block w-full pl-10 pr-3 py-3 bg-slate-900/50 border border-slate-700 rounded-2xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm transition-all" 
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" 
                               class="h-4.5 w-4.5 text-sky-600 focus:ring-sky-500 border-slate-700 bg-slate-900 rounded">
                        <label for="remember" class="ml-2 block text-sm text-slate-400">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-2xl shadow-lg shadow-sky-500/20 text-sm font-semibold text-white bg-sky-600 hover:bg-sky-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-800 focus:ring-sky-500 transition-all">
                        Log Masuk <i class="fa-solid fa-arrow-right-to-bracket ml-2 mt-0.5"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-700/50 text-center text-xs text-slate-500 space-y-1">
                <div>Hubungi administrator jika lupa kredensial.</div>
                <div>Demo Admin: <span class="text-slate-400 font-semibold">admin@gmail.com</span> / <span class="text-slate-400 font-semibold">admin123</span></div>
                <div>Demo Kasir: <span class="text-slate-400 font-semibold">kasir@gmail.com</span> / <span class="text-slate-400 font-semibold">kasir123</span></div>
            </div>

        </div>
    </div>

</body>
</html>
