<?php
// Kerangka payment gateway (BELUM AKTIF). Dipanggil lewat index.php?url=payment&action=...
class PaymentController {
    public function handle() {
        header('Content-Type: application/json; charset=utf-8');
        $config = require __DIR__ . '/../../config/payment.php';

        if (empty($config['enabled'])) {
            http_response_code(501);
            echo json_encode(['status' => 'disabled', 'message' => 'Payment gateway belum diaktifkan.']);
            return;
        }

        $action = isset($_GET['action']) ? $_GET['action'] : '';
        switch ($action) {
            case 'create':
                // TODO: buat transaksi di gateway (kirim order_id, gross_amount, customer),
                // simpan pesanan berstatus pending, kembalikan redirectUrl / token pembayaran.
                http_response_code(501);
                echo json_encode(['status' => 'not_implemented']);
                break;

            case 'callback':
                // TODO: webhook dari gateway. Verifikasi signature, lalu ubah status pesanan
                // menjadi DP / Lunas berdasarkan nominal yang diterima.
                http_response_code(501);
                echo json_encode(['status' => 'not_implemented']);
                break;

            default:
                http_response_code(404);
                echo json_encode(['status' => 'unknown_action']);
        }
    }
}
?>
