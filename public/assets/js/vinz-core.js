/* =====================================================================
   VINZ MINI SOCCER - CORE (dipakai halaman customer & admin)
   Satu sumber data/logika: jadwal, harga, member, pembayaran.
   Data disimpan di localStorage (sama seperti versi sebelumnya).
   ===================================================================== */
(function (global) {
    'use strict';

    // ---------- Konfigurasi ----------
    const KEYS = {
        bookings: 'vinz_minisoccer_bookings_v2',
        rates:    'vinz_minisoccer_rates_v2',
        members:  'vinz_minisoccer_members_v1'
    };
    const FIELD_NAME = 'Lapangan Utama';          // hanya 1 lapangan
    const MEMBER_MAX_PER_MONTH = 4;               // 1 jadwal = 1 slot jam
    const OPEN_HOUR = 6, CLOSE_HOUR = 24;
    const DEFAULT_RATES = { morning: 350000, afternoon: 450000, night: 550000, memberDiscount: 15 };

    const ADDONS_CATALOG = [
        { id: 'referee', name: 'Jasa Wasit Berlisensi', price: 150000, desc: 'Wasit utama memimpin pertandingan', icon: 'whistle' },
        { id: 'photo',   name: 'Fotografer Pertandingan', price: 250000, desc: 'Dokumentasi HD + file Google Drive', icon: 'camera' },
        { id: 'water',   name: 'Air Mineral 1 Dus (600ml)', price: 55000, desc: '24 botol dingin siap di bench', icon: 'cup-soda' },
        { id: 'vests',   name: 'Paket Rompi Pro & Bola Match', price: 50000, desc: '2 set rompi bersih + 2 bola FIFA Pro', icon: 'shirt' }
    ];

    const SESSIONS = [
        { key: 'morning',   label: 'Sesi Pagi - Siang',     range: '06:00 - 15:00', from: 6,  to: 15, icon: 'sunrise', badge: 'bg-sky-50 text-sky-700',       rateKey: 'morning' },
        { key: 'afternoon', label: 'Sesi Sore',             range: '15:00 - 18:00', from: 15, to: 18, icon: 'sunset',  badge: 'bg-amber-50 text-amber-700',   rateKey: 'afternoon' },
        { key: 'night',     label: 'Sesi Malam (Prime Time)', range: '18:00 - 24:00', from: 18, to: 24, icon: 'moon',    badge: 'bg-purple-50 text-purple-700', rateKey: 'night' }
    ];

    // ---------- Helper umum ----------
    const DAY = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const MONTH = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const pad = n => String(n).padStart(2, '0');
    // Tanggal LOKAL (bukan toISOString yang UTC, supaya tidak mundur sehari di WIB dini hari)
    const toIso = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const todayIso = () => toIso(new Date());
    const parseIso = iso => { const [y, m, d] = iso.split('-').map(Number); return new Date(y, m - 1, d); };
    const addDays = (iso, n) => { const d = parseIso(iso); d.setDate(d.getDate() + n); return toIso(d); };
    const dateLabel = iso => { const d = parseIso(iso); return `${DAY[d.getDay()]}, ${d.getDate()} ${MONTH[d.getMonth()]} ${d.getFullYear()}`; };
    const dateShort = iso => { const d = parseIso(iso); return `${DAY[d.getDay()]}, ${d.getDate()} ${MONTH[d.getMonth()]}`; };
    const monthKey = iso => iso.slice(0, 7);
    const monthLabel = mk => { const [y, m] = mk.split('-').map(Number); return `${MONTH[m - 1]} ${y}`; };
    const hourLabel = h => `${pad(h)}:00 - ${pad(h + 1)}:00`;
    const rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const normalizePhone = p => String(p || '').replace(/\D/g, '').replace(/^(62|0)/, '');
    const nowHour = () => new Date().getHours();

    // ---------- Aturan bulan untuk booking reguler ----------
    // Reguler (non-member) hanya boleh booking pada bulan berjalan. Bulan depan baru
    // terbuka otomatis pada tanggal 1 bulan tersebut (karena dihitung dari tanggal hari ini).
    const endOfMonthIso = (iso) => { const d = parseIso(iso || todayIso()); return toIso(new Date(d.getFullYear(), d.getMonth() + 1, 0)); };
    const nextMonthStartIso = (iso) => { const d = parseIso(iso || todayIso()); return toIso(new Date(d.getFullYear(), d.getMonth() + 1, 1)); };
    const regularMaxDate = () => endOfMonthIso(todayIso());
    const regularOpenNote = () => {
        const nm = nextMonthStartIso();
        const d = parseIso(nm);
        return `Booking reguler hanya untuk bulan ini. Jadwal ${MONTH[d.getMonth()]} ${d.getFullYear()} dibuka mulai tanggal 1 ${MONTH[d.getMonth()]} ${d.getFullYear()}.`;
    };

    // Slot tidak bisa dipesan lagi (jam berjalan ikut tertutup)
    const isUnbookable = (iso, h) => { const t = todayIso(); return iso < t || (iso === t && h <= nowHour()); };
    // Slot sudah benar-benar selesai (untuk disembunyikan di panel admin)
    const isOver = (iso, h) => { const t = todayIso(); return iso < t || (iso === t && h < nowHour()); };

    const operatingHours = () => { const a = []; for (let h = OPEN_HOUR; h < CLOSE_HOUR; h++) a.push(h); return a; };
    const sessionOf = h => SESSIONS.find(s => h >= s.from && h < s.to) || SESSIONS[SESSIONS.length - 1];
    const addonById = id => ADDONS_CATALOG.find(a => a.id === id);

    // ---------- Storage ----------
    function read(key, fallback) {
        try { const v = localStorage.getItem(key); return v ? JSON.parse(v) : fallback; } catch (e) { return fallback; }
    }
    function write(key, val) { localStorage.setItem(key, JSON.stringify(val)); }

    const getRates = () => Object.assign({}, DEFAULT_RATES, read(KEYS.rates, {}));
    const saveRates = r => write(KEYS.rates, r);
    const getBookings = () => read(KEYS.bookings, []);
    const saveBookings = b => write(KEYS.bookings, b);
    const getMembers = () => read(KEYS.members, []);
    const saveMembers = m => write(KEYS.members, m);

    // ---------- Harga ----------
    const hourPrice = (h, rates) => Number((rates || getRates())[sessionOf(h).rateKey]);

    function calcTotals(items, discountPct, rates) {
        rates = rates || getRates();
        discountPct = Number(discountPct) || 0;
        let fieldTotal = 0, addonTotal = 0;
        items.forEach(it => {
            fieldTotal += hourPrice(it.hour, rates);
            (it.addons || []).forEach(id => { const a = addonById(id); if (a) addonTotal += a.price; });
        });
        const subtotal = fieldTotal + addonTotal;
        const discountAmount = Math.round(subtotal * discountPct / 100);
        return { fieldTotal, addonTotal, subtotal, discountPct, discountAmount, total: subtotal - discountAmount };
    }

    // ---------- Member ----------
    function findMember(query) {
        const q = String(query || '').trim();
        if (!q) return null;
        const np = normalizePhone(q);
        return getMembers().find(m => m.id.toLowerCase() === q.toLowerCase() || (np && normalizePhone(m.phone) === np)) || null;
    }

    function addMember(data) {
        const name = String(data.name || '').trim();
        const phone = normalizePhone(data.phone);
        if (!name || !phone) return { ok: false, error: 'Nama dan nomor WhatsApp wajib diisi.' };
        const members = getMembers();
        if (members.some(m => normalizePhone(m.phone) === phone)) return { ok: false, error: 'Nomor WhatsApp sudah terdaftar sebagai member.' };
        let n = members.length + 1, id;
        do { id = 'MBR-' + String(n++).padStart(3, '0'); } while (members.some(m => m.id === id));
        const member = { id, name, phone, team: String(data.team || '').trim().toUpperCase(), email: String(data.email || '').trim(), joinedAt: todayIso(), via: data.via === 'website' ? 'website' : 'admin' };
        members.push(member);
        saveMembers(members);
        return { ok: true, member };
    }

    // jumlah jadwal (slot) milik member pada bulan tertentu
    function memberUsage(memberId, mk, bookings) {
        bookings = bookings || getBookings();
        let n = 0;
        bookings.forEach(b => { if (b.memberId === memberId) b.slots.forEach(s => { if (monthKey(s.date) === mk) n++; }); });
        return n;
    }

    // ---------- Ketersediaan ----------
    function slotOwner(date, hour, bookings, ignore) {
        bookings = bookings || getBookings();
        for (const b of bookings) {
            for (let i = 0; i < b.slots.length; i++) {
                if (ignore && ignore.code === b.code && ignore.idx === i) continue;
                if (b.slots[i].date === date && b.slots[i].hour === hour) return { booking: b, slot: b.slots[i], idx: i };
            }
        }
        return null;
    }

    function slotsOnDate(date, bookings) {
        const out = [];
        (bookings || getBookings()).forEach(b => b.slots.forEach((s, idx) => { if (s.date === date) out.push({ booking: b, slot: s, idx }); }));
        return out.sort((a, b) => a.slot.hour - b.slot.hour);
    }

    const sortSlots = arr => arr.sort((a, b) => a.date === b.date ? a.hour - b.hour : (a.date < b.date ? -1 : 1));

    // source: 'admin' = input manual admin (tidak dibatasi bulan). Selain itu = pelanggan.
    function validateSlots(slots, memberId, bookings, source) {
        bookings = bookings || getBookings();
        if (!slots || !slots.length) return 'Pilih minimal 1 jadwal.';
        const seen = new Set();
        for (const s of slots) {
            if (!/^\d{4}-\d{2}-\d{2}$/.test(s.date) || !Number.isInteger(s.hour) || s.hour < OPEN_HOUR || s.hour >= CLOSE_HOUR) return 'Data jadwal tidak valid.';
            const k = s.date + '_' + s.hour;
            if (seen.has(k)) return 'Ada jadwal yang dipilih dua kali.';
            seen.add(k);
            if (isUnbookable(s.date, s.hour)) return `Jadwal ${dateShort(s.date)} ${hourLabel(s.hour)} sudah lewat.`;
            if (!memberId && source !== 'admin' && s.date > regularMaxDate()) return regularOpenNote();
            if (slotOwner(s.date, s.hour, bookings)) return `Jadwal ${dateShort(s.date)} ${hourLabel(s.hour)} baru saja terisi.`;
        }
        if (memberId) {
            const perMonth = {};
            slots.forEach(s => { const mk = monthKey(s.date); perMonth[mk] = (perMonth[mk] || 0) + 1; });
            for (const mk in perMonth) {
                if (memberUsage(memberId, mk, bookings) + perMonth[mk] > MEMBER_MAX_PER_MONTH) {
                    return `Kuota member ${monthLabel(mk)} maksimal ${MEMBER_MAX_PER_MONTH} jadwal per bulan.`;
                }
            }
        }
        return null;
    }

    // ---------- Booking ----------
    function genCode(bookings, prefix) {
        let code;
        do { code = `${prefix}-${new Date().getFullYear()}-${Math.floor(1000 + Math.random() * 9000)}`; }
        while (bookings.some(b => b.code === code));
        return code;
    }

    function buildBooking(p, bookings) {
        const slots = sortSlots(p.slots.map(s => ({ date: s.date, hour: s.hour, addons: [...(s.addons || [])] })));
        const t = calcTotals(slots, p.discountPct || 0);
        const paid = p.scheme === 'dp' ? Math.round(t.total * 0.5) : t.total;
        return {
            code: genCode(bookings, p.codePrefix || 'VMS'),
            source: p.source || 'customer',
            memberId: p.memberId || null,
            field: FIELD_NAME,
            teamName: String(p.teamName || '').trim().toUpperCase(),
            customerName: String(p.customerName || '').trim(),
            phone: String(p.phone || '').trim(),
            email: String(p.email || '').trim(),
            slots,
            fieldTotal: t.fieldTotal,
            addonTotal: t.addonTotal,
            discountPct: t.discountPct,
            discountAmount: t.discountAmount,
            totalAmount: t.total,
            paidAmount: paid,
            remainingAmount: t.total - paid,
            scheme: p.scheme === 'dp' ? 'dp' : 'full',
            status: p.scheme === 'dp' ? 'DP' : 'Lunas',      // status pembayaran
            method: p.method || '-',
            settledVia: null,                                  // diisi saat DP dikonfirmasi lunas (Cash/Website)
            settledAt: null,
            paymentProvider: p.paymentProvider || null,        // disiapkan untuk payment gateway
            paymentRef: p.paymentRef || null,
            history: [],
            createdAt: new Date().toISOString()
        };
    }

    // payload: {slots, memberId?, teamName, customerName, phone, email, scheme, method, source, codePrefix, paymentRef, paymentProvider}
    function createBooking(p) {
        const bookings = getBookings();
        let discountPct = 0;
        if (p.memberId) {
            const m = getMembers().find(x => x.id === p.memberId);
            if (!m) return { ok: false, error: 'Member tidak ditemukan.' };
            discountPct = Number(getRates().memberDiscount) || 0;
        }
        const err = validateSlots(p.slots, p.memberId, bookings, p.source);
        if (err) return { ok: false, error: err };
        const b = buildBooking(Object.assign({}, p, { discountPct }), bookings);
        bookings.unshift(b);
        saveBookings(bookings);
        return { ok: true, booking: b };
    }

    function rescheduleSlot(code, idx, date, hour) {
        const bookings = getBookings();
        const b = bookings.find(x => x.code === code);
        if (!b || !b.slots[idx]) return { ok: false, error: 'Jadwal tidak ditemukan.' };
        const old = b.slots[idx];
        if (old.date === date && old.hour === hour) return { ok: true, booking: b, unchanged: true };
        if (!/^\d{4}-\d{2}-\d{2}$/.test(date) || !Number.isInteger(hour) || hour < OPEN_HOUR || hour >= CLOSE_HOUR) return { ok: false, error: 'Tanggal atau jam tidak valid.' };
        if (isUnbookable(date, hour)) return { ok: false, error: 'Jadwal baru sudah lewat.' };
        if (slotOwner(date, hour, bookings, { code, idx })) return { ok: false, error: 'Jadwal baru sudah terisi.' };
        if (b.memberId && monthKey(date) !== monthKey(old.date) &&
            memberUsage(b.memberId, monthKey(date), bookings) + 1 > MEMBER_MAX_PER_MONTH) {
            return { ok: false, error: `Kuota member ${monthLabel(monthKey(date))} sudah penuh (maks. ${MEMBER_MAX_PER_MONTH}).` };
        }
        b.history = b.history || [];
        b.history.push({ at: new Date().toISOString(), from: { date: old.date, hour: old.hour }, to: { date, hour } });
        b.slots[idx] = Object.assign({}, old, { date, hour });
        saveBookings(bookings);
        return { ok: true, booking: b };
    }

    // DP -> Lunas. Setelah Lunas tidak bisa diubah lagi.
    function confirmPaid(code, via) {
        if (via !== 'Cash' && via !== 'Website') return { ok: false, error: 'Pilih cara pembayaran: Cash atau Website.' };
        const bookings = getBookings();
        const b = bookings.find(x => x.code === code);
        if (!b) return { ok: false, error: 'Pesanan tidak ditemukan.' };
        if (b.status === 'Lunas') return { ok: false, error: 'Pesanan sudah lunas dan tidak dapat diubah lagi.' };
        b.paidAmount = b.totalAmount;
        b.remainingAmount = 0;
        b.status = 'Lunas';
        b.settledVia = via;
        b.settledAt = new Date().toISOString();
        saveBookings(bookings);
        return { ok: true, booking: b };
    }

    function cancelBooking(code) {
        const bookings = getBookings();
        const next = bookings.filter(b => b.code !== code);
        if (next.length === bookings.length) return { ok: false, error: 'Pesanan tidak ditemukan.' };
        saveBookings(next);
        return { ok: true };
    }

    // ---------- Pendapatan (dialokasikan proporsional per slot) ----------
    function revenueWhere(pred) {
        let sum = 0;
        getBookings().forEach(b => {
            const per = Number(b.paidAmount || 0) / b.slots.length;
            b.slots.forEach(s => { if (pred(s)) sum += per; });
        });
        return Math.round(sum);
    }
    const revenueForDate = date => revenueWhere(s => s.date === date);
    const revenueForMonth = mk => revenueWhere(s => monthKey(s.date) === mk);

    // ---------- PERSIAPAN PAYMENT GATEWAY (belum aktif) ----------
    // Saat siap: set enabled=true, isi config/payment.php, lalu implementasikan
    // PaymentController (create + webhook). Alur akhir: buat order -> redirect ke
    // halaman bayar gateway -> webhook server mengubah status jadi Lunas/DP.
    const PAYMENT_CONFIG = {
        enabled: false,
        provider: 'simulasi',                       // 'midtrans' | 'xendit' | ...
        createEndpoint: 'index.php?url=payment&action=create'
    };
    const PaymentGateway = {
        config: PAYMENT_CONFIG,
        async charge(order) {
            if (!PAYMENT_CONFIG.enabled) {
                return { ok: true, status: 'paid', provider: 'simulasi', reference: 'SIM-' + Date.now() };
            }
            try {
                const res = await fetch(PAYMENT_CONFIG.createEndpoint, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(order)
                });
                if (!res.ok) return { ok: false, error: 'Gateway pembayaran tidak merespons.' };
                const data = await res.json();
                return { ok: true, status: data.status, provider: data.provider, reference: data.reference, redirectUrl: data.redirectUrl || null };
            } catch (e) {
                return { ok: false, error: 'Gagal terhubung ke gateway pembayaran.' };
            }
        }
    };

    // ---------- Data awal (demo) ----------
    function seed() {
        const today = todayIso(), tomorrow = addDays(today, 1);
        const members = [
            { id: 'MBR-001', name: 'Rizky Pratama', phone: '81234567890', team: 'GARUDA MUDA FC', email: 'garudamuda@example.com', joinedAt: today },
            { id: 'MBR-002', name: 'Coach Dimas',   phone: '85711223344', team: 'VINZ ACADEMY',   email: 'academy@vinz.id',        joinedAt: today }
        ];
        saveMembers(members);
        saveBookings([]);
        const rows = [
            { source: 'customer', memberId: 'MBR-001', teamName: 'GARUDA MUDA FC', customerName: 'Rizky Pratama', phone: '81234567890', email: 'garudamuda@example.com',
              slots: [{ date: today, hour: 19, addons: ['water'] }, { date: today, hour: 20, addons: [] }], scheme: 'full', method: 'QRIS' },
            { source: 'customer', teamName: 'BATANG UNITED', customerName: 'Andi Wijaya', phone: '81398765432', email: 'andi@example.com',
              slots: [{ date: today, hour: 21, addons: [] }], scheme: 'dp', method: 'VA (BCA)' },
            { source: 'admin', memberId: 'MBR-002', teamName: 'VINZ ACADEMY', customerName: 'Coach Dimas', phone: '85711223344', email: 'academy@vinz.id',
              slots: [{ date: today, hour: 16, addons: [] }, { date: today, hour: 17, addons: [] }], scheme: 'full', method: 'Cash', codePrefix: 'VMS-ADM' },
            { source: 'customer', teamName: 'FC SANTAI SORE', customerName: 'Fajar Nugroho', phone: '82144556677', email: 'fajar@example.com',
              slots: [{ date: tomorrow, hour: 20, addons: ['referee'] }, { date: tomorrow, hour: 21, addons: [] }], scheme: 'full', method: 'E-Wallet (GoPay)' }
        ];
        const list = [];
        rows.forEach(r => {
            const pct = r.memberId ? DEFAULT_RATES.memberDiscount : 0;
            list.push(buildBooking(Object.assign({}, r, { discountPct: pct }), list));
        });
        saveBookings(list);
    }

    function ensureSeed() {
        if (localStorage.getItem(KEYS.bookings) === null || localStorage.getItem(KEYS.members) === null) seed();
    }

    function resetAll() {
        localStorage.removeItem(KEYS.bookings);
        localStorage.removeItem(KEYS.rates);
        localStorage.removeItem(KEYS.members);
        seed();
    }

    ensureSeed();

    global.VinzCore = {
        KEYS, FIELD_NAME, MEMBER_MAX_PER_MONTH, OPEN_HOUR, CLOSE_HOUR, DEFAULT_RATES, ADDONS_CATALOG, SESSIONS, DAY, MONTH,
        pad, toIso, todayIso, parseIso, addDays, endOfMonthIso, nextMonthStartIso, regularMaxDate, regularOpenNote, dateLabel, dateShort, monthKey, monthLabel, hourLabel, rupiah, esc, normalizePhone, nowHour,
        isUnbookable, isOver, operatingHours, sessionOf, addonById,
        getRates, saveRates, getBookings, saveBookings, getMembers, saveMembers,
        hourPrice, calcTotals, findMember, addMember, memberUsage,
        slotOwner, slotsOnDate, sortSlots, validateSlots,
        createBooking, rescheduleSlot, confirmPaid, cancelBooking,
        revenueForDate, revenueForMonth, PaymentGateway, resetAll
    };
})(window);