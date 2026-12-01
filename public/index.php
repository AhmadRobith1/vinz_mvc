<?php
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'home';

switch ($url) {
    case '':
    case 'home':
        require_once __DIR__ . '/../app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'admin':
        require_once __DIR__ . '/../app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
        break;

    case 'payment':
        require_once __DIR__ . '/../app/controllers/PaymentController.php';
        $controller = new PaymentController();
        $controller->handle();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 Halaman Tidak Ditemukan</h1>";
        break;
}
?>
