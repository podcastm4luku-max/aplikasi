<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Master Data | DKP Maluku</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maluku: { deep: '#003857', primary: '#004c75', accent: '#0ea5e9' }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-slate-800 font-sans">

<nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
    <div class="container mx-auto px-4 md:px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-maluku-deep rounded-lg flex items-center justify-center text-white">
                <i class="fa-solid fa-server"></i>
            </div>
            <div>
                <h1 class="font-bold text-lg leading-none text-gray-800 uppercase">Administrator Portal</h1>
                <p class="text-[10px] text-gray-500 font-semibold mt-1">Dinas Kelautan & Perikanan Maluku</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <span class="text-xs font-bold text-gray-400 hidden md:inline border-r pr-4 uppercase tracking-widest">Secure Access Only</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-700 transition flex items-center gap-2">
                    <i class="fa-solid fa-power-off"></i> KELUAR SISTEM
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container mx-auto px-4 md:px-6 py-8 pb-20">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition transform group-hover:scale-110">
                <i class="fa-solid fa-money-bill-wave text-5xl text-green-600"></i>
            </div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pendapatan (PAD)</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</h3>
            <div class="mt-2 flex items-center gap-1 text-[10px] text-green-600 font-bold bg-green-50 w-fit px-2 py-1 rounded">
                <i class="fa-solid fa-arrow-up"></i> Realtime
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-10">
                <i class="fa-solid fa-receipt text-5xl text-blue-600"></i>
            </div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Transaksi</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_trx'] }}</h3>
            <p class="text-xs text-gray-400 mt-1">Gabungan Seluruh Layanan</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-10">
                <i class="fa-solid fa-boxes-stacked text-5xl text-orange-600"></i>
            </div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Volume Produk Terjual</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($stats['total_items']) }}</h3>
            <p class="text-xs text-gray-400 mt-1">Unit (Benih/Es/Sewa)</p>
        </div>

        <div class="bg-gradient-to-br from-maluku-deep to-slate-800 p-5 rounded-xl text-white shadow-lg flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold text-white/50 uppercase tracking-wider">Status Server</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    <span class="font-bold tracking-wide">{{ $stats['status'] }}</span>
                </div>
            </div>
            <p class="text-[10px] text-white/40 mt-2 font-mono">Last Sync: {{ $stats['last_update'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden min-h-[600px]">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex bg-gray-200 p-1 rounded-lg overflow-x-auto gap-1">
                <button onclick="switchTab('retributions')" id="btn-retributions" class="px-4 py-2 rounded-md text-xs font-bold shadow-sm transition-all bg-white text-maluku-deep whitespace-nowrap">
                    <i class="fa-solid fa-file-invoice mr-2"></i>Data Retribusi
                </button>
                <button onclick="switchTab('transactions')" id="btn-transactions" class="px-4 py-2 rounded-md text-xs font-bold text-gray-500 hover:text-gray-700 transition-all whitespace-nowrap">
                    <i class="fa-solid fa-receipt mr-2"></i>Transaksi Umum
                </button>
                <button onclick="switchTab('sales')" id="btn-sales" class="px-4 py-2 rounded-md text-xs font-bold text-gray-500 hover:text-gray-700 transition-all whitespace-nowrap">
                    <i class="fa-solid fa-basket-shopping mr-2"></i>Data Penjualan
                </button>
                <button onclick="switchTab('pemanfaatan')" id="btn-pemanfaatan" class="px-4 py-2 rounded-md text-xs font-bold text-gray-500 hover:text-gray-700 transition-all whitespace-nowrap">
                    <i class="fa-solid fa-hand-holding-dollar mr-2"></i>Tarif Pemanfaatan
                </button>
            </div>

            <div class="flex gap-2 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari data..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <button onclick="window.location.reload()" class="bg-white border border-gray-300 text-gray-600 px-3 py-2 rounded-lg hover:bg-gray-100 transition" title="Refresh Data">
                    <i class="fa-solid fa-rotate-right"></i>
                </button>
            </div>
        </div>

        <div id="view-retributions" class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="p-4 border-b">Invoice Code</th>
                        <th class="p-4 border-b">Tanggal</th>
                        <th class="p-4 border-b">Pembayar</th>
                        <th class="p-4 border-b text-right">Total</th>
                        <th class="p-4 border-b text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-retributions" class="text-sm text-gray-700 divide-y divide-gray-100"></tbody>
            </table>
        </div>

        <div id="view-transactions" class="w-full overflow-x-auto hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-blue-50 text-blue-800 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="p-4 border-b">Invoice Code</th>
                        <th class="p-4 border-b">Tanggal</th>
                        <th class="p-4 border-b">Customer</th>
                        <th class="p-4 border-b text-right">Total</th>
                        <th class="p-4 border-b text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-transactions" class="text-sm text-gray-700 divide-y divide-gray-100"></tbody>
            </table>
        </div>

        <div id="view-sales" class="w-full overflow-x-auto hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-orange-50 text-orange-800 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="p-4 border-b">Kode Invoice</th>
                        <th class="p-4 border-b">Tanggal</th>
                        <th class="p-4 border-b">Pembayar</th>
                        <th class="p-4 border-b text-right">Total</th>
                        <th class="p-4 border-b text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-sales" class="text-sm text-gray-700 divide-y divide-gray-100"></tbody>
            </table>
        </div>

        <div id="view-pemanfaatan" class="w-full overflow-x-auto hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-emerald-50 text-emerald-800 uppercase text-[11px] font-bold">
                    <tr>
                        <th class="p-4 border-b">Kode Trx</th>
                        <th class="p-4 border-b">Tanggal</th>
                        <th class="p-4 border-b">Nama</th>
                        <th class="p-4 border-b text-right">Total</th>
                        <th class="p-4 border-b text-center">Status</th>
                    </tr>
                </thead>
                <tbody id="tbody-pemanfaatan" class="text-sm text-gray-700 divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</main>

<script>
    const formatRupiah = (num) => new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', minimumFractionDigits:0}).format(num);

    async function loadMasterData() {
        const sections = ['retributions', 'transactions', 'sales', 'pemanfaatan'];
        sections.forEach(s => document.getElementById(`tbody-${s}`).innerHTML = '<tr><td colspan="5" class="p-4 text-center">Memuat data...</td></tr>');

        try {
            const response = await fetch('/api/public/all-data');
            const result = await response.json();
            const d = result.data;

            const render = (id, data, template) => {
                const el = document.getElementById(id);
                el.innerHTML = data && data.length ? data.map(template).join('') : '<tr><td colspan="5" class="p-4 text-center text-gray-400">Data Kosong</td></tr>';
            };

            // Render 1: Retribusi
            render('tbody-retributions', d.retributions, i => `
                <tr class="hover:bg-slate-50">
                    <td class="p-4 font-mono text-xs font-bold text-maluku-deep">${i.id}</td>
                    <td class="p-4 text-xs">${i.date}</td>
                    <td class="p-4 font-bold">${i.name}</td>
                    <td class="p-4 text-right font-bold">${formatRupiah(i.total)}</td>
                    <td class="p-4 text-center"><span class="px-2 py-1 rounded text-[10px] border font-bold uppercase ${i.status === 'paid' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200'}">${i.status}</span></td>
                </tr>`);

            // Render 2: Transactions
            render('tbody-transactions', d.transactions, i => `
                <tr class="hover:bg-blue-50/30">
                    <td class="p-4 font-mono text-xs font-bold text-blue-600">${i.id}</td>
                    <td class="p-4 text-xs">${i.date}</td>
                    <td class="p-4 font-bold">${i.name}</td>
                    <td class="p-4 text-right font-bold">${formatRupiah(i.total)}</td>
                    <td class="p-4 text-center"><span class="px-2 py-1 rounded text-[10px] border font-bold uppercase ${i.status === 'paid' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200'}">${i.status}</span></td>
                </tr>`);

            // Render 3: Penjualan
            render('tbody-sales', d.penjualan, i => `
                <tr class="hover:bg-orange-50/30">
                    <td class="p-4 font-mono text-xs font-bold text-orange-600">${i.id}</td>
                    <td class="p-4 text-xs">${i.date}</td>
                    <td class="p-4 font-bold">${i.name}</td>
                    <td class="p-4 text-right font-bold">${formatRupiah(i.total)}</td>
                    <td class="p-4 text-center"><span class="px-2 py-1 rounded text-[10px] border font-bold uppercase ${i.status === 'paid' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200'}">${i.status}</span></td>
                </tr>`);

            // Render 4: Tarif Pemanfaatan
            render('tbody-pemanfaatan', d.pemanfaatan, i => `
                <tr class="hover:bg-emerald-50/30">
                    <td class="p-4 font-mono text-xs font-bold text-emerald-600">${i.id}</td>
                    <td class="p-4 text-xs">${i.date}</td>
                    <td class="p-4 font-bold">${i.name}</td>
                    <td class="p-4 text-right font-bold">${formatRupiah(i.total)}</td>
                    <td class="p-4 text-center"><span class="px-2 py-1 rounded text-[10px] border font-bold uppercase ${i.status === 'paid' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200'}">${i.status}</span></td>
                </tr>`);

        } catch (error) {
            console.error(error);
        }
    }

    function switchTab(target) {
        const tabs = ['retributions', 'transactions', 'sales', 'pemanfaatan'];
        tabs.forEach(t => {
            document.getElementById(`view-${t}`).classList.toggle('hidden', t !== target);
            const btn = document.getElementById(`btn-${t}`);
            btn.className = t === target 
                ? "px-4 py-2 rounded-md text-xs font-bold shadow-sm transition-all bg-white text-maluku-deep" 
                : "px-4 py-2 rounded-md text-xs font-bold text-gray-500 hover:text-gray-700 transition-all";
        });
    }

    function filterTable() {
        const input = document.getElementById("searchInput").value.toUpperCase();
        const activeTab = ['retributions', 'transactions', 'sales', 'pemanfaatan'].find(t => !document.getElementById(`view-${t}`).classList.contains('hidden'));
        const rows = document.getElementById(`tbody-${activeTab}`).getElementsByTagName("tr");
        for (let row of rows) {
            row.style.display = row.textContent.toUpperCase().includes(input) ? "" : "none";
        }
    }

    document.addEventListener('DOMContentLoaded', loadMasterData);
</script>
</body>
</html>