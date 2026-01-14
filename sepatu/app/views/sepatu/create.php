<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h4 class="fw-bold mb-3">Tambah Stok Sepatu</h4>
            <form action="index.php?url=admin/store" method="POST">
                <div class="mb-3">
                    <label class="form-label">Merk Sepatu</label>
                    <input type="text" name="merk" class="form-control" placeholder="Contoh: Nike" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Model</label>
                    <input type="text" name="model" class="form-control" placeholder="Contoh: Air Jordan 1" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ukuran</label>
                        <input type="number" name="ukuran" class="form-control" placeholder="42" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Warna</label>
                        <input type="text" name="warna" class="form-control" placeholder="Putih" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?url=admin" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Sepatu</button>
                </div>
            </form>
        </div>
    </div>
</div>