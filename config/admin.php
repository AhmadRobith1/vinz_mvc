<?php
// Kredensial login admin.
// Default: username "admin" / password "vinz123"  -> SEGERA GANTI sebelum dipakai publik.
//
// Cara mengganti password:
//   1. Buat file sementara berisi:  <?php echo password_hash('PASSWORD_BARU_ANDA', PASSWORD_DEFAULT);
//   2. Jalankan lewat browser/CLI, salin hasilnya ke 'password_hash' di bawah, lalu hapus file sementara.
return [
    'username'      => 'admin',
    'password_hash' => '$2b$12$6f6.b9ozwkOnYlOXNaIFXe/YK1iwgPlWYNwPpoFdM1sWFGQp9lDEG', // vinz123
    'max_attempts'  => 5,    // gagal login berturut-turut sebelum dikunci sementara
    'lock_seconds'  => 60,   // lama penguncian (detik)
    'idle_seconds'  => 1800, // sesi admin berakhir bila tidak aktif selama ini (detik)
];
