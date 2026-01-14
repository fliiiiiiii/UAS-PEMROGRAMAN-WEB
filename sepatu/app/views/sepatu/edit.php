<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">Update Data Sepatu</h4>
                <a href="index.php?url=admin" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>

            <form action="index.php?url=admin/update" method="POST">
                <input type="hidden" name="id" value="<?= $data['sepatu']['id']; ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Merk Sepatu</label>
                        <input type="text" name="merk" class="form-control" value="<?= $data['sepatu']['merk']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Model</label>
                        <input type="text" name="model" class="form-control" value="<?= $data['sepatu']['model']; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Warna</label>
                        <input type="text" name="warna" class="form-control" value="<?= $data['sepatu']['warna']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ukuran (EU)</label>
                        <input type="number" name="ukuran" class="form-control" value="<?= $data['sepatu']['ukuran']; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data['sepatu']['harga']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Barang</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['sepatu']['stok']; ?>" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning w-100 fw-bold">SIMPAN PERUBAHAN</button>
                </div>
            </form>
        </div>
    </div>
</div>