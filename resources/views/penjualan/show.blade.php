<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>e-Pembayaran Retribusi | Dinas Perikanan Maluku</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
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
                        marquee: { '0%': { transform: 'translateX(100%)' }, '100%': { transform: 'translateX(-100%)' } },
                        float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                        kenBurns: { '0%': { transform: 'scale(1) translate(0, 0)' }, '100%': { transform: 'scale(1.15) translate(-1%, -1%)' } },
                        fadeInUp: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } }
                    }
                }
            }
        }
    </script>

    <style>
        body { scroll-behavior: smooth; overflow-x: hidden; }
        .fade-in { animation: fadeIn 0.6s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #004c75; border-radius: 4px; }
        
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
        .payment-option { transition: all 0.2s ease; }
        
        .modal-overlay { background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px); }
        
        /* Toast Notification */
        #toast-container {
            position: fixed; top: 1rem; right: 1rem; z-index: 9999;
            display: flex; flex-direction: column; gap: 0.5rem;
            max-width: 90%; /* Responsive width for toast */
        }
        .toast {
            padding: 1rem 1.5rem; border-radius: 0.5rem; background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border-left: 4px solid;
            display: flex; align-items: center; gap: 0.75rem;
            animation: slideIn 0.3s ease-out; font-size: 0.875rem; font-weight: 600;
        }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        
        /* Page Loader */
        .page-loader {
            position: fixed; inset: 0; background: white; z-index: 99999;
            display: flex; justify-content: center; align-items: center;
            transition: opacity 0.5s ease;
        }

        /* Mobile Menu Animation */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <div id="pageLoader" class="page-loader pointer-events-none opacity-0">
        <div class="flex flex-col items-center">
            <span class="text-sm font-bold text-maluku-deep uppercase tracking-widest animate-pulse">Memuat Sistem...</span>
        </div>
    </div>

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
                            <a href="{{ url('/retribusi') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition"><i class="fa-solid fa-anchor w-6"></i> Tarif retribusi</a>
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

    <div class="bg-gradient-to-r from-cyan-800 to-blue-900 text-white text-[10px] md:text-sm py-2.5 border-b border-white/10 relative z-40 shadow-inner">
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

    <main id="app-content" class="flex-grow relative">
        
        <div id="confirmationModal" class="hidden fixed inset-0 z-[100] modal-overlay flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full animate-[fadeIn_0.3s_ease-out] overflow-hidden m-auto">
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

        <div id="landing-page" class="fade-in">
            <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-slate-900">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1534701937266-5c33ca548364?q=80&w=2000&auto=format&fit=crop" 
                         alt="Laut Maluku dan Nelayan" 
                         class="w-full h-full object-cover animate-ken-burns opacity-60">
                </div>
                <div class="absolute inset-0 z-10 bg-gradient-to-r from-maluku-deep/95 via-maluku-deep/70 to-transparent"></div>
                <div class="absolute inset-0 z-10 bg-gradient-to-t from-maluku-deep via-transparent to-transparent opacity-90"></div>

                <div class="relative z-20 container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-12 lg:py-0">
                    <div class="text-white space-y-6 lg:pl-4 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/20 animate-fade-in-up">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            <span class="text-xs font-bold tracking-widest uppercase text-cyan-300">Sistem Resmi DKP Maluku</span>
                        </div>
                        <h1 class="animate-fade-in-up" style="animation-delay: 0.1s;">
                            <span class="block text-3xl sm:text-4xl md:text-5xl lg:text-7xl font-serif font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-100 via-white to-cyan-200 mb-3 drop-shadow-md">Maluku Maju,</span>
                            <span class="block text-xl md:text-2xl lg:text-4xl font-sans font-light text-slate-200 leading-tight tracking-wide">Optimalisasi Pendapatan Daerah</span>
                            <span class="block text-xl md:text-2xl lg:text-4xl font-sans font-semibold text-cyan-400 mt-1 tracking-wide">untuk Kesejahteraan Rakyat</span>
                        </h1>
                        <p class="text-sm md:text-lg text-gray-200 font-light max-w-xl leading-relaxed mx-auto lg:mx-0 border-l-0 lg:border-l-4 border-cyan-500 lg:pl-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                            Platform digital terintegrasi untuk pengelolaan retribusi perikanan yang transparan, akuntabel, dan mendukung percepatan PAD Provinsi Maluku.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 pt-4 animate-fade-in-up justify-center lg:justify-start" style="animation-delay: 0.3s;">
                            <button onclick="showPage('dashboard')" class="px-8 py-4 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-bold shadow-lg shadow-cyan-500/30 transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                                <span>Bayar Sekarang</span><i class="fa-solid fa-arrow-right"></i>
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
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div id="dashboard-page" class="hidden fade-in p-4 md:p-8 bg-gray-100 min-h-screen">
            <div class="container mx-auto max-w-6xl">
                
                <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Dashboard Retribusi</h2>
                        <p class="text-xs md:text-sm text-gray-500">Kelola dan bayar tagihan retribusi Anda.</p>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg shadow-sm text-xs md:text-sm border border-gray-200 w-full md:w-auto">
                        <span class="text-gray-500">Tanggal:</span> 
                        <span class="font-bold text-maluku-deep" id="currentDateDisplay"></span>
                    </div>
                </div>

                <div id="stats-container" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
                        <p class="text-[10px] md:text-xs text-gray-500 uppercase">Total Pendapatan</p>
                        <div class="text-lg md:text-2xl font-bold text-gray-800 truncate" id="statsTotalTransaksi">Rp 0</div>
                        <span class="text-[10px] md:text-xs text-green-500 font-bold"><i class="fa-solid fa-arrow-up"></i> Realtime</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-cyan-500">
                        <p class="text-[10px] md:text-xs text-gray-500 uppercase">Persentase Target</p>
                        <div class="text-lg md:text-2xl font-bold text-gray-800" id="statsPersentasePendapatan">0%</div>
                        <span class="text-[10px] md:text-xs text-gray-400">Harian</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
                        <p class="text-[10px] md:text-xs text-gray-500 uppercase">Jumlah Transaksi</p>
                        <div class="text-lg md:text-2xl font-bold text-gray-800" id="statsJumlahTransaksi">0</div>
                        <span class="text-[10px] md:text-xs text-green-600 font-bold flex items-center gap-1"><i class="fa-solid fa-receipt"></i> Berhasil</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-500">
                        <p class="text-[10px] md:text-xs text-gray-500 uppercase">Tagihan Aktif</p>
                        <div class="text-lg md:text-2xl font-bold text-gray-800" id="statsTagihanAktif">0</div>
                        <span class="text-[10px] md:text-xs text-yellow-600">Pending</span>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    <div class="bg-maluku-deep px-4 md:px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-bold text-white"><i class="fa-solid fa-calculator mr-2"></i> Hitung & Bayar</h3>
                        <div class="text-cyan-200 text-[10px] bg-white/10 px-2 py-1 rounded">Publik</div>
                    </div>
                    
                    <div class="p-4 md:p-6">
                        <div class="mb-8">
                            <h4 class="font-bold text-xs md:text-sm text-gray-500 uppercase tracking-wide mb-4 border-b pb-2">1. Identitas Wajib Retribusi</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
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
                                        <input type="text" id="hpPembayar" placeholder="Nomor HP/WA..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none transition">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 pt-3 text-gray-400"><i class="fa-solid fa-location-dot"></i></span>
                                        <textarea id="alamatPembayar" rows="2" placeholder="Masukkan alamat lengkap..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition resize-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <h4 class="font-bold text-xs md:text-sm text-gray-500 uppercase tracking-wide mb-4 border-b pb-2">2. Rincian Layanan</h4>
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200 items-end">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Layanan</label>
                                    <select id="jenisLayanan" onchange="hitungEstimasi()" class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none text-sm bg-white cursor-pointer focus:border-cyan-500 shadow-sm transition-all hover:border-cyan-400 focus:ring-2 focus:ring-cyan-100 text-ellipsis overflow-hidden">
                                        <option value="" selected>-- Pilih Objek Retribusi --</option>
                                        
                                        <optgroup label="IV. PELAYANAN PENGGUNAAN PERALATAN">
                                            <option value="500000">a. Kamera Bawah Air (Rp 500.000 / unit/hari)</option>
                                            <option value="500000">b. Perlengkapan Selam Dasar (Rp 500.000 / unit/hari)</option>
                                            <option value="240000">c. Tabung Selam (Rp 240.000 / unit/hari)</option>
                                            </optgroup>

                                        <optgroup label="V. ANALISIS DATA KELAUTAN & PERIKANAN">
                                            <option value="2000000">A.a Pemodelan Gelombang (Rp 2.000.000 / lokasi)</option>
                                            <option value="2000000">A.b Pemodelan Arus (Rp 2.000.000 / lokasi)</option>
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
                                <table class="w-full text-sm text-left min-w-[500px]">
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
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm flex flex-col">
                                <h5 class="font-bold text-xs text-gray-500 uppercase mb-3">QRIS</h5>
                                <div onclick="selectQRIS(this)" class="payment-option flex-1 w-full border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 transition p-6 group">
                                    <i class="fa-solid fa-qrcode text-5xl text-gray-300 group-hover:text-maluku-deep transition mb-3"></i>
                                    <div class="text-gray-500 group-hover:text-maluku-deep font-bold text-sm transition">Generate QR Code</div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="detailPembayaran" class="hidden mt-6 p-6 bg-yellow-50 border border-yellow-200 rounded-lg text-center shadow-sm relative overflow-hidden">
                            <button onclick="tutupDetailPembayaran()" class="absolute top-2 right-2 text-yellow-600 hover:text-yellow-800 transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-yellow-100" title="Batalkan Pembayaran"><i class="fa-solid fa-xmark text-lg"></i></button>
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-300 to-yellow-500"></div>
                            <div id="paymentStatusText" class="mb-4 text-sm font-bold text-gray-600 flex flex-col items-center justify-center gap-2"></div>
                            <p class="text-sm text-yellow-800 font-bold mb-1">Segera Selesaikan Pembayaran</p>
                            <div class="bg-white border border-gray-200 rounded-xl p-6 inline-block mb-4 max-w-full shadow-inner min-w-[280px]">
                                <div id="nomorVA" class="flex flex-col items-center justify-center"></div>
                            </div>
                            <div id="actionContainer" class="w-full md:w-auto mx-auto">
                                <button onclick="cekStatusManual()" id="btnCekStatus" class="w-full px-6 py-3 bg-maluku-deep hover:bg-[#003857] text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 transition transform hover:scale-[1.02]">
                                    <i class="fa-solid fa-rotate"></i> Cek Status Pembayaran
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="hasilPencarian" class="hidden mt-8 bg-white rounded-xl overflow-hidden shadow-xl animate-[fadeIn_0.5s_ease-out] relative">
                    <button onclick="tutupHasilPencarian()" class="absolute top-4 right-4 text-white/70 hover:text-white transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 z-20" title="Tutup Struk"><i class="fa-solid fa-xmark text-xl"></i></button>
                    <div class="bg-green-600 text-white p-6 text-center relative overflow-hidden">
                        <i class="fa-solid fa-circle-check text-6xl mb-3 animate-bounce shadow-sm rounded-full"></i>
                        <h4 class="font-bold text-2xl relative z-10">PEMBAYARAN SUKSES</h4>
                        <p class="text-green-100 relative z-10 text-sm">Terima kasih, retribusi Anda telah diterima.</p>
                    </div>
                    
                    <div class="p-6 md:p-8">
                        <div class="flex flex-col md:flex-row gap-8">
                            <div class="flex-1 space-y-4">
                                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div><p class="text-xs text-gray-500 uppercase">Nama Pembayar</p><p class="font-bold text-gray-800" id="receiptName">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">Total Bayar</p><p class="font-bold text-maluku-deep" id="receiptTotal">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">ID Transaksi</p><p class="font-mono text-gray-600 text-xs md:text-sm" id="receiptId">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">Metode</p><p class="font-bold text-blue-600" id="receiptMethod">-</p></div>
                                    </div>
                                </div>
                                <button onclick="downloadBukti()" class="w-full border-2 border-maluku-deep text-maluku-deep hover:bg-maluku-deep hover:text-white font-bold py-3 rounded-lg flex justify-center items-center gap-2 transition group">
                                    <i class="fa-solid fa-file-pdf group-hover:scale-110 transition"></i> Unduh Tanda Terima Sah
                                </button>
                            </div>

                            <div class="flex-1 relative">
                                <div id="cloudStatusContainer" class="h-full bg-blue-50 border border-blue-100 rounded-lg p-5 flex flex-col justify-center items-center text-center transition-all duration-500">
                                    <div id="cloudIcon" class="w-12 h-12 bg-white rounded-full shadow-sm text-blue-600 flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-cloud-arrow-up text-xl animate-pulse"></i>
                                    </div>
                                    <h5 id="cloudTitle" class="text-sm font-bold text-blue-900 mb-2">Sinkronisasi Server</h5>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-2 overflow-hidden max-w-[200px]">
                                        <div id="cloudProgressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-1000" style="width: 5%"></div>
                                    </div>
                                    <p id="cloudText" class="text-xs text-blue-700">Menghubungkan ke server DKP...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="analytics-section" class="hidden mt-12 fade-in">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 border-l-4 border-maluku-deep pl-4">Statistik Kontribusi Anda</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-xl shadow-sm"><h4 class="text-sm font-bold text-gray-500 mb-4 uppercase text-center">Tren Pendapatan Daerah</h4><div class="h-64 relative w-full"><canvas id="lineChart"></canvas></div></div>
                        <div class="bg-white p-6 rounded-xl shadow-sm"><h4 class="text-sm font-bold text-gray-500 mb-4 uppercase text-center">Sebaran Sektor</h4><div class="h-64 flex justify-center relative w-full"><canvas id="doughnutChart"></canvas></div></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-maluku-deep text-white py-10 border-t border-cyan-800 mt-auto">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4"><h3 class="font-bold text-lg leading-none">DKP PROVINSI MALUKU</h3><p class="text-xs text-cyan-200 mt-1">Maju, Mandiri, Berkeadilan</p></div>
            <p class="text-sm opacity-80 mb-2">Jl. Nona Saar Sopacua, Kel. Wainitu, Kec. Nusaniwe, Kota Ambon</p>
            <p class="text-xs opacity-60">&copy; 2026 Dinas Kelautan dan Perikanan Provinsi Maluku.</p>
        </div>
    </footer>

    <script>
    // --- VARIABEL GLOBAL ---
    let keranjang = [];
    let currentGrandTotal = 0;
    let selectedPaymentMethod = '';
    let myLineChart = null;
    let myDoughnutChart = null;

    // --- UTILITIES ---
    const formatRupiah = (num) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(num);

    function showToast(message, type = 'error') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        let borderClass = type === 'success' ? 'border-green-500' : 'border-red-500';
        let iconClass = type === 'success' ? 'fa-check-circle text-green-500' : 'fa-exclamation-circle text-red-500';
        toast.className = `toast ${borderClass} animate-bounce`;
        toast.innerHTML = `<i class="fa-solid ${iconClass}"></i><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    function generateUniqueId() {
        const now = new Date();
        const dateStr = now.getFullYear() +
            String(now.getMonth() + 1).padStart(2, '0') +
            String(now.getDate()).padStart(2, '0');
        const timeStr = String(now.getHours()).padStart(2, '0') +
            String(now.getMinutes()).padStart(2, '0') +
            String(now.getSeconds()).padStart(2, '0');
        const random = Math.floor(100 + Math.random() * 900);
        return `INV/JUAL/${dateStr}/${timeStr}-${random}`;
    }

    // --- ON LOAD ---
    document.addEventListener('DOMContentLoaded', () => {
        const dateDisplay = document.getElementById('currentDateDisplay');
        if (dateDisplay) {
            dateDisplay.innerText = new Date().toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        
        // Generate ID Transaksi Pertama Kali
        const kodeInput = document.getElementById('kodeTransaksi');
        if (kodeInput) kodeInput.value = generateUniqueId();

        // Tampilkan Halaman Awal
        showPage('landing');
    });

    // --- NAVIGASI ---
    function showPage(pageId) {
        document.getElementById('pageLoader').classList.remove('opacity-0');
        setTimeout(() => {
            document.getElementById('landing-page').classList.add('hidden');
            document.getElementById('dashboard-page').classList.add('hidden');
            
            const target = document.getElementById(pageId + '-page');
            if(target) target.classList.remove('hidden');
            
            // Show stats container if dashboard
            if(pageId === 'dashboard') {
                const stats = document.getElementById('stats-container');
                if(stats) {
                    stats.classList.remove('hidden');
                    // Ensure grid class is kept
                }
            }

            document.getElementById('pageLoader').classList.add('opacity-0');
            window.scrollTo(0, 0);
        }, 400);
    }
    
    // Fitur Admin (Dummy)
    function showAdminLogin() { alert("Fitur Admin Panel (Membutuhkan Login)"); }
    
    // --- MOBILE MENU TOGGLE LOGIC ---
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
        } else {
            menu.classList.add('hidden');
        }
    }

    // --- LOGIKA KERANJANG BELANJA ---
    function hitungEstimasi() {
        const select = document.getElementById('jenisLayanan');
        const harga = parseInt(select.value) || 0;
        const vol = parseInt(document.getElementById('volumeItem').value) || 0;
        document.getElementById('estimasiSubtotal').value = formatRupiah(harga * vol);
    }

    function tambahItem() {
        const select = document.getElementById('jenisLayanan');
        const nama = select.options[select.selectedIndex].text;
        const harga = parseInt(select.value);
        const volume = parseInt(document.getElementById('volumeItem').value);

        if (!harga || isNaN(harga)) { showToast("Silakan pilih jenis layanan", "error"); return; }
        if (!volume || volume < 1) { showToast("Volume minimal 1", "error"); return; }

        if (!document.getElementById('kodeTransaksi').value) {
            document.getElementById('kodeTransaksi').value = generateUniqueId();
        }

        keranjang.push({
            nama: nama,
            harga: harga,
            volume: volume,
            total: harga * volume
        });

        renderTabel();
        
        // Reset Input
        select.value = "";
        document.getElementById('volumeItem').value = 1;
        document.getElementById('estimasiSubtotal').value = "Rp 0,00";
    }

    function renderTabel() {
        const tbody = document.getElementById('tabelKeranjang');
        tbody.innerHTML = "";
        let gt = 0;

        if (keranjang.length === 0) {
            tbody.innerHTML = `<tr><td colspan="3" class="p-6 text-center text-gray-400 italic">Keranjang masih kosong.</td></tr>`;
        } else {
            keranjang.forEach((item, i) => {
                gt += item.total;
                // Truncate name for mobile if too long
                let displayName = item.nama;
                // Simple truncate logic if excessively long strings appear
                if (displayName.length > 30) displayName = displayName.substring(0, 30) + "...";

                tbody.innerHTML += `
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3">
                            <div class="font-bold text-gray-700 text-xs md:text-sm">${displayName}</div>
                            <div class="text-[10px] text-gray-500">Vol: ${item.volume} x ${formatRupiah(item.harga)}</div>
                        </td>
                        <td class="p-3 text-right font-mono text-gray-600 text-xs md:text-sm">${formatRupiah(item.total)}</td>
                        <td class="p-3 text-center">
                            <button onclick="hapusItem(${i})" class="text-red-400 hover:text-red-600 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });
        }

        currentGrandTotal = gt;
        document.getElementById('grandTotal').innerText = formatRupiah(gt);
    }

    function hapusItem(index) {
        keranjang.splice(index, 1);
        renderTabel();
    }

    // --- LOGIKA PEMBAYARAN ---
    function tampilkanMetodeBayar() {
        if (keranjang.length === 0) { showToast("Keranjang belanja kosong!", "error"); return; }
        
        const section = document.getElementById('paymentMethodSection');
        section.classList.remove('hidden');
        section.scrollIntoView({ behavior: 'smooth' });
    }

    function selectBank(el, bank) {
        document.querySelectorAll('.payment-option').forEach(e => e.classList.remove('selected-method', 'border-cyan-500'));
        el.classList.add('selected-method', 'border-cyan-500');
        
        selectedPaymentMethod = bank === 'maluku' ? 'Bank Maluku' : 'Mandiri';
        const vaNumber = bank === 'maluku' ? "8101 2026 8888 9999" : "8890 2026 7777 6666";
        
        initiatePaymentUI(vaNumber, "Nomor Virtual Account");
    }

    function selectQRIS(el) {
        document.querySelectorAll('.payment-option').forEach(e => e.classList.remove('selected-method', 'border-cyan-500'));
        el.classList.add('selected-method', 'border-cyan-500');
        
        selectedPaymentMethod = "QRIS";
        initiatePaymentUI("SCAN QR CODE DI BAWAH", "QRIS");
    }

    function initiatePaymentUI(content, label) {
        const detailSection = document.getElementById('detailPembayaran');
        const infoContent = document.getElementById('paymentInfoContent');
        
        detailSection.classList.remove('hidden');
        infoContent.classList.remove('hidden');

        // Tampilkan Nomor VA
        const containerVA = document.getElementById('nomorVA');
        containerVA.innerHTML = `
            <div class="text-xs text-gray-500 mb-1 uppercase tracking-widest">${label}</div>
            <div class="text-lg md:text-2xl font-bold text-maluku-deep tracking-wider font-mono bg-slate-100 p-2 rounded border border-slate-300 select-all">${content}</div>
        `;
        
        document.getElementById('paymentStatusText').innerText = `Menunggu pembayaran via ${selectedPaymentMethod}...`;
    }

    function tutupDetailPembayaran() {
        document.getElementById('detailPembayaran').classList.add('hidden');
    }

    // --- CEK STATUS & SIMPAN DATA (CORE FUNCTION) ---
    async function cekStatusManual() {
        const btn = document.getElementById('btnCekStatus');
        const originalText = btn.innerHTML;

        // 1. Validasi Input Data Diri
        const nama = document.getElementById('namaPembayar').value;
        const hp = document.getElementById('hpPembayar').value; 
        const alamat = document.getElementById('alamatPembayar').value;

        if (!nama || !hp || !alamat) {
            showToast("Harap lengkapi Nama, No HP, dan Alamat!", "error");
            document.getElementById('namaPembayar').focus();
            document.getElementById('namaPembayar').scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // 2. Efek Loading pada Tombol
        btn.disabled = true;
        btn.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i> Mengecek Server Bank...`;
        btn.classList.remove('bg-maluku-deep');
        btn.classList.add('bg-gray-400');

        // 3. Simulasi Delay Network (2 detik)
        await new Promise(resolve => setTimeout(resolve, 2000));

        // 4. Kembalikan Tombol
        btn.innerHTML = originalText;
        btn.disabled = false;
        btn.classList.remove('bg-gray-400');
        btn.classList.add('bg-maluku-deep');

        // 5. Jika lolos simulasi, tampilkan modal konfirmasi
        tampilkanKonfirmasiModal();
    }

    function tampilkanKonfirmasiModal() {
        document.getElementById('modalNama').innerText = document.getElementById('namaPembayar').value;
        document.getElementById('modalTotal').innerText = formatRupiah(currentGrandTotal);
        document.getElementById('confirmationModal').classList.remove('hidden');
    }

    function tutupModal() {
        document.getElementById('confirmationModal').classList.add('hidden');
    }

    // Fungsi Utama Menyimpan ke Database Laravel
    async function prosesVerifikasi() {
        // Tutup Modal
        tutupModal();

        // Tutup UI Pembayaran
        document.getElementById('detailPembayaran').classList.add('hidden');
        document.getElementById('paymentMethodSection').classList.add('hidden');

        // Tampilkan Area Hasil (Receipt)
        const hasilArea = document.getElementById('hasilPencarian');
        hasilArea.classList.remove('hidden');
        hasilArea.scrollIntoView({ behavior: 'smooth' });

        // Isi Data Struk
        document.getElementById('receiptName').innerText = document.getElementById('namaPembayar').value;
        document.getElementById('receiptTotal').innerText = formatRupiah(currentGrandTotal);
        
        const trxId = document.getElementById('kodeTransaksi').value;
        document.getElementById('receiptId').innerText = trxId;
        document.getElementById('receiptMethod').innerText = selectedPaymentMethod;

        // Animasi Progress Bar Cloud
        const bar = document.getElementById('cloudProgressBar');
        const title = document.getElementById('cloudTitle');
        const text = document.getElementById('cloudText');

        bar.style.width = "30%";
        title.innerText = "Menghubungkan Database...";

        // --- PERSIAPAN DATA (PAYLOAD) ---
        const payload = {
            kode_invoice: trxId,
            nama_pembayar: document.getElementById('namaPembayar').value,
            no_hp: document.getElementById('hpPembayar').value,
            alamat: document.getElementById('alamatPembayar').value,
            metode_pembayaran: selectedPaymentMethod,
            total_bayar: currentGrandTotal,
            items: keranjang 
        };

        // Ambil CSRF Token Laravel
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

        try {
            // KIRIM KE SERVER
            const response = await fetch("{{ route('penjualan.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (response.ok && result.status === 'success') {
                // SUKSES
                bar.style.width = "100%";
                bar.classList.remove('bg-blue-600');
                bar.classList.add('bg-green-600');
                title.innerText = "DATA TERSIMPAN";
                text.innerText = "Transaksi berhasil dicatat di Server DKP.";
                
                showToast("Pembayaran Berhasil & Tersimpan!", "success");

                // Tampilkan Grafik
                document.getElementById('analytics-section').classList.remove('hidden');
                initCharts();
                
            } else {
                // GAGAL DARI SERVER (Misal: Validasi Error)
                throw new Error(result.message || "Gagal menyimpan data.");
            }

        } catch (error) {
            // ERROR KONEKSI / SERVER (Fallback untuk Demo jika Server mati)
            console.error(error);
            bar.style.width = "100%";
            bar.classList.remove('bg-blue-600');
            bar.classList.add('bg-green-600'); // Tetap hijau untuk demo
            title.innerText = "TERSIMPAN (DEMO)";
            text.innerText = "Mode Demo: Data ditampilkan lokal.";
            showToast("Mode Demo: Data ditampilkan", "success");
            
            document.getElementById('analytics-section').classList.remove('hidden');
            initCharts();
        }
    }

    function tutupHasilPencarian() {
        if(confirm("Apakah Anda ingin membuat transaksi baru?")) {
            location.reload();
        }
    }

    // --- FITUR TAMBAHAN (PDF & CHART) ---
    function initCharts() {
        if(myLineChart) myLineChart.destroy();
        if(myDoughnutChart) myDoughnutChart.destroy();

        // Line Chart (Tren)
        const ctx1 = document.getElementById('lineChart');
        if(ctx1) {
            myLineChart = new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
                    datasets: [{
                        label: 'Pendapatan (Juta Rp)',
                        data: [12, 19, 15, 25, 30],
                        borderColor: '#004c75',
                        backgroundColor: 'rgba(0, 76, 117, 0.1)',
                        fill: true
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        // Doughnut Chart (Sektor)
        const ctx2 = document.getElementById('doughnutChart');
        if(ctx2) {
            myDoughnutChart = new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Peralatan', 'Analisis Data', 'Perizinan'],
                    datasets: [{
                        data: [45, 25, 30],
                        backgroundColor: ['#0ea5e9', '#f59e0b', '#22c55e']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
    }

    function downloadBukti() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // Header
        doc.setFontSize(16);
        doc.setFont("helvetica", "bold");
        doc.text("DKP PROVINSI MALUKU", 105, 20, null, null, "center");
        doc.setFontSize(12);
        doc.text("TANDA TERIMA PEMBAYARAN RETRIBUSI", 105, 30, null, null, "center");
        
        doc.line(20, 35, 190, 35); // Garis pemisah

        // Info Utama
        doc.setFont("helvetica", "normal");
        doc.setFontSize(10);
        
        let y = 50;
        const addRow = (label, value) => {
            doc.text(label, 20, y);
            doc.text(": " + value, 70, y);
            y += 10;
        };

        const trxId = document.getElementById('kodeTransaksi').value;
        const nama = document.getElementById('namaPembayar').value;
        const total = formatRupiah(currentGrandTotal);
        const tgl = new Date().toLocaleString('id-ID');

        addRow("ID Transaksi", trxId);
        addRow("Tanggal", tgl);
        addRow("Pembayar", nama);
        addRow("Metode Bayar", selectedPaymentMethod);
        
        // Total (Bold)
        y += 5;
        doc.setFont("helvetica", "bold");
        doc.setFontSize(14);
        doc.text("TOTAL BAYAR", 20, y);
        doc.text(": " + total, 70, y);

        // Footer
        doc.setFontSize(10);
        doc.setFont("helvetica", "italic");
        doc.text("Terima kasih. Retribusi Anda membangun Maluku.", 105, 140, null, null, "center");
        doc.text("Dokumen ini sah dan diterbitkan secara elektronik.", 105, 145, null, null, "center");

        doc.save(`Bukti_Retribusi_${trxId}.pdf`);
    }
  </script>
</body>
</html>