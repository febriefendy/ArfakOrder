<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$user = auth();
$role = $user['role'] ?? 'pengrajin';
?>
<!-- SIDEBAR NAVIGATION -->
<aside id="sidebar">
    <a href="index.php?page=dashboard" class="sidebar-brand">
        <div class="brand-icon bg-white rounded-circle p-1" style="width: 42px; height: 42px; flex-shrink: 0;">
            <img src="public/assets/img/logo-arfak-craft.png" alt="Logo UMKM Arfak Craft" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
        </div>
        <div class="brand-text">
            <h4>ArfakOrder</h4>
            <span>UMKM Arfak Craft Klampar</span>
        </div>
    </a>

    <div class="sidebar-menu">
        <div class="menu-category">UTAMA</div>
        <a href="index.php?page=dashboard" class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="menu-category">OPERASIONAL</div>
        
        <?php if ($role !== 'pengrajin'): ?>
        <a href="index.php?page=orders" class="nav-link <?= str_starts_with($currentPage, 'order') ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i>
            <span>Pesanan Masuk</span>
        </a>
        <?php endif; ?>

        <a href="index.php?page=production" class="nav-link <?= $currentPage === 'production' ? 'active' : '' ?>">
            <i class="bi bi-gear-wide-connected"></i>
            <span><?= $role === 'pengrajin' ? 'Tugas Produksi Saya' : 'Monitoring Produksi' ?></span>
        </a>

        <?php if ($role === 'admin'): ?>
        <a href="index.php?page=customers" class="nav-link <?= $currentPage === 'customers' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i>
            <span>Data Pelanggan</span>
        </a>
        <a href="index.php?page=products" class="nav-link <?= $currentPage === 'products' ? 'active' : '' ?>">
            <i class="bi bi-handbag-fill"></i>
            <span>Katalog Produk</span>
        </a>
        <a href="index.php?page=workers" class="nav-link <?= $currentPage === 'workers' ? 'active' : '' ?>">
            <i class="bi bi-person-badge-fill"></i>
            <span>Data Pengrajin</span>
        </a>
        <?php endif; ?>

        <?php if ($role !== 'pengrajin'): ?>
        <div class="menu-category">FINANSIAL & LAPORAN</div>
        <a href="index.php?page=wages" class="nav-link <?= $currentPage === 'wages' ? 'active' : '' ?>">
            <i class="bi bi-cash-coin"></i>
            <span>Upah Borongan</span>
        </a>
        <a href="index.php?page=reports" class="nav-link <?= $currentPage === 'reports' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-bar-graph-fill"></i>
            <span>Laporan & Cetak</span>
        </a>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
        <div class="menu-category">SISTEM</div>
        <a href="index.php?page=users" class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Manajemen User</span>
        </a>
        <?php endif; ?>
    </div>

    <!-- User Mini Profile -->
    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2">
            <div class="user-avatar">
                <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="overflow-hidden" style="max-width: 130px;">
                <div class="text-white fw-bold text-truncate" style="font-size: 0.85rem;">
                    <?= htmlspecialchars($user['name'] ?? 'User') ?>
                </div>
                <div class="text-white-50 text-capitalize" style="font-size: 0.72rem;">
                    <?= htmlspecialchars($role) ?>
                </div>
            </div>
        </div>
        <a href="index.php?page=logout" class="text-white-50 hover-text-white" title="Keluar" onclick="return confirm('Apakah Anda yakin ingin logout?');">
            <i class="bi bi-box-arrow-right fs-5"></i>
        </a>
    </div>
</aside>
