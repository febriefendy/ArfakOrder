<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-handbag-fill text-success me-2"></i>Katalog Produk</h6>
            <small class="text-muted">Kelola model tas anyaman jali, ukuran (S/M/L), harga jual, dan tarif upah borongan pengrajin.</small>
        </div>
        <div class="d-flex gap-2">
            <?php if (hasRole('admin')): ?>
                <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#manageCategoriesModal">
                    <i class="bi bi-tags-fill me-1"></i>Kelola Kategori Jali
                </button>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Produk
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="products">
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-white" placeholder="Cari nama, kode, atau ukuran..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="category_id" class="form-select bg-white">
                    <option value="">-- Semua Kategori Produk Jali --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($categoryId ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success w-100">Filter</button>
                <?php if (!empty($search) || ($categoryId ?? 0) > 0): ?>
                    <a href="index.php?page=products" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-circle"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Foto & Produk</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Harga Jual</th>
                        <th>Tarif Borongan</th>
                        <th>Kapasitas/Stok</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada produk ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $idx => $p): ?>
                            <tr>
                                <td><?= $offset + $idx + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 border overflow-hidden bg-light d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; flex-shrink: 0;">
                                            <?php if (!empty($p['image']) && file_exists(UPLOAD_DIR . $p['image'])): ?>
                                                <img src="public/assets/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php else: ?>
                                                <i class="bi bi-handbag text-success fs-3"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.7rem;"><?= htmlspecialchars($p['code']) ?></span>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($p['name']) ?></div>
                                            <small class="text-muted d-block text-truncate" style="max-width: 200px; font-size: 0.75rem;">
                                                <?= htmlspecialchars($p['description'] ?? '-') ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <?= htmlspecialchars($p['category_name']) ?>
                                    </span>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['size'] ?? '-') ?></span></td>
                                <td class="fw-bold text-success"><?= formatRupiah($p['price']) ?></td>
                                <td class="fw-semibold text-primary">
                                    <?= formatRupiah($p['wage_rate']) ?>
                                    <div class="text-muted" style="font-size: 0.68rem;">per pcs</div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                        <?= $p['stock_capacity'] ?> pcs
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?php if (hasRole('admin')): ?>
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editProductModal<?= $p['id'] ?>" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="index.php?page=products_delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk <?= htmlspecialchars($p['name']) ?>?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Modal Edit Product -->
                            <div class="modal fade" id="editProductModal<?= $p['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <form action="index.php?page=products_update" method="POST" enctype="multipart/form-data">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Produk: <?= htmlspecialchars($p['name']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Kode Produk</label>
                                                        <input type="text" class="form-control bg-light font-monospace" value="<?= htmlspecialchars($p['code']) ?>" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Kategori Produk Jali <span class="text-danger">*</span></label>
                                                        <select name="category_id" class="form-select" required>
                                                            <?php foreach ($categories as $cat): ?>
                                                                <option value="<?= $cat['id'] ?>" <?= $p['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                                                    <?= htmlspecialchars($cat['name']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <label class="form-label fw-semibold">Nama Produk Anyaman <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($p['name']) ?>" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Dimensi / Ukuran</label>
                                                        <input type="text" name="size" class="form-control" value="<?= htmlspecialchars($p['size'] ?? '') ?>" placeholder="Misal: M (28x14x24)">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                                                        <input type="number" name="price" class="form-control" value="<?= $p['price'] ?>" required min="0">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Tarif Upah Borongan (Rp) <span class="text-danger">*</span></label>
                                                        <input type="number" name="wage_rate" class="form-control" value="<?= $p['wage_rate'] ?>" required min="0">
                                                        <small class="text-muted" style="font-size: 0.72rem;">Upah pengrajin per buah</small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Kapasitas / Stok Siap</label>
                                                        <input type="number" name="stock_capacity" class="form-control" value="<?= $p['stock_capacity'] ?>" min="0">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Ganti Foto Produk (Opsional, JPG/PNG/WEBP maks 2MB)</label>
                                                        <input type="file" name="image" class="form-control" accept="image/*">
                                                        <?php if (!empty($p['image'])): ?>
                                                            <small class="text-muted">Foto saat ini: <?= htmlspecialchars($p['image']) ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Deskripsi & Spesifikasi Produk</label>
                                                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
            <small class="text-muted">Menampilkan <?= min($offset + 1, $totalRows) ?> - <?= min($offset + $limit, $totalRows) ?> dari <?= $totalRows ?> produk</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=products&p=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&category_id=<?= $categoryId ?>">Prev</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?page=products&p=<?= $p ?>&search=<?= urlencode($search) ?>&category_id=<?= $categoryId ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=products&p=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&category_id=<?= $categoryId ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="index.php?page=products_store" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Produk Anyaman Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Tas Jali Anyam Belah Ketupat M">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori Produk Jali <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori Produk Jali --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Ukuran / Dimensi</label>
                            <input type="text" name="size" class="form-control" placeholder="Contoh: M (28 x 14 x 24 cm)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" required placeholder="65000" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tarif Upah Borongan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="wage_rate" class="form-control" required placeholder="18000" min="0">
                            <small class="text-muted" style="font-size: 0.72rem;">Upah per pcs untuk pengrajin</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stok Siap / Kapasitas Produksi</label>
                            <input type="number" name="stock_capacity" class="form-control" value="20" min="0">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Foto Produk (JPG/PNG/WEBP maks 2MB)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi, Warna Tali Jali & Pilihan Handle</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan karakteristik motif anyaman, handle selang/kulit, kancing, dan keunggulannya..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Kelola Kategori Produk Jali -->
<?php if (hasRole('admin')): ?>
<div class="modal fade" id="manageCategoriesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold"><i class="bi bi-tags-fill text-success me-2"></i>Kategori Produk Jali</h5>
                    <small class="text-muted">Kelola kategori kerajinan tas anyaman tali jali UMKM Arfak Craft</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Total <strong><?= count($categories) ?> Kategori Jali</strong> aktif</span>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Kategori Baru
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Nama Kategori Jali</th>
                                <th>Spesifikasi</th>
                                <th>Produk</th>
                                <th class="text-end" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $idx => $cat): ?>
                                <tr>
                                    <td><?= $idx + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                            <i class="bi bi-tag-fill text-success"></i>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </div>
                                    </td>
                                    <td class="text-muted small" style="max-width: 280px;">
                                        <?= htmlspecialchars($cat['description'] ?? '-') ?>
                                    </td>
                                    <td>
                                        <a href="index.php?page=products&category_id=<?= $cat['id'] ?>" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none">
                                            <?= $cat['product_count'] ?? 0 ?> Produk
                                        </a>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editCatModal<?= $cat['id'] ?>" 
                                                title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="index.php?page=categories_delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori <?= htmlspecialchars($cat['name']) ?>?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?page=categories_store" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Kategori Produk Jali</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori Jali <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Tas Jali Anyam Selempang">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Spesifikasi Anyaman</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Keterangan model anyaman tali jali, handle, atau peruntukan tas..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#manageCategoriesModal">Kembali</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals Edit Kategori -->
<?php foreach ($categories as $cat): ?>
<div class="modal fade" id="editCatModal<?= $cat['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?page=categories_update" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Kategori Produk Jali</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori Jali <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Spesifikasi Anyaman</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($cat['description'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#manageCategoriesModal">Kembali</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
