<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin Dashboard - Vinz Mini Soccer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/vinz-core.js"></script>
    <style>
        html { -webkit-text-size-adjust: 100%; }
        /* 16px mencegah iOS memperbesar layar otomatis saat input difokuskan (HP & tablet) */
        @media (max-width: 1023px) { input, select, textarea { font-size: 16px !important; } }
        #toast-container { top: calc(1rem + env(safe-area-inset-top, 0px)); }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Toast Container -->
    <div id="toast-container" class="fixed inset-x-0 sm:inset-x-auto sm:right-4 z-[60] flex flex-col gap-2 sm:max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <div class="flex h-[100dvh] overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex-col hidden lg:flex shrink-0">
            <div class="p-5 border-b border-slate-800 flex items-center space-x-3">
                <div class="bg-emerald-500 p-2 rounded-lg text-white font-bold"><i class="fa-solid fa-futbol text-xl"></i></div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">Vinz Admin</h1>
                    <p class="text-xs text-slate-400">Mini Soccer Management</p>
                </div>
            </div>
            <nav id="side-nav" class="flex-1 p-4 space-y-2 text-sm overflow-y-auto"></nav>
            <div class="p-4 border-t border-slate-800 space-y-2">
                <a href="index.php?url=home" target="_blank" class="flex items-center justify-center space-x-2 w-full py-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs font-semibold text-slate-200 transition">
                    <i class="fa-solid fa-external-link"></i><span>Buka Website Klien</span>
                </a>
                <a href="index.php?url=admin&logout=1" class="flex items-center justify-center space-x-2 w-full py-2.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white rounded-lg text-xs font-semibold transition">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Logout Admin</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto min-w-0">
            <!-- Header -->
            <header class="bg-white border-b h-16 flex items-center justify-between px-4 sm:px-6 shadow-sm shrink-0">
                <div class="flex items-center space-x-4 min-w-0">
                    <span class="text-base sm:text-lg font-bold text-slate-800 truncate" id="page-title">Dashboard Utama</span>
                </div>
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <span class="hidden sm:inline text-xs bg-emerald-100 text-emerald-800 font-bold px-3 py-1 rounded-full"><i class="fa-solid fa-circle text-[8px] mr-1 text-emerald-500 animate-pulse"></i> Sistem Online</span>
                    <a href="index.php?url=admin&logout=1" class="lg:hidden text-xs font-bold text-red-600 py-2">Logout</a>
                    <div class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold">A</div>
                </div>
            </header>

            <!-- Mobile nav -->
            <div id="mobile-nav" class="lg:hidden flex gap-2 overflow-x-auto px-3 sm:px-4 py-2 bg-white border-b shrink-0 sticky top-0 z-20"></div>

            <!-- Dynamic Content Area -->
            <main class="p-4 sm:p-6">

                <!-- ============ TAB 1: DASHBOARD UTAMA ============ -->
                <div id="tab-dashboard" class="space-y-6">
                    <div class="bg-white p-4 rounded-2xl border shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-slate-800">Ringkasan & Jadwal Lapangan</p>
                            <p class="text-xs text-slate-500">Pilih tanggal untuk melihat jadwal hari tersebut (hanya lihat)</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <input type="date" id="dash-date" onchange="setDashDate(this.value)" class="p-2.5 border rounded-xl text-xs font-semibold focus:outline-none focus:border-emerald-500">
                            <button onclick="setDashDate(VinzCore.todayIso())" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-bold text-slate-700">Hari Ini</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white p-5 rounded-2xl border shadow-sm">
                            <p class="text-xs text-slate-500 font-medium" id="kpi-rev-label">Pendapatan</p>
                            <h3 class="text-2xl font-black text-slate-800 mt-1" id="kpi-rev">Rp 0</h3>
                            <span class="text-xs text-slate-400 mt-2 inline-block">Uang masuk (DP + lunas)</span>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border shadow-sm">
                            <p class="text-xs text-slate-500 font-medium">Total Booking</p>
                            <h3 class="text-2xl font-black text-slate-800 mt-1" id="kpi-sessions">0 Sesi</h3>
                            <span class="text-xs text-slate-400 mt-2 inline-block" id="kpi-sessions-sub">Lapangan Utama</span>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border shadow-sm">
                            <p class="text-xs text-slate-500 font-medium">Menunggu Pelunasan (DP)</p>
                            <h3 class="text-2xl font-black text-amber-600 mt-1" id="kpi-dp">0 Pesanan</h3>
                            <span class="text-xs text-amber-600 font-semibold mt-2 inline-block" id="kpi-dp-sub">Tidak ada tagihan tersisa</span>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border shadow-sm">
                            <p class="text-xs text-slate-500 font-medium" id="kpi-month-label">Total Bulan Ini</p>
                            <h3 class="text-2xl font-black text-slate-800 mt-1" id="kpi-month">Rp 0</h3>
                            <span class="text-xs text-emerald-600 font-semibold mt-2 inline-block">Akumulasi bulan berjalan</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="bg-white p-4 sm:p-6 rounded-2xl border shadow-sm lg:col-span-2 min-w-0">
                            <h4 class="font-bold text-slate-800 mb-4 text-sm sm:text-base">Grafik Pendapatan Mingguan</h4>
                            <div class="relative h-56 sm:h-64"><canvas id="revenueChart" class="w-full"></canvas></div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl border shadow-sm flex flex-col">
                            <h4 class="font-bold text-slate-800 mb-1">Okupansi Sesi</h4>
                            <p class="text-xs text-slate-400 mb-4" id="occ-date">-</p>
                            <div class="space-y-4 flex-1" id="occ-list"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-bold text-slate-800">Jadwal Lapangan <span class="text-slate-400 font-medium" id="dash-sched-date"></span></h4>
                            <span class="text-[11px] font-bold text-slate-500 bg-slate-200 px-2.5 py-1 rounded-full"><i class="fa-solid fa-eye mr-1"></i> Hanya lihat</span>
                        </div>
                        <div id="dash-schedule"></div>
                    </div>
                </div>

                <!-- ============ TAB 2: KELOLA PESANAN ============ -->
                <div id="tab-bookings" class="hidden space-y-6">
                    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-slate-800">Pesanan per Hari</h3>
                                <p class="text-xs text-slate-500">Diurutkan berdasarkan jam main. Pesanan DP bisa dikonfirmasi lunas; pesanan lunas terkunci.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="date" id="book-date" onchange="setBookDate(this.value)" class="p-2.5 border rounded-xl text-xs font-semibold focus:outline-none focus:border-emerald-500">
                                <button onclick="setBookDate(VinzCore.todayIso())" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-bold text-slate-700">Hari Ini</button>
                                <button onclick="renderBookings()" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-bold text-slate-700"><i class="fa-solid fa-rotate mr-1"></i> Refresh</button>
                            </div>
                        </div>
                        <div class="px-5 py-3 bg-slate-50 border-b text-xs font-semibold text-slate-600" id="book-date-label">-</div>
                        <div class="hidden xl:block overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 border-b">
                                        <th class="p-4 font-semibold">Jam</th>
                                        <th class="p-4 font-semibold">Kode / Tim</th>
                                        <th class="p-4 font-semibold">Layanan Tambahan</th>
                                        <th class="p-4 font-semibold">Tagihan</th>
                                        <th class="p-4 font-semibold">Status Pembayaran</th>
                                        <th class="p-4 font-semibold text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-bookings-tbody" class="divide-y text-slate-700"></tbody>
                            </table>
                        </div>
                        <div id="admin-bookings-cards" class="xl:hidden grid grid-cols-1 md:grid-cols-2 bg-white"></div>
                    </div>
                </div>

                <!-- ============ TAB 3: JADWAL & LAPANGAN (HARI INI) ============ -->
                <div id="tab-schedule" class="hidden space-y-4">
                    <div class="bg-white p-5 rounded-2xl border shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-800">Jadwal Hari Ini <span class="text-slate-400 font-medium" id="sched-today-label"></span></h3>
                            <p class="text-xs text-slate-500">Urut per sesi (pagi, sore, malam). Jam yang sudah terlewat otomatis hilang.</p>
                        </div>
                        <div class="flex items-center gap-3 text-[11px] font-bold">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Lunas</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> DP</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span> Kosong</span>
                        </div>
                    </div>
                    <div id="today-schedule"></div>
                </div>

                <!-- ============ TAB 4: INPUT PESANAN MANUAL ============ -->
                <div id="tab-manual" class="hidden">
                    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
                        <div class="xl:col-span-2 bg-white p-6 rounded-2xl border shadow-sm space-y-5">
                            <div>
                                <h3 class="font-bold text-slate-800">Input Pesanan Manual</h3>
                                <p class="text-xs text-slate-500">Untuk booking via WhatsApp / datang langsung. Pilih tipe pelanggan di bawah.</p>
                            </div>

                            <div class="inline-flex p-1 bg-slate-100 rounded-xl text-xs">
                                <button type="button" id="mtype-daily" onclick="setManualType('daily')" class="px-4 py-2 rounded-lg font-bold bg-white text-emerald-700 shadow-sm">Harian</button>
                                <button type="button" id="mtype-member" onclick="setManualType('member')" class="px-4 py-2 rounded-lg font-semibold text-slate-600">Member</button>
                            </div>

                            <!-- Harian -->
                            <div id="m-daily-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase mb-1">Nama Tim / Pemesan <span class="text-red-500">*</span></label>
                                    <input type="text" id="m-name" placeholder="Contoh: PERSIB LEGEND FC" class="w-full p-3 border rounded-xl uppercase focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase mb-1">No. WhatsApp</label>
                                    <input type="tel" id="m-phone" placeholder="81234567890" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500">
                                </div>
                            </div>

                            <!-- Member -->
                            <div id="m-member-fields" class="hidden text-xs space-y-3">
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase mb-1">Pilih Member <span class="text-red-500">*</span></label>
                                    <select id="m-member" onchange="renderManual()" class="w-full p-3 border rounded-xl bg-white font-semibold focus:outline-none focus:border-emerald-500"></select>
                                </div>
                                <div id="m-member-info"></div>
                            </div>

                            <!-- Jadwal -->
                            <div class="text-xs">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block font-bold text-slate-700 uppercase">Jadwal & Layanan Tambahan</label>
                                    <button type="button" onclick="manualAddRow()" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-lg"><i class="fa-solid fa-plus mr-1"></i> Tambah Jadwal</button>
                                </div>
                                <div id="m-rows" class="space-y-3"></div>
                            </div>

                            <!-- Pembayaran -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase mb-1">Status Pembayaran</label>
                                    <div class="inline-flex p-1 bg-slate-100 rounded-xl w-full">
                                        <button type="button" id="mscheme-full" onclick="setManualScheme('full')" class="flex-1 px-3 py-2 rounded-lg font-bold bg-white text-emerald-700 shadow-sm">Lunas</button>
                                        <button type="button" id="mscheme-dp" onclick="setManualScheme('dp')" class="flex-1 px-3 py-2 rounded-lg font-semibold text-slate-600">DP 50%</button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase mb-1">Metode Pembayaran</label>
                                    <select id="m-method" class="w-full p-3 border rounded-xl bg-white font-semibold focus:outline-none focus:border-emerald-500">
                                        <option value="Cash">Cash</option>
                                        <option value="Transfer">Transfer</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan -->
                        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden xl:sticky xl:top-4">
                            <div class="bg-slate-900 text-white px-5 py-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ringkasan Pesanan</p>
                                <p class="text-sm font-bold mt-0.5" id="m-sum-type">Harian</p>
                            </div>
                            <div class="p-5 space-y-2 text-xs">
                                <div class="flex justify-between text-slate-600"><span>Sewa Lapangan</span><span class="font-semibold text-slate-800" id="m-sum-field">Rp 0</span></div>
                                <div class="flex justify-between text-slate-600"><span>Layanan Tambahan</span><span class="font-semibold text-slate-800" id="m-sum-addon">Rp 0</span></div>
                                <div id="m-sum-disc-row" class="hidden flex justify-between text-slate-600"><span id="m-sum-disc-label">Diskon Member</span><span class="font-semibold text-emerald-600" id="m-sum-disc">- Rp 0</span></div>
                                <div class="pt-3 border-t border-dashed flex justify-between items-baseline">
                                    <span class="font-bold text-slate-900 text-sm">Total Harga</span>
                                    <span class="text-xl font-black text-emerald-600" id="m-sum-total">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-slate-600"><span id="m-sum-pay-label">Dibayar sekarang</span><span class="font-bold text-slate-800" id="m-sum-pay">Rp 0</span></div>
                                <div id="m-sum-rem-row" class="hidden flex justify-between text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-2.5"><span>Sisa pelunasan</span><span class="font-bold" id="m-sum-rem">Rp 0</span></div>
                                <div id="m-warn" class="text-[11px] text-red-600 font-semibold space-y-1"></div>
                                <button type="button" onclick="submitManual()" class="w-full mt-2 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition">Simpan Pesanan</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ TAB 5: MEMBER ============ -->
                <div id="tab-members" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border shadow-sm">
                        <h3 class="font-bold text-slate-800 mb-1">Tambah Member Baru</h3>
                        <p class="text-xs text-slate-500 mb-4">Member mendapat diskon dan bisa input hingga 4 jadwal per bulan.</p>
                        <form onsubmit="event.preventDefault(); addMemberFromForm();" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3 text-xs items-end">
                            <div><label class="block font-bold text-slate-700 uppercase mb-1">Nama *</label><input type="text" id="mem-name" required class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500"></div>
                            <div><label class="block font-bold text-slate-700 uppercase mb-1">No. WhatsApp *</label><input type="tel" id="mem-phone" required placeholder="81234567890" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500"></div>
                            <div><label class="block font-bold text-slate-700 uppercase mb-1">Nama Tim</label><input type="text" id="mem-team" class="w-full p-3 border rounded-xl uppercase focus:outline-none focus:border-emerald-500"></div>
                            <div><label class="block font-bold text-slate-700 uppercase mb-1">Email</label><input type="email" id="mem-email" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500"></div>
                            <button type="submit" class="py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl sm:col-span-2 xl:col-span-1">+ Tambah Member</button>
                        </form>
                    </div>
                    <div id="members-list" class="grid grid-cols-1 xl:grid-cols-2 gap-6"></div>
                </div>

                <!-- ============ TAB 6: KEUANGAN ============ -->
                <div id="tab-finance" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border shadow-sm">
                        <h3 class="font-bold text-slate-800 mb-1">Rekapitulasi Keuangan & Transaksi</h3>
                        <p class="text-xs text-slate-500 mb-6">Akumulasi seluruh pesanan tercatat: sewa lapangan, layanan tambahan, dan diskon member.</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4" id="fin-cards"></div>
                        <button onclick="downloadRecap()" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg"><i class="fa-solid fa-download mr-2"></i> Unduh Rekap Excel</button>
                    </div>
                </div>

                <!-- ============ TAB 7: PENGATURAN TARIF ============ -->
                <div id="tab-settings" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border shadow-sm max-w-xl">
                        <h3 class="font-bold text-slate-800 mb-4">Pengaturan Tarif Lapangan & Diskon Member</h3>
                        <form onsubmit="event.preventDefault(); saveRates();" class="space-y-4 text-xs">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Tarif Sesi Pagi / Siang, 06:00 - 15:00 (Per Jam)</label>
                                <input type="number" id="rate-morning" min="0" step="5000" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500 font-semibold">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Tarif Sesi Sore, 15:00 - 18:00 (Per Jam)</label>
                                <input type="number" id="rate-afternoon" min="0" step="5000" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500 font-semibold">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Tarif Sesi Malam / Prime Time, 18:00 - 24:00 (Per Jam)</label>
                                <input type="number" id="rate-night" min="0" step="5000" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500 font-semibold">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Diskon Member (%) dari total harga</label>
                                <input type="number" id="rate-discount" min="0" max="100" step="1" class="w-full p-3 border rounded-xl focus:outline-none focus:border-emerald-500 font-semibold">
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl">Simpan Perubahan</button>
                        </form>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border shadow-sm max-w-xl">
                        <h3 class="font-bold text-slate-800 mb-1">Data Simulasi</h3>
                        <p class="text-xs text-slate-500 mb-4">Mengembalikan semua pesanan, member, dan tarif ke data contoh awal.</p>
                        <button onclick="resetDemoData()" class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-xs font-bold text-gray-700"><i class="fa-solid fa-rotate-left mr-1.5"></i> Reset Data Simulasi</button>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LUNAS -->
    <div id="pay-modal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full max-h-[90dvh] overflow-y-auto p-5 sm:p-6 shadow-2xl">
            <div class="flex items-start justify-between pb-3 border-b border-gray-100 mb-4">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900">Konfirmasi Pelunasan</h3>
                    <p id="pay-info" class="text-xs text-emerald-600 font-semibold mt-0.5">-</p>
                </div>
                <button onclick="closePayModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800 flex justify-between mb-4">
                <span>Sisa yang dilunasi</span><span id="pay-remaining" class="font-extrabold">Rp 0</span>
            </div>
            <p class="text-xs font-bold text-slate-700 uppercase mb-2">Pembayaran lewat</p>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <button type="button" id="pay-via-Cash" onclick="choosePayVia('Cash')" class="p-4 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-center transition">
                    <i class="fa-solid fa-money-bill-wave text-xl text-emerald-600"></i>
                    <span class="block text-sm font-bold text-slate-900 mt-1">Cash</span>
                </button>
                <button type="button" id="pay-via-Website" onclick="choosePayVia('Website')" class="p-4 rounded-xl border-2 border-gray-200 hover:border-gray-300 text-center transition">
                    <i class="fa-solid fa-globe text-xl text-sky-600"></i>
                    <span class="block text-sm font-bold text-slate-900 mt-1">Website</span>
                </button>
            </div>
            <p class="text-[11px] text-slate-400 mb-4"><i class="fa-solid fa-lock mr-1"></i> Setelah dikonfirmasi lunas, status tidak dapat diubah lagi.</p>
            <div class="flex gap-2">
                <button type="button" onclick="closePayModal()" class="flex-1 py-3 rounded-xl border border-gray-300 font-bold text-xs text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="button" id="pay-submit" onclick="submitPayConfirm()" disabled class="flex-1 py-3 rounded-xl bg-gray-200 text-gray-400 font-bold text-xs cursor-not-allowed">Konfirmasi Lunas</button>
            </div>
        </div>
    </div>

    <!-- MODAL RESCHEDULE -->
    <div id="resched-modal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full max-h-[90dvh] overflow-y-auto p-5 sm:p-6 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900">Ubah Jadwal (Reschedule)</h3>
                    <p id="resched-info" class="text-xs text-emerald-600 font-semibold mt-0.5">-</p>
                </div>
                <button onclick="closeReschedModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <form onsubmit="event.preventDefault(); saveReschedule();" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Jadwal yang diubah</label>
                    <select id="resched-slot" onchange="reschedFillFromSlot()" class="w-full p-3 rounded-xl border border-gray-300 bg-white font-semibold"></select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Tanggal Baru</label>
                    <input type="date" id="resched-date" onchange="reschedRenderHours()" class="w-full p-3 rounded-xl border border-gray-300 font-semibold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Jam Baru</label>
                    <select id="resched-hour" class="w-full p-3 rounded-xl border border-gray-300 bg-white font-semibold"></select>
                    <p class="text-[11px] text-slate-400 mt-1">Hanya jam yang masih kosong yang ditampilkan. Total tagihan tidak berubah.</p>
                </div>
                <div class="pt-2 flex gap-2">
                    <button type="button" onclick="closeReschedModal()" class="flex-1 py-3 rounded-xl border border-gray-300 font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-sm">Simpan Jadwal Baru</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const C = VinzCore;
        const { esc, rupiah: fmt } = C;

        // ---------- Navigasi ----------
        const TABS = [
            { id: 'dashboard', label: 'Dashboard Utama',       icon: 'fa-chart-pie',      title: 'Dashboard Utama' },
            { id: 'bookings',  label: 'Kelola Pesanan',        icon: 'fa-calendar-check', title: 'Kelola Pesanan' },
            { id: 'schedule',  label: 'Jadwal & Lapangan',     icon: 'fa-clock',          title: 'Jadwal & Lapangan (Hari Ini)' },
            { id: 'manual',    label: 'Input Pesanan Manual',  icon: 'fa-pen-to-square',  title: 'Input Pesanan Manual' },
            { id: 'members',   label: 'Member',                icon: 'fa-users',          title: 'Member & Reschedule' },
            { id: 'finance',   label: 'Keuangan & Laporan',    icon: 'fa-wallet',         title: 'Keuangan & Laporan' },
            { id: 'settings',  label: 'Pengaturan Tarif',      icon: 'fa-gear',           title: 'Pengaturan Tarif' }
        ];
        let currentTab = 'dashboard';

        function buildNav() {
            document.getElementById('side-nav').innerHTML = TABS.map(t => `
                <a href="#" onclick="switchTab('${t.id}'); return false;" id="nav-${t.id}" class="flex items-center space-x-3 p-3 rounded-xl text-slate-300 hover:bg-slate-800 transition">
                    <i class="fa-solid ${t.icon} w-5"></i><span>${t.label}</span>
                </a>`).join('');
            document.getElementById('mobile-nav').innerHTML = TABS.map(t => `
                <button onclick="switchTab('${t.id}')" id="mnav-${t.id}" class="shrink-0 px-3 py-2.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 whitespace-nowrap">
                    <i class="fa-solid ${t.icon} mr-1"></i>${t.label}
                </button>`).join('');
        }

        function switchTab(tabId) {
            currentTab = tabId;
            TABS.forEach(t => {
                document.getElementById('tab-' + t.id).classList.toggle('hidden', t.id !== tabId);
                const nav = document.getElementById('nav-' + t.id);
                const on = t.id === tabId;
                nav.className = 'flex items-center space-x-3 p-3 rounded-xl transition ' + (on ? 'bg-emerald-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800');
                document.getElementById('mnav-' + t.id).className = 'shrink-0 px-3 py-2.5 rounded-lg text-xs font-bold whitespace-nowrap ' + (on ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600');
            });
            document.getElementById('page-title').innerText = (TABS.find(t => t.id === tabId) || {}).title || 'Admin Panel';
            renderTab(tabId);
            const mn = document.getElementById('mnav-' + tabId);
            if (mn && mn.scrollIntoView) mn.scrollIntoView({ inline: 'center', block: 'nearest' });
        }

        function renderTab(id) {
            if (id === 'dashboard') renderDashboard();
            else if (id === 'bookings') renderBookings();
            else if (id === 'schedule') renderToday();
            else if (id === 'manual') initManualTab();
            else if (id === 'members') renderMembers();
            else if (id === 'finance') renderFinance();
            else if (id === 'settings') renderSettings();
        }

        // ---------- Komponen bersama ----------
        function badge(b) {
            return b.status === 'DP'
                ? '<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[10px]">DP</span>'
                : '<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">LUNAS</span>';
        }

        function sessionColors(key) {
            return { morning: 'bg-sky-50 text-sky-700', afternoon: 'bg-amber-50 text-amber-700', night: 'bg-purple-50 text-purple-700' }[key];
        }
        const sessionIcon = { morning: 'fa-sun', afternoon: 'fa-cloud-sun', night: 'fa-moon' };

        // Daftar jadwal per sesi untuk 1 tanggal. hideOver=true -> jam terlewat disembunyikan.
        function scheduleHtml(date, hideOver) {
            const bookings = C.getBookings();
            const today = C.todayIso();
            const nowH = C.nowHour();
            let any = false;

            const html = C.SESSIONS.map(sess => {
                const rows = [];
                for (let h = sess.from; h < sess.to; h++) {
                    if (hideOver && C.isOver(date, h)) continue;
                    const o = C.slotOwner(date, h, bookings);
                    const ongoing = date === today && h === nowH;
                    const timeCell = `<div class="w-full sm:w-32 shrink-0 font-bold text-slate-800">${C.hourLabel(h)}${ongoing ? ' <span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-500 text-white text-[9px] font-extrabold">BERLANGSUNG</span>' : ''}</div>`;
                    if (o) {
                        const b = o.booking;
                        rows.push(`
                            <div class="flex flex-wrap sm:flex-nowrap items-center gap-x-3 gap-y-1 px-3 sm:px-4 py-3 text-xs ${ongoing ? 'bg-emerald-50/50' : ''}">
                                ${timeCell}
                                <div class="flex-1 min-w-0">
                                    <p class="font-extrabold text-slate-900 uppercase truncate">${esc(b.teamName)} ${b.memberId ? '<span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-bold normal-case">MEMBER</span>' : ''}</p>
                                    <p class="text-slate-500 truncate">${esc(b.customerName)}${b.phone && b.phone !== '-' ? ' • +62' + esc(C.normalizePhone(b.phone)) : ''} • <span class="font-mono">${esc(b.code)}</span></p>
                                </div>
                                <div class="text-right shrink-0">
                                    ${badge(b)}
                                    ${b.status === 'DP' ? `<p class="text-[10px] text-amber-700 font-semibold mt-0.5">sisa ${fmt(b.remainingAmount)}</p>` : ''}
                                </div>
                            </div>`);
                    } else {
                        rows.push(`
                            <div class="flex flex-wrap sm:flex-nowrap items-center gap-x-3 gap-y-1 px-3 sm:px-4 py-3 text-xs ${ongoing ? 'bg-emerald-50/50' : ''}">
                                ${timeCell}
                                <div class="flex-1 text-slate-400">Kosong</div>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold text-[10px]">KOSONG</span>
                            </div>`);
                    }
                }
                if (!rows.length) return '';
                any = true;
                return `
                    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                        <div class="px-4 py-3 border-b flex items-center justify-between ${sessionColors(sess.key)}">
                            <span class="font-extrabold text-sm"><i class="fa-solid ${sessionIcon[sess.key]} mr-2"></i>${sess.label}</span>
                            <span class="text-[11px] font-semibold">${sess.range}</span>
                        </div>
                        <div class="divide-y">${rows.join('')}</div>
                    </div>`;
            }).join('');

            return any ? `<div class="space-y-4">${html}</div>`
                       : `<div class="bg-white p-10 rounded-2xl border text-center text-sm text-slate-400">Semua jam hari ini sudah terlewat.</div>`;
        }

        // ---------- 1. Dashboard ----------
        let dashDate = C.todayIso();
        let revenueChart = null;

        function setDashDate(v) { if (v) { dashDate = v; renderDashboard(); } }

        function renderDashboard() {
            document.getElementById('dash-date').value = dashDate;
            const isToday = dashDate === C.todayIso();
            const lbl = isToday ? 'Hari Ini' : C.dateShort(dashDate);

            const onDate = C.slotsOnDate(dashDate);
            const dpBookings = [...new Map(onDate.filter(x => x.booking.status === 'DP').map(x => [x.booking.code, x.booking])).values()];
            const dpRemaining = dpBookings.reduce((n, b) => n + b.remainingAmount, 0);
            const mk = C.monthKey(dashDate);

            document.getElementById('kpi-rev-label').textContent = `Pendapatan ${lbl}`;
            document.getElementById('kpi-rev').textContent = fmt(C.revenueForDate(dashDate));
            document.getElementById('kpi-sessions').textContent = `${onDate.length} Sesi`;
            document.getElementById('kpi-sessions-sub').textContent = `dari ${C.operatingHours().length} jam operasional`;
            document.getElementById('kpi-dp').textContent = `${dpBookings.length} Pesanan`;
            document.getElementById('kpi-dp-sub').textContent = dpBookings.length ? `Sisa tagihan ${fmt(dpRemaining)}` : 'Tidak ada tagihan tersisa';
            document.getElementById('kpi-month-label').textContent = `Total ${C.monthLabel(mk)}`;
            document.getElementById('kpi-month').textContent = fmt(C.revenueForMonth(mk));

            // okupansi per sesi
            document.getElementById('occ-date').textContent = C.dateLabel(dashDate);
            document.getElementById('occ-list').innerHTML = C.SESSIONS.map(sess => {
                let booked = 0, total = sess.to - sess.from;
                for (let h = sess.from; h < sess.to; h++) if (C.slotOwner(dashDate, h)) booked++;
                const pct = Math.round(booked / total * 100);
                return `
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1"><span>${sess.range} (${sess.label.replace('Sesi ', '')})</span><span>${booked}/${total} jam • ${pct}%</span></div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden"><div class="bg-emerald-500 h-full" style="width:${pct}%"></div></div>
                    </div>`;
            }).join('');

            // grafik mingguan (Senin-Minggu pada minggu tanggal terpilih)
            const d = C.parseIso(dashDate);
            const monday = C.addDays(dashDate, -((d.getDay() + 6) % 7));
            const days = [...Array(7)].map((_, i) => C.addDays(monday, i));
            const labels = days.map(x => C.DAY[C.parseIso(x).getDay()] + ' ' + C.parseIso(x).getDate());
            const data = days.map(x => C.revenueForDate(x));
            if (typeof Chart !== 'undefined') {
                if (revenueChart) revenueChart.destroy();
                revenueChart = new Chart(document.getElementById('revenueChart').getContext('2d'), {
                    type: 'line',
                    data: { labels, datasets: [{ label: 'Pendapatan (Rupiah)', data, borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.05)', borderWidth: 3, fill: true, tension: 0.3 }] },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }
                    }
                });
            }

            // jadwal hanya-lihat
            document.getElementById('dash-sched-date').textContent = '• ' + C.dateLabel(dashDate);
            document.getElementById('dash-schedule').innerHTML = scheduleHtml(dashDate, false);
        }

        // ---------- 2. Kelola Pesanan ----------
        let bookDate = C.todayIso();
        function setBookDate(v) { if (v) { bookDate = v; renderBookings(); } }

        function renderBookings() {
            document.getElementById('book-date').value = bookDate;
            document.getElementById('book-date-label').textContent = C.dateLabel(bookDate);
            const tbody = document.getElementById('admin-bookings-tbody');

            // kelompokkan per pesanan, urut jam pertama di tanggal tsb
            const map = new Map();
            C.slotsOnDate(bookDate).forEach(x => {
                if (!map.has(x.booking.code)) map.set(x.booking.code, { booking: x.booking, slots: [] });
                map.get(x.booking.code).slots.push(x);
            });
            const groups = [...map.values()].sort((a, b) => a.slots[0].slot.hour - b.slots[0].slot.hour);

            const cardsEl = document.getElementById('admin-bookings-cards');
            if (!groups.length) {
                tbody.innerHTML = `<tr><td colspan="6" class="p-8 text-center text-slate-400">Tidak ada pesanan pada tanggal ini.</td></tr>`;
                cardsEl.innerHTML = `<div class="p-8 text-center text-xs text-slate-400 bg-white md:col-span-2">Tidak ada pesanan pada tanggal ini.</div>`;
                return;
            }

            const rows = [], cards = [];
            groups.forEach(g => {
                const b = g.booking;
                const hours = g.slots.map(x => `<span class="block font-bold text-slate-800">${C.hourLabel(x.slot.hour)}</span>`).join('');
                const addons = [];
                g.slots.forEach(x => (x.slot.addons || []).forEach(id => { const a = C.addonById(id); if (a) addons.push(`${esc(a.name)} <span class="text-slate-400">(${C.pad(x.slot.hour)}:00)</span>`); }));
                const via = b.status === 'Lunas' ? `via ${esc(b.settledVia || b.method)}` : esc(b.method);
                const multi = b.slots.length > g.slots.length ? `<span class="block text-[10px] text-slate-400 mt-0.5">+${b.slots.length - g.slots.length} jadwal di tanggal lain</span>` : '';
                const who = `${esc(b.customerName)}${b.phone && b.phone !== '-' ? ' • +62' + esc(C.normalizePhone(b.phone)) : ''}`;
                const memberTag = b.memberId ? '<span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-bold">MEMBER</span>' : '';
                const money = `
                    <span class="font-bold text-slate-800 block">${fmt(b.totalAmount)}</span>
                    <span class="text-[10px] text-slate-500 block">Terbayar ${fmt(b.paidAmount)}</span>
                    ${b.discountAmount > 0 ? `<span class="text-[10px] text-emerald-600 block">Diskon member ${b.discountPct}%</span>` : ''}
                    ${b.status === 'DP' ? `<span class="text-[10px] text-amber-700 font-semibold block">Sisa ${fmt(b.remainingAmount)}</span>` : ''}`;
                const payBtn = b.status === 'DP'
                    ? `<button onclick="openPayModal('${esc(b.code)}')" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition whitespace-nowrap"><i class="fa-solid fa-check mr-1"></i> Konfirmasi Lunas</button>`
                    : `<span class="inline-flex items-center justify-center px-3 py-2 bg-slate-100 text-slate-500 font-bold rounded-lg whitespace-nowrap"><i class="fa-solid fa-lock mr-1.5"></i> Terkunci</span>`;
                const reschedBtn = `<button onclick="openResched('${esc(b.code)}', ${g.slots[0].idx})" class="px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold rounded-lg transition" title="Reschedule"><i class="fa-solid fa-calendar-days"></i></button>`;
                const cancelBtn = `<button onclick="cancelOrder('${esc(b.code)}')" class="px-3 py-2 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-lg transition" title="Batalkan pesanan"><i class="fa-solid fa-trash"></i></button>`;

                rows.push(`
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 align-top whitespace-nowrap">${hours}</td>
                        <td class="p-4 align-top">
                            <span class="font-mono font-bold text-emerald-600 block">${esc(b.code)}</span>
                            <span class="font-extrabold text-slate-900 uppercase">${esc(b.teamName)}</span>
                            ${memberTag}
                            <span class="block text-slate-500">${who}</span>
                            ${multi}
                        </td>
                        <td class="p-4 align-top text-slate-600">${addons.length ? addons.join('<br>') : '<span class="text-slate-300">Kosong</span>'}</td>
                        <td class="p-4 align-top whitespace-nowrap">${money}</td>
                        <td class="p-4 align-top">
                            ${badge(b)}
                            <span class="block text-[10px] text-slate-500 mt-1">${via}</span>
                        </td>
                        <td class="p-4 align-top text-center space-y-1.5 whitespace-nowrap">
                            ${payBtn}
                            <div class="space-x-1">${reschedBtn}${cancelBtn}</div>
                        </td>
                    </tr>`);

                cards.push(`
                    <div class="p-4 space-y-3 text-xs bg-white border-b border-slate-200 md:odd:border-r">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="font-mono font-bold text-emerald-600 block">${esc(b.code)}</span>
                                <span class="font-extrabold text-slate-900 uppercase break-words">${esc(b.teamName)}</span>${memberTag}
                                <span class="block text-slate-500 break-words">${who}</span>
                                ${multi}
                            </div>
                            <div class="text-right shrink-0">
                                ${badge(b)}
                                <span class="block text-[10px] text-slate-500 mt-1">${via}</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><span class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Jam</span>${hours}</div>
                            <div><span class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Tagihan</span>${money}</div>
                        </div>
                        <div class="text-slate-600"><span class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Layanan Tambahan</span>${addons.length ? addons.join('<br>') : '<span class="text-slate-300">Kosong</span>'}</div>
                        <div class="flex items-stretch gap-2">
                            <div class="flex-1 flex flex-col [&>*]:w-full">${payBtn}</div>
                            ${reschedBtn}${cancelBtn}
                        </div>
                    </div>`);
            });
            tbody.innerHTML = rows.join('');
            cardsEl.innerHTML = cards.join('');
        }

        function cancelOrder(code) {
            if (!confirm('Yakin ingin membatalkan pesanan ini? Seluruh jadwal pada pesanan ini akan dibuka kembali.')) return;
            const r = C.cancelBooking(code);
            if (!r.ok) return showToast(r.error, 'error');
            showToast('Pesanan berhasil dibatalkan.', 'info');
            renderTab(currentTab);
        }

        // --- Konfirmasi lunas ---
        let payCtx = { code: null, via: null };
        function openPayModal(code) {
            const b = C.getBookings().find(x => x.code === code);
            if (!b) return;
            if (b.status === 'Lunas') return showToast('Pesanan sudah lunas dan tidak dapat diubah lagi.', 'error');
            payCtx = { code, via: null };
            document.getElementById('pay-info').textContent = `${b.code} • ${b.teamName}`;
            document.getElementById('pay-remaining').textContent = fmt(b.remainingAmount);
            choosePayVia(null);
            document.getElementById('pay-modal').classList.remove('hidden');
        }
        function closePayModal() { document.getElementById('pay-modal').classList.add('hidden'); }
        function choosePayVia(via) {
            payCtx.via = via;
            ['Cash', 'Website'].forEach(v => {
                document.getElementById('pay-via-' + v).className = 'p-4 rounded-xl border-2 text-center transition ' + (v === via ? 'border-emerald-500 bg-emerald-50' : 'border-gray-200 hover:border-gray-300');
            });
            const btn = document.getElementById('pay-submit');
            btn.disabled = !via;
            btn.className = 'flex-1 py-3 rounded-xl font-bold text-xs ' + (via ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' : 'bg-gray-200 text-gray-400 cursor-not-allowed');
        }
        function submitPayConfirm() {
            const r = C.confirmPaid(payCtx.code, payCtx.via);
            if (!r.ok) return showToast(r.error, 'error');
            closePayModal();
            showToast(`Pesanan ${r.booking.code} dikonfirmasi LUNAS (${payCtx.via}).`, 'success');
            renderTab(currentTab);
        }

        // ---------- 3. Jadwal & Lapangan (hari ini) ----------
        function renderToday() {
            document.getElementById('sched-today-label').textContent = '• ' + C.dateLabel(C.todayIso());
            document.getElementById('today-schedule').innerHTML = scheduleHtml(C.todayIso(), true);
        }

        // ---------- 4. Input Pesanan Manual ----------
        let manual = { type: 'daily', rows: [], scheme: 'full' };
        const MAX_ROWS = 8;

        function newRow() { return { date: C.todayIso(), hour: null, addons: [] }; }

        function initManualTab() {
            if (!manual.rows.length) manual.rows = [newRow()];
            const sel = document.getElementById('m-member');
            const keep = sel.value;
            sel.innerHTML = '<option value="">— Pilih member —</option>' + C.getMembers().map(m => `<option value="${esc(m.id)}">${esc(m.name)} (${esc(m.id)})${m.team ? ' • ' + esc(m.team) : ''}</option>`).join('');
            sel.value = keep;
            renderManual();
        }

        function setManualType(t) {
            manual.type = t;
            document.getElementById('mtype-daily').className = 'px-4 py-2 rounded-lg ' + (t === 'daily' ? 'font-bold bg-white text-emerald-700 shadow-sm' : 'font-semibold text-slate-600');
            document.getElementById('mtype-member').className = 'px-4 py-2 rounded-lg ' + (t === 'member' ? 'font-bold bg-white text-emerald-700 shadow-sm' : 'font-semibold text-slate-600');
            document.getElementById('m-daily-fields').classList.toggle('hidden', t !== 'daily');
            document.getElementById('m-member-fields').classList.toggle('hidden', t !== 'member');
            renderManual();
        }

        function setManualScheme(s) {
            manual.scheme = s;
            document.getElementById('mscheme-full').className = 'flex-1 px-3 py-2 rounded-lg ' + (s === 'full' ? 'font-bold bg-white text-emerald-700 shadow-sm' : 'font-semibold text-slate-600');
            document.getElementById('mscheme-dp').className = 'flex-1 px-3 py-2 rounded-lg ' + (s === 'dp' ? 'font-bold bg-white text-emerald-700 shadow-sm' : 'font-semibold text-slate-600');
            renderManual();
        }

        function manualAddRow() {
            if (manual.rows.length >= MAX_ROWS) return showToast(`Maksimal ${MAX_ROWS} jadwal per input.`, 'error');
            const last = manual.rows[manual.rows.length - 1];
            manual.rows.push(Object.assign(newRow(), last ? { date: last.date } : {}));
            renderManual();
        }
        function manualRemoveRow(i) {
            manual.rows.splice(i, 1);
            if (!manual.rows.length) manual.rows = [newRow()];
            renderManual();
        }
        function manualSetDate(i, v) {
            if (!v) return;
            manual.rows[i].date = v;
            manual.rows[i].hour = null;
            renderManual();
        }
        function manualSetHour(i, v) {
            manual.rows[i].hour = v === '' ? null : parseInt(v, 10);
            renderManual();
        }
        function manualToggleAddon(i, id) {
            const r = manual.rows[i];
            if (id === 'none') r.addons = [];
            else { const k = r.addons.indexOf(id); if (k > -1) r.addons.splice(k, 1); else r.addons.push(id); }
            renderManual();
        }

        function availableHoursFor(date, exceptIdx) {
            const taken = new Set(manual.rows.filter((r, i) => i !== exceptIdx && r.date === date && r.hour != null).map(r => r.hour));
            return C.operatingHours().filter(h => !C.isUnbookable(date, h) && !C.slotOwner(date, h) && !taken.has(h));
        }

        function selectedMember() {
            return manual.type === 'member' ? (C.getMembers().find(m => m.id === document.getElementById('m-member').value) || null) : null;
        }

        function renderManual() {
            const member = selectedMember();
            const pct = member ? (Number(C.getRates().memberDiscount) || 0) : 0;

            // info member + kuota
            const infoEl = document.getElementById('m-member-info');
            if (member) {
                const mk = C.monthKey(C.todayIso());
                infoEl.innerHTML = `
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 text-emerald-900">
                        <p class="font-bold">${esc(member.name)} • ${esc(member.team || '-')}</p>
                        <p class="text-[11px]">Kuota ${C.monthLabel(mk)}: terpakai ${C.memberUsage(member.id, mk)}/${C.MEMBER_MAX_PER_MONTH} jadwal • Diskon member ${pct}%</p>
                    </div>`;
            } else infoEl.innerHTML = '';

            // baris jadwal
            document.getElementById('m-rows').innerHTML = manual.rows.map((r, i) => {
                const avail = availableHoursFor(r.date, i);
                const optGroups = C.SESSIONS.map(sess => {
                    const hs = avail.filter(h => h >= sess.from && h < sess.to);
                    if (!hs.length) return '';
                    return `<optgroup label="${sess.label} (${sess.range})">${hs.map(h => `<option value="${h}" ${r.hour === h ? 'selected' : ''}>${C.hourLabel(h)} — ${fmt(C.hourPrice(h))}</option>`).join('')}</optgroup>`;
                }).join('');
                const none = r.addons.length === 0;
                const chip = (on, label, click) => `<button type="button" onclick="${click}" class="px-2.5 py-1.5 rounded-lg border text-[11px] font-bold transition ${on ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600 hover:border-slate-300'}">${label}</button>`;
                return `
                    <div class="rounded-xl border p-3 space-y-2.5">
                        <div class="grid grid-cols-12 gap-2 items-end">
                            <div class="col-span-12 sm:col-span-5">
                                <label class="block font-bold text-slate-600 uppercase text-[10px] mb-1">Tanggal</label>
                                <input type="date" value="${r.date}" min="${C.todayIso()}" onchange="manualSetDate(${i}, this.value)" class="w-full p-2.5 border rounded-lg font-semibold">
                            </div>
                            <div class="col-span-10 sm:col-span-6">
                                <label class="block font-bold text-slate-600 uppercase text-[10px] mb-1">Jam (1 jam)</label>
                                <select onchange="manualSetHour(${i}, this.value)" class="w-full p-2.5 border rounded-lg bg-white font-semibold">
                                    <option value="">${avail.length || r.hour != null ? '— Pilih jam —' : 'Tidak ada jam kosong'}</option>
                                    ${optGroups}
                                </select>
                            </div>
                            <div class="col-span-2 sm:col-span-1 text-right">
                                <button type="button" onclick="manualRemoveRow(${i})" class="p-2.5 text-red-500 hover:bg-red-50 rounded-lg" title="Hapus jadwal"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            ${chip(none, 'Tanpa Tambahan', `manualToggleAddon(${i}, 'none')`)}
                            ${C.ADDONS_CATALOG.map(a => chip(r.addons.includes(a.id), `${esc(a.name)} +${fmt(a.price)}`, `manualToggleAddon(${i}, '${a.id}')`)).join('')}
                        </div>
                    </div>`;
            }).join('');

            // ringkasan
            const items = manual.rows.filter(r => r.hour != null);
            const t = C.calcTotals(items, pct);
            const payNow = manual.scheme === 'dp' ? Math.round(t.total * 0.5) : t.total;
            document.getElementById('m-sum-type').textContent = (manual.type === 'member' ? 'Member' : 'Harian') + ` • ${items.length} jadwal`;
            document.getElementById('m-sum-field').textContent = fmt(t.fieldTotal);
            document.getElementById('m-sum-addon').textContent = fmt(t.addonTotal);
            document.getElementById('m-sum-disc-row').classList.toggle('hidden', !(pct > 0 && t.subtotal > 0));
            document.getElementById('m-sum-disc-label').textContent = `Diskon Member (${pct}%)`;
            document.getElementById('m-sum-disc').textContent = '- ' + fmt(t.discountAmount);
            document.getElementById('m-sum-total').textContent = fmt(t.total);
            document.getElementById('m-sum-pay-label').textContent = manual.scheme === 'dp' ? 'DP dibayar sekarang (50%)' : 'Dibayar sekarang';
            document.getElementById('m-sum-pay').textContent = fmt(payNow);
            document.getElementById('m-sum-rem-row').classList.toggle('hidden', manual.scheme !== 'dp' || t.total === 0);
            document.getElementById('m-sum-rem').textContent = fmt(t.total - payNow);

            // peringatan kuota member
            const warn = [];
            if (member) {
                const per = {};
                items.forEach(r => { const mk = C.monthKey(r.date); per[mk] = (per[mk] || 0) + 1; });
                Object.keys(per).forEach(mk => {
                    const used = C.memberUsage(member.id, mk);
                    if (used + per[mk] > C.MEMBER_MAX_PER_MONTH) warn.push(`Kuota ${C.monthLabel(mk)} terlampaui: ${used} terpakai + ${per[mk]} baru > ${C.MEMBER_MAX_PER_MONTH}.`);
                });
            }
            document.getElementById('m-warn').innerHTML = warn.map(w => `<p><i class="fa-solid fa-triangle-exclamation mr-1"></i>${esc(w)}</p>`).join('');
        }

        function submitManual() {
            const member = selectedMember();
            const items = manual.rows.filter(r => r.hour != null);
            let name, phone;
            if (manual.type === 'member') {
                if (!member) return showToast('Pilih member terlebih dahulu.', 'error');
                name = member.name; phone = member.phone;
            } else {
                name = document.getElementById('m-name').value.trim();
                phone = document.getElementById('m-phone').value.trim();
                if (!name) return showToast('Nama tim / pemesan wajib diisi.', 'error');
            }
            if (!items.length) return showToast('Pilih minimal 1 jam pada jadwal.', 'error');

            const res = C.createBooking({
                source: 'admin', codePrefix: 'VMS-ADM',
                memberId: member ? member.id : null,
                teamName: member ? (member.team || member.name) : name,
                customerName: name, phone: phone || '-', email: member ? (member.email || '') : '',
                slots: items,
                scheme: manual.scheme,
                method: document.getElementById('m-method').value
            });
            if (!res.ok) return showToast(res.error, 'error');

            showToast(`Pesanan ${res.booking.code} tersimpan (${res.booking.status}).`, 'success');
            manual.rows = [newRow()];
            document.getElementById('m-name').value = '';
            document.getElementById('m-phone').value = '';
            renderManual();
        }

        // ---------- 5. Member ----------
        function addMemberFromForm() {
            const r = C.addMember({
                name: document.getElementById('mem-name').value,
                phone: document.getElementById('mem-phone').value,
                team: document.getElementById('mem-team').value,
                email: document.getElementById('mem-email').value
            });
            if (!r.ok) return showToast(r.error, 'error');
            ['mem-name', 'mem-phone', 'mem-team', 'mem-email'].forEach(id => document.getElementById(id).value = '');
            showToast(`Member ${r.member.name} (${r.member.id}) ditambahkan.`, 'success');
            renderMembers();
        }

        function renderMembers() {
            const members = C.getMembers();
            const bookings = C.getBookings();
            const box = document.getElementById('members-list');
            if (!members.length) { box.innerHTML = `<div class="bg-white p-10 rounded-2xl border text-center text-slate-400 xl:col-span-2">Belum ada member.</div>`; return; }

            box.innerHTML = members.map(m => {
                const sch = [];
                bookings.forEach(b => { if (b.memberId === m.id) b.slots.forEach((s, idx) => { if (!C.isOver(s.date, s.hour)) sch.push({ b, s, idx }); }); });
                sch.sort((x, y) => x.s.date === y.s.date ? x.s.hour - y.s.hour : (x.s.date < y.s.date ? -1 : 1));
                const months = [...new Set([C.monthKey(C.todayIso()), ...sch.map(x => C.monthKey(x.s.date))])].sort();
                const quota = months.map(mk => `<span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold">${C.monthLabel(mk)}: ${C.memberUsage(m.id, mk, bookings)}/${C.MEMBER_MAX_PER_MONTH}</span>`).join(' ');
                const rows = sch.length ? sch.map(x => `
                    <div class="flex items-center justify-between gap-2 px-3 py-2.5 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800">${C.dateShort(x.s.date)} • ${C.hourLabel(x.s.hour)}</p>
                            <p class="text-slate-500"><span class="font-mono">${esc(x.b.code)}</span> • ${badge(x.b)}${x.s.addons && x.s.addons.length ? ' • +' + x.s.addons.length + ' layanan' : ''}</p>
                        </div>
                        <button onclick="openResched('${esc(x.b.code)}', ${x.idx})" class="shrink-0 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold rounded-lg transition"><i class="fa-solid fa-calendar-days mr-1"></i> Reschedule</button>
                    </div>`).join('') : `<p class="px-3 py-4 text-xs text-slate-400 text-center">Tidak ada jadwal mendatang.</p>`;
                return `
                    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                        <div class="p-5 border-b">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-extrabold text-slate-900">${esc(m.name)} <span class="text-[11px] font-bold text-emerald-600">${esc(m.id)}</span></p>
                                    <p class="text-xs text-slate-500">${esc(m.team || '-')} • +62${esc(C.normalizePhone(m.phone))}${m.email ? ' • ' + esc(m.email) : ''}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Bergabung ${C.dateShort(m.joinedAt)}</p>
                                </div>
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold">MEMBER</span>
                                    ${m.via === 'website' ? '<span class="px-2 py-0.5 rounded-full bg-sky-100 text-sky-700 text-[9px] font-bold whitespace-nowrap">DAFTAR VIA WEBSITE</span>' : ''}
                                </div>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-1.5"><span class="text-[11px] font-semibold text-slate-500 mr-1">Kuota jadwal:</span>${quota}</div>
                        </div>
                        <p class="px-5 pt-3 text-[11px] font-bold text-slate-500 uppercase">Jadwal Lapangan Mendatang</p>
                        <div class="divide-y mt-1 mb-2">${rows}</div>
                    </div>`;
            }).join('');
        }

        // --- Reschedule (dipakai Kelola Pesanan & Member) ---
        let reschedCode = null;
        function openResched(code, idx) {
            const b = C.getBookings().find(x => x.code === code);
            if (!b) return;
            const options = b.slots.map((s, i) => ({ s, i })).filter(x => !C.isOver(x.s.date, x.s.hour));
            if (!options.length) return showToast('Semua jadwal pesanan ini sudah terlewat.', 'error');
            reschedCode = code;
            document.getElementById('resched-info').textContent = `${b.code} • ${b.teamName}`;
            const sel = document.getElementById('resched-slot');
            sel.innerHTML = options.map(x => `<option value="${x.i}">${C.dateShort(x.s.date)} • ${C.hourLabel(x.s.hour)}</option>`).join('');
            sel.value = options.some(x => x.i === idx) ? String(idx) : String(options[0].i);
            reschedFillFromSlot();
            document.getElementById('resched-modal').classList.remove('hidden');
        }
        function closeReschedModal() { document.getElementById('resched-modal').classList.add('hidden'); }

        function reschedFillFromSlot() {
            const b = C.getBookings().find(x => x.code === reschedCode);
            const idx = parseInt(document.getElementById('resched-slot').value, 10);
            const s = b.slots[idx];
            const dateEl = document.getElementById('resched-date');
            dateEl.min = C.todayIso();
            dateEl.value = s.date;
            reschedRenderHours(s.hour);
        }

        function reschedRenderHours(selected) {
            const idx = parseInt(document.getElementById('resched-slot').value, 10);
            const date = document.getElementById('resched-date').value;
            const hourEl = document.getElementById('resched-hour');
            const hs = date ? C.operatingHours().filter(h => {
                if (C.isUnbookable(date, h)) return false;
                const o = C.slotOwner(date, h);
                return !o || (o.booking.code === reschedCode && o.idx === idx);
            }) : [];
            hourEl.innerHTML = hs.length
                ? hs.map(h => `<option value="${h}" ${h === selected ? 'selected' : ''}>${C.hourLabel(h)} — ${fmt(C.hourPrice(h))}</option>`).join('')
                : '<option value="">Tidak ada jam kosong</option>';
        }

        function saveReschedule() {
            const idx = parseInt(document.getElementById('resched-slot').value, 10);
            const date = document.getElementById('resched-date').value;
            const hour = parseInt(document.getElementById('resched-hour').value, 10);
            if (!date || isNaN(hour)) return showToast('Pilih tanggal dan jam baru.', 'error');
            const r = C.rescheduleSlot(reschedCode, idx, date, hour);
            if (!r.ok) return showToast(r.error, 'error');
            closeReschedModal();
            showToast(r.unchanged ? 'Jadwal tidak berubah.' : 'Jadwal berhasil diganti (Reschedule)!', r.unchanged ? 'info' : 'success');
            renderTab(currentTab);
        }

        // ---------- 6. Keuangan ----------
        function renderFinance() {
            const bs = C.getBookings();
            const sum = k => bs.reduce((n, b) => n + Number(b[k] || 0), 0);
            const cards = [
                ['Total Sewa Lapangan', fmt(sum('fieldTotal')), 'text-slate-800'],
                ['Total Layanan Tambahan', fmt(sum('addonTotal')), 'text-slate-800'],
                ['Total Diskon Member', '- ' + fmt(sum('discountAmount')), 'text-slate-800'],
                ['Pemasukan Terbayar', fmt(sum('paidAmount')), 'text-emerald-600'],
                ['Sisa Tagihan (DP belum lunas)', fmt(sum('remainingAmount')), 'text-amber-600'],
                ['Jumlah Pesanan', bs.length + ' Transaksi', 'text-slate-800']
            ];
            document.getElementById('fin-cards').innerHTML = cards.map(c => `
                <div class="p-4 bg-slate-50 rounded-xl border">
                    <span class="text-xs text-slate-500">${c[0]}</span>
                    <h4 class="text-lg font-black ${c[2]} mt-1">${c[1]}</h4>
                </div>`).join('');
        }

        function downloadRecap() {
            const q = v => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"';
            const head = ['Kode', 'Tim', 'Pemesan', 'WhatsApp', 'Member', 'Jadwal', 'Layanan Tambahan', 'Sewa Lapangan', 'Layanan', 'Diskon', 'Total', 'Terbayar', 'Sisa', 'Status', 'Metode', 'Dilunasi Via'];
            const rows = C.getBookings().map(b => [
                b.code, b.teamName, b.customerName, b.phone, b.memberId || '',
                b.slots.map(s => `${s.date} ${C.hourLabel(s.hour)}`).join(' | '),
                b.slots.flatMap(s => (s.addons || []).map(id => (C.addonById(id) || {}).name || id)).join(' | '),
                b.fieldTotal, b.addonTotal, b.discountAmount, b.totalAmount, b.paidAmount, b.remainingAmount, b.status, b.method, b.settledVia || ''
            ]);
            const csv = '\uFEFF' + [head, ...rows].map(r => r.map(q).join(',')).join('\r\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
            a.download = `rekap-vinz-${C.todayIso()}.csv`;
            document.body.appendChild(a); a.click(); a.remove();
            showToast('Rekap diunduh (CSV, bisa dibuka di Excel).', 'success');
        }

        // ---------- 7. Pengaturan ----------
        function renderSettings() {
            const r = C.getRates();
            document.getElementById('rate-morning').value = r.morning;
            document.getElementById('rate-afternoon').value = r.afternoon;
            document.getElementById('rate-night').value = r.night;
            document.getElementById('rate-discount').value = r.memberDiscount;
        }
        function saveRates() {
            const v = id => Number(document.getElementById(id).value);
            const r = { morning: v('rate-morning'), afternoon: v('rate-afternoon'), night: v('rate-night'), memberDiscount: v('rate-discount') };
            if ([r.morning, r.afternoon, r.night].some(x => !(x > 0))) return showToast('Tarif harus lebih dari 0.', 'error');
            if (!(r.memberDiscount >= 0 && r.memberDiscount <= 100)) return showToast('Diskon member harus 0 - 100%.', 'error');
            C.saveRates(r);
            showToast('Tarif & diskon member berhasil diperbarui!', 'success');
        }
        function resetDemoData() {
            if (!confirm('Reset semua pesanan, member, dan tarif ke data contoh awal?')) return;
            C.resetAll();
            manual.rows = [newRow()];
            showToast('Data dikembalikan ke pengaturan awal.', 'info');
            renderTab(currentTab);
        }

        // ---------- Toast ----------
        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const colors = { success: 'bg-emerald-600 text-white', error: 'bg-red-600 text-white', info: 'bg-slate-900 text-white' };
            const toast = document.createElement('div');
            toast.className = `${colors[type] || colors.info} px-4 py-3 rounded-xl shadow-lg text-xs font-semibold flex items-center justify-between gap-3 pointer-events-auto transition-all`;
            toast.innerHTML = `<span>${esc(message)}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 3200);
        }

        // ---------- Bootstrap ----------
        window.addEventListener('DOMContentLoaded', () => {
            buildNav();
            switchTab('dashboard');
        });

        // Booking baru dari halaman customer (tab lain) langsung muncul
        window.addEventListener('storage', e => {
            if (e.key && !Object.values(C.KEYS).includes(e.key)) return;
            if (currentTab === 'manual') initManualTab(); else renderTab(currentTab);
        });
        // Jam yang terlewat hilang otomatis; segarkan tiap 30 detik
        setInterval(() => {
            if (currentTab === 'schedule') renderToday();
            else if (currentTab === 'dashboard' && dashDate === C.todayIso()) renderDashboard();
        }, 30000);
    </script>
</body>
</html>