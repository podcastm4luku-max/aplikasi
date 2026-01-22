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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,600&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maluku: { deep: '#003857', primary: '#004c75', light: '#3282b8', accent: '#0ea5e9', gold: '#f59e0b' },
                        cyber: { dark: '#0f172a', panel: '#1e293b', neon: '#00ff9d', alert: '#ef4444', info: '#3b82f6' }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'], serif: ['Playfair Display', 'serif'], mono: ['JetBrains Mono', 'monospace'] },
                    animation: { 'float': 'float 6s ease-in-out infinite', 'ken-burns': 'kenBurns 25s ease-in-out infinite alternate', 'fade-in-up': 'fadeInUp 0.8s ease-out forwards', 'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite', 'marquee': 'marquee 25s linear infinite', 'scanline': 'scanline 8s linear infinite', 'flash-red': 'flashRed 1s infinite' },
                    keyframes: {
                        marquee: { '0%': { transform: 'translateX(100%)' }, '100%': { transform: 'translateX(-100%)' } },
                        float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                        kenBurns: { '0%': { transform: 'scale(1) translate(0, 0)' }, '100%': { transform: 'scale(1.15) translate(-1%, -1%)' } },
                        fadeInUp: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        scanline: { '0%': { transform: 'translateY(-100%)' }, '100%': { transform: 'translateY(100%)' } },
                        flashRed: { '0%, 100%': { backgroundColor: 'rgba(220, 38, 38, 0.1)' }, '50%': { backgroundColor: 'rgba(220, 38, 38, 0.4)' } }
                    }
                }
            }
        }
    </script>

    <style>
        body { scroll-behavior: smooth; overflow-x: hidden; } /* Mencegah scroll horizontal body */
        .fade-in { animation: fadeIn 0.6s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #004c75; border-radius: 4px; }
        .glass-card { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .selected-method { border-color: #0ea5e9 !important; background-color: #f0f9ff !important; box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.4); transform: translateY(-2px); }
        .payment-option { transition: all 0.2s ease; }
        .modal-overlay { background-color: rgba(0, 0, 0, 0.7); backdrop-filter: blur(4px); }
        #toast-container { position: fixed; top: 1rem; right: 1rem; left: 1rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem; pointer-events: none; }
        #toast-container > div { pointer-events: auto; }
        @media (min-width: 768px) { #toast-container { left: auto; width: auto; min-width: 300px; } }
        .toast { padding: 1rem; border-radius: 0.5rem; background: white; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border-left: 4px solid; display: flex; align-items: center; gap: 0.75rem; animation: slideIn 0.3s ease-out; font-size: 0.875rem; font-weight: 600; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .live-dot { height: 10px; width: 10px; background-color: #22c55e; border-radius: 50%; display: inline-block; animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; }
        @keyframes pulse-ring { 0% { transform: scale(0.33); opacity: 1; } 80%, 100% { transform: scale(2); opacity: 0; } }
        .page-loader { position: fixed; inset: 0; background: white; z-index: 99999; display: flex; justify-content: center; align-items: center; transition: opacity 0.5s ease; }
        .scanline-container { overflow: hidden; position: relative; }
        .scanline-bar { position: absolute; width: 100%; height: 2px; background: rgba(0, 255, 157, 0.5); box-shadow: 0 0 4px rgba(0, 255, 157, 0.8); animation: scanline 3s linear infinite; }
        .blinking-cursor::after { content: '_'; animation: blink 1s step-end infinite; }
        @keyframes blink { 50% { opacity: 0; } }
        .shield-animate { animation: shieldPulse 2s infinite; }
        @keyframes shieldPulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.8; } 100% { transform: scale(1); opacity: 1; } }
        .sop-active { animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both; transform: translate3d(0, 0, 0); backface-visibility: hidden; perspective: 1000px; }
        @keyframes shake { 10%, 90% { transform: translate3d(-1px, 0, 0); } 20%, 80% { transform: translate3d(2px, 0, 0); } 30%, 50%, 70% { transform: translate3d(-4px, 0, 0); } 40%, 60% { transform: translate3d(4px, 0, 0); } }
        
        /* Tambahan Transisi Mobile Menu */
        #mobile-menu { transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out; }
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
                <span class="mx-2 font-bold text-cyan-200">Digitalisasi Sistem Pembayaran DKP Maluku</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Layanan Retribusi Online 24 Jam</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Transparan & Akuntabel</span>
            </div>
        </div>
    </div>

    <main id="app-content" class="flex-grow relative overflow-x-hidden">
        
        <div id="adminLoginModal" class="hidden fixed inset-0 z-[100] modal-overlay flex items-center justify-center p-4">
            <div class="bg-slate-900 rounded-xl shadow-2xl w-full max-w-xs md:max-w-sm border border-cyan-500/30 overflow-hidden">
                <div class="bg-slate-950 p-6 text-center border-b border-cyan-900/50">
                    <div class="w-16 h-16 bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500 shadow-[0_0_15px_rgba(239,68,68,0.5)] border border-red-900/50">
                        <i class="fa-solid fa-user-shield text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white tracking-widest">RESTRICTED</h3>
                    <p class="text-xs text-cyan-500/70 mt-2 font-mono">Security Clearance Required</p>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-slate-400 mb-1.5 font-mono">ACCESS CODE</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-cyan-600"><i class="fa-solid fa-key"></i></span>
                            <input type="password" id="adminPassword" placeholder="root password..." class="w-full pl-10 px-3 py-2.5 bg-slate-950 border border-slate-700 text-white rounded-lg text-sm focus:ring-1 focus:ring-cyan-500 outline-none font-mono tracking-widest" onkeyup="if(event.key === 'Enter') verifyAdmin()">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="closeAdminLogin()" class="px-3 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-lg transition text-xs font-mono">CANCEL</button>
                        <button onclick="verifyAdmin()" class="px-3 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow-lg flex justify-center items-center gap-2 transition text-xs font-mono">ENTER</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="hackAlertModal" class="hidden fixed inset-0 z-[200] bg-red-950/90 backdrop-blur-md flex items-center justify-center p-4 font-mono overflow-y-auto">
            <div class="bg-black border-4 border-red-600 w-full max-w-3xl shadow-[0_0_50px_rgba(220,38,38,0.8)] relative overflow-hidden sop-active my-auto">
                <div class="absolute top-0 left-0 w-full h-1 bg-red-500 z-10 animate-scanline"></div>
                <div class="absolute inset-0 bg-red-600/10 animate-flash-red pointer-events-none"></div>
                <div class="bg-red-700 text-white px-4 md:px-6 py-4 font-bold text-lg md:text-2xl flex flex-col md:flex-row justify-between items-start md:items-center relative z-20 gap-2">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation animate-pulse"></i> SECURITY BREACH</span>
                    <span class="text-xs bg-black/30 px-2 py-1 rounded border border-white/20">ERR: 0x99_CRITICAL</span>
                </div>
                <div class="p-4 md:p-8 text-red-500 relative z-20 bg-black/90">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                        <div class="border-b md:border-b-0 md:border-r border-red-900 pb-4 md:pb-0 md:pr-8">
                            <h3 class="text-white font-bold mb-4 text-sm md:text-lg border-b border-red-800 pb-2"><i class="fa-solid fa-robot"></i> SOP PROTOCOL</h3>
                            <ul class="space-y-3 text-xs md:text-sm" id="sop-list">
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-1"><span class="w-5 h-5 flex items-center justify-center border border-red-500 rounded bg-red-900/20 text-[10px]">1</span><span>LOCK API</span><i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-1"></i><i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-1"></i></li>
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-2"><span class="w-5 h-5 flex items-center justify-center border border-red-500 rounded bg-red-900/20 text-[10px]">2</span><span>KILL SESSIONS</span><i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-2"></i><i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-2"></i></li>
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-3"><span class="w-5 h-5 flex items-center justify-center border border-red-500 rounded bg-red-900/20 text-[10px]">3</span><span>TRACE IP</span><i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-3"></i><i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-3"></i></li>
                            </ul>
                        </div>
                        <div class="flex flex-col">
                            <h3 class="text-white font-bold mb-4 text-sm md:text-lg border-b border-red-800 pb-2"><i class="fa-solid fa-terminal"></i> LOGS</h3>
                            <div class="bg-red-950/30 p-3 border border-red-900 rounded text-[10px] md:text-xs font-mono h-32 overflow-y-auto mb-4" id="threat-log">
                                <div class="text-red-400">> [SYSTEM] IDS TRIGGERED</div>
                                <div class="text-red-300">> [SCAN] PACKET SIGNATURE...</div>
                            </div>
                            <div class="mt-auto">
                                <div class="text-[10px] text-red-400 mb-1 uppercase">Lockdown Progress</div>
                                <div class="w-full bg-red-900/30 h-2 rounded-full overflow-hidden border border-red-800"><div id="lockdown-bar" class="h-full bg-red-600 w-0 transition-all duration-300"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 border-t border-red-900 pt-4 flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="text-[10px] md:text-xs text-red-400 animate-pulse font-bold text-center md:text-left">⚠️ AUTOMATED DEFENSE ACTIVE</div>
                        <button onclick="resolveThreat()" id="resolveBtn" class="w-full md:w-auto bg-red-600 hover:bg-red-500 text-white px-6 py-3 font-bold border border-red-400 transition uppercase text-xs md:text-sm disabled:opacity-50" disabled><i class="fa-solid fa-power-off mr-2"></i> REBOOT SYSTEM</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="confirmationModal" class="hidden fixed inset-0 z-[100] modal-overlay flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm animate-[fadeIn_0.3s_ease-out] overflow-hidden my-auto">
                <div class="bg-maluku-deep p-5 text-center border-b border-maluku-primary">
                    <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-3 text-white"><i class="fa-solid fa-shield-halved text-2xl"></i></div>
                    <h3 class="text-lg font-bold text-white">Verifikasi Transaksi</h3>
                    <p class="text-xs text-cyan-200 mt-1">Kode OTP dikirim ke nomor terdaftar.</p>
                </div>
                <div class="p-5">
                    <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 mb-4 text-xs space-y-2">
                        <div class="flex justify-between border-b border-gray-200 pb-2"><span class="text-gray-500">Nama:</span><span class="font-bold text-gray-800 text-right truncate max-w-[150px]" id="modalNama">-</span></div>
                        <div class="flex justify-between pt-1"><span class="text-gray-500">Total:</span><span class="font-bold text-maluku-deep text-base" id="modalTotal">Rp 0</span></div>
                        <div class="flex justify-between pt-1"><span class="text-gray-500">No. HP:</span><span class="font-bold text-gray-800" id="modalHp">-</span></div>
                    </div>
                    <div class="mb-4 bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <label class="block text-xs font-bold text-blue-800 mb-1">Kode OTP</label>
                        <div class="flex gap-2">
                            <input type="text" id="otpInput" maxlength="6" inputmode="numeric" placeholder="1234xx" class="w-full px-3 py-2 border border-blue-200 rounded text-center font-mono font-bold tracking-widest focus:ring-2 focus:ring-blue-500 outline-none text-gray-700">
                            <button onclick="kirimUlangOTP()" id="btnResendOTP" class="whitespace-nowrap px-3 py-2 bg-white border border-blue-200 text-blue-600 text-[10px] font-bold rounded hover:bg-blue-50 transition">Kirim</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="tutupModal()" class="px-3 py-2.5 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg text-xs">Batal</button>
                        <button onclick="prosesVerifikasi()" class="px-3 py-2.5 bg-green-600 text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 text-xs hover:bg-green-700"><i class="fa-solid fa-check-double"></i> Bayar</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="landing-page" class="fade-in">
            <section class="relative min-h-[90vh] md:min-h-screen flex items-center justify-center overflow-hidden bg-slate-900 pb-10 pt-20 md:py-0">
                <div class="absolute inset-0 z-0"><img src="https://images.unsplash.com/photo-1534701937266-5c33ca548364?q=80&w=2000&auto=format&fit=crop" alt="Laut Maluku" class="w-full h-full object-cover animate-ken-burns opacity-60"></div>
                <div class="absolute inset-0 z-10 bg-gradient-to-t md:bg-gradient-to-r from-maluku-deep/95 via-maluku-deep/80 to-transparent"></div>
                
                <div class="relative z-20 container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                    <div class="text-white space-y-4 md:space-y-6 lg:pl-4 text-center md:text-left mt-8 md:mt-0">
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-3 py-1 rounded-full border border-white/20 animate-fade-in-up mx-auto md:mx-0">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span><span class="text-[10px] md:text-xs font-bold tracking-widest uppercase text-cyan-300">Sistem Resmi Provinsi</span>
                        </div>
                        <h1 class="animate-fade-in-up" style="animation-delay: 0.1s;">
                            <span class="block text-3xl sm:text-4xl md:text-6xl lg:text-7xl font-serif font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-100 via-white to-cyan-200 mb-2 drop-shadow-md">Maluku Maju,</span>
                            <span class="block text-lg sm:text-xl md:text-3xl lg:text-4xl font-sans font-light text-slate-200 leading-tight">Optimalisasi Pendapatan</span>
                            <span class="block text-lg sm:text-xl md:text-3xl lg:text-4xl font-sans font-semibold text-cyan-400 mt-1">untuk Kesejahteraan</span>
                        </h1>
                        <p class="text-sm md:text-lg text-gray-200 font-light max-w-xl leading-relaxed mx-auto md:mx-0 md:border-l-4 border-cyan-500 md:pl-4 animate-fade-in-up" style="animation-delay: 0.2s;">Platform digital terintegrasi untuk pengelolaan retribusi perikanan yang transparan dan akuntabel.</p>
                        <div class="flex flex-col sm:flex-row gap-4 pt-4 animate-fade-in-up justify-center md:justify-start" style="animation-delay: 0.3s;">
                            <button onclick="showPage('dashboard')" class="px-6 py-3 md:px-8 md:py-4 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-bold shadow-lg shadow-cyan-500/30 transition transform hover:-translate-y-1 flex items-center justify-center gap-3 text-sm md:text-base w-full sm:w-auto"><span>Bayar Sekarang</span><i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </div>
                    
                    <div class="block relative animate-fade-in-up px-4 md:px-0" style="animation-delay: 0.4s;">
                        <div class="glass-card rounded-2xl p-5 md:p-6 relative animate-float shadow-2xl max-w-md mx-auto">
                            <div class="flex justify-between items-center mb-6 border-b border-white/10 pb-4">
                                <div><h3 class="text-white font-bold text-sm md:text-lg">Status Retribusi</h3><p class="text-cyan-200 text-[10px] md:text-xs">Realtime • <span id="clock" class="font-mono">...</span></p></div>
                                <div class="w-8 h-8 md:w-10 md:h-10 bg-cyan-500 rounded-lg flex items-center justify-center text-white shadow-lg"><i class="fa-solid fa-chart-pie text-sm md:text-base"></i></div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 md:gap-4 mb-4">
                                <div class="bg-white/5 p-3 md:p-4 rounded-xl border border-white/10"><div class="text-[10px] text-gray-400 uppercase mb-1">Target PAD</div><div class="text-xl md:text-2xl font-bold text-white">85%</div><div class="w-full bg-white/10 h-1 mt-2 rounded-full overflow-hidden"><div class="bg-green-400 h-full w-[85%]"></div></div></div>
                                <div class="bg-white/5 p-3 md:p-4 rounded-xl border border-white/10"><div class="text-[10px] text-gray-400 uppercase mb-1">Transaksi Hari Ini</div><div class="text-xl md:text-2xl font-bold text-white" id="heroTransaksiCount">124</div><div class="text-[10px] text-green-400 mt-1 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> +12.5%</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div id="dashboard-page" class="hidden fade-in p-4 md:p-8 bg-gray-100 min-h-screen">
            <div class="container mx-auto max-w-6xl">
                <div class="mb-6 md:mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                    <div><h2 class="text-xl md:text-2xl font-bold text-gray-800">Dashboard Retribusi</h2><p class="text-xs md:text-sm text-gray-500">Kelola dan bayar tagihan Anda.</p></div>
                    <div class="bg-white px-3 py-1.5 rounded-lg shadow-sm text-xs border border-gray-200 w-full md:w-auto text-center md:text-left"><span class="text-gray-500">Tanggal:</span> <span class="font-bold text-maluku-deep" id="currentDateDisplay"></span></div>
                </div>

                <div id="stats-container" class="hidden grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6 md:mb-8">
                    <div class="bg-white p-3 md:p-4 rounded-xl shadow-sm border-l-4 border-blue-500"><p class="text-[10px] text-gray-500 uppercase">Total Pendapatan</p><div class="text-sm md:text-2xl font-bold text-gray-800" id="statsTotalTransaksi">Rp 0</div></div>
                    <div class="bg-white p-3 md:p-4 rounded-xl shadow-sm border-l-4 border-cyan-500"><p class="text-[10px] text-gray-500 uppercase">Progres</p><div class="text-sm md:text-2xl font-bold text-gray-800" id="statsPersentasePendapatan">0%</div></div>
                    <div class="bg-white p-3 md:p-4 rounded-xl shadow-sm border-l-4 border-green-500"><p class="text-[10px] text-gray-500 uppercase">Transaksi</p><div class="text-sm md:text-2xl font-bold text-gray-800" id="statsJumlahTransaksi">0</div></div>
                    <div class="bg-white p-3 md:p-4 rounded-xl shadow-sm border-l-4 border-yellow-500"><p class="text-[10px] text-gray-500 uppercase">Pending</p><div class="text-sm md:text-2xl font-bold text-gray-800" id="statsTagihanAktif">0</div></div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    <div class="bg-maluku-deep px-4 md:px-6 py-3 md:py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-base md:text-lg font-bold text-white"><i class="fa-solid fa-calculator mr-2"></i> Hitung & Bayar</h3>
                        <div class="text-cyan-200 text-[10px] bg-white/10 px-2 py-1 rounded">Publik</div>
                    </div>
                    <div class="p-4 md:p-6">
                        <div class="mb-6 md:mb-8">
                            <h4 class="font-bold text-xs md:text-sm text-gray-500 uppercase tracking-wide mb-3 md:mb-4 border-b pb-2">1. Identitas Pembayar</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama / Perusahaan <span class="text-red-500">*</span></label>
                                    <div class="relative"><span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-user"></i></span><input type="text" id="namaPembayar" placeholder="Masukkan nama..." class="w-full pl-9 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">No. HP (WhatsApp) <span class="text-red-500">*</span></label>
                                    <div class="relative"><span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-mobile-screen"></i></span><input type="tel" id="hpPembayar" placeholder="08xxxxxxxxxx" inputmode="numeric" class="w-full pl-9 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat</label>
                                    <div class="relative"><span class="absolute inset-y-0 left-0 pl-3 pt-3 text-gray-400"><i class="fa-solid fa-location-dot"></i></span><textarea id="alamatPembayar" rows="2" placeholder="Alamat lengkap..." class="w-full pl-9 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none"></textarea></div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-6 md:mb-8">
                            <h4 class="font-bold text-xs md:text-sm text-gray-500 uppercase tracking-wide mb-3 md:mb-4 border-b pb-2">2. Rincian Layanan</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 mb-4 bg-gray-50 p-3 md:p-4 rounded-lg border border-gray-200 items-end">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Layanan</label>
                                    <select id="jenisLayanan" onchange="hitungEstimasi()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs md:text-sm bg-white focus:border-cyan-500 outline-none">
                                        <option value="" selected>-- Pilih Layanan --</option>
                                        <optgroup label="PARKIR KHUSUS">
                                            <option value="3000">Motor (Rp 3.000)</option>
                                            <option value="5000">Mobil (Rp 5.000)</option>
                                        </optgroup>
                                        <optgroup label="KAPAL PERIKANAN">
                                            <option value="750">Jasa Tambat</option>
                                            <option value="200">Jasa Labuh</option>
                                        </optgroup>
                                        <optgroup label="LAINNYA">
                                            <option value="1000">Es Balok (/kg)</option>
                                            <option value="40000">Air Bersih (/m3)</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Volume</label>
                                    <input type="number" id="volumeItem" oninput="hitungEstimasi()" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-center">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Subtotal</label>
                                    <input type="text" id="estimasiSubtotal" value="Rp 0" class="w-full px-3 py-2 border border-gray-200 bg-gray-100 rounded-lg text-sm font-bold text-maluku-deep" readonly>
                                </div>
                                <div class="md:col-span-2">
                                    <button onclick="tambahItem()" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg text-sm flex justify-center items-center gap-2"><i class="fa-solid fa-plus"></i> Tambah</button>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full text-sm text-left whitespace-nowrap md:whitespace-normal">
                                    <thead class="bg-gray-100 text-gray-600 font-bold uppercase text-xs">
                                        <tr>
                                            <th class="p-3 w-1/2">Uraian</th>
                                            <th class="p-3 text-right">Subtotal</th>
                                            <th class="p-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabelKeranjang" class="bg-white text-gray-700 divide-y divide-gray-100">
                                        <tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic text-xs">Keranjang kosong.</td></tr>
                                    </tbody>
                                    <tfoot class="bg-maluku-deep text-white font-bold">
                                        <tr>
                                            <td class="p-3 text-right uppercase text-xs tracking-wider">Total:</td>
                                            <td class="p-3 text-right text-base md:text-lg text-cyan-300" id="grandTotal">Rp 0</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="pt-2">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 items-end">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">ID Transaksi</label>
                                    <div class="relative"><input type="text" id="kodeTransaksi" placeholder="Auto-generated..." class="w-full pl-8 px-3 py-3 border border-gray-200 rounded-lg bg-gray-50 font-mono text-maluku-deep font-bold text-xs" readonly><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fa-solid fa-hashtag"></i></div></div>
                                </div>
                                <button onclick="tampilkanMetodeBayar()" class="w-full bg-maluku-deep hover:bg-[#003857] text-white font-bold py-3 rounded-lg shadow-lg flex justify-center items-center gap-2 transition text-sm">Pilih Pembayaran <i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <div id="paymentMethodSection" class="hidden border-t border-gray-200 bg-slate-50 p-4 md:p-6 animate-[fadeIn_0.5s_ease-out]">
                        <h4 class="font-bold text-base text-gray-800 mb-4 flex items-center gap-2"><i class="fa-regular fa-credit-card text-maluku-deep"></i> Metode Pembayaran</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="bg-white p-3 md:p-4 rounded-lg border border-gray-200 shadow-sm">
                                <h5 class="font-bold text-[10px] text-gray-500 uppercase mb-3">Transfer Virtual Account</h5>
                                <div class="space-y-2">
                                    <div onclick="selectBank(this, 'maluku')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-blue-900 rounded flex items-center justify-center text-white text-[10px] font-bold">BPD</div>
                                            <span class="font-bold text-gray-700 text-xs md:text-sm">Bank Maluku</span>
                                        </div>
                                        <i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white p-3 md:p-4 rounded-lg border border-gray-200 shadow-sm flex flex-col">
                                <h5 class="font-bold text-[10px] text-gray-500 uppercase mb-3">QRIS</h5>
                                <div onclick="selectQRIS(this)" class="payment-option flex-1 w-full border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 transition p-4 md:p-6 group">
                                    <i class="fa-solid fa-qrcode text-4xl md:text-5xl text-gray-300 group-hover:text-maluku-deep transition mb-2"></i>
                                    <div class="text-gray-500 group-hover:text-maluku-deep font-bold text-xs transition">Generate QR</div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="detailPembayaran" class="hidden mt-6 p-4 md:p-6 bg-yellow-50 border border-yellow-200 rounded-lg text-center shadow-sm relative overflow-hidden">
                            <button onclick="tutupDetailPembayaran()" class="absolute top-2 right-2 text-yellow-600 hover:bg-yellow-100 rounded-full w-8 h-8 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-300 to-yellow-500"></div>
                            <div id="paymentInfoContent" class="hidden">
                                <p class="text-xs md:text-sm text-yellow-800 font-bold mb-2">Nomor Virtual Account</p>
                                <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-6 inline-block mb-4 w-full md:w-auto shadow-inner">
                                    <div id="nomorVA" class="flex flex-col items-center justify-center"></div>
                                </div>
                                <div class="w-full md:w-auto mx-auto">
                                    <button onclick="cekStatusManual()" class="w-full md:w-auto px-6 py-3 bg-maluku-deep hover:bg-[#003857] text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 transition text-sm"><i class="fa-solid fa-rotate"></i> Cek Status</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="hasilPencarian" class="hidden mt-8 bg-white rounded-xl overflow-hidden shadow-xl animate-[fadeIn_0.5s_ease-out] relative">
                    <button onclick="tutupHasilPencarian()" class="absolute top-3 right-3 text-white hover:text-gray-200 z-20"><i class="fa-solid fa-xmark text-xl"></i></button>
                    <div class="bg-green-600 text-white p-5 md:p-6 text-center">
                        <i class="fa-solid fa-circle-check text-4xl md:text-6xl mb-2 animate-bounce"></i>
                        <h4 class="font-bold text-lg md:text-2xl">SUKSES</h4>
                        <p class="text-green-100 text-xs md:text-sm">Pembayaran diterima.</p>
                    </div>
                    <div class="p-4 md:p-6">
                        <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                            <div class="flex-1 space-y-4">
                                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-sm">
                                    <div class="grid grid-cols-2 gap-2 md:gap-4">
                                        <p class="text-gray-500 text-xs">Nama:</p><p class="font-bold text-right md:text-left" id="receiptName">-</p>
                                        <p class="text-gray-500 text-xs">Total:</p><p class="font-bold text-maluku-deep text-right md:text-left" id="receiptTotal">-</p>
                                    </div>
                                </div>
                                <button onclick="downloadBukti()" class="w-full border-2 border-maluku-deep text-maluku-deep font-bold py-3 rounded-lg flex justify-center items-center gap-2 text-sm"><i class="fa-solid fa-file-pdf"></i> Unduh PDF</button>
                            </div>
                            <div class="flex-1">
                                <div id="cloudStatusContainer" class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex flex-col items-center text-center">
                                    <i class="fa-solid fa-cloud-arrow-up text-blue-600 text-2xl mb-2"></i>
                                    <h5 id="cloudTitle" class="text-xs font-bold text-blue-900">Sinkronisasi</h5>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 mt-2 mb-1 overflow-hidden"><div id="cloudProgressBar" class="bg-blue-600 h-full w-[5%] transition-all duration-1000"></div></div>
                                    <p id="cloudText" class="text-[10px] text-blue-700">Connecting...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="analytics-section" class="hidden mt-8 md:mt-12 fade-in">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4 border-l-4 border-maluku-deep pl-4">Statistik</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <div class="bg-white p-4 rounded-xl shadow-sm h-64 relative"><canvas id="lineChart"></canvas></div>
                        <div class="bg-white p-4 rounded-xl shadow-sm h-64 relative flex justify-center"><canvas id="doughnutChart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>

        <div id="security-page" class="hidden fade-in min-h-screen bg-slate-900 text-slate-300 font-mono">
            <div class="bg-slate-950 border-b border-cyan-900/50 py-2 px-4 md:px-6 flex justify-between items-center text-[10px] md:text-xs sticky top-[60px] md:top-0 z-40">
                <div class="flex gap-2 md:gap-4 overflow-x-auto">
                    <div class="flex items-center gap-1 text-green-400 whitespace-nowrap"><span class="live-dot bg-green-500"></span> SECURE</div>
                    <div class="flex items-center gap-1 text-cyan-400 whitespace-nowrap hidden sm:flex"><i class="fa-solid fa-shield-halved"></i> FIREWALL</div>
                </div>
                <div class="text-red-500 font-bold">ROOT</div>
            </div>

            <div class="p-4 md:p-6 container mx-auto max-w-7xl">
                <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-end border-b border-cyan-900/30 pb-4 gap-2">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight"><i class="fa-solid fa-user-secret text-cyan-500 mr-2"></i> SECURITY OPS</h2>
                        <p class="text-xs text-cyan-600 mt-1 uppercase">Pusat Keamanan & Validasi</p>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-[10px] text-slate-500">UPTIME</div>
                        <div class="text-lg font-bold text-white font-mono">99.98%</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-1 space-y-4 md:space-y-6">
                        <div class="bg-slate-800/50 border border-cyan-900/50 rounded-lg p-1 relative overflow-hidden group">
                            <div class="absolute top-0 left-0 w-full h-1 bg-cyan-500/50 z-10 animate-scanline"></div>
                            <div class="bg-slate-950 p-4 rounded flex flex-col items-center justify-center h-48 md:h-64 relative">
                                <i class="fa-solid fa-qrcode text-6xl md:text-8xl text-cyan-900 opacity-50 mb-2"></i>
                                <div class="text-cyan-400 font-bold text-xs tracking-widest animate-pulse">MONITORING</div>
                            </div>
                        </div>
                        <button onclick="simulateHack()" class="w-full bg-red-900/30 border border-red-800 text-red-400 hover:bg-red-800 p-3 rounded font-bold text-xs md:text-sm flex items-center justify-center gap-2 transition"><i class="fa-solid fa-bug"></i> SIMULATE ATTACK</button>
                    </div>

                    <div class="lg:col-span-2 space-y-4 md:space-y-6">
                         <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-4 relative h-64 md:h-[400px]">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-white font-bold text-xs"><i class="fa-solid fa-globe text-cyan-500 mr-2"></i> THREAT MAP</h3>
                                <span class="px-2 py-0.5 bg-green-500/10 text-green-400 text-[10px] rounded border border-green-500/20" id="threatStatusBadge">SAFE</span>
                            </div>
                            <div class="relative w-full h-full pb-8">
                                <canvas id="securityChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-black rounded-lg border border-slate-800 p-3 font-mono text-[10px] md:text-xs h-48 md:h-[250px] overflow-hidden flex flex-col shadow-inner">
                            <div class="flex items-center justify-between mb-2 text-slate-500 border-b border-slate-800 pb-1">
                                <span>/var/log/syslog</span>
                                <span class="flex gap-1"><div class="w-2 h-2 rounded-full bg-red-500"></div><div class="w-2 h-2 rounded-full bg-yellow-500"></div></span>
                            </div>
                            <div id="security-logs" class="terminal-scroll overflow-y-auto flex-grow space-y-1 text-green-500/80">
                                <div>> SYSTEM_INIT... [OK]</div>
                                <div>> FIREWALL_RULES_LOADED... [OK]</div>
                            </div>
                            <div class="mt-1 text-cyan-500 blinking-cursor">> _</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-maluku-deep text-white py-6 md:py-10 border-t border-cyan-800 mt-auto">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4"><h3 class="font-bold text-base md:text-lg leading-none">DKP PROVINSI MALUKU</h3><p class="text-xs text-cyan-200 mt-1">Maju, Mandiri, Berkeadilan</p></div>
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
    let securityChart = null;

    // --- SETUP AWAL ---
    document.addEventListener('DOMContentLoaded', () => {
        const dateDisplay = document.getElementById('currentDateDisplay');
        if(dateDisplay) {
            dateDisplay.innerText = new Date().toLocaleDateString('id-ID', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' });
        }
        setTimeout(() => document.getElementById('pageLoader').classList.add('opacity-0'), 800);
        setTimeout(() => document.getElementById('pageLoader').classList.add('hidden'), 1300);
        
        // Init Security Chart dummy for visual
        initSecurityChart();
    });

    const formatRupiah = (num) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);

    // --- NAVIGASI MOBILE (FUNGSI BARU) ---
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }

    // --- LOGIKA KERANJANG ---
    function hitungEstimasi() {
        const h = parseInt(document.getElementById('jenisLayanan').value) || 0;
        const v = parseInt(document.getElementById('volumeItem').value) || 0;
        document.getElementById('estimasiSubtotal').value = formatRupiah(h * v);
    }

    function tambahItem() {
        const select = document.getElementById('jenisLayanan');
        const nama = select.options[select.selectedIndex].text;
        const harga = parseInt(select.value);
        const volume = parseInt(document.getElementById('volumeItem').value);

        if(!harga) { showToast("Pilih layanan dulu"); return; }
        if(!volume || volume < 1) { showToast("Volume tidak valid"); return; }

        if(!document.getElementById('kodeTransaksi').value) {
            const r = Math.floor(Math.random() * 9000) + 1000;
            document.getElementById('kodeTransaksi').value = `INV/DKP/${new Date().getFullYear()}/${r}`;
        }

        keranjang.push({ nama, harga, volume, total: harga * volume });
        renderTabel();
        select.value = ""; document.getElementById('volumeItem').value = 1; document.getElementById('estimasiSubtotal').value = "Rp 0";
    }

    function renderTabel() {
        const tbody = document.getElementById('tabelKeranjang');
        tbody.innerHTML = "";
        let gt = 0;
        if(keranjang.length === 0) {
            tbody.innerHTML = `<tr id="emptyRow"><td colspan="3" class="p-4 text-center text-gray-400 italic text-xs">Belum ada item</td></tr>`;
        } else {
            keranjang.forEach((item, i) => {
                gt += item.total;
                // Truncate name for mobile if too long
                let displayName = item.nama;
                if(window.innerWidth < 640 && displayName.length > 20) displayName = displayName.substring(0, 20) + '...';

                tbody.innerHTML += `
                    <tr class="border-b text-xs md:text-sm">
                        <td class="p-3">${displayName} <div class="text-[10px] text-gray-500 md:hidden">x${item.volume}</div><span class="hidden md:inline text-gray-500 text-xs">x${item.volume}</span></td>
                        <td class="p-3 text-right">${formatRupiah(item.total)}</td>
                        <td class="p-3 text-center"><button onclick="hapusItem(${i})" class="text-red-500 p-1"><i class="fa-solid fa-trash"></i></button></td>
                    </tr>`;
            });
        }
        currentGrandTotal = gt;
        document.getElementById('grandTotal').innerText = formatRupiah(gt);
    }

    function hapusItem(i) { keranjang.splice(i, 1); renderTabel(); }

    // --- UI NAVIGATION ---
    function showPage(pageId) {
        document.getElementById('landing-page').classList.add('hidden');
        document.getElementById('dashboard-page').classList.add('hidden');
        document.getElementById('security-page').classList.add('hidden');
        
        document.getElementById('pageId' + '-page' ? pageId + '-page' : 'landing-page').classList.remove('hidden');
        if(pageId == 'dashboard') {
             document.getElementById('dashboard-page').classList.remove('hidden');
             document.getElementById('stats-container').classList.remove('hidden');
             document.getElementById('stats-container').classList.add('grid');
        } else if (pageId == 'security') {
             document.getElementById('security-page').classList.remove('hidden');
        } else {
             document.getElementById('landing-page').classList.remove('hidden');
        }
        window.scrollTo(0,0);
    }

    function showToast(message, type = 'error') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        let borderClass = type === 'success' ? 'border-green-500' : 'border-red-500';
        toast.className = `toast ${borderClass}`;
        toast.innerHTML = `<span class="text-xs md:text-sm">${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }

    function tampilkanMetodeBayar() {
        if(keranjang.length === 0) { showToast("Keranjang kosong"); return; }
        document.getElementById('paymentMethodSection').classList.remove('hidden');
        // Scroll slightly down
        setTimeout(() => document.getElementById('paymentMethodSection').scrollIntoView({behavior: 'smooth', block: 'start'}), 100);
    }

    function selectBank(el, bank) {
        document.querySelectorAll('.payment-option').forEach(e => e.classList.remove('selected-method', 'border-cyan-500'));
        el.classList.add('selected-method', 'border-cyan-500');
        selectedPaymentMethod = bank === 'maluku' ? 'Bank Maluku' : 'BRI';
        
        const va = bank === 'maluku' ? "7701 7777 777" : "002 7777 777";
        const html = `<div class="text-2xl md:text-3xl font-mono font-bold text-maluku-deep tracking-widest text-center">${va}</div>`;
        
        document.getElementById('detailPembayaran').classList.remove('hidden');
        document.getElementById('paymentInfoContent').classList.remove('hidden');
        document.getElementById('nomorVA').innerHTML = html;
    }

    function selectQRIS(el) {
        // Simple toggle for UI demo
        selectBank(el, 'qris-dummy'); 
        document.getElementById('nomorVA').innerHTML = '<i class="fa-solid fa-qrcode text-6xl"></i><div class="text-xs mt-2">Scan QR Code</div>';
    }

    function cekStatusManual() { tampilkanKonfirmasiModal(); }
    function tutupDetailPembayaran() { document.getElementById('detailPembayaran').classList.add('hidden'); }
    function tutupModal() { document.getElementById('confirmationModal').classList.add('hidden'); }

    // --- OTP & PAYMENT LOGIC ---
    function tampilkanKonfirmasiModal() {
        const nama = document.getElementById('namaPembayar').value;
        const hp = document.getElementById('hpPembayar').value;
        if(!nama || !hp) { showToast("Lengkapi Nama & No HP", "error"); document.getElementById('namaPembayar').focus(); return; }

        document.getElementById('modalNama').innerText = nama;
        document.getElementById('modalTotal').innerText = formatRupiah(currentGrandTotal);
        document.getElementById('modalHp').innerText = hp;
        
        document.getElementById('otpInput').value = ''; 
        document.getElementById('confirmationModal').classList.remove('hidden');
    }

    function kirimUlangOTP() {
        const btn = document.getElementById('btnResendOTP');
        const input = document.getElementById('otpInput');
        btn.disabled = true; btn.innerText = "...";
        setTimeout(() => {
            const code = Math.floor(1000 + Math.random() * 9000);
            btn.innerText = "Terkirim";
            showToast(`OTP Debug: ${code}`, "success"); // Show OTP in toast for demo
            setTimeout(() => { input.value = code; }, 500);
        }, 1000);
    }

    async function prosesVerifikasi() {
        const otp = document.getElementById('otpInput').value;
        if(otp.length < 4) { showToast("Masukkan OTP", "error"); return; }
        
        tutupModal();
        document.getElementById('paymentMethodSection').classList.add('hidden');
        
        // Show Receipt UI
        document.getElementById('hasilPencarian').classList.remove('hidden');
        document.getElementById('hasilPencarian').scrollIntoView({behavior: 'smooth'});
        
        document.getElementById('receiptName').innerText = document.getElementById('namaPembayar').value;
        document.getElementById('receiptTotal').innerText = formatRupiah(currentGrandTotal);

        const bar = document.getElementById('cloudProgressBar');
        const title = document.getElementById('cloudTitle');
        const text = document.getElementById('cloudText');
        
        bar.style.width = "40%";
        title.innerText = "Menghubungkan Database...";

        // Simulate Network Request
        setTimeout(() => {
            bar.style.width = "100%";
            bar.classList.remove('bg-blue-600');
            bar.classList.add('bg-green-600');
            title.innerText = "TERSIMPAN";
            text.innerText = "Data aman di server.";
            
            document.getElementById('analytics-section').classList.remove('hidden');
            initCharts();
        }, 2000);
    }

    function initCharts() {
        const ctx1 = document.getElementById('lineChart');
        if(ctx1 && !myLineChart) {
            myLineChart = new Chart(ctx1, { 
                type: 'line', 
                data: { labels: ['Jan','Feb','Mar','Apr'], datasets: [{label: 'Pendapatan', data: [10, 25, 40, 55], borderColor: '#004c75', tension: 0.4}] },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
        
        const ctx2 = document.getElementById('doughnutChart');
        if(ctx2 && !myDoughnutChart) {
            myDoughnutChart = new Chart(ctx2, { 
                type: 'doughnut', 
                data: { labels: ['Parkir','Kapal','Lainnya'], datasets: [{data: [30, 50, 20], backgroundColor: ['#3282b8', '#003857', '#0ea5e9']}] },
                options: { responsive: true, maintainAspectRatio: false } 
            });
        }
    }

    function initSecurityChart() {
         const ctx = document.getElementById('securityChart');
         if(ctx) {
             securityChart = new Chart(ctx, {
                 type: 'line',
                 data: {
                     labels: Array.from({length: 20}, (_, i) => i),
                     datasets: [{
                         label: 'Network Traffic',
                         data: Array.from({length: 20}, () => Math.floor(Math.random() * 50)),
                         borderColor: '#0ea5e9',
                         borderWidth: 1,
                         pointRadius: 0,
                         fill: true,
                         backgroundColor: 'rgba(14, 165, 233, 0.1)'
                     }]
                 },
                 options: {
                     responsive: true,
                     maintainAspectRatio: false,
                     plugins: { legend: { display: false } },
                     scales: { x: { display: false }, y: { display: false, min: 0, max: 100 } },
                     animation: false
                 }
             });
             // Fake realtime update
             setInterval(() => {
                 if(document.getElementById('security-page').classList.contains('hidden')) return;
                 const data = securityChart.data.datasets[0].data;
                 data.shift();
                 data.push(Math.floor(Math.random() * 50) + (Math.random() > 0.9 ? 30 : 0)); // Occasional spike
                 securityChart.update('none');
             }, 1000);
         }
    }

    function downloadBukti() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.setFontSize(16);
        doc.text("BUKTI PEMBAYARAN RETRIBUSI", 105, 20, null, null, "center");
        doc.setFontSize(12);
        doc.text(`Nama: ${document.getElementById('namaPembayar').value}`, 20, 40);
        doc.text(`Total: ${formatRupiah(currentGrandTotal)}`, 20, 50);
        doc.text(`ID: ${document.getElementById('kodeTransaksi').value}`, 20, 60);
        doc.text("LUNAS", 105, 80, null, null, "center");
        doc.save("Bukti-Retribusi.pdf");
    }
    
    function tutupHasilPencarian() { location.reload(); }
    
    // --- SECURITY DEMO ---
    function showAdminLogin() { document.getElementById('adminLoginModal').classList.remove('hidden'); }
    function closeAdminLogin() { document.getElementById('adminLoginModal').classList.add('hidden'); }
    function verifyAdmin() { 
        if(document.getElementById('adminPassword').value === 'admin123') {
            closeAdminLogin(); showPage('security');
        } else { showToast("ACCESS DENIED", "error"); }
    }
    function resolveThreat() { location.reload(); }
    function simulateHack() { document.getElementById('hackAlertModal').classList.remove('hidden'); setTimeout(()=>document.getElementById('resolveBtn').disabled=false, 3000); }
</script>
   
</body>
</html>