<?php

class AdminController {
    private $sepatuModel;

    public function __construct() {
        // Inisialisasi model sepatu
        $this->sepatuModel = new Sepatu();
    }

    // 1. HALAMAN UTAMA (KATALOG)
    public function index() {
        // Menggabungkan logika tampil semua dan pencarian
        $data['sepatu'] = (isset($_POST['keyword'])) ? $this->sepatuModel->cari($_POST['keyword']) : $this->sepatuModel->getAll();
        $data['total_stok'] = $this->sepatuModel->getTotalStok();

        require_once '../app/views/layout/header.php';
        require_once '../app/views/sepatu/index.php';
        require_once '../app/views/layout/footer.php';
    }

    // 2. DETAIL VARIAN (PILIH WARNA & UKURAN)
    public function detail($merk) {
        $data['sepatu'] = $this->sepatuModel->getVarianByMerk($merk);
        $data['merk'] = strtoupper($merk);

        require_once '../app/views/layout/header.php';
        require_once '../app/views/sepatu/detail.php';
        require_once '../app/views/layout/footer.php';
    }

    // 3. PROSES BELI (ORDER)
    public function order() {
        // Mengambil ID dari form POST di halaman detail
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            if ($this->sepatuModel->beli($id)) {
                header('Location: index.php?url=admin/invoice/' . $id);
                exit;
            }
        }
        header('Location: index.php?url=admin/index&status=failed');
        exit;
    }

    // 4. NOTA PEMBELIAN (INVOICE)
    public function invoice($id) {
        $data['sepatu'] = $this->sepatuModel->getById($id);
        // Dipanggil tanpa header/footer agar bersih saat diprint
        require_once '../app/views/sepatu/invoice.php';
    }

    // 5. LAPORAN DETAIL STOK (KHUSUS ADMIN)
    public function stok_detail() {
        if ($_SESSION['role'] !== 'admin') { 
            header("Location: index.php?url=admin"); 
            exit; 
        }

        // Fitur pencarian di dalam laporan stok
        if (isset($_POST['keyword']) && !empty($_POST['keyword'])) {
            $data['sepatu'] = $this->sepatuModel->cari($_POST['keyword']);
        } else {
            $data['sepatu'] = $this->sepatuModel->getAll();
        }

        $data['total_stok'] = $this->sepatuModel->getTotalStok();

        require_once '../app/views/layout/header.php';
        require_once '../app/views/sepatu/stok_detail.php';
        require_once '../app/views/layout/footer.php';
    }

    // --- FITUR MANAJEMEN DATA (CRUD) ---

    public function create() {
        if ($_SESSION['role'] !== 'admin') { header("Location: index.php?url=admin"); exit; }
        require_once '../app/views/layout/header.php';
        require_once '../app/views/sepatu/create.php';
        require_once '../app/views/layout/footer.php';
    }

    public function store() {
        if ($_SESSION['role'] !== 'admin') exit;
        if ($this->sepatuModel->tambah($_POST)) {
            header('Location: index.php?url=admin/index');
            exit;
        }
    }

    public function edit($id) {
        if ($_SESSION['role'] !== 'admin') { header("Location: index.php?url=admin"); exit; }
        $data['sepatu'] = $this->sepatuModel->getById($id);
        require_once '../app/views/layout/header.php';
        require_once '../app/views/sepatu/edit.php';
        require_once '../app/views/layout/footer.php';
    }

    public function update() {
        if ($_SESSION['role'] !== 'admin') exit;
        if ($this->sepatuModel->update($_POST)) {
            header('Location: index.php?url=admin/index');
            exit;
        }
    }

    public function delete($id) {
        if ($_SESSION['role'] !== 'admin') { header("Location: index.php?url=admin"); exit; }
        if ($this->sepatuModel->hapus($id)) {
            header('Location: index.php?url=admin/index');
            exit;
        }
    }
}