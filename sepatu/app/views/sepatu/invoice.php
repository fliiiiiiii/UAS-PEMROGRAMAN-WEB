<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pembelian - Flyy Shoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .invoice-box {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        @media print {
            .no-print { display: none; }
            .invoice-box { box-shadow: none; margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="invoice-box">
        <div class="d-flex justify-content-between border-bottom pb-3 mb-4">
            <div>
                <h2 class="fw-bold text-primary">FLYY SHOES</h2>
                <p class="text-muted small mb-0">Nota Pembelian Resmi</p>
            </div>
            <div class="text-end">
                <p class="mb-0">Tanggal: <?= date('d/m/Y H:i'); ?></p>
                <p class="mb-0">No. Invoice: #FLYY-<?= time(); ?></p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <h6 class="text-muted">Pembeli:</h6>
                <p class="fw-bold">Sobat <?= $_SESSION['username'] ?? 'Pelanggan'; ?></p>
            </div>
            <div class="col-6 text-end">
                <h6 class="text-muted">Metode Pembayaran:</h6>
                <p class="fw-bold">Tunai / Transfer</p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Deskripsi Produk</th>
                    <th class="text-center">Ukuran</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <span class="fw-bold"><?= strtoupper($data['sepatu']['merk']); ?></span><br>
                        <small class="text-muted"><?= $data['sepatu']['model']; ?> (<?= $data['sepatu']['warna']; ?>)</small>
                    </td>
                    <td class="text-center"><?= $data['sepatu']['ukuran']; ?></td>
                    <td class="text-end">Rp <?= number_format($data['sepatu']['harga'], 0, ',', '.'); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">TOTAL BAYAR</th>
                    <th class="text-end text-primary fs-5">Rp <?= number_format($data['sepatu']['harga'], 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-5">
            <p class="small text-muted italic">"Terima kasih telah terbang bersama Flyy Shoes!"</p>
        </div>

        <div class="mt-4 d-flex gap-2 no-print">
            <button onclick="window.print()" class="btn btn-dark w-100">
                <i class="fas fa-print me-2"></i>Cetak Nota
            </button>
            <a href="index.php?url=admin/index" class="btn btn-outline-secondary w-100">Kembali ke Katalog</a>
        </div>
    </div>
</div>

</body>
</html>