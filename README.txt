====================================================
VINZ MINI SOCCER - ARSITEKTUR MVC (PHP & MYSQL)
====================================================

Struktur Folder MVC:
- config/database.php                -> Konfigurasi koneksi database
- app/models/BookingModel.php        -> Layer Model (Query & Logika Data)
- app/controllers/HomeController.php -> Controller Halaman Utama
- app/controllers/AdminController.php-> Controller Login & Dashboard Admin (gerbang login ada di sini)
- app/views/admin/login.php          -> Halaman login admin (tampil bila belum login)
- config/admin.php                   -> Username & hash password admin
- app/views/home/index.php           -> View Halaman Booking (100% tampilan asli)
- app/views/admin/dashboard.php      -> View Admin Dashboard (100% tampilan asli)
- public/index.php                   -> Front Controller / Routing utama
- public/assets/js/vinz-core.js      -> Logika bersama (jadwal, harga, member, pembayaran) dipakai halaman customer & admin
- app/controllers/PaymentController.php + config/payment.php -> Kerangka payment gateway (belum aktif)

Cara Menjalankan:
1. Buat database 'vinz_minsoc' di phpMyAdmin dan import file 'database.sql'.
2. Letakkan folder 'vinz_mvc' ke dalam htdocs (XAMPP).
3. Akses halaman booking klien melalui:
   http://localhost/vinz_mvc/public/index.php?url=home
4. Akses halaman dashboard admin melalui:
   http://localhost/vinz_mvc/public/index.php?url=admin
   (Wajib login dulu. Default: admin / vinz123 -> GANTI lewat config/admin.php, lihat petunjuk di file itu.)
   Tombol "Mode Admin" di halaman customer selalu meminta login ulang (sesi lama diakhiri). Sesi juga berakhir otomatis setelah 30 menit tidak aktif.
   Gagal login 5x berturut-turut = dikunci 60 detik. Halaman admin tidak di-cache (Back setelah logout tidak membuka dashboard).

Catatan Data:
- Pesanan, member, dan tarif disimpan di localStorage browser (kunci vinz_minisoccer_*_v2 / _v1),
  sehingga halaman customer dan admin hanya sinkron pada browser/perangkat yang sama.
- Untuk penggunaan nyata (banyak perangkat) data perlu dipindah ke database lewat endpoint server.
- Lapangan: 1 (Lapangan Utama). Member: maksimal 4 jadwal (1 jadwal = 1 slot jam) per bulan.

Aturan Booking (halaman customer):
- Reguler (non-member) hanya bisa booking pada bulan berjalan. Bulan berikutnya otomatis terbuka pada tanggal 1
  (dihitung dari tanggal hari ini; aturan juga dicek ulang saat pembayaran, bukan hanya di tampilan).
  Input manual oleh admin tidak dibatasi bulan.
- Member bisa daftar langsung dari halaman utama ("Saya Member" -> "Belum jadi member? Daftar di sini").
  Data langsung tersimpan sebagai member (tanda "DAFTAR VIA WEBSITE" di menu Member admin) dan bisa langsung memilih jadwal.
- Tambahan layanan: tidak ada yang terpilih otomatis. Tiap jadwal wajib dipilih: salah satu layanan ATAU "Tanpa Tambahan"
  (dipilih manual) sebelum bisa lanjut booking.

Responsif:
- Halaman customer, login, dan dashboard admin sudah disesuaikan untuk HP dan tablet.
- Admin: sidebar tampil mulai layar >= 1024px; di bawah itu memakai tab bar. Daftar pesanan berbentuk kartu di bawah 1280px.

PERHATIAN (penting sebelum dipakai nyata):
- Login admin hanya melindungi halaman dashboard. Data pesanan/member masih di localStorage browser, jadi data dari HP customer
  TIDAK otomatis muncul di perangkat admin yang berbeda. Agar member/pesanan dari customer tampil di admin lintas perangkat,
  data harus dipindah ke database lewat endpoint server (tabel sudah ada di database.sql, perlu ditambah tabel members).  