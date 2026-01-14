<?php
session_start();

// Load Config & Models
require_once '../app/config/Database.php';
require_once '../app/models/User.php';
require_once '../app/models/Sepatu.php';

// Load Controllers
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/AdminController.php';

$url = isset($_GET['url']) ? $_GET['url'] : 'auth/login';
$url = explode('/', $url);

if ($url[0] == 'auth') {
    $controller = new AuthController();
    $method = isset($url[1]) ? $url[1] : 'login';
    $controller->$method();
} elseif ($url[0] == 'admin') {
    // Proteksi: Harus login untuk masuk ke area admin/katalog
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?url=auth/login");
        exit;
    }
    
    $controller = new AdminController();
    $method = isset($url[1]) ? $url[1] : 'index';
    $params = isset($url[2]) ? $url[2] : null;

    if (method_exists($controller, $method)) {
        $controller->$method($params);
    } else {
        $controller->index();
    }
}