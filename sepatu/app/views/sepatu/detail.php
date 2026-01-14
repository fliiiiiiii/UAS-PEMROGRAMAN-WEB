<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-dark text-white py-3 text-center">
                    <h4 class="fw-bold mb-0">PILIH VARIAN</h4>
                    <small class="text-white-50">Silakan pilih warna dan ukuran yang sesuai</small>
                </div>
                
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary mb-1"><?= $data['merk']; ?></h2>
                        <p class="text-muted">Model: <?= $data['sepatu'][0]['model']; ?></p>
                        <hr class="mx-auto" style="width: 50px; border-top: 3px solid #0d6efd;">
                    </div>

                    <form action="index.php?url=admin/order" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Varian Tersedia (Warna & Size)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-shoe-prints text-primary"></i></span>
                                <select name="id" class="form-select form-select-lg border-0 bg-light" required style="font-size: 1rem;">
                                    <option value="" disabled selected>-- Pilih Warna & Ukuran --</option>
                                    <?php foreach ($data['sepatu'] as $s) : ?>
                                        <option value="<?= $s['id']; ?>">
                                            <?= $s['warna']; ?> - Size <?= $s['ukuran']; ?> (Stok: <?= $s['stok']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <small class="text-muted mt-2 d-block">* Harga: <span class="fw-bold text-dark">Rp <?= number_format($data['sepatu'][0]['harga'], 0, ',', '.'); ?></span></small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm fw-bold">
                                <i class="fas fa-shopping-cart me-2"></i>Konfirmasi Pembelian
                            </button>
                            <a href="index.php?url=admin/index" class="btn btn-outline-secondary rounded-pill fw-bold">
                                Kembali ke Katalog
                            </a>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer bg-light border-0 py-3 text-center">
                    <p class="small text-muted mb-0"><i class="fas fa-info-circle me-1"></i> Pastikan pilihan Anda sudah benar sebelum memesan.</p>
                </div>
            </div>
        </div>
    </div>
</div>