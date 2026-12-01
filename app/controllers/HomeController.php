<?php
class HomeController {

    public function index() {
        // Halaman booking memakai data dari vinz-core.js (localStorage),
        // sehingga tidak boleh gagal tampil hanya karena database belum aktif.
        require __DIR__ . '/../views/home/index.php';
    }
}
?>
