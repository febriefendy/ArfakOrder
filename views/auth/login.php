<?php
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?> | UMKM Arfak Craft Klampar</title>
    <link rel="icon" type="image/svg+xml" href="public/assets/img/logo-arfak-craft.svg">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="public/assets/css/custom.css">
</head>
<body class="login-body">

<div class="login-card">
    <!-- Header Card -->
    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, var(--arfak-dark) 0%, var(--arfak-primary) 100%);">
        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle p-1 mb-3 shadow-sm" style="width: 84px; height: 84px;">
            <img src="public/assets/img/logo-arfak-craft.svg" alt="Logo UMKM Arfak Craft" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
        </div>
        <h3 class="fw-bold mb-1 tracking-tight">ArfakOrder</h3>
        <p class="mb-0 text-white-50" style="font-size: 0.85rem;">Sistem Manajemen Pesanan & Monitoring Produksi</p>
        <span class="badge bg-white text-dark mt-2" style="font-size: 0.72rem; font-weight: 600;">
            <i class="bi bi-geo-alt-fill text-danger me-1"></i>UMKM Arfak Craft &bull; Klampar, Pamekasan
        </span>
    </div>

    <!-- Body Card -->
    <div class="p-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle-fill me-1"></i><?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="index.php?page=login_process" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="username" class="form-label fw-semibold text-dark" style="font-size: 0.88rem;">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control border-start-0" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold text-dark" style="font-size: 0.88rem;">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control border-start-0" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-2 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
            </button>
        </form>
    </div>

    <!-- Footer Card -->
    <div class="bg-light p-3 text-center border-top">
        <small class="text-muted">Produk Unggulan: Tas Anyaman Tali Jali Berkualitas</small>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
