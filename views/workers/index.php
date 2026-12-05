<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-person-badge-fill text-success me-2"></i>Data Pengrajin Anyaman Jali</h6>
            <small class="text-muted">Kelola pengrajin lokal Dusun Temor Leke & sekitarnya, keahlian khusus motif, serta status aktif.</small>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addWorkerModal">
            <i class="bi bi-person-plus-fill me-1"></i>Tambah Pengrajin
        </button>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="workers">
            <div class="col-md-5 col-sm-8">
                <input type="text" name="search" class="form-control bg-white" placeholder="Cari nama, kode, no. HP, keahlian..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-3 col-sm-4">
                <select name="status" class="form-select bg-white">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" <?= ($status ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($status ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success w-100">Cari</button>
                <?php if (!empty($search) || !empty($status)): ?>
                    <a href="index.php?page=workers" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-circle"></i></a>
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
                        <th>Kode & Nama Pengrajin</th>
                        <th>Kontak & Alamat</th>
                        <th>Keahlian Spesialisasi</th>
                        <th>Beban Kerja Aktif</th>
                        <th>Tuntas Selesai</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($workers)): ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data pengrajin terdaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($workers as $idx => $w): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace me-1"><?= htmlspecialchars($w['code']) ?></span>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($w['name']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($w['phone']) ?></div>
                                    <small class="text-muted d-block text-truncate" style="max-width: 220px;"><?= htmlspecialchars($w['address'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <?= htmlspecialchars($w['skill_specialty'] ?? 'Anyaman Umum') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($w['active_jobs'] > 0): ?>
                                        <span class="badge bg-warning text-dark px-2 py-1"><?= $w['active_jobs'] ?> Pekerjaan</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">0 (Tersedia)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                        <?= $w['completed_jobs'] ?> Selesai
                                    </span>
                                </td>
                                <td>
                                    <?php if ($w['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editWorkerModal<?= $w['id'] ?>" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="index.php?page=workers_delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengrajin <?= htmlspecialchars($w['name']) ?>?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $w['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Worker -->
                            <div class="modal fade" id="editWorkerModal<?= $w['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="index.php?page=workers_update" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $w['id'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Pengrajin: <?= htmlspecialchars($w['name']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kode Pengrajin</label>
                                                    <input type="text" class="form-control bg-light font-monospace" value="<?= htmlspecialchars($w['code']) ?>" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($w['name']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">No. WhatsApp / HP <span class="text-danger">*</span></label>
                                                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($w['phone']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Keahlian Spesialisasi Anyaman</label>
                                                    <input type="text" name="skill_specialty" class="form-control" value="<?= htmlspecialchars($w['skill_specialty'] ?? '') ?>" placeholder="Misal: Anyaman Motif Belah Ketupat">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Alamat Tempat Tinggal</label>
                                                    <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($w['address'] ?? '') ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Status Ketersediaan</label>
                                                    <select name="status" class="form-select">
                                                        <option value="aktif" <?= $w['status'] === 'aktif' ? 'selected' : '' ?>>Aktif (Menerima Pesanan)</option>
                                                        <option value="nonaktif" <?= $w['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                                    </select>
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
</div>

<!-- Modal Tambah Pengrajin -->
<div class="modal fade" id="addWorkerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?page=workers_store" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pengrajin Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap Pengrajin <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Ibu Halimah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. WhatsApp / HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keahlian Khusus Anyaman</label>
                        <input type="text" name="skill_specialty" class="form-control" placeholder="Contoh: Anyaman Belah Ketupat & Handle Selang">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Dusun Temor Leke RT 02/RW 01, Desa Klampar"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pengrajin</label>
                        <select name="status" class="form-select">
                            <option value="aktif">Aktif (Siap Mengerjakan)</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
