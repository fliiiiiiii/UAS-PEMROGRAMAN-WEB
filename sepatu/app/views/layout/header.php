<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flyy Shoes - Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Tambahan CSS agar tampilan lebih modern */
        .navbar-brand { letter-spacing: 1px; }
        .badge { font-size: 0.75rem; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?url=admin">
            <i class="fas fa-plane-departure me-2 text-primary"></i>FLYY SHOES
        </a>
        <div class="navbar-nav me-auto">
    <a class="nav-link" href="index.php?url=admin">Katalog</a>
    <?php if ($_SESSION['role'] == 'admin') : ?>
        <a class="nav-link fw-bold text-info" href="index.php?url=admin/stok_detail">
            <i class="fas fa-chart-line me-1"></i> Laporan Stok
        </a>
    <?php endif; ?>
</div>
        <div class="navbar-nav ms-auto align-items-center">
            <span class="text-white-50 me-3 small">
                <?php if ($_SESSION['role'] == 'admin') : ?>
                    Halo Tuan
                <?php else : ?>
                    Halo Sobat
                <?php endif; ?>

                <span class="badge bg-primary ms-1 text-uppercase">
                    <?= $_SESSION['role']; ?>
                </span>
            </span>
            
            <a href="index.php?url=auth/logout" class="btn btn-sm btn-danger px-3 rounded-pill shadow-sm">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>