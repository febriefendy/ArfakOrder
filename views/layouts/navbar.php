<?php
$user = auth();
$flash = get_flash();
?>
<!-- BACKDROP FOR MOBILE SIDEBAR -->
<div id="sidebar-backdrop" class="sidebar-backdrop"></div>

<!-- MAIN CONTENT WRAPPER -->
<div id="content-wrapper">
    <!-- TOP NAVBAR -->
    <header class="top-navbar">
        <div class="d-flex align-items-center gap-3">
            <button id="sidebar-toggle-btn" class="btn btn-sm btn-outline-secondary d-lg-none" type="button" aria-label="Toggle Sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <h5 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h5>
                <small class="text-muted d-none d-sm-inline">
                    <i class="bi bi-geo-alt-fill text-success me-1"></i>Dusun Temor Leke, Desa Klampar, Pamekasan
                </small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-md-block text-end">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                    <i class="bi bi-circle-fill text-success me-1" style="font-size: 6px;"></i>Sistem Aktif
                </span>
                <div class="text-muted" style="font-size: 0.75rem;">
                    <?= date('d M Y') ?>
                </div>
            </div>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle border d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown">
                    <span class="badge bg-dark text-capitalize"><?= htmlspecialchars($user['role'] ?? 'user') ?></span>
                    <span class="fw-semibold text-dark d-none d-sm-inline"><?= htmlspecialchars($user['name'] ?? 'User') ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">Akun: <?= htmlspecialchars($user['username'] ?? '') ?></h6></li>
                    <li><a class="dropdown-item" href="index.php?page=profile"><i class="bi bi-person me-2"></i>Profil & Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="index.php?page=logout" onclick="return confirm('Apakah Anda yakin ingin logout?');"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- CONTENT BODY -->
    <main class="main-content">
        <!-- FLASH ALERT MESSAGES -->
        <?php if ($flash): ?>
            <?php 
                $alertType = match($flash['type']) {
                    'error', 'danger' => 'danger',
                    'success' => 'success',
                    'warning' => 'warning',
                    default => 'info'
                };
                $alertIcon = match($flash['type']) {
                    'error', 'danger' => 'bi-exclamation-octagon-fill',
                    'success' => 'bi-check-circle-fill',
                    'warning' => 'bi-exclamation-triangle-fill',
                    default => 'bi-info-circle-fill'
                };
            ?>
            <div class="alert alert-<?= $alertType ?> alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-3" role="alert">
                <i class="bi <?= $alertIcon ?> fs-5"></i>
                <div class="flex-grow-1"><?= htmlspecialchars($flash['message']) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
