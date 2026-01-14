<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Flyy Shoes Katalog</h2>
            <p class="text-muted small">Temukan koleksi terbaik dan pilih varian favorit Anda.</p>
        </div>
        <div class="badge bg-white text-dark border p-2 shadow-sm rounded-3">
            <i class="far fa-calendar-alt me-2 text-primary"></i><?= date('d M Y'); ?>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-9">
            <form action="index.php?url=admin/index" method="POST" class="input-group card border-0 shadow-sm p-2 flex-row">
                <input type="text" name="keyword" class="form-control border-0" placeholder="Cari merk, model, atau warna..." value="<?= isset($_POST['keyword']) ? $_POST['keyword'] : ''; ?>">
                <button type="submit" class="btn btn-dark rounded-3 px-4">Cari</button>
            </form>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white border-0 shadow-sm p-3 rounded-4">
                <small class="opacity-75">STOK GLOBAL</small>
                <h4 class="fw-bold mb-0"><?= $data['total_stok']; ?></h4>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'failed') : ?>
        <div class="alert alert-danger border-0 shadow-sm">Maaf, stok varian tersebut sudah habis.</div>
    <?php endif; ?>

    <?php if ($_SESSION['role'] == 'admin') : ?>
    <div class="mb-3 text-end">
        <a href="index.php?url=admin/create" class="btn btn-primary shadow-sm fw-bold px-4">
            <i class="fas fa-plus me-2"></i>Tambah Produk Baru
        </a>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">PRODUK</th>
                        <th>HARGA ESTIMASI</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['sepatu'])) : ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Data sepatu tidak ditemukan.</td>
                        </tr>
                    <?php else : ?>
                        <?php 
                        // Mengelompokkan tampilan berdasarkan merk agar tidak duplikat di katalog utama
                        $displayed_merk = []; 
                        foreach ($data['sepatu'] as $s) : 
                            if (in_array($s['merk'], $displayed_merk)) continue;
                            $displayed_merk[] = $s['merk'];
                        ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="fw-bold d-block text-dark"><?= strtoupper($s['merk']); ?></span>
                                <small class="text-muted"><?= $s['model']; ?></small>
                            </td>
                            <td class="fw-bold text-primary">
                                Rp <?= number_format($s['harga'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <?php if ($s['stok'] > 0) : ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3">Tersedia</span>
                                <?php else : ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($_SESSION['role'] == 'admin') : ?>
                                    <div class="btn-group">
                                        <a href="index.php?url=admin/edit/<?= $s['id']; ?>" class="btn btn-sm btn-outline-warning border-0"><i class="fas fa-edit"></i></a>
                                        <a href="index.php?url=admin/delete/<?= $s['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                <?php else : ?>
                                    <a href="index.php?url=admin/detail/<?= urlencode($s['merk']); ?>" class="btn btn-sm btn-primary rounded-pill px-4 shadow-sm">
                                        <i class="fas fa-list-ul me-1"></i> Pilih Varian
                                    </a>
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