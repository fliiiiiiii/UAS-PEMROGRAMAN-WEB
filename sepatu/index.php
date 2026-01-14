<?php
// Load file inti
require_once '../app/config/Database.php';
require_once '../app/models/Sepatu.php';
require_once '../app/models/User.php';
require_once '../app/controllers/AdminController.php';
require_once '../app/controllers/AuthController.php';

// Ambil URL
$url = isset($_GET['url']) ? $_GET['url'] : 'auth/login';
$url = explode('/', $url);

// Logika Routing Sederhana
if ($url[0] == 'auth') {
    $auth = new AuthController();
    if (isset($url[1]) && $url[1] == 'login') $auth->login();
    if (isset($url[1]) && $url[1] == 'logout') $auth->logout();
} 
elseif ($url[0] == 'admin') {
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?url=auth/login');
        exit;
    }
    
    $admin = new AdminController();
    if (isset($url[1]) && $url[1] == 'create') {
        $admin->create();
    } elseif (isset($url[1]) && $url[1] == 'store') {
        $admin->store();
    } else {
        $admin->index();
    }
}