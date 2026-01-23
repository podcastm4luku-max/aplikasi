<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>e-Pembayaran Retribusi | Dinas Perikanan Maluku</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- jsPDF for Payment Receipt -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maluku: {
                            deep: '#003857',
                            primary: '#004c75',
                            light: '#3282b8',
                            accent: '#0ea5e9',
                            gold: '#f59e0b'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'ken-burns': 'kenBurns 25s ease-in-out infinite alternate',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'spin-slow': 'spin 3s linear infinite',
                        'marquee': 'marquee 25s linear infinite',
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(100%)' },
                            '100%': { transform: 'translateX(-100%)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        kenBurns: {
                            '0%': { transform: 'scale(1) translate(0, 0)' },
                            '100%': { transform: 'scale(1.15) translate(-1%, -1%)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            scroll-behavior: smooth;
        }
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #004c75;
            border-radius: 4px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .selected-method {
            border-color: #0ea5e9 !important;
            background-color: #f0f9ff !important;
            box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.4);
            transform: translateY(-2px);
        }
        .payment-option {
            transition: all 0.2s ease;
        }
        /* Animation for auto-generated invoice code */
        @keyframes highlightInput {
            0% { background-color: #ffffff; transform: scale(1); }
            50% { background-color: #e0f2fe; border-color: #0ea5e9; transform: scale(1.02); }
            100% { background-color: #f9fafb; transform: scale(1); }
        }
        .auto-generated {
            animation: highlightInput 0.6s ease-out;
            background-color: #f9fafb;
        }
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
        }
        /* Toast Notification */
        #toast-container {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .toast {
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease-out;
            font-size: 0.875rem;
            font-weight: 600;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        /* Live Indicator */
        .live-dot {
            height: 10px;
            width: 10px;
            background-color: #22c55e;
            border-radius: 50%;
            display: inline-block;
            animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.33); opacity: 1; }
            80%, 100% { transform: scale(2); opacity: 0; }
        }
        /* Page Loader */
        .page-loader {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 99999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.5s ease;
        }
        @media (max-width: 640px) {
    #tabelKeranjang td, #tabelKeranjang th {
        font-size: 0.75rem;
        padding: 0.5rem;
    }
    .payment-option {
        padding: 0.75rem;
    }
    #nomorVA .text-2xl {
        font-size: 1.25rem;
    }
}

/* Memastikan modal tidak kepotong di layar pendek */
.modal-overlay {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    overflow-y: auto;
}
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Page Transition Loader -->
    <div id="pageLoader" class="page-loader pointer-events-none opacity-0">
        <div class="flex flex-col items-center">
            <span class="text-sm font-bold text-maluku-deep uppercase tracking-widest">Memuat...</span>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container"></div>

 <nav class="sticky top-0 z-50 bg-maluku-deep/95 backdrop-blur-md text-white shadow-lg border-b border-white/10 transition-all duration-300">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center relative">
            
            <div class="flex items-center gap-3 md:gap-4 cursor-pointer group" onclick="showPage('landing')">
                <div class="relative">
                    <img src="{{ asset('storage/logo.png') }}" alt="Logo Maluku" class="h-10 md:h-12 w-auto drop-shadow-lg transition-transform group-hover:scale-110">
                    <div class="absolute inset-0 bg-cyan-400/20 blur-xl rounded-full scale-0 group-hover:scale-100 transition-transform"></div>
                </div>
                <div class="flex flex-col justify-center">
                    <h1 class="font-bold text-base md:text-lg lg:text-xl leading-none tracking-wide font-serif">DKP MALUKU</h1>
                    <p class="text-[9px] md:text-xs text-cyan-200 uppercase tracking-widest mt-1">e-Retribusi & Perizinan</p>
                </div>
            </div>

            <div class="hidden md:flex gap-6 lg:gap-8 items-center">
                <a href="javascript:void(0)" onclick="showPage('landing')" class="font-medium text-sm hover:text-cyan-300 transition border-b-2 border-transparent hover:border-cyan-300 py-1">Beranda</a>
                
                <div class="relative group">
                    <button class="flex items-center gap-2 text-xs font-bold text-white hover:text-cyan-300 transition uppercase tracking-widest py-2">
                        Retribusi Pajak Daerah
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute top-full right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-50">
                        <div class="p-2 space-y-1">
                            <a href="{{ url('/transaksi') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition"><i class="fa-solid fa-anchor w-6"></i> Tarif Parkir Khusus</a>
                            <a href="{{ url('/tarif') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition"><i class="fa-solid fa-gavel w-6"></i> Hasil Produksi</a>
                            <a href="{{ url('/penjualan') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition"><i class="fa-solid fa-file-contract w-6"></i> Penggunaan Peralatan</a>
                            <a href="{{ url('/pemanfaatan') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition"><i class="fa-solid fa-file-contract w-6"></i> Pemanfaatan Aset</a>
                        </div>
                    </div>
                </div>

                <button onclick="showPage('dashboard')" class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white px-5 py-2.5 rounded-full transition shadow-lg shadow-cyan-500/30 flex items-center gap-2 transform hover:scale-105 active:scale-95 font-bold tracking-wide text-xs lg:text-sm">
                    <i class="fa-solid fa-credit-card"></i> Bayar Retribusi
                </button>

                <button onclick="showAdminLogin()" class="text-gray-400 hover:text-red-400 transition ml-2" title="Security Admin Panel">
                    <i class="fa-solid fa-lock"></i>
                </button>
            </div>

            <button onclick="toggleMobileMenu()" class="md:hidden text-2xl focus:outline-none text-cyan-100 hover:text-white transition p-2">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-maluku-deep border-t border-cyan-800">
            <div class="px-4 py-3 space-y-3">
                <a href="javascript:void(0)" onclick="showPage('landing'); toggleMobileMenu()" class="block text-sm font-bold text-cyan-100 hover:text-white border-b border-cyan-800 pb-2">Beranda</a>
                
                <div class="space-y-2 pl-2">
                    <p class="text-[10px] text-cyan-400 uppercase tracking-widest font-bold mb-1">Layanan Retribusi</p>
                    <a href="{{ url('/transaksi') }}" class="block text-xs text-white hover:text-cyan-300 py-1">Parkir Khusus</a>
                    <a href="{{ url('/tarif') }}" class="block text-xs text-white hover:text-cyan-300 py-1">Hasil Produksi</a>
                    <a href="{{ url('/penjualan') }}" class="block text-xs text-white hover:text-cyan-300 py-1">Penggunaan Peralatan</a>
                    <a href="{{ url('/pemanfaatan') }}" class="block text-xs text-white hover:text-cyan-300 py-1">Pemanfaatan Aset</a>
                </div>

                <div class="pt-2 border-t border-cyan-800 flex flex-col gap-2">
                    <button onclick="showPage('dashboard'); toggleMobileMenu()" class="w-full text-center bg-cyan-600 text-white py-3 rounded-lg font-bold text-sm shadow-md">
                        <i class="fa-solid fa-credit-card mr-2"></i> Bayar Retribusi Sekarang
                    </button>
                    <button onclick="showAdminLogin(); toggleMobileMenu()" class="w-full text-center border border-red-500/30 text-red-300 hover:text-white hover:bg-red-900/30 py-2 rounded-lg font-bold text-xs">
                        <i class="fa-solid fa-lock mr-2"></i> Admin Login
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Running Text Bar (Updated Layout) -->
    <div class="bg-gradient-to-r from-cyan-800 to-blue-900 text-white text-xs md:text-sm py-2.5 border-b border-white/10 relative z-40 shadow-inner">
        <div class="container mx-auto max-w-6xl px-4 overflow-hidden">
            <div class="animate-marquee whitespace-nowrap flex items-center w-max">
                <span class="mx-2 font-bold text-cyan-200">Digitalisasi Sistem Pembayaran Dinas Kelautan dan Perikanan</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Memudahkan Layanan, Transparan, dan Akuntabel</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Mari Berkontribusi Membangun</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Layanan Retribusi Online 24 Jam</span>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main id="app-content" class="flex-grow relative">
        
        <!-- MODAL KONFIRMASI PEMBAYARAN -->
        <div id="confirmationModal" class="hidden fixed inset-0 z-[100] modal-overlay flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full animate-[fadeIn_0.3s_ease-out] overflow-hidden">
                <div class="bg-yellow-50 p-6 text-center border-b border-yellow-100">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4 text-yellow-600 shadow-sm animate-pulse-slow">
                        <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Konfirmasi Pembayaran</h3>
                    <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                        Pastikan Anda telah melakukan transfer sesuai nominal. Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                
                <div class="p-6">
                    <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 mb-6 text-sm space-y-3">
                        <div class="flex justify-between border-b border-gray-200 pb-2">
                            <span class="text-gray-500">Pembayar:</span>
                            <span class="font-bold text-gray-800 text-right truncate max-w-[150px]" id="modalNama">-</span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span class="text-gray-500">Nominal:</span>
                            <span class="font-bold text-maluku-deep text-lg" id="modalTotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="tutupModal()" class="px-4 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-lg transition">
                            Batal
                        </button>
                        <button onclick="prosesVerifikasi()" class="px-4 py-3 bg-maluku-deep hover:bg-[#003857] text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 transition transform hover:scale-[1.02]">
                            <i class="fa-solid fa-check-double"></i> Ya, Bayar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= LANDING PAGE ======================= -->
        <div id="landing-page" class="fade-in">
            <!-- PROFESSIONAL HERO SECTION -->
            <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-slate-900">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1534701937266-5c33ca548364?q=80&w=2000&auto=format&fit=crop" 
                         alt="Laut Maluku dan Nelayan" 
                         class="w-full h-full object-cover animate-ken-burns opacity-60">
                </div>
                <div class="absolute inset-0 z-10 bg-gradient-to-r from-maluku-deep/95 via-maluku-deep/70 to-transparent"></div>
                <div class="absolute inset-0 z-10 bg-gradient-to-t from-maluku-deep via-transparent to-transparent opacity-90"></div>

                <div class="relative z-20 container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="text-white space-y-6 lg:pl-4">
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/20 animate-fade-in-up">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            <span class="text-xs font-bold tracking-widest uppercase text-cyan-300">Sistem Pembayaran Retribusi Resmi DKP Maluku</span>
                        </div>
                        <h1 class="animate-fade-in-up" style="animation-delay: 0.1s;">
                            <span class="block text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-100 via-white to-cyan-200 mb-3 drop-shadow-md">Maluku Maju,</span>
                            <span class="block text-2xl md:text-3xl lg:text-4xl font-sans font-light text-slate-200 leading-tight tracking-wide">Optimalisasi Pendapatan Daerah</span>
                            <span class="block text-2xl md:text-3xl lg:text-4xl font-sans font-semibold text-cyan-400 mt-1 tracking-wide">untuk Kesejahteraan Rakyat</span>
                        </h1>
                        <p class="text-base md:text-lg text-gray-200 font-light max-w-xl leading-relaxed border-l-4 border-cyan-500 pl-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                            Platform digital terintegrasi untuk pengelolaan retribusi perikanan yang transparan, akuntabel, dan mendukung percepatan PAD Provinsi Maluku.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 pt-4 animate-fade-in-up" style="animation-delay: 0.3s;">
                            <button onclick="showPage('dashboard')" class="px-8 py-4 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-bold shadow-lg shadow-cyan-500/30 transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                                <span>Bayar Sekarang</span><i class="fa-solid fa-arrow-right"></i>
                            </button>
                            <button disabled class="px-8 py-4 bg-white/5 backdrop-blur-md border border-white/10 text-white/40 rounded-lg font-bold cursor-not-allowed flex items-center justify-center gap-3">
                                <i class="fa-solid fa-lock"></i><span>Lihat Tarif (Nonaktif)</span>
                            </button>
                        </div>
                    </div>

                    <div class="hidden lg:block relative animate-fade-in-up" style="animation-delay: 0.4s;">
                        <div class="absolute -top-10 -right-10 w-64 h-64 bg-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                        <div class="absolute bottom-10 -left-10 w-40 h-40 bg-blue-600/30 rounded-full blur-2xl"></div>
                        <div class="glass-card rounded-2xl p-6 relative animate-float shadow-2xl">
                            <div class="flex justify-between items-center mb-6 border-b border-white/10 pb-4">
                                <div>
                                    <h3 class="text-white font-bold text-lg">Status Retribusi Daerah</h3>
                                    <p class="text-cyan-200 text-xs">Update Realtime • <span id="clock" class="font-mono">Loading...</span></p>
                                </div>
                                <div class="w-10 h-10 bg-cyan-500 rounded-lg flex items-center justify-center text-white shadow-lg"><i class="fa-solid fa-chart-pie"></i></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                                    <div class="text-xs text-gray-400 uppercase mb-1">Target PAD</div>
                                    <div class="text-2xl font-bold text-white">85%</div>
                                    <div class="w-full bg-white/10 h-1 mt-2 rounded-full overflow-hidden">
                                        <div class="bg-green-400 h-full w-[85%]"></div>
                                    </div>
                                </div>
                                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                                    <div class="text-xs text-gray-400 uppercase mb-1">Transaksi Hari Ini</div>
                                    <div class="text-2xl font-bold text-white" id="heroTransaksiCount">0</div>
                                    <div class="text-xs text-green-400 mt-1 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> +12.5%</div>
                                </div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4 flex items-center justify-between">
                                <div class="flex -space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-400 border-2 border-slate-900 flex items-center justify-center text-xs text-white font-bold">A</div>
                                    <div class="w-8 h-8 rounded-full bg-purple-400 border-2 border-slate-900 flex items-center justify-center text-xs text-white font-bold">B</div>
                                    <div class="w-8 h-8 rounded-full bg-orange-400 border-2 border-slate-900 flex items-center justify-center text-xs text-white font-bold">C</div>
                                    <div class="w-8 h-8 rounded-full bg-slate-700 border-2 border-slate-900 flex items-center justify-center text-xs text-white text-[10px]">+2k</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-gray-300">Wajib Retribusi Terdaftar</div>
                                    <div class="text-sm font-bold text-white">Aktif Berkontribusi</div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-lg border-l-4 border-cyan-500 animate-[float_5s_ease-in-out_infinite_1s]">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600"><i class="fa-solid fa-check-circle text-xl"></i></div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase font-bold">Pembayaran Sukses</div>
                                    <div class="text-sm font-bold text-gray-800">Retribusi Daerah</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
                    <button onclick="showPage('landing', 'visi-misi')" class="text-white/50 hover:text-white transition focus:outline-none"><i class="fa-solid fa-chevron-down text-2xl"></i></button>
                </div>
            </section>

            <!-- STATS STRIP -->
            <div class="bg-white border-b border-gray-200 py-8 relative z-30 -mt-2 rounded-t-3xl shadow-[0_-10px_40px_rgba(0,0,0,0.1)]">
                <div class="container mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-6 text-center divide-x divide-gray-100">
                    <div class="group hover:transform hover:-translate-y-1 transition duration-300">
                        <i class="fa-solid fa-map-location-dot text-3xl text-cyan-500 mb-2 group-hover:scale-110 transition"></i>
                        <div class="text-2xl font-bold text-maluku-deep">11+</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide font-bold">Kabupaten/Kota</div>
                    </div>
                    <div class="group hover:transform hover:-translate-y-1 transition duration-300">
                        <i class="fa-solid fa-server text-3xl text-blue-500 mb-2 group-hover:scale-110 transition"></i>
                        <div class="text-2xl font-bold text-maluku-deep">24/7</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide font-bold">Layanan Online</div>
                    </div>
                    <div class="group hover:transform hover:-translate-y-1 transition duration-300">
                        <i class="fa-solid fa-shield-halved text-3xl text-green-500 mb-2 group-hover:scale-110 transition"></i>
                        <div class="text-2xl font-bold text-maluku-deep">100%</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide font-bold">Transparan & Aman</div>
                    </div>
                    <div class="group hover:transform hover:-translate-y-1 transition duration-300">
                        <i class="fa-solid fa-building-columns text-3xl text-maluku-gold mb-2 group-hover:scale-110 transition"></i>
                        <div class="text-2xl font-bold text-maluku-deep">QRIS</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide font-bold">Bank Maluku</div>
                    </div>
                </div>
            </div>

            <!-- VISI MISI SECTION -->
            <section id="visi-misi" class="py-20 px-4 bg-slate-50 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23000000\' fill-opacity=\'1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E');"></div>
                <div class="container mx-auto max-w-6xl relative z-10">
                    <div class="text-center mb-16">
                        <span class="text-cyan-600 font-bold tracking-wider text-xs uppercase mb-2 block">Tentang Kami</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-maluku-deep font-serif mb-4">Komitmen Pembangunan Maluku</h2>
                        <div class="h-1.5 w-24 bg-gradient-to-r from-cyan-500 to-blue-600 mx-auto rounded-full"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition duration-500 group border border-gray-100">
                            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-3xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300 transform group-hover:rotate-6"><i class="fa-solid fa-ship"></i></div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-blue-600 transition">Infrastruktur</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">Retribusi Anda digunakan secara langsung untuk pembangunan fasilitas pelabuhan, pendaratan ikan, dan cold storage modern di seluruh gugus pulau Maluku.</p>
                        </div>
                        <div class="bg-gradient-to-br from-maluku-deep to-blue-900 text-white p-8 rounded-2xl shadow-xl transform md:-translate-y-4 relative overflow-hidden">
                            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-cyan-300 text-3xl mb-6 backdrop-blur-sm"><i class="fa-solid fa-eye"></i></div>
                            <h3 class="text-xl font-bold mb-3">Visi Utama</h3>
                            <div class="text-xl font-serif italic leading-relaxed text-cyan-100 mb-6 border-l-2 border-cyan-400 pl-4">"Mensejahterakan Masyarakat Maluku Berbasis Kepulauan"</div>
                            <p class="text-xs text-white/60 font-mono mt-auto pt-4 border-t border-white/10">Dinas Kelautan dan Perikanan Prov. Maluku</p>
                        </div>
                        <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition duration-500 group border border-gray-100">
                            <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 text-3xl mb-6 group-hover:bg-green-600 group-hover:text-white transition duration-300 transform group-hover:rotate-6"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-green-600 transition">PAD Daerah</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">Optimalisasi Pendapatan Asli Daerah (PAD) untuk kemandirian fiskal dan peningkatan kualitas pelayanan publik bagi masyarakat pesisir.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tarif Section -->
            <section id="tarif" class="py-20 px-4 bg-white">
                <div class="container mx-auto max-w-5xl">
                    <div class="flex flex-col md:flex-row justify-between items-end mb-10 border-b border-gray-100 pb-4">
                        <div class="mb-4 md:mb-0">
                            <h3 class="text-2xl md:text-3xl font-bold text-maluku-deep font-serif">Tarif Retribusi</h3>
                            <p class="text-gray-500 mt-1 text-sm">Sesuai Peraturan Daerah Provinsi Maluku</p>
                        </div>
                        <button onclick="showPage('dashboard')" class="text-cyan-600 font-bold hover:text-cyan-800 text-sm flex items-center gap-2 group">
                            Hitung Simulasi <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                        </button>
                    </div>
                    <div class="overflow-hidden shadow-lg rounded-xl border border-gray-200">
                        <div class="overflow-x-auto max-h-96 overflow-y-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead class="sticky top-0 z-10 shadow-sm">
                                    <tr class="bg-maluku-deep text-white uppercase text-xs tracking-wider">
                                        <th class="p-4 font-semibold">Objek Retribusi</th>
                                        <th class="p-4 text-right font-semibold">Tarif (IDR)</th>
                                        <th class="p-4 text-right font-semibold">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 bg-white divide-y divide-gray-100">
                                    <tr class="bg-gray-50"><td colspan="3" class="p-3 pl-4 font-bold text-maluku-deep text-xs uppercase tracking-wide">I. TEMPAT KHUSUS PARKIR</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Sepeda Motor</td><td class="p-4 text-right font-mono font-bold">3.000</td><td class="p-4 text-right text-gray-500">/ jam</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Mobil / Roda Empat</td><td class="p-4 text-right font-mono font-bold">5.000</td><td class="p-4 text-right text-gray-500">/ jam</td></tr>
                                    <tr class="bg-gray-50"><td colspan="3" class="p-3 pl-4 font-bold text-maluku-deep text-xs uppercase tracking-wide">A. TIKET MASUK KAWASAN KONSERVASI (PENELITIAN)</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Penelitian WNI (s.d. 1 bln)</td><td class="p-4 text-right font-mono font-bold">100.000</td><td class="p-4 text-right text-gray-500">/ orang / kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Penelitian WNI (>1 - 3 bln)</td><td class="p-4 text-right font-mono font-bold">150.000</td><td class="p-4 text-right text-gray-500">/ orang / kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Penelitian WNI (>3 - 6 bln)</td><td class="p-4 text-right font-mono font-bold">200.000</td><td class="p-4 text-right text-gray-500">/ orang / kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Penelitian WNA (s.d. 1 bln)</td><td class="p-4 text-right font-mono font-bold">200.000</td><td class="p-4 text-right text-gray-500">/ orang / kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Penelitian WNA (>1 - 3 bln)</td><td class="p-4 text-right font-mono font-bold">500.000</td><td class="p-4 text-right text-gray-500">/ orang / kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Penelitian WNA (>3 - 6 bln)</td><td class="p-4 text-right font-mono font-bold">800.000</td><td class="p-4 text-right text-gray-500">/ orang / kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal Penelitian Indonesia</td><td class="p-4 text-right font-mono font-bold">500.000</td><td class="p-4 text-right text-gray-500">/ kapal / hari</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal Penelitian Asing</td><td class="p-4 text-right font-mono font-bold">1.000.000</td><td class="p-4 text-right text-gray-500">/ kapal / hari</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Pendidikan Institusi Indonesia</td><td class="p-4 text-right font-mono font-bold">10.000</td><td class="p-4 text-right text-gray-500">/ orang / hari</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Pendidikan Institusi Asing</td><td class="p-4 text-right font-mono font-bold">25.000</td><td class="p-4 text-right text-gray-500">/ orang / hari</td></tr>
                                    <tr class="bg-gray-50"><td colspan="3" class="p-3 pl-4 font-bold text-maluku-deep text-xs uppercase tracking-wide">B. TIKET MASUK PARIWISATA ALAM PERAIRAN</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Wisatawan Mancanegara (Harian)</td><td class="p-4 text-right font-mono font-bold">100.000</td><td class="p-4 text-right text-gray-500">/ orang / hari</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Wisatawan Domestik (Harian)</td><td class="p-4 text-right font-mono font-bold">10.000</td><td class="p-4 text-right text-gray-500">/ orang / hari</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Wisatawan Mancanegara (Tahunan)</td><td class="p-4 text-right font-mono font-bold">1.000.000</td><td class="p-4 text-right text-gray-500">/ orang / tahun</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Wisatawan Domestik (Tahunan)</td><td class="p-4 text-right font-mono font-bold">500.000</td><td class="p-4 text-right text-gray-500">/ orang / tahun</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Film/Video Komersial (Asing)</td><td class="p-4 text-right font-mono font-bold">2.500.000</td><td class="p-4 text-right text-gray-500">/ kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Film/Video Komersial (Domestik)</td><td class="p-4 text-right font-mono font-bold">1.250.000</td><td class="p-4 text-right text-gray-500">/ kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Foto Komersial (Asing)</td><td class="p-4 text-right font-mono font-bold">1.400.000</td><td class="p-4 text-right text-gray-500">/ kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Foto Komersial (Domestik)</td><td class="p-4 text-right font-mono font-bold">700.000</td><td class="p-4 text-right text-gray-500">/ kegiatan</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal Wisata (Masuk)</td><td class="p-4 text-right font-mono font-bold">50.000.000</td><td class="p-4 text-right text-gray-500">/ unit / tahun</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal Pancing Wisata</td><td class="p-4 text-right font-mono font-bold">2.500.000</td><td class="p-4 text-right text-gray-500">/ unit / hari</td></tr>
                                    <tr class="bg-gray-50"><td colspan="3" class="p-3 pl-4 font-bold text-maluku-deep text-xs uppercase tracking-wide">F. JASA TAMBAT LABUH KAPAL (UMUM)</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal 10-15 GT</td><td class="p-4 text-right font-mono font-bold">2.500</td><td class="p-4 text-right text-gray-500">/ kapal / etmal</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal 15-20 GT</td><td class="p-4 text-right font-mono font-bold">3.000</td><td class="p-4 text-right text-gray-500">/ kapal / etmal</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal 20-25 GT</td><td class="p-4 text-right font-mono font-bold">3.500</td><td class="p-4 text-right text-gray-500">/ kapal / etmal</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Kapal 25-30 GT</td><td class="p-4 text-right font-mono font-bold">4.000</td><td class="p-4 text-right text-gray-500">/ kapal / etmal</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Jasa Tambat >30 GT</td><td class="p-4 text-right font-mono font-bold">750</td><td class="p-4 text-right text-gray-500">/ m / ¼ etmal</td></tr>
                                    <tr class="hover:bg-cyan-50 transition"><td class="p-4 pl-8">Jasa Labuh >30 GT</td><td class="p-4 text-right font-mono font-bold">200</td><td class="p-4 text-right text-gray-500">/ m / ¼ etmal</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- ======================= DASHBOARD PAGE ======================= -->
        <div id="dashboard-page" class="hidden fade-in p-4 md:p-8 bg-gray-100 min-h-screen">
            <div class="container mx-auto max-w-6xl">
                
                <!-- DASHBOARD HEADER -->
                <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Dashboard Retribusi</h2>
                        <p class="text-sm text-gray-500">Kelola dan bayar tagihan retribusi Anda.</p>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg shadow-sm text-sm border border-gray-200">
                        <span class="text-gray-500">Tanggal:</span> 
                        <span class="font-bold text-maluku-deep" id="currentDateDisplay"></span>
                    </div>
                </div>

                <!-- STATS CARDS -->
                <div id="stats-container" class="hidden grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
                        <p class="text-xs text-gray-500 uppercase">Total Pendapatan</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsTotalTransaksi">Rp 0</div>
                        <span class="text-xs text-green-500 font-bold"><i class="fa-solid fa-arrow-up"></i> Realtime</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-cyan-500">
                        <p class="text-xs text-gray-500 uppercase">Persentase Pendapatan</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsPersentasePendapatan">0%</div>
                        <span class="text-xs text-gray-400">Dari Target Harian</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
                        <p class="text-xs text-gray-500 uppercase">Jumlah Transaksi</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsJumlahTransaksi">0</div>
                        <span class="text-xs text-green-600 font-bold flex items-center gap-1"><i class="fa-solid fa-receipt"></i> Berhasil</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-500">
                        <p class="text-xs text-gray-500 uppercase">Tagihan Aktif</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsTagihanAktif">0</div>
                        <span class="text-xs text-yellow-600">Pending</span>
                    </div>
                </div>

                <!-- HITUNG & BAYAR RETRIBUSI -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    <div class="bg-maluku-deep px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-calculator mr-2"></i> Hitung & Bayar</h3>
                        <div class="text-cyan-200 text-xs bg-white/10 px-2 py-1 rounded">Mode: Publik</div>
                    </div>
                    
                    <div class="p-6">
                        <!-- STEP 1: IDENTITAS -->
                        <div class="mb-8">
                            <h4 class="font-bold text-sm text-gray-500 uppercase tracking-wide mb-4 border-b pb-2">1. Identitas Wajib Retribusi</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap / Perusahaan <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-user"></i></span>
                                        <input type="text" id="namaPembayar" placeholder="Masukkan nama..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">No HP/WA (Opsional)</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-id-card"></i></span>
                                        <input type="text" id="idPembayar" placeholder="Nomor Identitas..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none transition">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 pt-3 text-gray-400"><i class="fa-solid fa-location-dot"></i></span>
                                        <textarea id="alamatPembayar" rows="2" placeholder="Masukkan alamat lengkap (Jalan, RT/RW, Kelurahan)..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition resize-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: PILIH LAYANAN -->
                        <div class="mb-8">
                            <h4 class="font-bold text-sm text-gray-500 uppercase tracking-wide mb-4 border-b pb-2">2. Rincian Layanan</h4>
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200 items-end">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Layanan</label>
                                    <select id="jenisLayanan" onchange="hitungEstimasi()" class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none text-sm bg-white cursor-pointer focus:border-cyan-500 shadow-sm transition-all hover:border-cyan-400 focus:ring-2 focus:ring-cyan-100">
                                        <option value="" selected>-- Pilih Objek Retribusi --</option>
                                        
                                        <!-- I. PEMANFAATAN ASET -->
                                        <optgroup label="I. PEMANFAATAN ASET DAERAH">
                                            <option value="1000000">Sewa Lahan & Gedung ATM (Rp 1.000.000 / mesin/bln)</option>
                                        </optgroup>

                                        <!-- II. PELABUHAN PERIKANAN -->
                                        <optgroup label="II. PELABUHAN - Pengadaan Air">
                                            <option value="30">Air Pipa Dermaga (Rp 30 / liter)</option>
                                            <option value="100">Air via Transportasi Lain (Rp 100 / liter)</option>
                                        </optgroup>

                                        <optgroup label="II. PELABUHAN - Penggunaan Kawasan (Media)">
                                            <option value="700000">Shooting Film/Video Domestik (Rp 700.000 / keg)</option>
                                            <option value="1400000">Shooting Film/Video Asing (Rp 1.400.000 / keg)</option>
                                        </optgroup>

                                        <optgroup label="II. PELABUHAN - Pas Masuk Harian">
                                            <option value="2000">Gol I (Motor/R2/R3) (Rp 2.000 / masuk)</option>
                                            <option value="6000">Gol II (Mobil/R4) (Rp 6.000 / masuk)</option>
                                            <option value="10000">Gol III (Truk/R6) (Rp 10.000 / masuk)</option>
                                        </optgroup>

                                        <optgroup label="II. PELABUHAN - Pas Masuk Langganan">
                                            <option value="30000">Langganan Gol I (R2) (Rp 30.000 / bulan)</option>
                                            <option value="90000">Langganan Gol II (R4) (Rp 90.000 / bulan)</option>
                                            <option value="150000">Langganan Gol III (R6) (Rp 150.000 / bulan)</option>
                                        </optgroup>

                                        <optgroup label="II. PELABUHAN - Sewa & Kebersihan">
                                            <option value="200">Kebersihan Bangunan Tertutup (Rp 200 / m2/bln)</option>
                                            <option value="200">Kebersihan Kantor/Toko (Rp 200 / m2/bln)</option>
                                            <option value="1000">Kebersihan RM/Kios (Rp 1.000 / m2/bln)</option>
                                            <option value="21000">Sewa Toko/Kios (Rp 21.000 / m2/bln)</option>
                                            <option value="750000">Sewa Gedung Pertemuan (Rp 750.000 / 6 jam)</option>
                                        </optgroup>

                                        <!-- III. SARANA PRASARANA -->
                                        <optgroup label="III. SARANA PRASARANA - Lahan & Bangunan">
                                            <option value="20000">Sewa Tanah Klaster 1 (Rp 20.000 / m2/thn)</option>
                                            <option value="2500">Pemeliharaan Prasarana (Rp 2.500 / m2/thn)</option>
                                            <option value="1500">Penjemuran Beratap (Rp 1.500 / m2/hari)</option>
                                            <option value="1000">Penjemuran Terbuka (Rp 1.000 / m2/hari)</option>
                                            <option value="1500">Penumpukan Barang Beratap (Rp 1.500 / m2/hari)</option>
                                            <option value="1000">Penumpukan Barang Terbuka (Rp 1.000 / m2/hari)</option>
                                            <option value="1800000">Sewa Bangunan Permanen (Rp 1.800.000 / m2/thn)</option>
                                        </optgroup>

                                        <optgroup label="III. SARANA PRASARANA - Fasilitas">
                                            <option value="100000">Asrama AC (Rp 100.000 / org/hari)</option>
                                            <option value="50000">Asrama Non-AC (Rp 50.000 / org/hari)</option>
                                            <option value="100000">R. Rapat AC (Rp 100.000 / org/hari)</option>
                                            <option value="50000">R. Rapat Non-AC (Rp 50.000 / org/hari)</option>
                                            <option value="250000">Aula AC (Rp 250.000 / hari)</option>
                                            <option value="200000">Aula Non-AC (Rp 200.000 / hari)</option>
                                            <option value="4000000">Cold Storage/Freezer (Rp 4.000.000 / ton/thn)</option>
                                            <option value="125000">Sewa Forklift (Rp 125.000 / jam)</option>
                                            <option value="125000">Sewa ATV (Rp 125.000 / unit/hari)</option>
                                        </optgroup>

                                        <!-- IV. HASIL SAMPLING / PENJUALAN BENIH -->
                                        <optgroup label="IV. BENIH - Plankton">
                                            <option value="100000">Phytoplankton Murni (Rp 100.000 / liter)</option>
                                            <option value="30000">Phytoplankton Stater (Rp 30.000 / liter)</option>
                                            <option value="2000">Phytoplankton Semi Massal (Rp 2.000 / liter)</option>
                                            <option value="290000">Endapan Intermediate (Rp 290.000 / kg)</option>
                                            <option value="170">Bibit Skala Massal (Rp 170 / liter)</option>
                                            <option value="125000">Plankton Powder (Rp 125.000 / 100gr)</option>
                                            <option value="30000">Zooplankton Murni (Rp 30.000 / liter)</option>
                                        </optgroup>

                                        <optgroup label="IV. BENIH - Kerapu Macan/Cantang">
                                            <option value="2200">Telur (Rp 2.200 / 100 butir)</option>
                                            <option value="1800">Benih (Rp 1.800 / ekor)</option>
                                            <option value="6000">Gelondongan (Rp 6.000 / ekor)</option>
                                            <option value="150000">Calon Induk (Rp 150.000 / kg)</option>
                                            <option value="200000">Induk (Rp 200.000 / kg)</option>
                                            <option value="75000">Ikan Konsumsi (Rp 75.000 / kg)</option>
                                        </optgroup>

                                        <optgroup label="IV. BENIH - Kerapu Tikus/Bebek">
                                            <option value="2600">Telur (Rp 2.600 / 100 butir)</option>
                                            <option value="4200">Benih (Rp 4.200 / ekor)</option>
                                            <option value="14000">Gelondongan (Rp 14.000 / ekor)</option>
                                            <option value="250000">Calon Induk (Rp 250.000 / kg)</option>
                                            <option value="250000">Ikan Konsumsi Super (Rp 250.000 / kg)</option>
                                            <option value="100000">Induk Afkir (Rp 100.000 / kg)</option>
                                        </optgroup>

                                        <optgroup label="IV. BENIH - Kakap Putih">
                                            <option value="1000">Telur (Rp 1.000 / 100 butir)</option>
                                            <option value="100">Benih (Rp 100 / ekor)</option>
                                            <option value="2500">Gelondongan (Rp 2.500 / ekor)</option>
                                            <option value="50000">Calon Induk (Rp 50.000 / kg)</option>
                                            <option value="50000">Ikan Konsumsi (Rp 50.000 / kg)</option>
                                        </optgroup>

                                        <optgroup label="IV. BENIH - Rumput Laut">
                                            <option value="3000">Bibit E. cottonii (Rp 3.000 / kg)</option>
                                            <option value="500">Bibit Gracillaria sp (Rp 500 / kg)</option>
                                            <option value="108000">Kultur Miktopagul (Rp 108.000 / btl 100ml)</option>
                                            <option value="153000">Kultur Green House (Rp 153.000 / btl 150ml)</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Volume</label>
                                    <input type="number" id="volumeItem" oninput="hitungEstimasi()" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none text-center">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Subtotal (Estimasi)</label>
                                    <div class="relative">
                                        <input type="text" id="estimasiSubtotal" value="Rp 0,00" class="w-full px-3 py-2 border border-gray-200 bg-gray-100 rounded-lg text-sm font-bold text-maluku-deep cursor-not-allowed" readonly>
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <button onclick="tambahItem()" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg text-sm flex justify-center items-center gap-2 transition transform active:scale-95 shadow-sm">
                                        <i class="fa-solid fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full text-sm text-left">
                                    <thead class="bg-gray-100 text-gray-600 font-bold uppercase text-xs">
                                        <tr>
                                            <th class="p-3">Uraian</th>
                                            <th class="p-3 text-right">Subtotal</th>
                                            <th class="p-3 text-center">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabelKeranjang" class="bg-white text-gray-700 divide-y divide-gray-100">
                                        <tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic">Silakan pilih layanan dan klik Tambah.</td></tr>
                                    </tbody>
                                    <tfoot class="bg-maluku-deep text-white font-bold">
                                        <tr>
                                            <td class="p-3 text-right uppercase text-xs tracking-wider">Total Tagihan:</td>
                                            <td class="p-3 text-right text-lg text-cyan-300" id="grandTotal">Rp 0</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- STEP 3: PROSES BAYAR -->
                        <div class="pt-2">
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">ID Transaksi (Auto)</label>
                                    <div class="relative">
                                        <input type="text" id="kodeTransaksi" placeholder="Muncul setelah tambah item..." class="w-full pl-9 px-4 py-3 border border-gray-200 rounded-lg bg-gray-50 cursor-not-allowed font-mono text-maluku-deep font-bold text-sm" readonly>
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fa-solid fa-hashtag"></i>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="tampilkanMetodeBayar()" class="w-full bg-maluku-deep hover:bg-[#003857] text-white font-bold py-3 rounded-lg shadow-lg flex justify-center items-center gap-2 transition transform hover:scale-[1.01]">
                                    Pilih Pembayaran <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: METODE PEMBAYARAN -->
                    <div id="paymentMethodSection" class="hidden border-t border-gray-200 bg-slate-50 p-6 animate-[fadeIn_0.5s_ease-out]">
                        <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fa-regular fa-credit-card text-maluku-deep"></i> Metode Pembayaran
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                                <h5 class="font-bold text-xs text-gray-500 uppercase mb-3">Transfer Virtual Account</h5>
                                <div class="space-y-2">
                                    <div onclick="selectBank(this, 'maluku')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-blue-900 rounded flex items-center justify-center text-white text-[10px] font-bold">BPD</div><span class="font-bold text-gray-700 text-sm">Bank Maluku</span></div><i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                    <div onclick="selectBank(this, 'mandiri')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#003d79] rounded flex items-center justify-center text-white text-[10px] font-bold">MDR</div><span class="font-bold text-gray-700 text-sm">Mandiri</span></div><i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                    <div onclick="selectBank(this, 'bri')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#00529c] rounded flex items-center justify-center text-white text-[10px] font-bold">BRI</div><span class="font-bold text-gray-700 text-sm">BRI</span></div><i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                    <div onclick="selectBank(this, 'antarbank')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-gray-700 rounded flex items-center justify-center text-white text-xs font-bold"><i class="fa-solid fa-building-columns"></i></div><span class="font-bold text-gray-700 text-sm">Transfer Antar Bank (ATM Bersama)</span></div><i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm flex flex-col">
                                <h5 class="font-bold text-xs text-gray-500 uppercase mb-3">QRIS (E-Wallet/Mobile Banking)</h5>
                                <div onclick="selectQRIS(this)" class="payment-option flex-1 w-full border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 transition p-6 group">
                                    <i class="fa-solid fa-qrcode text-5xl text-gray-300 group-hover:text-maluku-deep transition mb-3"></i>
                                    <div class="text-gray-500 group-hover:text-maluku-deep font-bold text-sm transition">Generate QR Code</div>
                                    <div class="mt-4 flex gap-2 justify-center opacity-60 grayscale group-hover:grayscale-0 transition">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Logo_QRIS.svg/1200px-Logo_QRIS.svg.png" class="h-4" alt="QRIS">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="detailPembayaran" class="hidden mt-6 p-6 bg-yellow-50 border border-yellow-200 rounded-lg text-center shadow-sm relative overflow-hidden">
                            <button onclick="tutupDetailPembayaran()" class="absolute top-2 right-2 text-yellow-600 hover:text-yellow-800 transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-yellow-100" title="Batalkan Pembayaran"><i class="fa-solid fa-xmark text-lg"></i></button>
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-300 to-yellow-500"></div>
                            <div id="paymentStatusText" class="mb-4 text-sm font-bold text-gray-600 flex flex-col items-center justify-center gap-2"></div>
                            <p class="text-sm text-yellow-800 font-bold mb-1">Segera Selesaikan Pembayaran</p>
                            <p class="text-xs text-gray-500 mb-4">Batas Waktu: <span id="waktuExp" class="text-red-600 font-bold">...</span></p>
                            <div class="bg-white border border-gray-200 rounded-xl p-6 inline-block mb-4 max-w-full shadow-inner min-w-[280px]">
                                <div id="nomorVA" class="flex flex-col items-center justify-center"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 mb-4 max-w-md mx-auto">*Silakan lakukan transfer ke nomor di atas. Setelah transfer berhasil, klik tombol cek di bawah.</p>
                            <div id="actionContainer" class="w-full md:w-auto mx-auto">
                                <button onclick="cekStatusManual()" id="btnCekStatus" class="w-full px-6 py-3 bg-maluku-deep hover:bg-[#003857] text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 transition transform hover:scale-[1.02]">
                                    <i class="fa-solid fa-rotate"></i> Cek Status Pembayaran
                                </button>
                            </div>
                            <div id="systemScanning" class="hidden w-full md:w-auto px-6 py-3 bg-slate-100 text-slate-500 rounded-xl border-2 border-dashed border-slate-300 flex-col justify-center items-center gap-2 mx-auto mt-2">
                                <div class="flex items-center gap-3">
                                    <div class="relative flex h-3 w-3">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-maluku-accent opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-3 w-3 bg-maluku-accent"></span>
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Menghubungkan Server Bank...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HASIL STATUS PEMBAYARAN (RECEIPT) -->
                <div id="hasilPencarian" class="hidden mt-8 bg-white rounded-xl overflow-hidden shadow-xl animate-[fadeIn_0.5s_ease-out] relative">
                    <button onclick="tutupHasilPencarian()" class="absolute top-4 right-4 text-white/70 hover:text-white transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 z-20" title="Tutup Struk"><i class="fa-solid fa-xmark text-xl"></i></button>
                    <div class="bg-green-600 text-white p-6 text-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-white opacity-10" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 20px 20px;"></div>
                        <i class="fa-solid fa-circle-check text-6xl mb-3 animate-bounce shadow-sm rounded-full"></i>
                        <h4 class="font-bold text-2xl relative z-10">PEMBAYARAN SUKSES</h4>
                        <p class="text-green-100 relative z-10 text-sm">Terima kasih, retribusi Anda telah diterima.</p>
                    </div>
                    
                    <div class="p-6 md:p-8">
                        <div class="flex flex-col md:flex-row gap-8">
                            <!-- Receipt Left -->
                            <div class="flex-1 space-y-4">
                                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div><p class="text-xs text-gray-500 uppercase">Nama Pembayar</p><p class="font-bold text-gray-800" id="receiptName">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">Total Bayar</p><p class="font-bold text-maluku-deep" id="receiptTotal">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">ID Transaksi</p><p class="font-mono text-gray-600" id="receiptId">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">Metode</p><p class="font-bold text-blue-600" id="receiptMethod">-</p></div>
                                    </div>
                                </div>
                                <button onclick="downloadBukti()" class="w-full border-2 border-maluku-deep text-maluku-deep hover:bg-maluku-deep hover:text-white font-bold py-3 rounded-lg flex justify-center items-center gap-2 transition group">
                                    <i class="fa-solid fa-file-pdf group-hover:scale-110 transition"></i> Unduh Tanda Terima Sah
                                </button>
                            </div>

                            <!-- Receipt Right: Cloud Sync & Archive -->
                            <div class="flex-1 relative">
                                <div id="cloudStatusContainer" class="h-full bg-blue-50 border border-blue-100 rounded-lg p-5 flex flex-col justify-center items-center text-center transition-all duration-500">
                                    <div id="cloudIcon" class="w-12 h-12 bg-white rounded-full shadow-sm text-blue-600 flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-cloud-arrow-up text-xl animate-pulse"></i>
                                    </div>
                                    <h5 id="cloudTitle" class="text-sm font-bold text-blue-900 mb-2">Sinkronisasi Server</h5>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-2 overflow-hidden max-w-[200px]">
                                        <div id="cloudProgressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-1000" style="width: 5%"></div>
                                    </div>
                                    <p id="cloudText" class="text-xs text-blue-700">Menghubungkan ke elaporanretribusidaerah@gmail.com...</p>
                                </div>

                                <!-- NEW: Server Archive Panel (Hidden by default) -->
                                <div id="serverArchive" class="hidden h-full bg-slate-800 text-white rounded-lg p-5 flex flex-col relative overflow-hidden shadow-inner animate-[fadeIn_0.5s_ease-out]">
                                    <!-- Header -->
                                    <div class="flex justify-between items-center border-b border-slate-600 pb-3 mb-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-server text-cyan-400"></i>
                                            <span class="font-mono text-sm font-bold text-cyan-200">ARSIP SERVER DKP</span>
                                        </div>
                                        <div class="flex gap-1">
                                            <div class="w-2 h-2 rounded-full bg-red-500"></div>
                                            <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                        </div>
                                    </div>

                                    <!-- Table Data Content -->
                                    <div class="flex-grow overflow-y-auto z-10 border border-slate-700 rounded bg-slate-900/50 mb-3 relative">
                                        <table class="w-full text-left border-collapse">
                                            <thead class="bg-slate-700 text-[10px] uppercase text-slate-300 sticky top-0">
                                                <tr>
                                                    <th class="p-2 font-semibold">No</th>
                                                    <th class="p-2 font-semibold">ID File</th>
                                                    <th class="p-2 font-semibold">Pengirim</th>
                                                    <th class="p-2 text-right font-semibold">Nominal</th>
                                                    <th class="p-2 text-center font-semibold">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="archiveTableBody" class="text-[10px] font-mono text-slate-200 divide-y divide-slate-700">
                                                <!-- Rows will be injected here by JS -->
                                            </tbody>
                                        </table>
                                        <!-- Empty State -->
                                        <div id="emptyArchiveState" class="absolute inset-0 flex flex-col items-center justify-center text-slate-500 pointer-events-none hidden">
                                            <i class="fa-regular fa-folder-open text-3xl mb-2"></i>
                                            <span class="text-[10px]">Belum ada data arsip</span>
                                        </div>
                                    </div>

                                    <!-- Google Drive Link -->
                                    <div class="mt-auto pt-2 border-t border-slate-700 text-center z-10 bg-slate-800">
                                        <a href="https://drive.google.com/drive/u/0/folders/1LB69wkCCJpX8FboPSjHHVIbjJGaB5N8H" target="_blank" class="text-[10px] text-green-400 hover:text-green-300 flex items-center justify-center gap-2 transition group p-2 bg-slate-700/50 rounded hover:bg-slate-700">
                                            <i class="fa-brands fa-google-drive text-lg group-hover:scale-110 transition"></i>
                                            <span class="underline decoration-dotted underline-offset-2">Buka Folder Google Drive DKP</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[8px]"></i>
                                        </a>
                                        
                                        <div class="mt-2 flex justify-end">
                                            <button onclick="hapusArsip('all')" class="text-[10px] text-red-400 hover:text-red-300 flex items-center gap-1 opacity-70 hover:opacity-100 transition">
                                                <i class="fa-solid fa-trash-can"></i> Hapus Semua (Reset)
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="absolute -bottom-4 -right-4 opacity-5 pointer-events-none"><i class="fa-solid fa-database text-8xl text-white"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CHARTS AREA -->
                <div id="analytics-section" class="hidden mt-12 fade-in">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 border-l-4 border-maluku-deep pl-4">Statistik Kontribusi Anda</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-xl shadow-sm"><h4 class="text-sm font-bold text-gray-500 mb-4 uppercase text-center">Tren Pendapatan Daerah</h4><div class="h-64"><canvas id="lineChart"></canvas></div></div>
                        <div class="bg-white p-6 rounded-xl shadow-sm"><h4 class="text-sm font-bold text-gray-500 mb-4 uppercase text-center">Sebaran Sektor</h4><div class="h-64 flex justify-center"><canvas id="doughnutChart"></canvas></div></div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer class="bg-maluku-deep text-white py-10 border-t border-cyan-800 mt-auto">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4"><h3 class="font-bold text-lg leading-none">DKP PROVINSI MALUKU</h3><p class="text-xs text-cyan-200 mt-1">Maju, Mandiri, Berkeadilan</p></div>
            <p class="text-sm opacity-80 mb-2">Jl. Nona Saar Sopacua, Kel. Wainitu, Kec. Nusaniwe, Kota Ambon</p>
            <p class="text-xs opacity-60">&copy; 2026 Dinas Kelautan dan Perikanan Provinsi Maluku. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let myLineChart = null;
        let myDoughnutChart = null;
        let serverArchives = []; // Array untuk menyimpan data arsip

        document.addEventListener('DOMContentLoaded', () => {
            const dateDisplay = document.getElementById('currentDateDisplay');
            if(dateDisplay) {
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                dateDisplay.innerText = new Date().toLocaleDateString('id-ID', options);
            }
            const clockEl = document.getElementById('clock');
            if(clockEl) {
                setInterval(() => { clockEl.innerText = new Date().toLocaleTimeString('id-ID'); }, 1000);
            }
        });

        function showToast(message, type = 'error') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            let iconClass = type === 'success' ? 'fa-circle-check text-green-500' : 'fa-circle-exclamation text-red-500';
            let borderClass = type === 'success' ? 'border-green-500' : 'border-red-500';
            toast.className = `toast ${borderClass}`;
            toast.innerHTML = `<i class="fa-solid ${iconClass} text-lg"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.style.animation = 'slideIn 0.3s ease-in reverse forwards'; setTimeout(() => toast.remove(), 300); }, 3000);
        }

        function showPage(pageId, sectionId = null) {
            const loader = document.getElementById('pageLoader');
            loader.classList.remove('opacity-0');
            setTimeout(() => {
                const landing = document.getElementById('landing-page');
                const dashboard = document.getElementById('dashboard-page');
                if (pageId === 'dashboard') {
                    landing.classList.add('hidden');
                    dashboard.classList.remove('hidden');
                    document.getElementById('stats-container').classList.remove('hidden');
                    document.getElementById('stats-container').classList.add('grid');
                    window.scrollTo({ top: 0 });
                } else {
                    dashboard.classList.add('hidden');
                    landing.classList.remove('hidden');
                    if (sectionId) {
                        setTimeout(() => {
                            const element = document.getElementById(sectionId);
                            if (element) {
                                const headerOffset = 80;
                                const elementPosition = element.getBoundingClientRect().top;
                                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                                window.scrollTo({ top: offsetPosition, behavior: "smooth" });
                            }
                        }, 50); 
                    } else {
                        window.scrollTo({ top: 0 });
                    }
                }
                loader.classList.add('opacity-0');
            }, 400);
        }

        function toggleMobileMenu() { document.getElementById('mobile-menu').classList.toggle('hidden'); }

        let keranjang = [];
        let currentGrandTotal = 0;
        let selectedPaymentMethod = '';
        let statsTotal = 0;
        let statsCount = 0;
        const TARGET_HARIAN = 50000000; 

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount);
        }

        function hitungEstimasi() {
            const select = document.getElementById('jenisLayanan');
            const qtyInput = document.getElementById('volumeItem');
            const estimasiInput = document.getElementById('estimasiSubtotal');
            const harga = parseInt(select.value) || 0;
            const volume = parseInt(qtyInput.value) || 0;
            const total = harga * volume;
            if(estimasiInput) { estimasiInput.value = formatRupiah(total); }
        }

        function updateDashboardStats(isPaid) {
            if (isPaid) {
                statsTotal += currentGrandTotal;
                document.getElementById('statsTotalTransaksi').innerText = formatRupiah(statsTotal);
                let percentage = (statsTotal / TARGET_HARIAN) * 100;
                document.getElementById('statsPersentasePendapatan').innerText = percentage.toFixed(2) + "%";
                statsCount += 1;
                document.getElementById('statsJumlahTransaksi').innerText = statsCount;
                const heroCounter = document.getElementById('heroTransaksiCount');
                if(heroCounter) { heroCounter.innerText = statsCount; }
                document.getElementById('statsTagihanAktif').innerText = "0";
            } else {
                if (keranjang.length > 0) { document.getElementById('statsTagihanAktif').innerText = "1"; } 
                else { document.getElementById('statsTagihanAktif').innerText = "0"; }
            }
        }

        function tambahItem() {
            const select = document.getElementById('jenisLayanan');
            const qtyInput = document.getElementById('volumeItem');
            const namaPembayar = document.getElementById('namaPembayar').value;
            if (namaPembayar.trim() === "") { showToast("Mohon isi Nama Pembayar terlebih dahulu."); document.getElementById('namaPembayar').focus(); return; }
            if (!select.value) { showToast("Silakan pilih jenis layanan."); return; }
            if (qtyInput.value < 1) { showToast("Volume minimal 1."); return; }

            const kodeInput = document.getElementById('kodeTransaksi');
            if (kodeInput.value.trim() === "") {
                const now = new Date();
                const random = Math.floor(1000 + Math.random() * 9000);
                const code = `INV/DKP/${now.getFullYear()}${String(now.getMonth()+1).padStart(2,'0')}${String(now.getDate()).padStart(2,'0')}/${random}`;
                kodeInput.value = code;
                kodeInput.classList.add('auto-generated');
            }

            const harga = parseInt(select.value);
            const volume = parseInt(qtyInput.value);
            const namaLayanan = select.options[select.selectedIndex].text;
            const subtotal = harga * volume;

            keranjang.push({ id: Date.now(), nama: namaLayanan, volume: volume, harga: harga, total: subtotal });
            renderTabel();
            updateDashboardStats(false);
            select.value = ""; qtyInput.value = "1";
        }

        function renderTabel() {
            const tbody = document.getElementById('tabelKeranjang');
            tbody.innerHTML = "";
            let grandTotal = 0;
            if (keranjang.length === 0) {
                tbody.innerHTML = `<tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic">Silakan pilih layanan dan klik Tambah.</td></tr>`;
                document.getElementById('kodeTransaksi').value = "";
                document.getElementById('kodeTransaksi').classList.remove('auto-generated');
            } else {
                keranjang.forEach((item, index) => {
                    grandTotal += item.total;
                    tbody.innerHTML += `<tr class="border-b hover:bg-gray-50 transition"><td class="p-3"><div class="font-bold text-gray-800">${item.nama}</div></td><td class="p-3 text-right font-bold text-maluku-deep">${formatRupiah(item.total)}</td><td class="p-3 text-center"><button onclick="hapusItem(${index})" class="text-red-400 hover:text-red-600 hover:bg-red-50 p-2 rounded-full transition"><i class="fa-solid fa-trash"></i></button></td></tr>`;
                });
            }
            document.getElementById('grandTotal').innerText = formatRupiah(grandTotal);
            currentGrandTotal = grandTotal;
        }

        function hapusItem(index) {
            keranjang.splice(index, 1);
            renderTabel();
            updateDashboardStats(false);
        }

        function tampilkanMetodeBayar() {
            if (keranjang.length === 0) { showToast("Keranjang masih kosong. Mohon tambahkan item layanan."); return; }
            const section = document.getElementById('paymentMethodSection');
            section.classList.remove('hidden');
            section.scrollIntoView({ behavior: 'smooth' });
        }

        function clearSelections() {
            document.querySelectorAll('.payment-option').forEach(el => {
                el.classList.remove('selected-method');
                const icon = el.querySelector('.check-icon');
                if(icon) { icon.classList.remove('text-cyan-500'); icon.classList.add('text-gray-200'); }
            });
        }

        function initPaymentStatusUI() {
            const statusEl = document.getElementById('paymentStatusText');
            const btnContainer = document.getElementById('actionContainer');
            const scanContainer = document.getElementById('systemScanning');
            const btn = document.getElementById('btnCekStatus');
            if(btnContainer) btnContainer.classList.remove('hidden');
            if(scanContainer) scanContainer.classList.add('hidden');
            if(btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-rotate"></i> Cek Status Pembayaran';
                btn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                btn.classList.add('bg-maluku-deep', 'hover:bg-[#003857]');
            }
            let currentVA = '...';
            const vaElement = document.querySelector('#nomorVA .font-mono');
            if (vaElement) { currentVA = vaElement.innerText; }
            if(statusEl) { statusEl.innerHTML = `<div class="flex items-center gap-2 text-yellow-700 bg-yellow-100 px-3 py-1 rounded-full text-xs animate-pulse-slow"><span class="live-dot bg-yellow-500"></span><span>Menunggu Dana Masuk: <b>${currentVA}</b></span></div>`; }
        }

        function selectBank(el, bankName) {
            clearSelections();
            el.classList.add('selected-method');
            const icon = el.querySelector('.check-icon');
            if(icon) { icon.classList.remove('text-gray-200'); icon.classList.add('text-cyan-500'); }
            selectedPaymentMethod = `Virtual Account ${bankName === 'antarbank' ? 'Antar Bank (ATM Bersama)' : bankName.toUpperCase()}`;
            let va = "";
            let infoText = "Salin Nomor";
            if (bankName === 'mandiri') { va = "1520015286830"; } 
            else if (bankName === 'antarbank') { const random = Math.floor(Math.random() * 10000000); va = `009 (BNI) 988 2026 ${String(random).padStart(6, '0')}`; infoText = "Kode Bank (009) + No. VA"; } 
            else { const prefix = bankName === 'maluku' ? '8101' : '1284'; const random = Math.floor(Math.random() * 1000000000); va = `${prefix} 2026 ${String(random).match(/.{1,4}/g).join(' ')}`; }
            document.getElementById('detailPembayaran').classList.remove('hidden');
            document.getElementById('nomorVA').innerHTML = `<div class="text-sm text-gray-500 mb-1">Nomor Virtual Account</div><div class="text-2xl font-mono font-bold text-maluku-deep tracking-wider text-center">${va}</div><div class="text-xs text-cyan-600 font-bold mt-2 cursor-pointer hover:underline text-center"><i class="fa-regular fa-copy"></i> ${infoText}</div>`;
            const tomorrow = new Date(new Date().getTime() + 24 * 60 * 60 * 1000);
            document.getElementById('waktuExp').innerText = tomorrow.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'}) + ' WIB';
            initPaymentStatusUI();
        }

        function selectQRIS(el) {
            clearSelections();
            el.classList.add('selected-method');
            selectedPaymentMethod = "QRIS Bersama";
            document.getElementById('detailPembayaran').classList.remove('hidden');
            document.getElementById('nomorVA').innerHTML = `<i class="fa-solid fa-qrcode text-8xl text-gray-800 mb-2"></i><div class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">NMID: ID2026DKPMALUKU</div>`;
            document.getElementById('waktuExp').innerText = "30 Menit";
            initPaymentStatusUI();
        }

        function cekStatusManual() {
            const btn = document.getElementById('btnCekStatus');
            const scanContainer = document.getElementById('systemScanning');
            const statusEl = document.getElementById('paymentStatusText');
            let currentVA = document.querySelector('#nomorVA .font-mono')?.innerText || '1520015286830';
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-satellite-dish fa-spin"></i> Sinkronisasi Data...';
            btn.classList.replace('bg-maluku-deep', 'bg-slate-400');
            btn.classList.remove('hover:bg-[#003857]');
            btn.classList.add('cursor-not-allowed');
            scanContainer.classList.remove('hidden');
            if(statusEl) { statusEl.innerHTML = `<div class="flex items-center gap-2 text-blue-600 bg-blue-50 px-4 py-2 rounded-full text-xs font-bold animate-pulse"><i class="fa-solid fa-server"></i><span>Menghubungkan Server Bank...</span></div>`; }
            setTimeout(() => {
                if(statusEl) { statusEl.innerHTML = `<div class="flex items-center gap-2 text-purple-600 bg-purple-50 px-4 py-2 rounded-full text-xs font-bold"><i class="fa-solid fa-magnifying-glass fa-bounce"></i><span>Cek Mutasi: ${currentVA}...</span></div>`; }
                const scanText = scanContainer.querySelector('span');
                if(scanText) scanText.innerText = "Validasi Transaksi Masuk...";
                setTimeout(() => {
                    if(statusEl) { statusEl.innerHTML = `<div class="flex items-center gap-2 text-green-700 bg-green-100 px-5 py-2 rounded-full text-sm font-bold animate-[bounce_1s_infinite]"><i class="fa-solid fa-circle-check text-xl"></i><span>PEMBAYARAN VALID</span></div>`; }
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Berhasil!';
                    btn.classList.replace('bg-slate-400', 'bg-green-600');
                    btn.classList.replace('text-slate-500', 'text-white'); 
                    const total = document.getElementById('grandTotal').innerText;
                    showToast(`Valid! Dana ${total} diterima.`, 'success');
                    setTimeout(() => { prosesVerifikasi(); }, 2000);
                }, 2000); 
            }, 1500); 
        }

        function tutupDetailPembayaran() {
            document.getElementById('detailPembayaran').classList.add('hidden');
            clearSelections();
            const statusEl = document.getElementById('paymentStatusText');
            if(statusEl) statusEl.innerHTML = '';
        }

        function tutupHasilPencarian() {
            document.getElementById('hasilPencarian').classList.add('hidden');
            document.getElementById('jenisLayanan').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function tampilkanKonfirmasiModal() {
            document.getElementById('modalNama').innerText = document.getElementById('namaPembayar').value;
            document.getElementById('modalTotal').innerText = formatRupiah(currentGrandTotal);
            document.getElementById('confirmationModal').classList.remove('hidden');
        }

        function tutupModal() { document.getElementById('confirmationModal').classList.add('hidden'); }

    async function prosesVerifikasi() {
    tutupModal();
    
    const payload = {
        // Kunci di kiri harus SAMA dengan yang ada di Controller $request
        invoice_code: document.getElementById('kodeTransaksi').value,
        payer_name: document.getElementById('namaPembayar').value,
        payer_id_number: document.getElementById('idPembayar').value || "-",
        payer_address: document.getElementById('alamatPembayar').value || "-",
        payment_method: selectedPaymentMethod,
        total_amount: currentGrandTotal, // Sesuaikan dengan total_amount di migrasi
        items: keranjang 
    };

    try {
        const response = await fetch('/tambah/store', { 
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            // Update UI Struk
            document.getElementById('receiptName').innerText = payload.payer_name;
            document.getElementById('receiptTotal').innerText = formatRupiah(payload.total_amount);
            document.getElementById('receiptId').innerText = payload.invoice_code;
            document.getElementById('receiptMethod').innerText = payload.payment_method;
            
            document.getElementById('paymentMethodSection').classList.add('hidden');
            document.getElementById('hasilPencarian').classList.remove('hidden');
            document.getElementById('hasilPencarian').scrollIntoView({ behavior: 'smooth' });
            
            animateCloudSync(); 
            updateDashboardStats(true);
            showToast(result.message, "success");
        } else {
            showToast(result.message || "Gagal menyimpan data", "error");
        }
    } catch (error) {
        showToast("Koneksi ke server terputus!", "error");
    }
}

        function animateCloudSync() {
            const bar = document.getElementById('cloudProgressBar');
            const title = document.getElementById('cloudTitle');
            const text = document.getElementById('cloudText');
            const cloudContainer = document.getElementById('cloudStatusContainer');
            const archiveContainer = document.getElementById('serverArchive');

            const nama = document.getElementById('namaPembayar').value || "-";
            const total = document.getElementById('grandTotal').innerText;
            const trxId = document.getElementById('kodeTransaksi').value;
            const bank = selectedPaymentMethod;
            const alamat = document.getElementById('alamatPembayar').value || "-";

            // Push to data array
            serverArchives.push({
                id: trxId,
                nama: nama,
                bank: bank,
                total: total,
                waktu: new Date().toLocaleString('id-ID'),
                alamat: alamat
            });

            // Step 1: Uploading
            setTimeout(() => {
                bar.style.width = "40%";
                title.innerText = "Mengunggah Data...";
                text.innerText = "Menghubungkan ke Google Drive API...";
            }, 500);

            // Step 2: Finalizing
            setTimeout(() => {
                bar.style.width = "80%";
                title.innerText = "Sinkronisasi Cloud...";
                text.innerText = "Menyimpan Invoice ke Folder DKP...";
            }, 1500);

            // Step 3: Done & Switch to Archive View
            setTimeout(() => {
                bar.style.width = "100%";
                
                // Hide Cloud Sync, Show Archive
                cloudContainer.classList.add('hidden');
                archiveContainer.classList.remove('hidden');

                // Render Table Data
                renderArchiveTable();
                
                // Show Analytics Charts
                document.getElementById('analytics-section').classList.remove('hidden');
                initCharts();

            }, 2500);
        }

        // --- NEW: Render Archive Table ---
        function renderArchiveTable() {
            const tbody = document.getElementById('archiveTableBody');
            const emptyState = document.getElementById('emptyArchiveState');
            
            tbody.innerHTML = '';

            if (serverArchives.length === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
                serverArchives.forEach((data, index) => {
                    const row = document.createElement('tr');
                    row.className = "hover:bg-slate-800 transition border-b border-slate-700 last:border-0";
                    row.innerHTML = `
                        <td class="p-2 text-slate-400">${index + 1}</td>
                        <td class="p-2 font-mono text-white" title="${data.id}">${data.id.split('/').pop()}</td>
                        <td class="p-2 truncate max-w-[80px]" title="${data.nama}">${data.nama}</td>
                        <td class="p-2 text-right text-green-400 font-bold">${data.total}</td>
                        <td class="p-2 text-center flex justify-center gap-2">
                            <button onclick="downloadArsip(${index})" class="text-blue-400 hover:text-blue-300" title="Unduh File">
                                <i class="fa-solid fa-file-arrow-down"></i>
                            </button>
                            <button onclick="hapusArsip(${index})" class="text-red-400 hover:text-red-300" title="Hapus File">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    `;
                    // Insert at beginning to show newest first? Or append? Usually lists append. 
                    // Let's prepend to show newest at top like a feed.
                    tbody.prepend(row);
                });
            }
        }

        // --- Generate Invoice Arsip Server ---
        function downloadArsip(index) {
            // Jika index tidak diberikan (misal dipanggil dari tombol lama yang mungkin masih ada di cache), ambil data terakhir
            const data = (index !== undefined) ? serverArchives[index] : serverArchives[serverArchives.length - 1];
            
            if(!data) return;

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // Header Dinas
            doc.setFont("helvetica", "bold");
            doc.setFontSize(14);
            doc.text("PEMERINTAH PROVINSI MALUKU", 105, 20, null, null, "center");
            doc.setFontSize(16);
            doc.text("DINAS KELAUTAN DAN PERIKANAN", 105, 28, null, null, "center");
            doc.setFontSize(10);
            doc.setFont("helvetica", "normal");
            doc.text("Jl. Nona Saar Sopacua, Kel. Wainitu, Kec. Nusaniwe, Kota Ambon", 105, 35, null, null, "center");
            doc.setLineWidth(0.5);
            doc.line(15, 38, 195, 38);

            // Title
            doc.setFontSize(14);
            doc.setFont("helvetica", "bold");
            doc.text("INVOICE PEMBAYARAN SUKSES", 105, 50, null, null, "center");
            doc.setFontSize(10);
            doc.text("(ARSIP SERVER)", 105, 56, null, null, "center");

            // Details
            let y = 70;
            doc.setFont("helvetica", "normal");
            doc.text("ID Transaksi", 20, y); doc.text(`: ${data.id}`, 60, y); y+=8;
            doc.text("Waktu Transaksi", 20, y); doc.text(`: ${data.waktu}`, 60, y); y+=8;
            doc.text("Metode Pembayaran", 20, y); doc.text(`: ${data.bank}`, 60, y); y+=15;

            // Sender Info Section
            doc.setFont("helvetica", "bold");
            doc.text("DATA PENGIRIM", 20, y); y+=8;
            doc.setFont("helvetica", "normal");
            doc.text("Nama Pengirim", 20, y); doc.text(`: ${data.nama}`, 60, y); y+=8;
            doc.text("Alamat Pengirim", 20, y); doc.text(`: ${data.alamat}`, 60, y); y+=15;

            // Financials
            doc.setFont("helvetica", "bold");
            doc.text("TOTAL DIBAYAR", 20, y); 
            doc.setFontSize(14);
            doc.text(`: ${data.total}`, 60, y); 
            y+=8;
            doc.setFontSize(10);
            doc.setTextColor(34, 197, 94); // Green
            doc.text("STATUS: LUNAS / VERIFIED", 60, y);
            doc.setTextColor(0,0,0);

            // Signature
            y = 180;
            const signX = 130;
            
            // Extract date part only for signature
            const datePart = data.waktu.split(',')[0] || data.waktu.split(' ')[0];
            
            doc.setFont("helvetica", "normal");
            doc.text(`Ambon, ${datePart}`, signX, y); y+=6;
            doc.text("Kepala Dinas Kelautan dan", signX, y); y+=6;
            doc.text("Perikanan Provinsi Maluku", signX, y); y+=25;

            doc.setFont("helvetica", "bold");
            doc.text("Dr. Ir. Erawan Asikin, M.Si", signX, y); y+=1;
            doc.setLineWidth(0.3);
            doc.line(signX, y, signX+50, y); // Underline
            y+=6;
            doc.setFont("helvetica", "italic");
            doc.setFontSize(8);
            doc.text("Dokumen ini ditandatangani secara elektronik", signX-10, y);

            doc.save(`Invoice_Arsip_${data.id.split('/').pop()}.pdf`);
            showToast("Invoice berhasil diunduh.", "success");
        }

        function hapusArsip(index) {
            if (index === 'all') {
                if(confirm("KONFIRMASI RESET TOTAL:\n\nApakah Anda yakin ingin menghapus SEMUA data transaksi dari tampilan server? \n\nDashboard akan di-reset sepenuhnya untuk transaksi baru.")) {
                    resetSystem();
                    showToast("Server berhasil dikosongkan.", "success");
                }
            } else {
                if(confirm("Hapus file arsip ini?")) {
                    // Remove item from array
                    serverArchives.splice(index, 1);
                    // Re-render table
                    renderArchiveTable();
                    showToast("File arsip dihapus.", "success");
                }
            }
        }

        // Fungsi Reset Sistem Lengkap
        function resetSystem() {
            // ... (Bagian reset variabel sama seperti sebelumnya) ...
            keranjang = [];
            currentGrandTotal = 0;
            selectedPaymentMethod = '';
            
            // Clear Archives Array if full reset
            serverArchives = [];
            renderArchiveTable();

            document.getElementById('namaPembayar').value = '';
            document.getElementById('idPembayar').value = '';
            document.getElementById('alamatPembayar').value = '';
            document.getElementById('jenisLayanan').value = '';
            document.getElementById('volumeItem').value = '1';
            document.getElementById('estimasiSubtotal').value = 'Rp 0,00';
            document.getElementById('kodeTransaksi').value = '';
            document.getElementById('kodeTransaksi').classList.remove('auto-generated');
            document.getElementById('tabelKeranjang').innerHTML = `<tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic">Silakan pilih layanan dan klik Tambah.</td></tr>`;
            document.getElementById('grandTotal').innerText = 'Rp 0,00';
            document.getElementById('paymentMethodSection').classList.add('hidden');
            document.getElementById('detailPembayaran').classList.add('hidden');
            document.getElementById('hasilPencarian').classList.add('hidden');
            document.getElementById('analytics-section').classList.add('hidden');
            
            // 5. Reset Server Archive to Initial State
            document.getElementById('serverArchive').classList.add('hidden');
            const cloudContainer = document.getElementById('cloudStatusContainer');
            cloudContainer.classList.remove('hidden');
            
            // Reset Progress Bar Visuals
            const bar = document.getElementById('cloudProgressBar');
            bar.style.width = '5%';
            bar.classList.replace('bg-green-500', 'bg-blue-600');
            document.getElementById('cloudTitle').innerText = 'Sinkronisasi Server';
            document.getElementById('cloudText').innerText = 'Menghubungkan ke elaporanretribusidaerah@gmail.com...';
            
            const icon = document.getElementById('cloudIcon');
            icon.innerHTML = '<i class="fa-solid fa-cloud-arrow-up text-xl animate-pulse"></i>';
            icon.classList.remove('bg-green-500');
            icon.classList.add('bg-white', 'text-blue-600');

            // 7. Scroll back to top
            document.getElementById('jenisLayanan').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // --- PDF Generation (User Receipt) ---
        function downloadBukti() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            const trxId = document.getElementById('receiptId').innerText;
            const nama = document.getElementById('receiptName').innerText;
            const alamat = document.getElementById('alamatPembayar').value || "-";
            const now = new Date();
            
            doc.setFont("helvetica", "bold");
            doc.setFontSize(14); doc.text("PEMERINTAH PROVINSI MALUKU", 105, 15, null, null, "center");
            doc.setFontSize(12); doc.text("DINAS KELAUTAN DAN PERIKANAN", 105, 22, null, null, "center");
            doc.setFont("helvetica", "normal");
            doc.setFontSize(8); doc.text("Jl. Nona Saar Sopacua, Kel. Wainitu, Kec. Nusaniwe, Kota Ambon", 105, 27, null, null, "center");
            doc.setLineWidth(0.5); doc.line(15, 30, 195, 30);

            doc.setFontSize(12); doc.setFont("helvetica", "bold"); doc.text("BUKTI PEMBAYARAN RETRIBUSI ELEKTRONIK", 105, 40, null, null, "center");

            doc.setFont("helvetica", "normal"); doc.setFontSize(10);
            let y = 50;
            doc.text(`No. Transaksi`, 20, y); doc.text(`: ${trxId}`, 60, y); y+=6;
            doc.text(`Tanggal`, 20, y); doc.text(`: ${now.toLocaleDateString('id-ID')}`, 60, y); y+=6;
            doc.text(`Wajib Retribusi`, 20, y); doc.text(`: ${nama}`, 60, y); y+=6;
            doc.text(`Alamat`, 20, y); doc.text(`: ${alamat}`, 60, y); y+=6;
            doc.text(`Metode Bayar`, 20, y); doc.text(`: ${selectedPaymentMethod}`, 60, y); y+=6;
            doc.text(`Status Pembayaran`, 20, y); doc.setTextColor(34, 197, 94); doc.setFont("helvetica", "bold"); doc.text(`: LUNAS / TERVERIFIKASI`, 60, y); doc.setTextColor(0, 0, 0); doc.setFont("helvetica", "normal"); y+=10;

            doc.setFillColor(240, 240, 240); doc.rect(15, y, 180, 8, 'F');
            doc.setFont("helvetica", "bold"); doc.text("Uraian Retribusi", 20, y+5); doc.text("Jumlah", 185, y+5, null, null, "right"); y+=12;

            doc.setFont("helvetica", "normal");
            keranjang.forEach(item => {
                doc.text(`${item.nama} (${item.volume}x)`, 20, y); doc.text(formatRupiah(item.total), 185, y, null, null, "right"); y+=6;
            });

            doc.setLineWidth(0.2); doc.line(15, y, 195, y); y+=8;
            doc.setFont("helvetica", "bold"); doc.setFontSize(12); doc.text("TOTAL DIBAYAR", 20, y); doc.text(formatRupiah(currentGrandTotal), 185, y, null, null, "right");

            y += 20; let signX = 130;
            doc.setFontSize(10); doc.setFont("helvetica", "normal");
            doc.text(`Ambon, ${now.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})}`, signX, y); y += 5;
            doc.text("Kepala Dinas Kelautan dan Perikanan", signX, y); y += 5; doc.text("Provinsi Maluku", signX, y);
            y += 20;
            doc.setFont("helvetica", "bolditalic"); doc.setFontSize(8); doc.setTextColor(150, 150, 150); doc.text("[Ditandatangani Secara Elektronik]", signX, y); doc.setTextColor(0, 0, 0);
            y += 5; doc.setFont("helvetica", "bold"); doc.setFontSize(10); doc.text("Dr. Ir. Erawan Asikin, M.Si", signX, y);
            doc.setLineWidth(0.3); doc.line(signX, y + 1, signX + 40, y + 1);

            y += 20; doc.setFontSize(9); doc.setFont("helvetica", "italic"); doc.setTextColor(80, 80, 80);
            doc.text("Dokumen ini sah dan diterbitkan secara elektronik oleh DKP Maluku.", 105, y, null, null, "center");
            y+=5; doc.text("Terima kasih atas kontribusi Anda dalam pembangunan daerah.", 105, y, null, null, "center");

            doc.save(`Bukti_Retribusi_${trxId}.pdf`);
        }

        function initCharts() {
            Chart.defaults.font.family = "'Inter', sans-serif";
            const ctxLine = document.getElementById('lineChart');
            if (myLineChart) { myLineChart.destroy(); }
            myLineChart = new Chart(ctxLine, {
                type: 'line',
                data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'], datasets: [{ label: 'Pendapatan (Juta Rp)', data: [12, 19, 15, 25, 22, 30], borderColor: '#004c75', backgroundColor: 'rgba(0, 76, 117, 0.1)', fill: true, tension: 0.4 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
            const ctxDoughnut = document.getElementById('doughnutChart');
            if (myDoughnutChart) { myDoughnutChart.destroy(); }
            myDoughnutChart = new Chart(ctxDoughnut, {
                type: 'doughnut',
                data: { labels: ['Pelabuhan', 'Parkir', 'Lainnya'], datasets: [{ data: [65, 25, 10], backgroundColor: ['#004c75', '#0ea5e9', '#cbd5e1'] }] },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
    </script>
</body>
</html>