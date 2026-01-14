<?php
class UserController {
    private $sepatuModel;

    public function __construct() {
        $this->sepatuModel = new Sepatu();
    }

    public function index() {
        $data['sepatu'] = $this->sepatuModel->getAll();
        // User menggunakan header yang sama tapi mungkin menu berbeda
        require_once '../app/views/layout/header.php';
        require_once '../app/views/sepatu/index.php'; // Bisa pakai view yang sama atau khusus user
        require_once '../app/views/layout/footer.php';
    }
}