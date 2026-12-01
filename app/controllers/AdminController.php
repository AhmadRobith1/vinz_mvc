<?php
class AdminController {

    private function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    // Halaman admin tidak boleh disimpan cache, supaya tombol "Back" setelah logout
    // tidak menampilkan dashboard lagi.
    private function noCache() {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }

    private function destroySession() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public function index() {
        $this->startSession();
        $this->noCache();
        $config = require __DIR__ . '/../../config/admin.php';

        // ---- Logout, atau masuk lewat tombol "Mode Admin" (fresh=1): sesi lama diakhiri,
        //      sehingga login selalu diminta ----
        if (isset($_GET['logout']) || isset($_GET['fresh'])) {
            $this->destroySession();
            header('Location: index.php?url=admin');
            exit;
        }

        // ---- Sesi otomatis berakhir bila tidak aktif (default 30 menit) ----
        $idle = isset($config['idle_seconds']) ? (int)$config['idle_seconds'] : 1800;
        if (!empty($_SESSION['vinz_admin_auth'])) {
            $last = isset($_SESSION['vinz_admin_last']) ? (int)$_SESSION['vinz_admin_last'] : 0;
            if ($last && (time() - $last) > $idle) {
                $this->destroySession();
                header('Location: index.php?url=admin');
                exit;
            }
            $_SESSION['vinz_admin_last'] = time();
        }

        // ---- Proses login ----
        $loginError = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
            $lockedUntil = isset($_SESSION['vinz_login_lock']) ? (int)$_SESSION['vinz_login_lock'] : 0;
            if ($lockedUntil > time()) {
                $loginError = 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . ($lockedUntil - time()) . ' detik.';
            } else {
                $user = isset($_POST['username']) ? (string)$_POST['username'] : '';
                $pass = isset($_POST['password']) ? (string)$_POST['password'] : '';
                $okUser = hash_equals($config['username'], $user);
                $okPass = password_verify($pass, $config['password_hash']);

                if ($okUser && $okPass) {
                    session_regenerate_id(true);
                    $_SESSION['vinz_admin_auth'] = true;
                    $_SESSION['vinz_admin_last'] = time();
                    unset($_SESSION['vinz_login_fail'], $_SESSION['vinz_login_lock']);
                    header('Location: index.php?url=admin');
                    exit;
                }

                $fails = (isset($_SESSION['vinz_login_fail']) ? (int)$_SESSION['vinz_login_fail'] : 0) + 1;
                $_SESSION['vinz_login_fail'] = $fails;
                if ($fails >= (int)$config['max_attempts']) {
                    $_SESSION['vinz_login_lock'] = time() + (int)$config['lock_seconds'];
                    $_SESSION['vinz_login_fail'] = 0;
                    $loginError = 'Terlalu banyak percobaan gagal. Akun dikunci ' . (int)$config['lock_seconds'] . ' detik.';
                } else {
                    $loginError = 'Username atau password salah!';
                }
            }
        }

        // ---- Gerbang: tanpa login, hanya halaman login yang tampil ----
        if (empty($_SESSION['vinz_admin_auth'])) {
            http_response_code($loginError ? 401 : 200);
            require __DIR__ . '/../views/admin/login.php';
            return;
        }

        // Dashboard memakai data dari browser (localStorage) lewat vinz-core.js,
        // sehingga tidak memerlukan koneksi database untuk tampil.
        require __DIR__ . '/../views/admin/dashboard.php';
    }
}
?>
