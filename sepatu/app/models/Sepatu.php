<?php

class Sepatu {
    private $conn;

    public function __construct() {
        // Menginisialisasi koneksi database
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil semua data sepatu untuk katalog
    public function getAll() {
        $query = "SELECT * FROM sepatu ORDER BY id DESC";
        $result = mysqli_query($this->conn, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil satu data sepatu berdasarkan ID (untuk Edit)
    public function getById($id) {
        $id = mysqli_real_escape_string($this->conn, $id);
        $query = "SELECT * FROM sepatu WHERE id = $id";
        $result = mysqli_query($this->conn, $query);
        return mysqli_fetch_assoc($result);
    }

    // Menghitung total seluruh stok sepatu yang tersedia
    public function getTotalStok() {
        $query = "SELECT SUM(stok) as total FROM sepatu";
        $result = mysqli_query($this->conn, $query);
        $data = mysqli_fetch_assoc($result);
        return $data['total'] ?? 0;
    }

    // Fitur Pencarian berdasarkan merk, model, atau warna
    public function cari($keyword) {
        $keyword = mysqli_real_escape_string($this->conn, $keyword);
        $query = "SELECT * FROM sepatu WHERE 
                  merk LIKE '%$keyword%' OR 
                  model LIKE '%$keyword%' OR 
                  warna LIKE '%$keyword%'";
        $result = mysqli_query($this->conn, $query);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Fitur Tambah Sepatu (Hanya Admin)
    public function tambah($data) {
        $merk = mysqli_real_escape_string($this->conn, $data['merk']);
        $model = mysqli_real_escape_string($this->conn, $data['model']);
        $ukuran = mysqli_real_escape_string($this->conn, $data['ukuran']);
        $warna = mysqli_real_escape_string($this->conn, $data['warna']);
        $harga = mysqli_real_escape_string($this->conn, $data['harga']);
        $stok = mysqli_real_escape_string($this->conn, $data['stok']);

        $query = "INSERT INTO sepatu (merk, model, ukuran, warna, harga, stok) 
                  VALUES ('$merk', '$model', '$ukuran', '$warna', '$harga', '$stok')";
        return mysqli_query($this->conn, $query);
    }

    // Fitur Update Sepatu (Hanya Admin)
    public function update($data) {
        $id = mysqli_real_escape_string($this->conn, $data['id']);
        $merk = mysqli_real_escape_string($this->conn, $data['merk']);
        $model = mysqli_real_escape_string($this->conn, $data['model']);
        $ukuran = mysqli_real_escape_string($this->conn, $data['ukuran']);
        $warna = mysqli_real_escape_string($this->conn, $data['warna']);
        $harga = mysqli_real_escape_string($this->conn, $data['harga']);
        $stok = mysqli_real_escape_string($this->conn, $data['stok']);

        $query = "UPDATE sepatu SET 
                  merk = '$merk', 
                  model = '$model', 
                  ukuran = '$ukuran', 
                  warna = '$warna', 
                  harga = '$harga', 
                  stok = '$stok' 
                  WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }

    // Fitur Hapus Sepatu (Hanya Admin)
    public function hapus($id) {
        $id = mysqli_real_escape_string($this->conn, $id);
        $query = "DELETE FROM sepatu WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }

    /**
     * FITUR BELI (Khusus User)
     * Mengurangi stok sebanyak 1 setiap kali tombol 'Beli' diklik
     */
    public function beli($id) {
        $id = mysqli_real_escape_string($this->conn, $id);
        
        // Cek apakah stok masih tersedia sebelum dikurangi
        $cek_stok = $this->getById($id);
        if ($cek_stok && $cek_stok['stok'] > 0) {
            $query = "UPDATE sepatu SET stok = stok - 1 WHERE id = $id";
            return mysqli_query($this->conn, $query);
        }
        return false;
    }
    public function getVarianByMerk($merk) {
    $merk = mysqli_real_escape_string($this->conn, $merk);
    $query = "SELECT * FROM sepatu WHERE merk = '$merk' AND stok > 0";
    $result = mysqli_query($this->conn, $query);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
}