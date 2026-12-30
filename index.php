<?php

session_start();

//Menentukan halaman dan method
$page = $_GET['page'] ?? 'login';
$method = $_GET['method'] ?? 'index';

//Halaman yang boleh diakses tanpa login
$publicPage = ['login'];

//Cek login
if (!isset($_SESSION['login']) && !in_array($page, $publicPage)) {
    header("Location: index.php?page=login");
    exit;
}

//Routing
switch ($page) {

    case 'login':
        require_once 'app/controllers/LoginController.php';
        $controller = new LoginController();
        break;

    case 'dashboard':
        require_once 'app/controllers/DashboardController.php';
        $controller = new DashboardController();
        break;

    case 'alat':
        require_once 'app/controllers/AlatController.php';
        $controller = new AlatController();
        break;

    case 'pinjam':
        require_once 'app/controllers/PinjamController.php';
        $controller = new PinjamController();
        break;

    case 'laporan':
        require_once 'app/controllers/LaporanController.php';
        $controller = new LaporanController();
        break;

    default:
        die("<h2>404 - Halaman tidak ditemukan.</h2>");
}

//Menjalankan method controller
if (method_exists($controller, $method)) {
    $controller->$method();
} else {
    die("<h2>Method tidak ditemukan.</h2>");
}
