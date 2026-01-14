<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Laporan Detail Stok</h2>
            <p class="text-muted small">Pantau stok spesifik berdasarkan warna dan ukuran.</p>
        </div>
        <div class="text-end no-print">
            <button onclick="window.print()" class="btn btn-outline-dark shadow-sm">
                <i class="fas fa-print me-2"></i>Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 no-print">
        <form action="index.php?url=admin/stok_detail" method="POST" class="row g-2">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="keyword" class="form-control border-0 bg-light" 
                           placeholder="Cari merk, warna, atau model spesifik..." 
                           value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : ''; ?>">
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary fw-bold">Filter Stok</button>
            </div>
        </form>
    </div>

    <?php if (!isset($_POST['keyword']) || empty($_POST['keyword'])) : ?>
    <div class="card border-0 shadow-sm rounded-4 bg-primary text-white mb-4">
        <div class="card-body p-4 d-flex align-items-center">
            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                <i class="fas fa-boxes fa-2x"></i>
            </div>
            <div>
                <h5 class="mb-0 opacity-75">Total Stok Keseluruhan</h5>
                <h2 class="fw-bold mb-0"><?= $data['total_stok']; ?> Pasang</h2>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">MERK & MODEL</th>
                        <th>WARNA</th>
                        <th class="text-center">UKURAN</th>
                        <th class="text-center">STOK</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['sepatu'])) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Varian yang Anda cari tidak ditemukan.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['sepatu'] as $s) : ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark"><?= strtoupper($s['merk']); ?></span>
                                <div class="small text-muted"><?= $s['model']; ?></div>
                            </td>
                            <td><?= $s['warna']; ?></td>
                            <td class="text-center fw-bold"><?= $s['ukuran']; ?></td>
                            <td class="text-center">
                                <span class="fs-5 fw-bold <?= $s['stok'] <= 5 ? 'text-danger' : ''; ?>"><?= $s['stok']; ?></span>
                            </td>
                            <td>
                                <?php if ($s['stok'] <= 0) : ?>
                                    <span class="badge bg-danger rounded-pill px-3">Habis</span>
                                <?php elseif ($s['stok'] <= 5) : ?>
                                    <span class="badge bg-warning text-dark rounded-pill px-3">Restock Segera</span>
                                <?php else : ?>
                                    <span class="badge bg-success rounded-pill px-3">Tersedia</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        /* Hilangkan elemen navigasi dan tombol saat diprint */
        .no-print, nav, .navbar, .btn, form { display: none !important; }
        .card { border: 1px solid #ddd !important; box-shadow: none !important; }
        body { background-color: white !important; }
        .container { max-width: 100% !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
    }
</style>