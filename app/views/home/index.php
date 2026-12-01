<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>VINZ MINI SOCCER - Booking Lapangan Online Resmi</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="assets/js/vinz-core.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#0284c7', // Traveloka-like vibrant sky blue
                            600: '#0369a1',
                            700: '#075985',
                            900: '#0c4a6e',
                        },
                        sport: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981', // Emerald green pitch accent
                            600: '#059669',
                            700: '#047857',
                        },
                        accent: {
                            500: '#f97316', // CTA Orange like Traveloka
                            600: '#ea580c',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            -webkit-tap-highlight-color: transparent;
        }

        /* Custom scrollbar for horizontal date picker */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            overflow-x: hidden;
        }

        /* 16px mencegah iOS memperbesar layar otomatis saat input difokuskan (HP) */
        @media (max-width: 767px) {

            input,
            select,
            textarea {
                font-size: 16px !important;
            }
        }

        /* Area aman (notch / home indicator) */
        #mobile-sticky-bar {
            padding-bottom: calc(0.75rem + env(safe-area-inset-bottom, 0px));
        }

        #toast-container {
            top: calc(1rem + env(safe-area-inset-top, 0px));
        }

        /* Print styles for E-Ticket */
        @media print {
            body * {
                visibility: hidden;
            }

            #eticket-printable,
            #eticket-printable * {
                visibility: visible;
            }

            #eticket-printable {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    <!-- Toast Notification Container (Replaces alert()) -->
    <div id="toast-container" class="fixed inset-x-0 sm:inset-x-auto sm:right-4 z-50 flex flex-col gap-2 sm:max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- Top Navigation Bar (Traveloka/Agoda Style) -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 gap-2">
                <!-- Brand Logo -->
                <div class="flex items-center gap-2 sm:gap-3 cursor-pointer min-w-0" onclick="switchMainTab('booking')">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-gradient-to-br from-brand-500 to-sport-600 flex items-center justify-center text-white shadow-md">
                        <i data-lucide="trophy" class="w-6 h-6"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-extrabold text-sm min-[420px]:text-base sm:text-xl tracking-tight text-gray-900 truncate">VINZ MINI SOCCER</span>
                            <span class="hidden lg:inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-sport-100 text-sport-700 uppercase">Official</span>
                        </div>
                        <p class="hidden sm:block text-[11px] text-gray-500 leading-none">Instant Online Arena Booking</p>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <nav class="flex items-center gap-0.5 sm:gap-2 shrink-0">
                    <button onclick="switchMainTab('booking')" id="nav-booking" aria-label="Jadwal dan Booking" class="nav-tab active flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all bg-brand-50 text-brand-600">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Jadwal & Booking</span>
                        <span class="hidden min-[420px]:inline sm:hidden">Booking</span>
                    </button>
                    <button onclick="switchMainTab('tickets')" id="nav-tickets" aria-label="E-Ticket Saya" class="nav-tab flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-lg text-xs sm:text-sm font-medium text-gray-600 hover:bg-gray-100 transition-all relative">
                        <i data-lucide="ticket" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">E-Ticket Saya</span>
                        <span class="hidden min-[420px]:inline sm:hidden">Tiket</span>
                        <span id="ticket-badge" class="hidden ml-0.5 px-1.5 py-0.2 text-[10px] font-bold bg-accent-500 text-white rounded-full">0</span>
                    </button>
                    <a href="index.php?url=admin&fresh=1" id="nav-admin" aria-label="Mode Admin" class="nav-tab flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-lg text-xs sm:text-sm font-medium text-gray-600 hover:bg-gray-100 transition-all">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span class="hidden md:inline">Mode Admin</span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- =====================================================================
         VIEW 1: MAIN BOOKING & VENUE DETAILS (AGODA / TRAVELOKA STYLE)
    ====================================================================== -->
    <main id="view-booking" class="flex-grow pb-28 lg:pb-12">

        <!-- Venue Hero Banner Card -->
        <section class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <!-- Venue Visual Showcase (SVG Pitch Graphic + Photos) -->
                    <div class="lg:col-span-5 relative rounded-2xl overflow-hidden shadow-md bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-900 h-48 sm:h-56 flex items-center justify-center p-4 border border-emerald-600/30">
                        <!-- Stylized Mini Soccer Pitch SVG -->
                        <svg viewBox="0 0 400 240" class="w-full h-full opacity-90">
                            <rect x="10" y="10" width="380" height="220" rx="8" fill="#059669" stroke="#ffffff" stroke-width="3" stroke-opacity="0.8" />
                            <line x1="200" y1="10" x2="200" y2="230" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.8" />
                            <circle cx="200" cy="120" r="36" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.8" />
                            <circle cx="200" cy="120" r="4" fill="#ffffff" />
                            <!-- Penalty Areas -->
                            <rect x="10" y="60" width="55" height="120" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.8" />
                            <rect x="335" y="60" width="55" height="120" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-opacity="0.8" />
                            <!-- Goals -->
                            <rect x="2" y="95" width="8" height="50" fill="none" stroke="#ffffff" stroke-width="2" />
                            <rect x="390" y="95" width="8" height="50" fill="none" stroke="#ffffff" stroke-width="2" />
                        </svg>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex flex-col justify-between p-4">
                            <div class="flex flex-wrap justify-between items-start gap-2">
                                <span class="bg-emerald-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span> Buka Hari Ini (06:00 - 24:00)
                                </span>
                                <span class="bg-black/60 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-lg">
                                    Rumput FIFA Quality Pro
                                </span>
                            </div>
                            <div class="text-white">
                                <p class="text-xs text-emerald-200 font-medium">Konfirmasi Instan • Tanpa Antre</p>
                                <p class="text-sm font-bold">1 Lapangan Standar Internasional (7v7 & 8v8)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Venue Info & Facilities -->
                    <div class="lg:col-span-7 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-bold bg-brand-100 text-brand-700">Arena Olahraga Terbaik</span>
                                <div class="flex items-center text-amber-400 text-sm">
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <span class="ml-1.5 text-gray-800 font-bold">4.9</span>
                                    <span class="ml-1 text-gray-500 text-xs">(428 ulasan terverifikasi)</span>
                                </div>
                            </div>

                            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">VINZ MINI SOCCER ARENA</h1>
                            <p class="text-sm text-gray-600 mt-1 flex items-start sm:items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-brand-500 shrink-0 mt-0.5 sm:mt-0"></i>
                                <span>
                                    Kadilangu, Kauman, Kec. Batang, Kabupaten Batang, Jawa Tengah 51216 •
                                    <a href="https://maps.app.goo.gl/3w4dcybjLFGPhWLt6"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-brand-600 font-semibold hover:underline">
                                        Lihat Peta
                                    </a>
                                </span>
                            </p>
                        </div>

                        <!-- Facilities Pills -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2.5">Fasilitas Unggulan Venue</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                <div class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                    <i data-lucide="car" class="w-4 h-4 text-brand-500"></i>
                                    <span>Parkir Luas Gratis</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                    <i data-lucide="droplets" class="w-4 h-4 text-brand-500"></i>
                                    <span>Kamar Mandi & Ruang Ganti</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                    <i data-lucide="coffee" class="w-4 h-4 text-brand-500"></i>
                                    <span>Vinz Cafe</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                    <i data-lucide="moon" class="w-4 h-4 text-brand-500"></i>
                                    <span>Musholla Nyaman</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                    <i data-lucide="users" class="w-4 h-4 text-brand-500"></i>
                                    <span>Vinz Warmindo</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs font-medium text-gray-700 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                                    <i data-lucide="shirt" class="w-4 h-4 text-brand-500"></i>
                                    <span>Rompi & Bola</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Booking Stepper Indicator -->
        <div class="bg-brand-900 text-white py-3 shadow-inner">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between sm:justify-center gap-1.5 sm:gap-8 text-xs sm:text-sm">
                    <button onclick="goToStep(1)" id="step-ind-1" class="flex items-center gap-2 font-bold text-white">
                        <span class="w-6 h-6 shrink-0 rounded-full bg-accent-500 text-white flex items-center justify-center text-xs font-extrabold">1</span>
                        <span class="step-label">Pilih Jadwal</span>
                    </button>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-brand-400"></i>
                    <button onclick="validateAndGoStep(2)" id="step-ind-2" class="flex items-center gap-2 font-medium text-brand-200 hover:text-white transition">
                        <span class="w-6 h-6 shrink-0 rounded-full bg-brand-700 text-brand-200 flex items-center justify-center text-xs font-bold">2</span>
                        <span class="step-label hidden sm:inline">Data Pemesan</span>
                    </button>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-brand-400"></i>
                    <button onclick="validateAndGoStep(3)" id="step-ind-3" class="flex items-center gap-2 font-medium text-brand-200 hover:text-white transition">
                        <span class="w-6 h-6 shrink-0 rounded-full bg-brand-700 text-brand-200 flex items-center justify-center text-xs font-bold">3</span>
                        <span class="step-label hidden sm:inline">Pembayaran</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Workspace Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- LEFT COLUMN: Interactive Steps (8 cols on desktop) -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- =========================================================
                         STEP 1: SCHEDULE & ADD-ONS SELECTION
                    ========================================================== -->
                    <div id="step-content-1" class="space-y-6">

                        <!-- Card 0: Booking Member -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                        <i data-lucide="badge-check" class="w-5 h-5 text-sport-600"></i>
                                        Booking Member
                                    </h2>
                                    <p class="text-xs text-gray-500">Member bisa input beberapa jadwal sekaligus (maks. 4 jadwal per bulan) dan mendapat diskon. Belum member? Daftar langsung di sini, datanya otomatis tercatat sebagai member.</p>
                                </div>
                                <button type="button" onclick="toggleMemberMode()" id="member-toggle" class="shrink-0 px-3.5 py-2 rounded-lg text-xs font-bold border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                                    Saya Member
                                </button>
                            </div>
                            <div id="member-panel" class="hidden mt-4 pt-4 border-t border-gray-100">
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Kode Member / Nomor WhatsApp</label>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input type="text" id="member-query" onkeydown="if(event.key==='Enter'){event.preventDefault();verifyMember();}" placeholder="Contoh: MBR-001 atau 81234567890" class="flex-grow px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition">
                                    <button type="button" onclick="verifyMember()" class="px-5 py-2.5 rounded-xl bg-sport-600 hover:bg-sport-700 text-white font-bold text-sm shadow-sm transition">Cek Member</button>
                                </div>
                                <div id="member-info" class="mt-3"></div>

                                <button type="button" id="member-register-toggle" onclick="toggleRegister()" class="mt-3 text-xs font-bold text-sport-700 hover:underline flex items-center gap-1.5">
                                    <i data-lucide="user-plus" class="w-4 h-4"></i> <span id="member-register-toggle-label">Belum jadi member? Daftar di sini</span>
                                </button>

                                <div id="member-register" class="hidden mt-3 bg-sport-50/60 border border-sport-100 rounded-xl p-3.5 sm:p-4">
                                    <p class="text-xs font-bold text-gray-800">Daftar Member Baru</p>
                                    <p class="text-[11px] text-gray-500 mb-3">Setelah mendaftar, Anda langsung bisa memilih jadwal sebagai member, dan data Anda otomatis muncul di menu Member pada admin.</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                            <input type="text" id="reg-name" autocomplete="name" placeholder="Contoh: Budi Santoso" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition bg-white">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                            <input type="tel" id="reg-phone" inputmode="tel" autocomplete="tel" placeholder="81234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition bg-white">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nama Tim</label>
                                            <input type="text" id="reg-team" placeholder="Contoh: GARUDA FC" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition uppercase bg-white">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Email</label>
                                            <input type="email" id="reg-email" autocomplete="email" placeholder="timanda@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition bg-white">
                                        </div>
                                    </div>
                                    <button type="button" onclick="registerMember()" class="mt-3 w-full sm:w-auto px-5 py-2.5 rounded-xl bg-sport-600 hover:bg-sport-700 text-white font-bold text-sm shadow-sm transition">Daftar & Jadi Member</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card 1: Date & Session Picker -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 sm:p-6">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                        <i data-lucide="calendar" class="w-5 h-5 text-brand-500"></i>
                                        Pilih Tanggal & Sesi
                                    </h2>
                                    <p class="text-xs text-gray-500">Lapangan Utama • jadwal dibagi per sesi pagi, sore, dan malam</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 self-start sm:self-auto px-3 py-1.5 rounded-lg bg-sport-50 text-sport-700 text-xs font-bold border border-sport-100">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Lapangan Utama
                                </span>
                            </div>

                            <!-- Horizontal Traveloka-style Date Strip -->
                            <div class="relative">
                                <div id="date-strip" class="flex gap-2 sm:gap-2.5 overflow-x-auto no-scrollbar pb-2">
                                    <!-- Populated via JS -->
                                </div>
                            </div>
                            <p id="regular-note" class="mt-2 text-[11px] sm:text-xs text-brand-700 bg-brand-50 border border-brand-100 rounded-lg px-3 py-2 flex items-start gap-2">
                                <i data-lucide="calendar-clock" class="w-4 h-4 shrink-0 mt-px"></i>
                                <span id="regular-note-text"></span>
                            </p>

                            <!-- Legend & Quick Filter -->
                            <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-4 text-xs">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3.5 h-3.5 rounded bg-white border-2 border-sport-500 inline-block"></span>
                                        <span class="font-medium text-gray-700">Tersedia</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3.5 h-3.5 rounded bg-brand-600 inline-block"></span>
                                        <span class="font-medium text-gray-700">Dipilih</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3.5 h-3.5 rounded bg-gray-200 border border-gray-300 inline-block"></span>
                                        <span class="font-medium text-gray-400">Terisi / Booked</span>
                                    </div>
                                </div>
                                <span class="text-xs font-medium text-brand-600 bg-brand-50 px-2.5 py-1 rounded-lg">
                                    💡 Bisa pilih lebih dari 1 jam sekaligus
                                </span>
                            </div>

                            <!-- Time Slots Grid -->
                            <div class="mt-4">
                                <div id="slots-grid" class="space-y-6">
                                    <!-- Populated via JS -->
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Add-ons per jadwal -->
                        <div id="addons-card" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 sm:p-6 scroll-mt-20">
                            <h2 class="text-lg font-bold text-gray-900 flex flex-wrap items-center gap-x-2 gap-y-1 mb-1">
                                <i data-lucide="sparkles" class="w-5 h-5 text-accent-500"></i>
                                Tambahan Layanan
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-bold uppercase">Wajib dipilih</span>
                            </h2>
                            <p class="text-xs text-gray-500 mb-4">Baca pilihan layanan di bawah, lalu tentukan untuk tiap jadwal. Jika tidak membutuhkan, pilih <strong>"Tanpa Tambahan"</strong> secara manual. Anda baru bisa lanjut booking setelah semua jadwal punya pilihan.</p>

                            <div id="schedule-addons-list" class="space-y-3">
                                <!-- Populated via JS -->
                            </div>
                        </div>
                    </div>

                    <!-- =========================================================
                         STEP 2: CUSTOMER & TEAM DETAILS
                    ========================================================== -->
                    <div id="step-content-2" class="hidden space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                        <i data-lucide="user-check" class="w-5 h-5 text-brand-500"></i>
                                        Detail Pemesan & Identitas Tim
                                    </h2>
                                    <p class="text-xs text-gray-500">E-Ticket dan kode akses lapangan akan dikirim ke WhatsApp & Email Anda</p>
                                </div>
                                <button onclick="goToStep(1)" class="shrink-0 text-xs font-semibold text-brand-600 hover:underline flex items-center gap-1 py-1">
                                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Ubah Jadwal
                                </button>
                            </div>

                            <form id="customer-form" class="space-y-4" onsubmit="event.preventDefault(); validateAndGoStep(3);">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Nama Lengkap Pemesan <span class="text-red-500">*</span></label>
                                        <input type="text" id="cust-name" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Nama Tim / Komunitas <span class="text-red-500">*</span></label>
                                        <input type="text" id="cust-team" required placeholder="Contoh: GARUDA FC" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition uppercase">
                                        <p class="text-[11px] text-gray-400 mt-1">Nama tim akan tampil pada papan jadwal arena.</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Nomor WhatsApp Aktif <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <span class="absolute left-3.5 top-2.5 text-sm font-semibold text-gray-500">+62</span>
                                            <input type="tel" id="cust-phone" required placeholder="81234567890" class="w-full pl-12 pr-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                                        <input type="email" id="cust-email" required placeholder="timanda@email.com" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm outline-none transition">
                                    </div>
                                </div>

                                <div class="bg-blue-50 border border-blue-100 rounded-xl p-3.5 flex items-start gap-3">
                                    <i data-lucide="info" class="w-5 h-5 text-brand-600 shrink-0 mt-0.5"></i>
                                    <div class="text-xs text-blue-900 leading-relaxed">
                                        <strong>Kebijakan Reschedule:</strong> Perubahan jadwal dapat dilakukan maksimal H-1 (24 jam sebelum kick-off) melalui konfirmasi admin dengan menunjukkan kode E-Ticket.
                                    </div>
                                </div>

                                <div class="pt-2 flex justify-end">
                                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-accent-500 hover:bg-accent-600 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                                        <span>Lanjut ke Pembayaran</span>
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- =========================================================
                         STEP 3: INSTANT PAYMENT (AGODA/TRAVELOKA CHECKOUT)
                    ========================================================== -->
                    <div id="step-content-3" class="hidden space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                        <i data-lucide="credit-card" class="w-5 h-5 text-brand-500"></i>
                                        Pembayaran Instan
                                    </h2>
                                    <p class="text-xs text-gray-500">Jadwal otomatis terkunci segera setelah pembayaran terkonfirmasi</p>
                                </div>
                                <button onclick="goToStep(2)" class="shrink-0 text-xs font-semibold text-brand-600 hover:underline flex items-center gap-1 py-1">
                                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Ubah Data
                                </button>
                            </div>

                            <!-- Payment Type: Full vs DP 50% -->
                            <div class="mb-6">
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Skema Pembayaran</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div onclick="setPaymentScheme('full')" id="scheme-full" class="cursor-pointer rounded-xl border-2 border-brand-500 bg-brand-50/50 p-3.5 transition relative">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-sm text-gray-900">Bayar Lunas (100%)</span>
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-sport-100 text-sport-700 rounded-full">Direkomendasikan</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Langsung siap main tanpa perlu pelunasan di lokasi.</p>
                                    </div>
                                    <div onclick="setPaymentScheme('dp')" id="scheme-dp" class="cursor-pointer rounded-xl border-2 border-gray-200 hover:border-gray-300 p-3.5 transition relative">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-sm text-gray-900">Down Payment (DP 50%)</span>
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-700 rounded-full">Kunci Jadwal</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Sisa 50% dibayarkan tunai/QRIS di kasir sebelum kick-off.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Methods Accordion/Tabs -->
                            <div class="space-y-3">
                                <label class="block text-xs font-bold text-gray-700 uppercase">Pilih Metode Pembayaran</label>

                                <!-- Method 1: QRIS -->
                                <div onclick="selectPaymentMethod('QRIS')" id="pm-QRIS" class="pm-card cursor-pointer rounded-xl border-2 border-brand-500 bg-brand-50/30 p-4 transition">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 shrink-0 rounded-lg bg-white border border-gray-200 flex items-center justify-center font-black text-xs text-gray-800 shadow-xs">
                                                QRIS
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-gray-900">QRIS Instan (Semua Bank & E-Wallet)</p>
                                                <p class="text-xs text-gray-500">Scan menggunakan GoPay, OVO, DANA, ShopeePay, BCA Mobile, Livin'</p>
                                            </div>
                                        </div>
                                        <div class="w-5 h-5 shrink-0 rounded-full border-2 border-brand-500 flex items-center justify-center">
                                            <div class="w-2.5 h-2.5 rounded-full bg-brand-500"></div>
                                        </div>
                                    </div>

                                    <!-- QRIS Simulation Box -->
                                    <div id="pm-detail-QRIS" class="mt-4 pt-4 border-t border-gray-200/80 flex flex-col sm:flex-row items-center gap-5 bg-white p-4 rounded-xl">
                                        <!-- Generated Crisp SVG QR Code -->
                                        <div class="p-2.5 bg-white border-2 border-gray-900 rounded-xl shrink-0">
                                            <svg class="w-32 h-32" viewBox="0 0 100 100">
                                                <rect width="100" height="100" fill="#fff" />
                                                <!-- Finder patterns -->
                                                <path d="M10,10 h25 v25 h-25 z M15,15 v15 h15 v-15 z M19,19 h7 v7 h-7 z" fill="#111" />
                                                <path d="M65,10 h25 v25 h-25 z M70,15 v15 h15 v-15 z M74,19 h7 v7 h-7 z" fill="#111" />
                                                <path d="M10,65 h25 v25 h-25 z M15,70 v15 h15 v-15 z M19,74 h7 v7 h-7 z" fill="#111" />
                                                <!-- Data modules -->
                                                <rect x="42" y="12" width="6" height="6" fill="#111" />
                                                <rect x="52" y="18" width="6" height="12" fill="#111" />
                                                <rect x="12" y="42" width="12" height="6" fill="#111" />
                                                <rect x="30" y="45" width="15" height="6" fill="#111" />
                                                <rect x="50" y="42" width="8" height="8" fill="#0284c7" />
                                                <rect x="65" y="45" width="10" height="6" fill="#111" />
                                                <rect x="80" y="42" width="8" height="14" fill="#111" />
                                                <rect x="42" y="60" width="6" height="15" fill="#111" />
                                                <rect x="55" y="65" width="12" height="6" fill="#111" />
                                                <rect x="75" y="68" width="14" height="6" fill="#111" />
                                                <rect x="45" y="82" width="18" height="6" fill="#111" />
                                                <rect x="70" y="80" width="8" height="10" fill="#111" />
                                            </svg>
                                        </div>
                                        <div class="text-center sm:text-left space-y-1.5">
                                            <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[11px] font-bold rounded-md">NMID: ID1026889900112 • VINZ MINI SOCCER</span>
                                            <p class="text-xs text-gray-600">1. Buka aplikasi m-Banking atau E-Wallet Anda.</p>
                                            <p class="text-xs text-gray-600">2. Scan kode QR di samping atau simpan gambar QR.</p>
                                            <p class="text-xs text-gray-600">3. Klik tombol <strong>"Konfirmasi & Bayar Sekarang"</strong> untuk menerbitkan E-Ticket otomatis.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Method 2: Virtual Account -->
                                <div onclick="selectPaymentMethod('VA')" id="pm-VA" class="pm-card cursor-pointer rounded-xl border-2 border-gray-200 hover:border-gray-300 p-4 transition">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 shrink-0 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-brand-600">
                                                <i data-lucide="landmark" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-gray-900">Transfer Virtual Account (Cek Otomatis)</p>
                                                <p class="text-xs text-gray-500">BCA Virtual Account, Mandiri, BNI, BRI</p>
                                            </div>
                                        </div>
                                        <div class="pm-radio w-5 h-5 shrink-0 rounded-full border-2 border-gray-300 flex items-center justify-center"></div>
                                    </div>

                                    <div id="pm-detail-VA" class="hidden mt-4 pt-4 border-t border-gray-200 bg-white p-4 rounded-xl space-y-3">
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" onclick="event.stopPropagation(); selectBank('BCA', '880120812998877')" class="bank-pill px-3 py-1.5 rounded-lg text-xs font-bold border border-brand-500 bg-brand-50 text-brand-700">BCA VA</button>
                                            <button type="button" onclick="event.stopPropagation(); selectBank('Mandiri', '890120812998877')" class="bank-pill px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600">Mandiri VA</button>
                                            <button type="button" onclick="event.stopPropagation(); selectBank('BNI', '824120812998877')" class="bank-pill px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600">BNI VA</button>
                                            <button type="button" onclick="event.stopPropagation(); selectBank('BRI', '262150812998877')" class="bank-pill px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600">BRI VA</button>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                            <div>
                                                <p class="text-[11px] text-gray-500" id="selected-bank-label">Nomor Virtual Account BCA</p>
                                                <p class="text-sm sm:text-base font-mono font-extrabold text-gray-900 tracking-wider break-all" id="va-number-display">880120812998877</p>
                                            </div>
                                            <button type="button" onclick="event.stopPropagation(); copyVA()" class="px-3 py-1.5 bg-white border border-gray-300 hover:bg-gray-100 rounded-lg text-xs font-bold text-gray-700 flex items-center gap-1.5 shadow-2xs">
                                                <i data-lucide="copy" class="w-3.5 h-3.5"></i> Salin
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Method 3: E-Wallet -->
                                <div onclick="selectPaymentMethod('EWALLET')" id="pm-EWALLET" class="pm-card cursor-pointer rounded-xl border-2 border-gray-200 hover:border-gray-300 p-4 transition">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 shrink-0 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-sport-600">
                                                <i data-lucide="smartphone" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-gray-900">E-Wallet Instan</p>
                                                <p class="text-xs text-gray-500">GoPay, OVO, DANA, ShopeePay</p>
                                            </div>
                                        </div>
                                        <div class="pm-radio w-5 h-5 shrink-0 rounded-full border-2 border-gray-300 flex items-center justify-center"></div>
                                    </div>
                                    <div id="pm-detail-EWALLET" class="hidden mt-4 pt-4 border-t border-gray-200 bg-white p-4 rounded-xl">
                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                            <button type="button" onclick="event.stopPropagation(); selectEwallet('GoPay')" class="ewallet-btn py-2 px-3 rounded-lg border-2 border-brand-500 bg-brand-50 text-xs font-bold text-brand-700">GoPay</button>
                                            <button type="button" onclick="event.stopPropagation(); selectEwallet('OVO')" class="ewallet-btn py-2 px-3 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700">OVO</button>
                                            <button type="button" onclick="event.stopPropagation(); selectEwallet('DANA')" class="ewallet-btn py-2 px-3 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700">DANA</button>
                                            <button type="button" onclick="event.stopPropagation(); selectEwallet('ShopeePay')" class="ewallet-btn py-2 px-3 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700">ShopeePay</button>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-2.5">Notifikasi pembayaran push akan dikirimkan ke aplikasi <strong id="selected-ewallet-name">GoPay</strong> yang terhubung dengan nomor WhatsApp Anda.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Final Submit CTA -->
                            <div class="mt-6 pt-5 border-t border-gray-200">
                                <button onclick="processFinalBooking()" id="btn-confirm-pay" class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-accent-500 to-accent-600 hover:from-accent-600 hover:to-orange-700 text-white font-extrabold text-base shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                                    <i data-lucide="lock" class="w-5 h-5"></i>
                                    <span>Konfirmasi & Bayar Sekarang</span>
                                </button>
                                <p class="text-center text-[11px] text-gray-400 mt-2.5 flex items-center justify-center gap-1">
                                    <i data-lucide="shield" class="w-3.5 h-3.5 text-sport-500"></i>
                                    Transaksi aman & terenkripsi. E-Ticket langsung terbit otomatis.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: Sticky Booking Summary Card (Desktop) -->
                <div class="lg:col-span-4 lg:sticky lg:top-20">
                    <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-brand-700 to-brand-900 px-5 py-4 text-white">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-brand-200">Ringkasan Pesanan</span>
                                <span id="summary-court-badge" class="px-2 py-0.5 rounded bg-white/15 text-xs font-semibold">Lapangan Utama</span>
                            </div>
                            <p id="summary-date-display" class="text-base font-bold mt-1">-</p>
                        </div>

                        <div class="p-5 space-y-4">
                            <!-- Selected Slots List -->
                            <div>
                                <div class="flex items-center justify-between text-xs font-bold text-gray-500 uppercase mb-2">
                                    <span>Slot Jam Terpilih</span>
                                    <span id="summary-slot-count">0 Sesi</span>
                                </div>
                                <div id="summary-slots-list" class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                    <div class="text-center py-6 px-3 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                                        <p class="text-xs text-gray-500">Belum ada jam yang dipilih.</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Silakan klik slot jam hijau di samping.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Selected Add-ons Summary -->
                            <div id="summary-addons-section" class="hidden pt-3 border-t border-gray-100">
                                <span class="block text-xs font-bold text-gray-500 uppercase mb-2">Tambahan Layanan</span>
                                <div id="summary-addons-list" class="space-y-1.5 text-xs"></div>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="pt-3 border-t border-gray-200 space-y-2 text-sm">
                                <div class="flex justify-between text-gray-600 text-xs">
                                    <span>Sewa Lapangan</span>
                                    <span id="price-field-total" class="font-semibold text-gray-800">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-gray-600 text-xs">
                                    <span>Layanan Tambahan</span>
                                    <span id="price-addon-total" class="font-semibold text-gray-800">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-gray-600 text-xs">
                                    <span>Biaya Layanan Aplikasi</span>
                                    <span id="price-service-fee" class="font-semibold text-sport-600">Gratis (Promo)</span>
                                </div>

                                <div id="price-discount-row" class="hidden flex justify-between text-gray-600 text-xs">
                                    <span id="price-discount-label">Diskon Member</span>
                                    <span id="price-discount-total" class="font-semibold text-sport-600">- Rp 0</span>
                                </div>

                                <div class="pt-2.5 border-t border-dashed border-gray-300 flex items-baseline justify-between">
                                    <div>
                                        <span class="font-bold text-gray-900 block">Total Pembayaran</span>
                                        <span id="price-scheme-note" class="text-[11px] text-gray-500">Pembayaran Lunas 100%</span>
                                    </div>
                                    <span id="price-grand-total" class="text-xl font-extrabold text-accent-600">Rp 0</span>
                                </div>

                                <div id="dp-remaining-box" class="hidden bg-amber-50 border border-amber-200 rounded-lg p-2.5 text-xs text-amber-800 flex justify-between">
                                    <span>Sisa pelunasan di venue:</span>
                                    <span id="price-remaining-dp" class="font-bold">Rp 0</span>
                                </div>
                            </div>

                            <!-- Primary Action Button (Desktop) -->
                            <div id="desktop-cta-wrapper" class="pt-2">
                                <button onclick="validateAndGoStep(2)" id="btn-next-step" disabled class="w-full py-3.5 px-4 rounded-xl bg-gray-300 text-gray-500 font-bold text-sm transition-all cursor-not-allowed flex items-center justify-center gap-2">
                                    <span>Pilih Jadwal Terlebih Dahulu</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Mobile Sticky Bottom Checkout Bar -->
    <div id="mobile-sticky-bar" class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 px-4 py-3 z-30 shadow-[0_-4px_12px_rgba(0,0,0,0.06)] flex items-center justify-between gap-3">
        <div>
            <p class="text-[11px] text-gray-500 font-medium" id="mobile-bar-slots">0 sesi dipilih</p>
            <p class="text-lg font-extrabold text-accent-600 leading-tight" id="mobile-bar-total">Rp 0</p>
        </div>
        <button onclick="handleMobileCta()" id="mobile-bar-btn" disabled class="px-5 py-3 rounded-xl bg-gray-300 text-gray-500 font-bold text-sm transition">
            Pilih Jadwal
        </button>
    </div>

    <!-- =====================================================================
         VIEW 2: E-TICKET / MY BOOKINGS HISTORY
    ====================================================================== -->
    <section id="view-tickets" class="hidden flex-grow max-w-4xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900">E-Ticket Saya</h2>
                <p class="text-sm text-gray-500">Seluruh riwayat booking. Tunjukkan E-Ticket kepada petugas lapangan saat check-in</p>
            </div>
        </div>

        <div id="tickets-list-container" class="space-y-6">
            <!-- Populated via JS -->
        </div>
    </section>

    <!-- =====================================================================
         MODAL: E-TICKET SUCCESS POPUP
    ====================================================================== -->
    <div id="eticket-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl animate-[fadeIn_0.2s_ease-out] my-8">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-sport-600 to-emerald-700 p-6 text-white text-center relative">
                <button onclick="closeEticketModal()" class="no-print absolute right-4 top-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                <div class="w-14 h-14 rounded-full bg-white text-sport-600 flex items-center justify-center mx-auto mb-3 shadow-md">
                    <i data-lucide="check-circle-2" class="w-9 h-9"></i>
                </div>
                <h3 class="text-xl font-extrabold">Booking Berhasil Terkonfirmasi!</h3>
                <p class="text-xs text-emerald-100 mt-1">Jadwal lapangan telah terkunci atas nama tim Anda</p>
            </div>

            <!-- Printable Ticket Body -->
            <div id="eticket-printable" class="p-6 bg-white">
                <div class="flex items-center justify-between pb-4 border-b border-dashed border-gray-300">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">KODE BOOKING</p>
                        <p id="modal-ticket-code" class="text-lg font-mono font-extrabold text-brand-600">VMS-2026-8821</p>
                    </div>
                    <span id="modal-ticket-status" class="px-3 py-1 rounded-full text-xs font-extrabold bg-sport-100 text-sport-700">LUNAS</span>
                </div>

                <div class="py-4 space-y-3 text-xs border-b border-dashed border-gray-300">
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Venue</span>
                        <span class="font-bold text-gray-900">VINZ MINI SOCCER ARENA</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Lapangan</span>
                        <span id="modal-ticket-court" class="font-bold text-gray-900">Lapangan Utama</span>
                    </div>
                    <div class="flex justify-between items-start gap-4">
                        <span class="text-gray-500">Jadwal & Jam</span>
                        <span id="modal-ticket-slots" class="font-bold text-brand-700 text-right">-</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-gray-500">Nama Tim / Pemesan</span>
                        <span id="modal-ticket-team" class="font-bold text-gray-900 uppercase">-</span>
                    </div>
                    <div id="modal-ticket-addons-row" class="hidden flex justify-between items-start">
                        <span class="text-gray-500">Layanan Tambahan</span>
                        <span id="modal-ticket-addons" class="font-medium text-gray-800 text-right">-</span>
                    </div>
                    <div id="modal-ticket-discount-row" class="hidden flex justify-between items-start">
                        <span class="text-gray-500">Diskon Member</span>
                        <span id="modal-ticket-discount" class="font-bold text-sport-700 text-right">-</span>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-between" id="modal-ticket-paybox">
                    <div>
                        <p class="text-[11px] text-gray-500">Total Dibayar (<span id="modal-ticket-method">QRIS</span>)</p>
                        <p id="modal-ticket-paid" class="text-lg font-extrabold text-gray-900">Rp 0</p>
                        <p id="modal-ticket-rem" class="text-[11px] font-semibold text-amber-600 hidden">Sisa di lokasi: Rp 0</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="no-print px-6 pb-6 pt-2 flex gap-3">
                <button onclick="window.print()" class="flex-1 py-3 px-4 rounded-xl border border-gray-300 hover:bg-gray-50 text-gray-800 font-bold text-xs flex items-center justify-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak / Simpan PDF
                </button>
                <button onclick="closeEticketModal(); switchMainTab('tickets');" class="flex-1 py-3 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs flex items-center justify-center gap-1.5 shadow-sm">
                    <span>Lihat Semua Tiket</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        const C = VinzCore;
        const {
            ADDONS_CATALOG,
            SESSIONS,
            FIELD_NAME,
            MEMBER_MAX_PER_MONTH,
            esc,
            rupiah: formatRupiah
        } = C;

        // --- 1. STATE ---
        let availableDates = [];

        function buildDates(n) {
            const today = C.todayIso();
            availableDates = [];
            for (let i = 0; i < n; i++) {
                const iso = C.addDays(today, i);
                const d = C.parseIso(iso);
                availableDates.push({
                    iso,
                    dayName: i === 0 ? 'Hari Ini' : (i === 1 ? 'Besok' : C.DAY[d.getDay()]),
                    dayNum: d.getDate(),
                    monthName: C.MONTH[d.getMonth()],
                    fullLabel: C.dateLabel(iso)
                });
            }
        }

        // Reguler: hanya dari hari ini sampai akhir bulan berjalan.
        // Bulan berikutnya otomatis terbuka saat tanggal 1 (dihitung dari tanggal hari ini).
        function buildRegularDates() {
            const n = Math.round((C.parseIso(C.regularMaxDate()) - C.parseIso(C.todayIso())) / 86400000) + 1;
            buildDates(n);
        }

        let state = {
            showAddonErrors: false,
            currentStep: 1,
            selectedDate: C.todayIso(),
            selection: [], // [{ date, hour, addons: [] }]
            memberMode: false,
            member: null, // member terverifikasi
            paymentScheme: 'full', // 'full' | 'dp'
            paymentMethod: 'QRIS',
            selectedBank: 'BCA',
            selectedEwallet: 'GoPay',
            processing: false
        };

        const memberDiscountPct = () => state.member ? (Number(C.getRates().memberDiscount) || 0) : 0;
        const findSel = (date, hour) => state.selection.find(s => s.date === date && s.hour === hour);
        const sortSelection = () => C.sortSlots(state.selection);

        // --- 2. RENDER ---
        function renderDateStrip() {
            const container = document.getElementById('date-strip');
            container.innerHTML = availableDates.map(d => {
                const isSelected = d.iso === state.selectedDate;
                const hasPick = state.selection.some(s => s.date === d.iso);
                return `
                    <button onclick="selectDate('${d.iso}')" class="relative shrink-0 w-20 sm:w-24 py-2.5 px-2 rounded-xl border-2 transition-all flex flex-col items-center justify-center ${
                        isSelected
                        ? 'border-brand-600 bg-brand-600 text-white shadow-md'
                        : 'border-gray-200 bg-white hover:border-brand-300 text-gray-700'
                    }">
                        ${hasPick ? `<span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full ${isSelected ? 'bg-white' : 'bg-accent-500'}"></span>` : ''}
                        <span class="text-[11px] font-semibold ${isSelected ? 'text-brand-100' : 'text-gray-400'}">${d.dayName}</span>
                        <span class="text-lg font-extrabold leading-tight my-0.5">${d.dayNum}</span>
                        <span class="text-[11px] font-medium ${isSelected ? 'text-white' : 'text-gray-500'}">${d.monthName}</span>
                    </button>
                `;
            }).join('');
        }

        function renderSlotsGrid() {
            const grid = document.getElementById('slots-grid');
            const bookings = C.getBookings();
            const date = state.selectedDate;

            grid.innerHTML = SESSIONS.map(sess => {
                const cards = [];
                for (let h = sess.from; h < sess.to; h++) {
                    const owner = C.slotOwner(date, h, bookings);
                    const isSelected = !!findSel(date, h);
                    const isPast = C.isUnbookable(date, h);
                    const price = C.hourPrice(h);
                    const label = C.hourLabel(h);

                    if (owner) {
                        cards.push(`
                            <div class="p-3 rounded-xl border border-gray-200 bg-gray-100 opacity-85 flex flex-col justify-between select-none">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-gray-500 line-through">${label}</span>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-600">TERISI</span>
                                </div>
                                <div class="mt-2">
                                    <p class="text-xs font-extrabold text-gray-600 truncate uppercase">${esc(owner.booking.teamName)}</p>
                                    <p class="text-[10px] text-gray-400">Booked • ${esc(owner.booking.code)}</p>
                                </div>
                            </div>`);
                    } else if (isPast) {
                        cards.push(`
                            <div class="p-3 rounded-xl border border-gray-100 bg-gray-50 opacity-50 flex flex-col justify-between select-none">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-gray-400">${label}</span>
                                    <span class="text-[10px] font-semibold text-gray-400">Lewat</span>
                                </div>
                                <p class="text-xs font-semibold text-gray-400 mt-2">Tidak tersedia</p>
                            </div>`);
                    } else {
                        cards.push(`
                            <button onclick="toggleSlot(${h})" class="text-left p-3 rounded-xl border-2 transition-all flex flex-col justify-between group ${
                                isSelected
                                ? 'border-brand-600 bg-brand-600 text-white shadow-md scale-[1.01]'
                                : 'border-sport-500/40 bg-white hover:border-sport-500 hover:bg-sport-50/40 text-gray-800'
                            }">
                                <div class="flex items-center justify-between w-full">
                                    <span class="text-xs font-extrabold ${isSelected ? 'text-white' : 'text-gray-900'}">${label}</span>
                                    ${isSelected
                                        ? '<i data-lucide="check-circle-2" class="w-4 h-4 text-white"></i>'
                                        : '<span class="w-2 h-2 rounded-full bg-sport-500"></span>'}
                                </div>
                                <div class="mt-2.5 w-full">
                                    <p class="text-sm font-extrabold ${isSelected ? 'text-white' : 'text-sport-700'}">${formatRupiah(price)}</p>
                                </div>
                            </button>`);
                    }
                }
                return `
                    <div>
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center ${sess.badge}"><i data-lucide="${sess.icon}" class="w-4 h-4"></i></span>
                                <div>
                                    <p class="text-sm font-extrabold text-gray-900 leading-tight">${sess.label}</p>
                                    <p class="text-[11px] text-gray-500">${sess.range}</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-sport-700">${formatRupiah(C.hourPrice(sess.from))} / jam</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">${cards.join('')}</div>
                    </div>`;
            }).join('');
            lucide.createIcons();
        }

        function renderScheduleAddons() {
            const el = document.getElementById('schedule-addons-list');
            if (state.selection.length === 0) {
                el.innerHTML = `
                    <div class="text-center py-6 px-3 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <p class="text-xs text-gray-500">Pilih jadwal terlebih dahulu.</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Layanan tambahan dipilih untuk setiap jadwal.</p>
                    </div>`;
                return;
            }
            el.innerHTML = state.selection.map(s => {
                const ready = !!s.addonsReady; // sudah ada pilihan eksplisit dari customer
                const none = ready && s.addons.length === 0; // "Tanpa Tambahan" hanya aktif bila dipilih manual
                const chips = ADDONS_CATALOG.map(a => {
                    const on = s.addons.includes(a.id);
                    return `
                        <button type="button" onclick="toggleSlotAddon('${s.date}', ${s.hour}, '${a.id}')" class="flex items-center gap-2 px-3 py-2.5 rounded-xl border-2 text-left transition-all ${on ? 'border-brand-500 bg-brand-50/40' : 'border-gray-200 hover:border-gray-300 bg-white'}">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 ${on ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600'}"><i data-lucide="${a.icon}" class="w-4 h-4"></i></span>
                            <span class="min-w-0">
                                <span class="block text-xs font-bold text-gray-900">${a.name}</span>
                                <span class="block text-[11px] text-gray-500 leading-snug">${a.desc}</span>
                                <span class="block text-xs font-extrabold text-brand-600 mt-0.5">+ ${formatRupiah(a.price)}</span>
                            </span>
                        </button>`;
                }).join('');
                const box = ready ? 'border-gray-200' :
                    (state.showAddonErrors ? 'border-red-400 bg-red-50/60' : 'border-amber-300 bg-amber-50/40');
                const tag = ready ?
                    '<span class="px-2 py-0.5 rounded-full bg-sport-100 text-sport-700 text-[10px] font-bold">Sudah dipilih</span>' :
                    `<span class="px-2 py-0.5 rounded-full ${state.showAddonErrors ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800'} text-[10px] font-bold">Belum dipilih</span>`;
                return `
                    <div class="rounded-xl border-2 p-3 sm:p-3.5 ${box}">
                        <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 mb-2.5">
                            <div>
                                <p class="text-xs font-extrabold text-gray-900">${C.dateShort(s.date)} • ${C.hourLabel(s.hour)}</p>
                                <span class="text-[10px] font-semibold text-gray-400">${C.sessionOf(s.hour).label}</span>
                            </div>
                            ${tag}
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <button type="button" onclick="toggleSlotAddon('${s.date}', ${s.hour}, 'none')" class="flex items-center gap-2 px-3 py-2.5 rounded-xl border-2 text-left transition-all ${none ? 'border-brand-500 bg-brand-50/40' : 'border-gray-200 hover:border-gray-300 bg-white'}">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 ${none ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600'}"><i data-lucide="ban" class="w-4 h-4"></i></span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-bold text-gray-900">Tanpa Tambahan</span>
                                    <span class="block text-[11px] text-gray-500 leading-snug">Lanjut tanpa layanan tambahan</span>
                                </span>
                            </button>
                            ${chips}
                        </div>
                    </div>`;
            }).join('');
            lucide.createIcons();
        }

        function renderMemberInfo() {
            const box = document.getElementById('member-info');
            const regToggle = document.getElementById('member-register-toggle');
            if (regToggle) regToggle.classList.toggle('hidden', !!state.member);
            if (state.member) document.getElementById('member-register').classList.add('hidden');
            if (!state.member) {
                box.innerHTML = '';
                return;
            }
            const m = state.member;
            const mk = C.monthKey(state.selectedDate);
            const used = C.memberUsage(m.id, mk);
            const chosen = state.selection.filter(s => C.monthKey(s.date) === mk).length;
            const left = Math.max(0, MEMBER_MAX_PER_MONTH - used - chosen);
            box.innerHTML = `
                <div class="bg-sport-50 border border-sport-100 rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-sm font-extrabold text-gray-900 flex items-center gap-1.5"><i data-lucide="badge-check" class="w-4 h-4 text-sport-600"></i> ${esc(m.name)} <span class="text-[11px] font-bold text-sport-700">(${esc(m.id)})</span></p>
                        <p class="text-[11px] text-gray-600">${esc(m.team || '-')} • Diskon member ${memberDiscountPct()}% dari total harga</p>
                    </div>
                    <div class="text-xs text-sport-800 sm:text-right">
                        <p class="font-bold">Kuota ${C.monthLabel(mk)}: ${used + chosen}/${MEMBER_MAX_PER_MONTH} jadwal</p>
                        <p class="text-[11px]">Terpakai ${used} • Dipilih ${chosen} • Sisa ${left}</p>
                    </div>
                </div>`;
            lucide.createIcons();
        }

        function updateSummaryAndTotals() {
            sortSelection();
            const sel = state.selection;

            // header ringkasan
            const dates = [...new Set(sel.map(s => s.date))];
            document.getElementById('summary-date-display').textContent =
                dates.length > 1 ? `${dates.length} tanggal dipilih` : C.dateLabel(dates[0] || state.selectedDate);
            document.getElementById('summary-slot-count').textContent = `${sel.length} Sesi`;

            const slotsListEl = document.getElementById('summary-slots-list');
            if (sel.length === 0) {
                slotsListEl.innerHTML = `
                    <div class="text-center py-6 px-3 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <p class="text-xs text-gray-500">Belum ada jam yang dipilih.</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Silakan klik slot jam hijau di samping.</p>
                    </div>`;
            } else {
                slotsListEl.innerHTML = sel.map(s => `
                    <div class="flex items-center justify-between bg-brand-50/70 border border-brand-100 px-3 py-2 rounded-xl text-xs">
                        <div>
                            <span class="font-bold text-gray-900">${C.hourLabel(s.hour)}</span>
                            <span class="text-[10px] text-gray-500 block">${C.dateShort(s.date)} • ${FIELD_NAME}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-brand-700">${formatRupiah(C.hourPrice(s.hour))}</span>
                            <button onclick="removeSlot('${s.date}', ${s.hour})" class="text-gray-400 hover:text-red-500 p-0.5" title="Hapus jadwal">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>`).join('');
            }

            // layanan tambahan
            const addonRows = [];
            sel.forEach(s => s.addons.forEach(id => {
                const a = C.addonById(id);
                if (a) addonRows.push(`
                    <div class="flex justify-between text-gray-700">
                        <span>• ${a.name} <span class="text-gray-400">(${C.dateShort(s.date)} ${C.pad(s.hour)}:00)</span></span>
                        <span class="font-semibold">${formatRupiah(a.price)}</span>
                    </div>`);
            }));
            const addonsSection = document.getElementById('summary-addons-section');
            if (addonRows.length) {
                addonsSection.classList.remove('hidden');
                document.getElementById('summary-addons-list').innerHTML = addonRows.join('');
            } else {
                addonsSection.classList.add('hidden');
            }

            // harga + diskon member
            const pct = memberDiscountPct();
            const t = C.calcTotals(sel, pct);
            const payableNow = state.paymentScheme === 'dp' ? Math.round(t.total * 0.5) : t.total;
            const remainingDp = t.total - payableNow;

            document.getElementById('price-field-total').textContent = formatRupiah(t.fieldTotal);
            document.getElementById('price-addon-total').textContent = formatRupiah(t.addonTotal);
            document.getElementById('price-grand-total').textContent = formatRupiah(payableNow);

            const discRow = document.getElementById('price-discount-row');
            if (pct > 0 && t.subtotal > 0) {
                discRow.classList.remove('hidden');
                document.getElementById('price-discount-label').textContent = `Diskon Member (${pct}%)`;
                document.getElementById('price-discount-total').textContent = '- ' + formatRupiah(t.discountAmount);
            } else {
                discRow.classList.add('hidden');
            }

            const dpBox = document.getElementById('dp-remaining-box');
            if (state.paymentScheme === 'dp' && t.total > 0) {
                document.getElementById('price-scheme-note').textContent = 'Down Payment (DP 50%)';
                dpBox.classList.remove('hidden');
                document.getElementById('price-remaining-dp').textContent = formatRupiah(remainingDp);
            } else {
                document.getElementById('price-scheme-note').textContent = 'Pembayaran Lunas 100%';
                dpBox.classList.add('hidden');
            }

            // tombol lanjut: hanya butuh minimal 1 jadwal (layanan tambahan tidak wajib)
            const desktopBtn = document.getElementById('btn-next-step');
            const mobileBtn = document.getElementById('mobile-bar-btn');
            document.getElementById('mobile-bar-slots').textContent = `${sel.length} sesi dipilih • ${FIELD_NAME}`;
            document.getElementById('mobile-bar-total').textContent = formatRupiah(payableNow);

            const pendingAddons = sel.filter(s => !s.addonsReady).length;

            if (sel.length > 0) {
                desktopBtn.disabled = false;
                desktopBtn.className = 'w-full py-3.5 px-4 rounded-xl bg-accent-500 hover:bg-accent-600 text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer';
                mobileBtn.disabled = false;
                mobileBtn.className = 'px-5 py-3 rounded-xl bg-accent-500 hover:bg-accent-600 text-white font-bold text-sm shadow-md transition';

                if (state.currentStep === 1) {
                    desktopBtn.innerHTML = pendingAddons ?
                        `<span>Pilih Tambahan Layanan (${pendingAddons})</span> <i data-lucide="arrow-down" class="w-4 h-4"></i>` :
                        `<span>Lanjut Isi Data Tim</span> <i data-lucide="arrow-right" class="w-4 h-4"></i>`;
                    desktopBtn.onclick = () => validateAndGoStep(2);
                    mobileBtn.textContent = pendingAddons ? 'Pilih Layanan' : 'Lanjut Booking';
                } else if (state.currentStep === 2) {
                    desktopBtn.innerHTML = `<span>Lanjut ke Pembayaran</span> <i data-lucide="arrow-right" class="w-4 h-4"></i>`;
                    desktopBtn.onclick = () => validateAndGoStep(3);
                    mobileBtn.textContent = 'Pilih Bayar';
                } else {
                    desktopBtn.innerHTML = `<i data-lucide="lock" class="w-4 h-4"></i> <span>Bayar ${formatRupiah(payableNow)}</span>`;
                    desktopBtn.onclick = () => processFinalBooking();
                    mobileBtn.textContent = 'Bayar Sekarang';
                }
            } else {
                desktopBtn.disabled = true;
                desktopBtn.className = 'w-full py-3.5 px-4 rounded-xl bg-gray-200 text-gray-400 font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2';
                desktopBtn.innerHTML = `<span>Pilih Jadwal Terlebih Dahulu</span>`;
                mobileBtn.disabled = true;
                mobileBtn.className = 'px-5 py-3 rounded-xl bg-gray-200 text-gray-400 font-bold text-sm cursor-not-allowed';
                mobileBtn.textContent = 'Pilih Jadwal';
            }

            renderMemberInfo();
            lucide.createIcons();
        }

        function renderRegularNote() {
            const el = document.getElementById('regular-note-text');
            el.textContent = state.memberMode ?
                'Mode member: jadwal bisa dipilih hingga 30 hari ke depan (maks. ' + MEMBER_MAX_PER_MONTH + ' jadwal per bulan).' :
                C.regularOpenNote();
        }

        function renderAll() {
            renderRegularNote();
            renderDateStrip();
            renderSlotsGrid();
            renderScheduleAddons();
            updateSummaryAndTotals();
        }

        // --- 3. INTERAKSI JADWAL ---
        function selectDate(iso) {
            state.selectedDate = iso;
            if (!state.member) state.selection = []; // non-member: 1 tanggal per booking
            renderAll();
        }

        function toggleSlot(hour) {
            if (state.memberMode && !state.member) {
                showToast('Verifikasi kode member terlebih dahulu.', 'error');
                return;
            }
            const date = state.selectedDate;
            const existing = findSel(date, hour);
            if (existing) {
                state.selection = state.selection.filter(s => s !== existing);
            } else {
                if (state.member) {
                    const mk = C.monthKey(date);
                    const used = C.memberUsage(state.member.id, mk);
                    const chosen = state.selection.filter(s => C.monthKey(s.date) === mk).length;
                    if (used + chosen >= MEMBER_MAX_PER_MONTH) {
                        showToast(`Kuota member ${C.monthLabel(mk)} sudah penuh (maks. ${MEMBER_MAX_PER_MONTH} jadwal per bulan).`, 'error');
                        return;
                    }
                }
                state.selection.push({
                    date,
                    hour,
                    addons: [],
                    addonsReady: false
                });
            }
            renderAll();
        }

        function removeSlot(date, hour) {
            state.selection = state.selection.filter(s => !(s.date === date && s.hour === hour));
            renderAll();
        }

        function toggleSlotAddon(date, hour, addonId) {
            const s = findSel(date, hour);
            if (!s) return;
            if (addonId === 'none') {
                s.addons = [];
                s.addonsReady = true; // customer sengaja memilih "Tanpa Tambahan"
            } else {
                const i = s.addons.indexOf(addonId);
                if (i > -1) s.addons.splice(i, 1);
                else s.addons.push(addonId);
                s.addonsReady = s.addons.length > 0; // batal semua layanan -> kembali "belum dipilih"
            }
            if (state.selection.every(x => x.addonsReady)) state.showAddonErrors = false;
            renderScheduleAddons();
            updateSummaryAndTotals();
        }

        // --- 4. MEMBER ---
        function toggleMemberMode() {
            state.memberMode = !state.memberMode;
            const btn = document.getElementById('member-toggle');
            const panel = document.getElementById('member-panel');
            if (state.memberMode) {
                panel.classList.remove('hidden');
                btn.className = 'shrink-0 px-3.5 py-2 rounded-lg text-xs font-bold border border-sport-600 bg-sport-600 text-white transition';
                buildDates(30);
                document.getElementById('member-query').focus();
            } else {
                panel.classList.add('hidden');
                btn.className = 'shrink-0 px-3.5 py-2 rounded-lg text-xs font-bold border border-gray-300 text-gray-700 hover:bg-gray-50 transition';
                state.member = null;
                state.selection = [];
                state.selectedDate = C.todayIso();
                document.getElementById('member-query').value = '';
                document.getElementById('member-register').classList.add('hidden');
                buildRegularDates();
            }
            renderAll();
        }

        function verifyMember() {
            const q = document.getElementById('member-query').value;
            const m = C.findMember(q);
            if (!m) {
                state.member = null;
                showToast('Member tidak ditemukan. Cek kode/nomor Anda, atau daftar sebagai member baru.', 'error');
                openRegister(q);
                renderAll();
                return;
            }
            state.member = m;
            document.getElementById('cust-name').value = m.name;
            document.getElementById('cust-team').value = m.team || '';
            document.getElementById('cust-phone').value = m.phone;
            if (m.email) document.getElementById('cust-email').value = m.email;
            showToast(`Member terverifikasi: ${m.name}. Diskon ${memberDiscountPct()}% aktif.`, 'success');
            renderAll();
        }

        function setRegisterVisible(show) {
            document.getElementById('member-register').classList.toggle('hidden', !show);
            document.getElementById('member-register-toggle-label').textContent = show ? 'Tutup form pendaftaran' : 'Belum jadi member? Daftar di sini';
        }

        function toggleRegister() {
            const open = document.getElementById('member-register').classList.contains('hidden');
            setRegisterVisible(open);
            if (open) document.getElementById('reg-name').focus();
        }

        function openRegister(prefill) {
            setRegisterVisible(true);
            const digits = String(prefill || '').replace(/\D/g, '');
            if (digits.length >= 8 && !document.getElementById('reg-phone').value) document.getElementById('reg-phone').value = digits;
        }

        // Daftar member langsung dari halaman customer. Data tersimpan lewat C.addMember,
        // sehingga otomatis muncul di menu Member pada admin.
        function registerMember() {
            const v = id => document.getElementById(id).value.trim();
            const name = v('reg-name'),
                phone = v('reg-phone'),
                team = v('reg-team'),
                email = v('reg-email');
            if (!name || !phone) {
                showToast('Nama dan nomor WhatsApp wajib diisi.', 'error');
                return;
            }
            if (C.normalizePhone(phone).length < 9) {
                showToast('Nomor WhatsApp tidak valid.', 'error');
                return;
            }
            if (email && !/^\S+@\S+\.\S+$/.test(email)) {
                showToast('Format email tidak valid.', 'error');
                return;
            }

            const r = C.addMember({
                name,
                phone,
                team,
                email,
                via: 'website'
            });
            if (!r.ok) {
                showToast(r.error + ' Gunakan kolom "Cek Member" di atas.', 'error');
                return;
            }

            state.member = r.member;
            document.getElementById('member-query').value = r.member.id;
            document.getElementById('cust-name').value = r.member.name;
            document.getElementById('cust-team').value = r.member.team || '';
            document.getElementById('cust-phone').value = r.member.phone;
            if (r.member.email) document.getElementById('cust-email').value = r.member.email;
            ['reg-name', 'reg-phone', 'reg-team', 'reg-email'].forEach(id => document.getElementById(id).value = '');
            setRegisterVisible(false);
            showToast(`Pendaftaran berhasil! Kode member Anda: ${r.member.id}. Silakan pilih jadwal.`, 'success');
            renderAll();
        }

        // --- 5. PEMBAYARAN (UI) ---
        function setPaymentScheme(scheme) {
            state.paymentScheme = scheme;
            const fullCard = document.getElementById('scheme-full');
            const dpCard = document.getElementById('scheme-dp');
            const on = 'cursor-pointer rounded-xl border-2 border-brand-500 bg-brand-50/50 p-3.5 transition relative';
            const off = 'cursor-pointer rounded-xl border-2 border-gray-200 hover:border-gray-300 p-3.5 transition relative';
            fullCard.className = scheme === 'full' ? on : off;
            dpCard.className = scheme === 'dp' ? on : off;
            updateSummaryAndTotals();
        }

        function selectPaymentMethod(method) {
            state.paymentMethod = method;
            ['QRIS', 'VA', 'EWALLET'].forEach(m => {
                const card = document.getElementById(`pm-${m}`);
                const detail = document.getElementById(`pm-detail-${m}`);
                if (m === method) {
                    card.className = 'pm-card cursor-pointer rounded-xl border-2 border-brand-500 bg-brand-50/30 p-4 transition';
                    detail.classList.remove('hidden');
                } else {
                    card.className = 'pm-card cursor-pointer rounded-xl border-2 border-gray-200 hover:border-gray-300 p-4 transition';
                    detail.classList.add('hidden');
                }
            });
        }

        function selectBank(bankName, vaNumber) {
            state.selectedBank = bankName;
            document.getElementById('selected-bank-label').textContent = `Nomor Virtual Account ${bankName}`;
            document.getElementById('va-number-display').textContent = vaNumber;
            document.querySelectorAll('.bank-pill').forEach(btn => {
                btn.className = btn.textContent.includes(bankName) ?
                    'bank-pill px-3 py-1.5 rounded-lg text-xs font-bold border border-brand-500 bg-brand-50 text-brand-700' :
                    'bank-pill px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 text-gray-600';
            });
        }

        function copyVA() {
            const va = document.getElementById('va-number-display').textContent;
            const tempInput = document.createElement('input');
            tempInput.value = va;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            showToast(`Nomor VA ${state.selectedBank} (${va}) berhasil disalin!`, 'success');
        }

        function selectEwallet(walletName) {
            state.selectedEwallet = walletName;
            document.getElementById('selected-ewallet-name').textContent = walletName;
            document.querySelectorAll('.ewallet-btn').forEach(btn => {
                btn.className = btn.textContent === walletName ?
                    'ewallet-btn py-2 px-3 rounded-lg border-2 border-brand-500 bg-brand-50 text-xs font-bold text-brand-700' :
                    'ewallet-btn py-2 px-3 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700';
            });
        }

        // --- 6. STEPPER ---
        function goToStep(stepNum) {
            state.currentStep = stepNum;
            [1, 2, 3].forEach(n => {
                const content = document.getElementById(`step-content-${n}`);
                const ind = document.getElementById(`step-ind-${n}`);
                if (n === stepNum) {
                    content.classList.remove('hidden');
                    ind.className = 'flex items-center gap-2 font-bold text-white';
                    ind.querySelector('span').className = 'w-6 h-6 shrink-0 rounded-full bg-accent-500 text-white flex items-center justify-center text-xs font-extrabold';
                    ind.querySelector('.step-label').className = 'step-label';
                } else {
                    content.classList.add('hidden');
                    ind.className = 'flex items-center gap-2 font-medium text-brand-200 hover:text-white transition';
                    ind.querySelector('span').className = 'w-6 h-6 shrink-0 rounded-full bg-brand-700 text-brand-200 flex items-center justify-center text-xs font-bold';
                    ind.querySelector('.step-label').className = 'step-label hidden sm:inline';
                }
            });
            updateSummaryAndTotals();
            window.scrollTo({
                top: 180,
                behavior: 'smooth'
            });
        }

        // Setiap jadwal wajib punya pilihan layanan tambahan (atau "Tanpa Tambahan" yang dipilih manual),
        // supaya customer membaca dulu pilihan layanan sebelum lanjut booking.
        function ensureAddonsChosen() {
            sortSelection();
            const missing = state.selection.filter(s => !s.addonsReady);
            if (!missing.length) {
                state.showAddonErrors = false;
                return true;
            }
            state.showAddonErrors = true;
            if (state.currentStep !== 1) goToStep(1);
            renderScheduleAddons();
            const m = missing[0];
            const more = missing.length > 1 ? ` (+${missing.length - 1} jadwal lain)` : '';
            showToast(`Pilih layanan tambahan atau "Tanpa Tambahan" untuk ${C.dateShort(m.date)} ${C.hourLabel(m.hour)}${more}.`, 'error');
            const card = document.getElementById('addons-card');
            if (card) setTimeout(() => card.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            }), 60);
            return false;
        }

        function validateAndGoStep(targetStep) {
            if (state.selection.length === 0) {
                showToast('Silakan pilih minimal 1 slot jam lapangan terlebih dahulu.', 'error');
                return;
            }
            if (targetStep >= 2 && !ensureAddonsChosen()) return;
            if (targetStep === 3) {
                const name = document.getElementById('cust-name').value.trim();
                const team = document.getElementById('cust-team').value.trim();
                const phone = document.getElementById('cust-phone').value.trim();
                const email = document.getElementById('cust-email').value.trim();
                if (!name || !team || !phone || !email) {
                    goToStep(2);
                    showToast('Mohon lengkapi Nama Pemesan, Nama Tim, WhatsApp, dan Email.', 'error');
                    return;
                }
            }
            goToStep(targetStep);
        }

        function handleMobileCta() {
            if (state.currentStep === 1) validateAndGoStep(2);
            else if (state.currentStep === 2) validateAndGoStep(3);
            else processFinalBooking();
        }

        // --- 7. BOOKING FINAL (lewat PaymentGateway) ---
        async function processFinalBooking() {
            if (state.processing) return;
            state.processing = true;
            try {
                if (!ensureAddonsChosen()) return;
                const pct = memberDiscountPct();
                const t = C.calcTotals(state.selection, pct);
                const payableNow = state.paymentScheme === 'dp' ? Math.round(t.total * 0.5) : t.total;

                // Cek ketersediaan sebelum menagih
                const err = C.validateSlots(state.selection, state.member ? state.member.id : null, undefined, 'customer');
                if (err) {
                    showToast(err, 'error');
                    goToStep(1);
                    renderAll();
                    return;
                }

                let methodLabel = state.paymentMethod;
                if (state.paymentMethod === 'VA') methodLabel = `VA (${state.selectedBank})`;
                if (state.paymentMethod === 'EWALLET') methodLabel = `E-Wallet (${state.selectedEwallet})`;

                const custName = document.getElementById('cust-name').value.trim();
                const teamName = document.getElementById('cust-team').value.trim();
                const phone = document.getElementById('cust-phone').value.trim();
                const email = document.getElementById('cust-email').value.trim();

                // Payment gateway: saat ini simulasi (lihat C.PaymentGateway di vinz-core.js)
                const pay = await C.PaymentGateway.charge({
                    amount: payableNow,
                    totalAmount: t.total,
                    scheme: state.paymentScheme,
                    method: methodLabel,
                    customer: {
                        name: custName,
                        phone,
                        email
                    }
                });
                if (!pay.ok) {
                    showToast(pay.error || 'Pembayaran gagal.', 'error');
                    return;
                }
                if (pay.redirectUrl) {
                    window.location.href = pay.redirectUrl;
                    return;
                }

                const res = C.createBooking({
                    source: 'customer',
                    memberId: state.member ? state.member.id : null,
                    teamName,
                    customerName: custName,
                    phone,
                    email,
                    slots: state.selection,
                    scheme: state.paymentScheme,
                    method: methodLabel,
                    paymentProvider: pay.provider,
                    paymentRef: pay.reference
                });
                if (!res.ok) {
                    showToast(res.error, 'error');
                    goToStep(1);
                    renderAll();
                    return;
                }

                updateTicketBadge();
                openEticketModal(res.booking);

                state.selection = [];
                goToStep(1);
                renderAll();
                showToast('Pembayaran berhasil! E-Ticket Anda telah terbit.', 'success');
            } finally {
                state.processing = false;
            }
        }

        function bookingSlotLines(b) {
            return b.slots.map(s => `${C.dateShort(s.date)} • ${C.hourLabel(s.hour)}`);
        }

        function openEticketModal(codeOrBooking) {
            const booking = typeof codeOrBooking === 'string' ?
                C.getBookings().find(b => b.code === codeOrBooking) :
                codeOrBooking;
            if (!booking) return;

            document.getElementById('modal-ticket-code').textContent = booking.code;
            document.getElementById('modal-ticket-court').textContent = booking.field || FIELD_NAME;
            document.getElementById('modal-ticket-slots').innerHTML = bookingSlotLines(booking).map(esc).join('<br>') + `<br><span class="text-[11px] text-gray-500 font-medium">${booking.slots.length} Jam</span>`;
            document.getElementById('modal-ticket-team').textContent = `${booking.teamName} (${booking.customerName})`;
            document.getElementById('modal-ticket-method').textContent = booking.method;
            document.getElementById('modal-ticket-paid').textContent = formatRupiah(booking.paidAmount);

            const statusBadge = document.getElementById('modal-ticket-status');
            const remEl = document.getElementById('modal-ticket-rem');
            if (booking.status === 'DP') {
                statusBadge.textContent = 'DP 50% TERKONFIRMASI';
                statusBadge.className = 'px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800';
                remEl.textContent = `Sisa pelunasan di lokasi: ${formatRupiah(booking.remainingAmount)}`;
                remEl.classList.remove('hidden');
            } else {
                statusBadge.textContent = 'LUNAS • SIAP MAIN';
                statusBadge.className = 'px-3 py-1 rounded-full text-xs font-extrabold bg-sport-100 text-sport-700';
                remEl.classList.add('hidden');
            }

            const addonLines = [];
            booking.slots.forEach(s => (s.addons || []).forEach(id => {
                const a = C.addonById(id);
                if (a) addonLines.push(`${a.name} (${C.dateShort(s.date)} ${C.pad(s.hour)}:00)`);
            }));
            const addonsRow = document.getElementById('modal-ticket-addons-row');
            if (addonLines.length) {
                document.getElementById('modal-ticket-addons').innerHTML = addonLines.map(esc).join('<br>');
                addonsRow.classList.remove('hidden');
            } else {
                addonsRow.classList.add('hidden');
            }

            const discRow = document.getElementById('modal-ticket-discount-row');
            if (booking.discountAmount > 0) {
                document.getElementById('modal-ticket-discount').textContent = `${booking.discountPct}% (- ${formatRupiah(booking.discountAmount)})`;
                discRow.classList.remove('hidden');
            } else {
                discRow.classList.add('hidden');
            }

            document.getElementById('eticket-modal').classList.remove('hidden');
        }

        function closeEticketModal() {
            document.getElementById('eticket-modal').classList.add('hidden');
        }

        // --- 8. E-TICKET SAYA (semua riwayat booking) ---
        function renderTicketsHistory() {
            const container = document.getElementById('tickets-list-container');
            const list = C.getBookings().slice().sort((a, b) => (a.createdAt < b.createdAt ? 1 : -1));
            if (list.length === 0) {
                container.innerHTML = `<div class="bg-white p-10 rounded-2xl border border-gray-200 text-center text-gray-500">Belum ada riwayat booking.</div>`;
                return;
            }

            container.innerHTML = list.map(b => {
                const isDp = b.status === 'DP';
                const dates = [...new Set(b.slots.map(s => s.date))];
                const dateStr = dates.length === 1 ? C.dateLabel(dates[0]) : `${dates.length} tanggal berbeda`;
                const slotHtml = b.slots.map(s => `<span class="block">${C.dateShort(s.date)} • ${C.pad(s.hour)}:00-${C.pad(s.hour + 1)}:00</span>`).join('');
                return `
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col md:flex-row">
                        <div class="bg-gradient-to-br from-brand-700 to-brand-900 text-white p-5 md:w-64 flex flex-col justify-between shrink-0">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-brand-200">KODE E-TICKET</span>
                                <p class="text-lg font-mono font-extrabold mt-0.5">${esc(b.code)}</p>
                                <span class="inline-block mt-2 px-2.5 py-0.5 rounded text-[11px] font-bold ${isDp ? 'bg-amber-400 text-gray-900' : 'bg-sport-500 text-white'}">
                                    ${isDp ? 'DP 50% PAID' : 'LUNAS'}
                                </span>
                            </div>
                            <div class="mt-4 pt-3 border-t border-white/15 text-xs text-brand-100">
                                <p class="font-bold text-white">${esc(b.field || FIELD_NAME)}</p>
                                <p>${dateStr}</p>
                            </div>
                        </div>
                        <div class="p-5 flex-grow flex flex-col justify-between gap-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                <div>
                                    <span class="text-gray-400 block">Tim & Pemesan</span>
                                    <span class="font-extrabold text-gray-900 uppercase text-sm">${esc(b.teamName)}</span>
                                    <span class="text-gray-500 block">${esc(b.customerName)}</span>
                                    ${b.memberId ? `<span class="inline-block mt-1 px-1.5 py-0.5 rounded bg-sport-100 text-sport-700 text-[10px] font-bold">MEMBER</span>` : ''}
                                </div>
                                <div>
                                    <span class="text-gray-400 block">Jadwal Sesi (${b.slots.length} Jam)</span>
                                    <span class="font-bold text-brand-700 text-sm">${slotHtml}</span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block">Total Terbayar</span>
                                    <span class="font-extrabold text-gray-900 text-sm">${formatRupiah(b.paidAmount)}</span>
                                    ${isDp ? `<span class="text-amber-600 font-semibold block">Sisa: ${formatRupiah(b.remainingAmount)}</span>` : ''}
                                    ${b.discountAmount > 0 ? `<span class="text-sport-600 font-semibold block">Diskon member ${b.discountPct}%</span>` : ''}
                                </div>
                            </div>
                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-[11px] text-gray-400">Metode: ${esc(b.method)}</span>
                                <button onclick="openEticketModal('${esc(b.code)}')" class="px-4 py-2 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 font-bold text-xs flex items-center gap-1.5 transition">
                                    <i data-lucide="ticket" class="w-4 h-4"></i> Buka Voucher E-Ticket
                                </button>
                            </div>
                        </div>
                    </div>`;
            }).join('');
            lucide.createIcons();
        }

        // --- 9. TAB & TOAST ---
        function switchMainTab(tabName) {
            ['booking', 'tickets'].forEach(t => {
                const view = document.getElementById(`view-${t}`);
                const nav = document.getElementById(`nav-${t}`);
                if (t === tabName) {
                    view.classList.remove('hidden');
                    nav.className = 'nav-tab active flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all bg-brand-50 text-brand-600' + (t === 'tickets' ? ' relative' : '');
                } else {
                    view.classList.add('hidden');
                    nav.className = 'nav-tab flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-lg text-xs sm:text-sm font-medium text-gray-600 hover:bg-gray-100 transition-all relative';
                }
            });

            const mobileBar = document.getElementById('mobile-sticky-bar');
            if (tabName === 'booking') {
                mobileBar.classList.remove('hidden');
                renderSlotsGrid();
            } else {
                mobileBar.classList.add('hidden');
            }
            if (tabName === 'tickets') renderTicketsHistory();
        }

        function updateTicketBadge() {
            const badge = document.getElementById('ticket-badge');
            const n = C.getBookings().length;
            badge.textContent = n;
            badge.classList.toggle('hidden', n === 0);
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            const colors = {
                success: 'bg-emerald-600 text-white',
                error: 'bg-red-600 text-white',
                info: 'bg-gray-900 text-white'
            };
            const toast = document.createElement('div');
            toast.className = `${colors[type]} px-4 py-3 rounded-xl shadow-lg text-xs font-semibold flex items-center justify-between gap-3 pointer-events-auto transition-all duration-300`;
            toast.innerHTML = `<span>${esc(message)}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3200);
        }

        // --- 10. BOOTSTRAP ---
        window.addEventListener('DOMContentLoaded', () => {
            buildRegularDates();
            updateTicketBadge();
            renderAll();
            lucide.createIcons();
        });

        // Perubahan dari admin (tab lain) langsung tersinkron
        window.addEventListener('storage', e => {
            if (e.key && !Object.values(C.KEYS).includes(e.key)) return;
            updateTicketBadge();
            if (state.member) state.member = C.getMembers().find(m => m.id === state.member.id) || null;
            renderAll();
            if (!document.getElementById('view-tickets').classList.contains('hidden')) renderTicketsHistory();
        });
    </script>
</body>

</html>