<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-people text-success me-2"></i>Daftar Pengguna Sistem</h6>
            <small class="text-muted">Kelola akun Admin, Pemilik (Owner), dan Pengrajin Arfak Craft.</small>
        </div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus-fill me-1"></i>Tambah Pengguna
        </button>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Pengguna</th>
                        <th>Username</th>
                        <th>Peran (Role)</th>
                        <th>Terkait Pengrajin</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pengguna terdaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $idx => $u): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($u['name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($u['email'] ?? $u['phone'] ?? '-') ?></small>
                                </td>
                                <td><code><?= htmlspecialchars($u['username']) ?></code></td>
                                <td>
                                    <?php 
                                        $badgeColor = match($u['role']) {
                                            'admin' => 'bg-danger text-white',
                                            'pemilik' => 'bg-primary text-white',
                                            'pengrajin' => 'bg-success text-white',
                                            default => 'bg-secondary text-white'
                                        };
                                    ?>
                                    <span class="badge <?= $badgeColor ?> text-capitalize px-2 py-1">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($u['worker_name'] ?? '-') ?></td>
                                <td>
                                    <?php if ($u['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editUserModal<?= $u['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?php if ($u['id'] !== auth()['id']): ?>
                                        <form action="index.php?page=users_delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna <?= htmlspecialchars($u['name']) ?>?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editUserModal<?= $u['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="index.php?page=users_update" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Pengguna: <?= htmlspecialchars($u['name']) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($u['name']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Username</label>
                                                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($u['username']) ?>" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Role / Hak Akses</label>
                                                    <select name="role" class="form-select" required>
                                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin (Kelola Penuh)</option>
                                                        <option value="pemilik" <?= $u['role'] === 'pemilik' ? 'selected' : '' ?>>Pemilik (Monitoring & Laporan)</option>
                                                        <option value="pengrajin" <?= $u['role'] === 'pengrajin' ? 'selected' : '' ?>>Pengrajin (Pekerjaan & Progres)</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Tautkan ke Data Pengrajin</label>
                                                    <select name="worker_id" class="form-select">
                                                        <option value="">-- Bukan Akun Pengrajin --</option>
                                                        <?php foreach ($workers as $w): ?>
                                                            <option value="<?= $w['id'] ?>" <?= $u['worker_id'] == $w['id'] ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($w['name']) ?> (<?= $w['code'] ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Email</label>
                                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email'] ?? '') ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">No. Telepon / WA</label>
                                                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($u['phone'] ?? '') ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Reset Password (Kosongkan jika tidak diubah)</label>
                                                    <input type="password" name="password" class="form-control" placeholder="Password baru">
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="activeSwitch<?= $u['id'] ?>" <?= $u['is_active'] ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="activeSwitch<?= $u['id'] ?>">Akun Aktif</label>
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

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?page=users_store" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Siti Fatimah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" required placeholder="Contoh: sitifatimah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Peran (Role) <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="pengrajin">Pengrajin (Melihat & Update Progres Kerja)</option>
                            <option value="admin">Admin (Kelola Pelanggan, Produk, Pesanan, Laporan)</option>
                            <option value="pemilik">Pemilik (Monitoring Produksi & Laporan Finansial)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tautkan ke Data Pengrajin (Khusus Pengrajin)</label>
                        <select name="worker_id" class="form-select">
                            <option value="">-- Bukan / Belum Ditautkan --</option>
                            <?php foreach ($workers as $w): ?>
                                <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?> (<?= $w['code'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
