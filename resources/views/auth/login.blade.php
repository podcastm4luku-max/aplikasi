<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | e-Retribusi Daerah Maluku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-slate-50 antialiased">

    <div class="min-h-screen flex">
        <div class="hidden lg:flex w-7/12 relative overflow-hidden bg-slate-900">
            <img src="https://images.unsplash.com/photo-1516939884455-1445c8652f83?q=80&w=1974&auto=format&fit=crop" 
                 class="absolute inset-0 w-full h-full object-cover opacity-50 scale-105 hover:scale-100 transition-transform duration-[10s]" 
                 alt="Background">
            
            <div class="absolute inset-0 bg-gradient-to-tr from-[#0f172a] via-[#0f172a]/80 to-transparent"></div>

            <div class="relative z-10 p-16 flex flex-col justify-between w-full">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/40">
                        <i class="fa-solid fa-anchor text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-white font-extrabold text-xl tracking-tight uppercase">e-Retribusi</h2>
                        <p class="text-blue-400 text-[10px] font-bold tracking-[0.2em] uppercase">Provinsi Maluku</p>
                    </div>
                </div>

                <div class="max-w-xl">
                    <span class="inline-block px-4 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-bold uppercase tracking-widest mb-6">
                        Portal Internal Petugas
                    </span>
                    <h1 class="text-5xl font-extrabold text-white leading-tight mb-6">
                        Digitalisasi Sektor <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Maritim Maluku.</span>
                    </h1>
                    <p class="text-slate-300 text-lg leading-relaxed mb-8">
                        Masuk untuk memantau realisasi pendapatan daerah dan mengelola perizinan retribusi perikanan secara real-time.
                    </p>
                    
                    <div class="glass-effect p-6 rounded-2xl inline-flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-slate-800 bg-slate-700"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-slate-800 bg-blue-600 flex items-center justify-center">
                                <i class="fa-solid fa-check text-[10px] text-white"></i>
                            </div>
                        </div>
                        <p class="text-sm text-slate-200 font-medium">Sistem terenkripsi & Terintegrasi Bank Daerah</p>
                    </div>
                </div>

                <p class="text-slate-500 text-xs">© 2026 DKP Provinsi Maluku. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>

        <div class="w-full lg:w-5/12 flex items-center justify-center p-8 md:p-16 bg-white relative">
            <div class="max-w-md w-full">
                <div class="lg:hidden flex justify-center mb-8">
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-xl">
                        <i class="fa-solid fa-anchor text-white text-2xl"></i>
                    </div>
                </div>

                <div class="text-center lg:text-left mb-10">
                    <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h2>
                    <p class="text-slate-500 mt-3 font-medium">Masukkan kredensial Anda untuk mengakses portal.</p>
                </div>

                @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-700 text-sm rounded-2xl flex gap-3 items-center animate-shake">
                    <i class="fa-solid fa-circle-exclamation text-red-500 text-lg"></i>
                    <div class="font-medium">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif

                <form action="{{ route('login.auth') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-2 ml-1">Alamat Email</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <input type="email" name="email" id="email" required 
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all duration-200 placeholder-slate-400 font-medium"
                                placeholder="admin@maluku.go.id">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label for="password" class="block text-sm font-bold text-slate-700">Kata Sandi</label>
                            <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">Lupa Sandi?</a>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <input type="password" name="password" id="password" required 
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all duration-200 placeholder-slate-400 font-medium"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="remember" type="checkbox" class="w-5 h-5 text-blue-600 border-slate-300 rounded-lg focus:ring-blue-500 transition cursor-pointer">
                        <label for="remember" class="ml-3 text-sm text-slate-600 font-medium cursor-pointer">Tetap masuk selama 30 hari</label>
                    </div>

                    <button type="submit" 
                        class="w-full bg-[#0f172a] hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-slate-200 transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-3">
                        Masuk ke Portal <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                </form>

                <div class="mt-10 pt-8 border-t border-slate-100">
                    <div class="flex flex-col gap-4">
                        <p class="text-center text-sm text-slate-500 font-medium">
                            Kendala saat masuk? 
                            <a href="#" class="text-blue-600 font-bold hover:underline">Hubungi IT Support</a>
                        </p>
                        <a href="/" class="text-center text-xs font-bold text-slate-400 uppercase tracking-widest hover:text-slate-700 transition">
                            <i class="fa-solid fa-chevron-left mr-2"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>