<?php
// Konfigurasi payment gateway (BELUM AKTIF).
// Saat siap: isi kredensial, ubah 'enabled' => true, lalu lengkapi PaymentController
// dan set PAYMENT_CONFIG.enabled = true di public/assets/js/vinz-core.js.
// Jangan commit server_key asli ke repository.
return [
    'enabled'      => false,
    'provider'     => 'midtrans',          // contoh: midtrans | xendit
    'is_production'=> false,
    'client_key'   => '',
    'server_key'   => '',
    'callback_url' => '',                  // URL webhook: index.php?url=payment&action=callback
];
