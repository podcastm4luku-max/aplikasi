<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Retribusi Daerah | Portal Digital Retribusi Perikanan Maluku</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        /* --- MARQUEE CSS --- */
        @keyframes marquee-scroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .animate-marquee {
            display: inline-block;
            white-space: nowrap;
            animation: marquee-scroll 45s linear infinite;
        }

        .marquee-wrapper:hover .animate-marquee {
            animation-play-state: paused;
        }

        /* Hero Visual Styles */
        .infographic-container {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-slide {
            position: absolute;
            opacity: 0;
            transform: scale(0.95);
            transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            pointer-events: none;
        }

        .info-slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
        }

        /* Glassmorphism */
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .hidden-section { display: none; }

        /* Transitions */
        .fade-in { animation: fadeIn 0.8s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        .float-anim { animation: float-subtle 6s ease-in-out infinite; }

        @keyframes draw { to { stroke-dashoffset: 0; } }
        .animate-draw {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: draw 3s ease-out forwards;
        }

        .chart-bar { transition: height 1.5s cubic-bezier(0.16, 1, 0.3, 1); }

        #mobile-menu {
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }
        #mobile-menu.open {
            max-height: 400px;
            opacity: 1;
        }
    </style>
</head>
<body class="text-slate-900 overflow-x-hidden">

   <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200 sticky top-0 z-[100] transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center cursor-pointer group" onclick="switchPage('landing')">
                <div>
                    <h1 class="text-lg md:text-xl font-extrabold text-[#0f172a] leading-none tracking-tight uppercase group-hover:text-blue-900 transition-colors">e-Retribusi Daerah</h1>
                    <p class="text-[9px] text-blue-600 font-bold tracking-[0.2em] uppercase mt-1">DKP maluku Portal digital</p>
                </div>
            </div>
            
            <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
                <button onclick="switchPage('landing')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Beranda</button>
                <button onclick="scrollToSection('statistik')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Tentang Sistem</button>
                <button onclick="scrollToSection('potensi')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Data & Potensi</button>
                <a href="{{ url('/transaksi') }}" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">
    Layanan
</a>
                
                <a href="{{ route('login') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-user-lock"></i> Login
                </a>

                <button onclick="switchPage('dashboard')" class="bg-[#0f172a] hover:bg-blue-900 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs flex items-center gap-2 uppercase tracking-widest">
                    Portal Digital
                </button>
            </div>
            
            <div class="flex items-center md:hidden">
                <button onclick="toggleMobileMenu()" class="text-slate-600 text-2xl p-2 focus:outline-none"><i class="fa-solid fa-bars-staggered"></i></button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="md:hidden bg-white border-t border-slate-100 shadow-xl">
        <div class="px-4 pt-4 pb-6 space-y-2 flex flex-col">
            <button onclick="switchPage('landing'); toggleMobileMenu()" class="block w-full text-left px-3 py-3 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 uppercase tracking-widest">Beranda</button>
            <button onclick="scrollToSection('statistik'); toggleMobileMenu()" class="block w-full text-left px-3 py-3 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 uppercase tracking-widest">Tentang Sistem</button>
            <button onclick="scrollToSection('potensi'); toggleMobileMenu()" class="block w-full text-left px-3 py-3 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 uppercase tracking-widest">Data & Potensi</button>
            <button onclick="scrollToSection('layanan'); toggleMobileMenu()" class="block w-full text-left px-3 py-3 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 uppercase tracking-widest">Layanan</button>
            
            <a href="{{ route('login') }}" class="block w-full text-left px-3 py-3 rounded-lg text-xs font-bold text-blue-600 hover:bg-blue-50 uppercase tracking-widest">
                <i class="fa-solid fa-user-lock mr-2"></i> Login Petugas
            </a>

            <button onclick="switchPage('dashboard'); toggleMobileMenu()" class="mt-4 w-full bg-blue-600 text-white px-3 py-3 rounded-xl font-bold text-xs uppercase tracking-widest shadow-md">
                Akses Portal Digital
            </button>
        </div>
    </div>
</nav>

    <div class="marquee-wrapper relative h-12 w-full overflow-hidden bg-slate-800 border-b border-slate-700 z-50">
        <div class="relative z-20 flex h-full items-center">
            <div class="animate-marquee px-4">
                <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-white md:text-xs">
                    Digitalisasi Sistem Pembayaran Dinas Kelautan dan Perikanan, Memudahkan Layanan, Transparan, dan Akuntabel. 
                    <span class="mx-4 text-cyan-400 md:mx-8">|</span>
                    Mari Berkontribusi Membangun Daerah demi Kesejahteraan Rakyat dan Kemajuan Ekonomi Sektor Kelautan
                    <span class="mx-4 text-cyan-400 md:mx-8">|</span>
                    Layanan Digital e-Retribusi Daerah: Transparan, Aman, dan Cepat Berbasis Teknologi 4.0.
                    <span class="mx-4 text-cyan-400 md:mx-8">|</span>
                </span>
            </div>
        </div>
    </div>

    <main id="landing-page" class="fade-in">
        
        <section class="relative min-h-[85vh] md:min-h-[90vh] flex items-center overflow-hidden">
            
            <div class="absolute inset-0 z-0">
                <div class="absolute inset-0 bg-cover bg-center bg-no-repeat bg-fixed" 
                     style="background-image: url('{{ asset('asset/dinas.jpg') }}');">
                </div>
                <div class="absolute inset-0 bg-slate-900/40"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full h-full py-16 md:py-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    
                    <div class="text-center lg:text-left order-2 lg:order-1">
                        <div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-blue-300 text-[10px] font-bold uppercase tracking-[0.3em] mb-6 md:mb-8 backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span> e-Retribusi Daerah DKP Maluku 2026
                        </div>
                        <h2 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white mb-6 md:mb-8 leading-[1.2] md:leading-[1.1] tracking-tight drop-shadow-lg">
                            Digitalisasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Sistem Pembayaran Retribusi Daerah</span>
                        </h2>
                        <p class="text-base md:text-lg text-slate-300 mb-8 md:mb-12 max-w-xl mx-auto lg:mx-0 leading-relaxed drop-shadow-md">
                            Transformasi tata kelola retribusi perikanan yang transparan, akuntabel, dan berbasis data untuk mewujudkan Maluku sebagai lumbung ikan nasional.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <button onclick="switchPage('dashboard')" class="bg-blue-600 hover:bg-blue-500 text-white px-8 md:px-10 py-3.5 md:py-4 rounded-2xl font-bold shadow-2xl shadow-blue-600/30 transition transform hover:-translate-y-1 active:scale-95 text-sm md:text-base border border-blue-500">
                                Akses Portal Utama
                            </button>
                            <button onclick="scrollToSection('statistik')" class="bg-white/10 border border-white/20 text-white px-8 md:px-10 py-3.5 md:py-4 rounded-2xl font-bold hover:bg-white/20 transition backdrop-blur-md text-sm md:text-base">
                                Lihat Info Sistem
                            </button>
                        </div>
                    </div>

                    <div class="relative h-[350px] md:h-[550px] w-full flex items-center justify-center order-1 lg:order-2">
                        <div class="infographic-container w-full h-full">
                            
                            <div class="info-slide active" id="hero-slide-1">
                                <div class="float-anim text-center">
                                    <div class="relative inline-block mb-6 md:mb-10">
                                        <svg viewBox="0 0 200 200" class="w-48 h-48 md:w-80 md:h-80 mx-auto drop-shadow-2xl">
                                            <circle cx="100" cy="100" r="90" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="12" />
                                            <circle cx="100" cy="100" r="90" fill="none" stroke="#3b82f6" stroke-width="12" stroke-dasharray="565" stroke-dashoffset="40" class="animate-draw" />
                                        </svg>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                            <span class="text-3xl md:text-5xl font-extrabold text-white drop-shadow-lg">92.4<span class="text-blue-400 text-lg md:text-2xl">%</span></span>
                                        </div>
                                    </div>
                                    <div class="glass-panel p-4 md:p-6 rounded-[1.5rem] md:rounded-[2rem] max-w-[280px] md:max-w-sm mx-auto">
                                        <h4 class="text-blue-300 font-bold uppercase tracking-widest text-[10px] md:text-xs mb-2">Wilayah Perairan</h4>
                                        <p class="text-white text-xs md:text-sm opacity-90 leading-relaxed">Dominasi wilayah laut menjadikan Maluku pusat perikanan strategis Indonesia.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-slide" id="hero-slide-2">
                                <div class="float-anim text-center">
                                    <div class="relative inline-block mb-6 md:mb-10 bg-black/20 p-6 rounded-3xl backdrop-blur-sm border border-white/10">
                                        <div class="flex items-end gap-2 md:gap-3 h-48 md:h-80 pb-2 px-2 border-b border-white/20">
                                            <div class="w-8 md:w-12 bg-blue-500/40 rounded-t-xl h-[40%]"></div>
                                            <div class="w-8 md:w-12 bg-blue-500/60 rounded-t-xl h-[65%]"></div>
                                            <div class="w-8 md:w-12 bg-blue-500 rounded-t-xl h-[95%] shadow-[0_0_15px_rgba(59,130,246,0.5)]"></div>
                                            <div class="w-8 md:w-12 bg-cyan-400 rounded-t-xl h-[80%]"></div>
                                        </div>
                                        <div class="absolute top-4 right-4">
                                            <span class="text-cyan-400 font-bold text-2xl md:text-4xl drop-shadow-md">+24.5<span class="text-sm md:text-xl">%</span></span>
                                        </div>
                                    </div>
                                    <div class="glass-panel p-4 md:p-6 rounded-[1.5rem] md:rounded-[2rem] max-w-[280px] md:max-w-sm mx-auto">
                                        <h4 class="text-cyan-300 font-bold uppercase tracking-widest text-[10px] md:text-xs mb-2">Peningkatan PAD</h4>
                                        <p class="text-white text-xs md:text-sm opacity-90 leading-relaxed">Target kenaikan pendapatan daerah sektor perikanan tahun 2026.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-slide" id="hero-slide-3">
                                <div class="float-anim text-center">
                                    <div class="relative inline-block mb-6 md:mb-10">
                                        <div class="w-48 h-48 md:w-80 md:h-80 mx-auto rounded-full border-2 border-dashed border-white/20 flex items-center justify-center bg-black/20 backdrop-blur-sm">
                                            <div class="w-32 h-32 md:w-48 md:h-48 rounded-full bg-blue-500/20 flex items-center justify-center animate-pulse border border-blue-400/30">
                                                <i class="fa-solid fa-server text-4xl md:text-6xl text-blue-400 drop-shadow-[0_0_10px_rgba(96,165,250,0.8)]"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="glass-panel p-4 md:p-6 rounded-[1.5rem] md:rounded-[2rem] max-w-[280px] md:max-w-sm mx-auto">
                                        <h4 class="text-blue-300 font-bold uppercase tracking-widest text-[10px] md:text-xs mb-2">Integrasi Gateway</h4>
                                        <p class="text-white text-xs md:text-sm opacity-90 leading-relaxed">Sistem terhubung langsung dengan Bank Maluku & QRIS Nasional.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-6 md:bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4 z-20">
                <div class="flex gap-2 bg-black/20 px-3 py-2 rounded-full backdrop-blur-md border border-white/10">
                    <div class="hero-dot w-6 md:w-8 h-1.5 bg-blue-400 rounded-full transition-all duration-500" id="dot-1"></div>
                    <div class="hero-dot w-2 h-1.5 bg-slate-500 rounded-full transition-all duration-500" id="dot-2"></div>
                    <div class="hero-dot w-2 h-1.5 bg-slate-500 rounded-full transition-all duration-500" id="dot-3"></div>
                </div>
            </div>
        </section>

        <section id="statistik" class="py-20 md:py-32 bg-[#f8fafc] relative overflow-hidden">
             <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-12 lg:gap-20 items-center">
                    <div class="lg:w-1/2 w-full">
                        <span class="text-blue-600 font-extrabold tracking-[0.4em] text-[10px] uppercase block mb-4 md:mb-6">Efisiensi Digital</span>
                        <h3 class="text-3xl md:text-4xl font-extrabold text-[#0f172a] mb-6 md:mb-8 leading-tight">Transformasi Pembayaran Retribusi yang Transparan</h3>
                        <p class="text-slate-500 leading-relaxed mb-8 md:mb-10 text-sm md:text-base">
                            e-Retribusi Daerah menghadirkan sistem monitoring real-time yang menjamin setiap rupiah kontribusi Anda tercatat dan digunakan untuk pembangunan infrastruktur kelautan Maluku.
                        </p>
                        <div class="grid grid-cols-2 gap-6 md:gap-8">
                            <div class="flex flex-col">
                                <span class="text-2xl md:text-3xl font-extrabold text-[#0f172a] mb-2" id="val-speed">0<span class="text-blue-600">ms</span></span>
                                <span class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest">Kecepatan Verifikasi</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-2xl md:text-3xl font-extrabold text-[#0f172a] mb-2" id="val-accuracy">0<span class="text-blue-600">%</span></span>
                                <span class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest">Akurasi Data</span>
                            </div>
                        </div>
                    </div>
                    <div class="lg:w-1/2 w-full">
                         <div class="bg-white p-6 md:p-12 rounded-[2.5rem] md:rounded-[3rem] shadow-2xl shadow-blue-900/5 border border-slate-100 relative">
                            <h4 class="text-xs md:text-sm font-extrabold text-[#0f172a] mb-8 md:mb-10 uppercase tracking-widest flex items-center gap-3">
                                <i class="fa-solid fa-bolt-lightning text-blue-600"></i> Tren Efektivitas Digital
                            </h4>
                            <div class="flex items-end gap-2 md:gap-4 h-40 md:h-48 mb-8 md:mb-12 px-2">
                                <div class="flex-1 flex flex-col items-center gap-2 md:gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden"><div class="absolute bottom-0 left-0 w-full bg-blue-900 chart-bar group-hover:bg-blue-600" style="height: 40%"></div></div>
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400">JAN</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 md:gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden"><div class="absolute bottom-0 left-0 w-full bg-blue-800 chart-bar group-hover:bg-blue-600" style="height: 65%"></div></div>
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400">FEB</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 md:gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden"><div class="absolute bottom-0 left-0 w-full bg-blue-700 chart-bar group-hover:bg-blue-600" style="height: 90%"></div></div>
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase text-blue-600">NOW</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 md:gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden"><div class="absolute bottom-0 left-0 w-full bg-slate-300 chart-bar group-hover:bg-blue-400" style="height: 55%"></div></div>
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase">AVG</span>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>
             </div>
        </section>

        <section id="potensi" class="py-20 md:py-32 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12 md:mb-20">
                    <span class="text-blue-600 font-extrabold tracking-[0.3em] text-[10px] uppercase border-b-2 border-blue-600 pb-2">Informasi Strategis</span>
                    <h3 class="text-2xl md:text-4xl font-extrabold text-[#0f172a] mt-6 md:mt-8 leading-tight">Membangun Maluku Sebagai Lumbung Ikan Nasional</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10">
                    <div class="bg-slate-50 p-6 md:p-10 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all group">
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center mb-6 md:mb-8 shadow-lg group-hover:scale-110 transition-transform"><i class="fa-solid fa-map-location-dot text-lg md:text-xl"></i></div>
                        <h4 class="text-lg md:text-xl font-extrabold text-[#0f172a] mb-3 md:mb-4">Gugus Kepulauan</h4>
                        <p class="text-slate-500 text-xs md:text-sm leading-relaxed mb-6 md:mb-8">Terbagi dalam 11 Kabupaten/Kota dengan 1.340 pulau, tantangan logistik diselesaikan dengan sistem digital.</p>
                     </div>
                     <div class="bg-slate-50 p-6 md:p-10 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all group">
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center mb-6 md:mb-8 shadow-lg group-hover:scale-110 transition-transform"><i class="fa-solid fa-fish-fins text-lg md:text-xl"></i></div>
                        <h4 class="text-lg md:text-xl font-extrabold text-[#0f172a] mb-3 md:mb-4">Potensi Perikanan</h4>
                        <p class="text-slate-500 text-xs md:text-sm leading-relaxed mb-6 md:mb-8">WPPNRI 714, 715, dan 718 menyumbang lebih dari 30% potensi perikanan tangkap nasional Indonesia.</p>
                     </div>
                     <div class="bg-slate-50 p-6 md:p-10 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all group">
                        <div class="w-12 h-12 md:w-14 md:h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center mb-6 md:mb-8 shadow-lg group-hover:scale-110 transition-transform"><i class="fa-solid fa-vault text-lg md:text-xl"></i></div>
                        <h4 class="text-lg md:text-xl font-extrabold text-[#0f172a] mb-3 md:mb-4">Efisiensi Transaksi</h4>
                        <p class="text-slate-500 text-xs md:text-sm leading-relaxed mb-6 md:mb-8">Penerapan sistem pembayaran non-tunai meningkatkan akurasi data PAD secara real-time dan transparan.</p>
                     </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="py-20 md:py-32 bg-slate-50">
             <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 md:mb-20 gap-6 md:gap-8">
                    <div class="max-w-xl">
                        <h3 class="text-2xl md:text-3xl font-extrabold text-[#0f172a] leading-tight">Layanan Retribusi Berbasis Digital</h3>
                        <p class="text-slate-500 mt-4 leading-relaxed text-sm md:text-base">Pilih kategori layanan untuk melakukan pendaftaran, pengecekan tagihan, atau pembayaran retribusi resmi.</p>
                    </div>
                    <button onclick="switchPage('dashboard')" class="bg-white border border-slate-200 text-[#0f172a] px-6 md:px-8 py-3 md:py-3.5 rounded-2xl font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-3 text-sm">Portal Layanan <i class="fa-solid fa-arrow-right"></i></button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                    <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-100 hover:border-blue-600/30 transition group cursor-pointer">
                        <i class="fa-solid fa-ship text-3xl text-blue-600 mb-6"></i>
                        <h5 class="font-extrabold text-[#0f172a] mb-2">Izin Kapal (SIPI)</h5>
                        <p class="text-[11px] text-slate-400 leading-relaxed uppercase font-bold mb-4 tracking-widest">Retribusi Izin Tangkap</p>
                        <div class="h-1 w-full bg-slate-50 group-hover:bg-blue-600 transition-colors rounded-full"></div>
                    </div>
                    </div>
             </div>
        </section>
    </main>

    <main id="dashboard-page" class="hidden-section bg-slate-100 min-h-screen pb-20 fade-in">
        <div class="bg-[#0f172a] text-white pb-24 md:pb-32 pt-10 md:pt-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-end gap-6 md:gap-10 relative z-10">
                <div>
                    <h2 class="text-2xl md:text-4xl font-extrabold tracking-tight uppercase">Portal Eksekutif e-Retribusi Daerah</h2>
                    <p class="text-blue-400 mt-2 md:mt-4 font-semibold text-xs md:text-sm">Monitoring Realisasi Pendapatan Sektor Perikanan Maluku - TA 2026</p>
                </div>
                <div class="flex gap-4 w-full md:w-auto">
                    <button onclick="showToast('Memperbarui Dashboard...')" class="flex-1 md:flex-none justify-center bg-blue-600 hover:bg-blue-500 px-6 md:px-8 py-3 rounded-2xl text-[10px] md:text-xs font-extrabold transition-all shadow-xl uppercase tracking-widest flex items-center gap-3"><i class="fa-solid fa-arrows-rotate"></i> Sync Live Data</button>
                    <button onclick="switchPage('landing')" class="bg-white/5 border border-white/10 px-5 py-3 rounded-2xl text-sm hover:bg-red-500/20 transition-all backdrop-blur-md"><i class="fa-solid fa-power-off"></i></button>
                </div>
            </div>
        </div>
        </main>

    <footer class="bg-[#0f172a] text-white py-16 md:py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-20 relative z-10 text-center md:text-left">
            <div>
                <div class="flex items-center justify-center md:justify-start gap-4 mb-6 md:mb-8">
                    <span class="font-extrabold text-xl tracking-tighter uppercase">e-Retribusi Daerah MALUKU</span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed mb-8 md:mb-10 max-w-xs mx-auto md:mx-0">
                    Transformasi digital tata kelola retribusi perikanan untuk kemajuan sektor maritim Provinsi Maluku yang berkelanjutan.
                </p>
            </div>
            <div>
                <h5 class="font-extrabold text-xs uppercase tracking-[0.4em] text-blue-600 mb-6 md:mb-10">Navigasi Utama</h5>
                <ul class="space-y-4 md:space-y-5 text-xs font-bold text-slate-400 uppercase tracking-widest">
                    <li><a href="#" class="hover:text-white transition-colors">Visi & Misi Dinas</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Dasar Hukum Tarif</a></li>
                </ul>
            </div>
            <div>
                <h5 class="font-extrabold text-xs uppercase tracking-[0.4em] text-blue-600 mb-6 md:mb-10">Lokasi Kantor</h5>
                <p class="text-sm font-bold text-slate-400 leading-relaxed mb-6 md:mb-8">Jl. Nona Saar Sopacua, No. 16, Ambon, Maluku - 97116</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-16 md:mt-24 pt-8 border-t border-white/5 text-center">
            <p class="text-[9px] font-extrabold text-slate-700 uppercase tracking-[0.6em]">&copy; 2026 Pemerintah Provinsi Maluku | DKP Digital</p>
        </div>
    </footer>

    <div id="toast-container"></div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.contains('open') ? menu.classList.remove('open') : menu.classList.add('open');
        }

        let activeHeroSlide = 1;
        const totalHeroSlides = 3;
        function rotateHeroSlides() {
            for(let i = 1; i <= totalHeroSlides; i++) {
                const slide = document.getElementById(`hero-slide-${i}`);
                const dot = document.getElementById(`dot-${i}`);
                if(slide) slide.classList.remove('active');
                if(dot) {
                    dot.classList.remove('w-6', 'w-8', 'bg-blue-400');
                    dot.classList.add('w-2', 'bg-slate-500');
                }
            }
            activeHeroSlide = activeHeroSlide >= totalHeroSlides ? 1 : activeHeroSlide + 1;
            const activeSlide = document.getElementById(`hero-slide-${activeHeroSlide}`);
            const activeDot = document.getElementById(`dot-${activeHeroSlide}`);
            if(activeSlide) activeSlide.classList.add('active');
            if(activeDot) {
                activeDot.classList.remove('w-2', 'bg-slate-500');
                activeDot.classList.add('w-6', 'md:w-8', 'bg-blue-400');
            }
        }
        setInterval(rotateHeroSlides, 5000);

        function switchPage(pageId) {
            document.getElementById('landing-page').classList.add('hidden-section');
            document.getElementById('dashboard-page').classList.add('hidden-section');
            const activePage = document.getElementById(pageId + '-page');
            if(activePage) activePage.classList.remove('hidden-section');
            window.scrollTo(0, 0);
            if(pageId === 'dashboard') {
                setTimeout(animateDashboardNumbers, 500);
                showToast("Data Real-time Berhasil Dimuat");
            }
        }

        function scrollToSection(id) {
            switchPage('landing');
            setTimeout(() => {
                const element = document.getElementById(id);
                if (element) {
                    const offset = window.innerWidth < 768 ? 80 : 90;
                    window.scrollTo({ top: element.offsetTop - offset, behavior: 'smooth' });
                    if(id === 'statistik') animateAboutStats();
                }
            }, 100);
        }

        function animateValue(id, start, end, duration, prefix = "", suffix = "") {
            const obj = document.getElementById(id);
            if (!obj) return;
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                obj.innerHTML = prefix + value.toLocaleString('id-ID') + suffix;
                if (progress < 1) window.requestAnimationFrame(step);
            };
            window.requestAnimationFrame(step);
        }

        function animateAboutStats() {
            animateValue("val-speed", 0, 420, 2000, "", "ms");
            animateValue("val-accuracy", 0, 99.9, 2000, "", "%");
        }

        function animateDashboardNumbers() {
            animateValue("stat-realisasi", 0, 9812500000, 2500, "Rp ");
            animateValue("stat-transaksi", 0, 1420, 2000);
            animateValue("stat-izin", 0, 567, 2000);
        }

        function showToast(message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-5 right-5 md:bottom-10 md:right-10 bg-[#0f172a] text-white px-6 py-4 md:px-8 md:py-5 rounded-[2rem] shadow-2xl flex items-center gap-4 z-[200] transform transition-all duration-500 translate-y-20 opacity-0 border border-white/10 backdrop-blur-md';
            toast.innerHTML = `<i class="fa-solid fa-circle-check text-emerald-400 text-lg md:text-xl"></i> <span class="text-[9px] md:text-[10px] font-extrabold uppercase tracking-widest">${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.classList.remove('translate-y-20', 'opacity-0'); }, 100);
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
                setTimeout(() => { if(container.contains(toast)) container.removeChild(toast); }, 500);
            }, 4000);
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) animateAboutStats(); });
        }, { threshold: 0.5 });

        document.addEventListener('DOMContentLoaded', () => {
            switchPage('landing');
            const statsSection = document.getElementById('statistik');
            if(statsSection) observer.observe(statsSection);
        });
    </script>
</body>
</html>