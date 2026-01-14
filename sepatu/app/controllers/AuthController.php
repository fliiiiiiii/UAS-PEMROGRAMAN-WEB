<?php
class AuthController {
    private $userModel;

    public function __construct() {
        // Cek session agar tidak double start
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $this->userModel->login($_POST['username'], $_POST['password']);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];

                header("Location: index.php?url=admin"); 
                exit;
            } else {
                // Pesan error jika login gagal
                $error = "Username atau Password salah!";
                require_once '../app/views/auth/login.php';
            }
        } else {
            // Tampilan awal login (GET request)
            require_once '../app/views/auth/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?url=auth/login");
    }
}