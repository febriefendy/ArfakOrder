<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-circle text-success me-2"></i>Informasi Akun</h6>
            </div>
            <div class="card-body">
                <form action="index.php?page=profile_update" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username'] ?? '') ?>" readonly>
                        <small class="text-muted">Username tidak dapat diubah.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Peran / Role</label>
                        <div>
                            <span class="badge bg-dark px-3 py-2 text-capitalize"><?= htmlspecialchars($user['role'] ?? '') ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill text-warning me-2"></i>Ubah Password</h6>
            </div>
            <div class="card-body">
                <form action="index.php?page=password_change" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control" required placeholder="Masukkan password lama">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="new_password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ulangi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="Konfirmasi password baru">
                    </div>

                    <button type="submit" class="btn btn-warning text-dark fw-semibold">
                        <i class="bi bi-key-fill me-1"></i>Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
