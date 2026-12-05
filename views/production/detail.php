<?php
$target = (int)$job['quantity_target'];
$done = (int)$job['quantity_completed'];
$pct = $target > 0 ? min(100, round(($done / $target) * 100)) : 0;
$userRole = auth()['role'];
?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card bg-white shadow-sm border-0">
            <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-light text-dark border font-monospace">Pekerjaan #<?= $job['id'] ?></span>
                        <a href="index.php?page=orders_detail&id=<?= $job['order_id'] ?>" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none font-monospace">
                            <?= htmlspecialchars($job['order_number']) ?>
                        </a>
                        <?= getProductionStatusBadge($job['production_status']) ?>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($job['product_name']) ?> (<?= $target ?> pcs)</h4>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Pelanggan: <strong><?= htmlspecialchars($job['customer_name']) ?></strong> &bull;
                        Target Selesai: <strong class="text-danger"><?= formatDate($job['target_date'] ?: $job['deadline_date']) ?></strong> &bull;
                        Pengrajin: <strong><?= htmlspecialchars($job['worker_name'] ?? 'Belum Ditugaskan') ?></strong>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= htmlspecialchars($returnUrl) ?>" class="btn btn-outline-secondary btn-sm" title="Kembali ke halaman sebelumnya">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Sebelumnya
                    </a>
                    <a href="index.php?page=orders_detail&id=<?= $job['order_id'] ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-receipt me-1"></i>Lihat Pesanan
                    </a>
                    <a href="index.php?page=production" class="btn btn-light border btn-sm">
                        <i class="bi bi-list-check me-1"></i>Daftar Produksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Form Update Progres & Detail Produk -->
    <div class="col-lg-6">
        <!-- Progress Bar Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-speedometer2 text-success me-2"></i>Status & Progres Anyaman Saat Ini</h6>
                <span class="badge bg-success-subtle text-success fs-6"><?= $pct ?>% Tuntas</span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold">Capaian: <?= $done ?> dari <?= $target ?> pcs</span>
                    <span class="text-muted">Sisa: <?= max(0, $target - $done) ?> pcs</span>
                </div>
                <div class="progress mb-3" style="height: 12px; border-radius: 6px;">
                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width: <?= $pct ?>%;"></div>
                </div>

                <div class="row g-2 text-center pt-2 border-top">
                    <div class="col-4">
                        <small class="text-muted d-block">Tgl Mulai</small>
                        <span class="fw-bold text-dark"><?= formatDate($job['start_date']) ?></span>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Target Selesai</small>
                        <span class="fw-bold text-danger"><?= formatDate($job['target_date'] ?: $job['deadline_date']) ?></span>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Tgl Selesai</small>
                        <span class="fw-bold text-success"><?= formatDate($job['completion_date']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Update Progres & Riwayat Log -->
        <?php if ($userRole !== 'pemilik'): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Perbarui Progres & Catat Riwayat</h6>
            </div>
            <div class="card-body">
                <form action="index.php?page=production_update_progress" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                    <input type="hidden" name="return_url" value="<?= htmlspecialchars($returnUrl) ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Produksi <span class="text-danger">*</span></label>
                        <select name="production_status" id="detail_status_sel" class="form-select" required>
                            <?php 
                                $productionStatusOptions = [
                                    'Menunggu' => 'Antrean / Belum Mulai',
                                    'Dikonfirmasi' => 'Siap Dikerjakan',
                                    'Dalam Produksi' => 'Sedang Dikerjakan',
                                    'Selesai' => 'Selesai (100%)',
                                    'Diserahkan' => 'Diserahkan',
                                    'Dibatalkan' => 'Dibatalkan'
                                ];
                                foreach ($productionStatusOptions as $st => $lbl):
                            ?>
                                <option value="<?= $st ?>" <?= $job['production_status'] === $st ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Selesai Dianyam (pcs) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity_completed" id="detail_qty_completed" class="form-control" value="<?= $done ?>" min="0" max="<?= $target ?>" required
                               oninput="
                                   const val = parseInt(this.value) || 0;
                                   const target = <?= $target ?>;
                                   const sel = document.getElementById('detail_status_sel');
                                   if (val >= target) {
                                       sel.value = 'Selesai';
                                   } else if (val > 0) {
                                       sel.value = 'Dalam Produksi';
                                   }
                               ">
                        <small class="text-muted">Target keseluruhan: <?= $target ?> pcs (maksimal 100%). Status otomatis menyesuaikan.</small>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Mulai Pengerjaan</label>
                            <input type="date" name="start_date" class="form-control" value="<?= $job['start_date'] ?? '' ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tanggal Tuntas Selesai</label>
                            <input type="date" name="completion_date" class="form-control" value="<?= $job['completion_date'] ?? '' ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Aktivitas / Kendala Produksi <span class="text-danger">*</span></label>
                        <textarea name="remarks" class="form-control" rows="3" required placeholder="Tuliskan keterangan progres yang dilakukan (akan tercatat dalam riwayat log)..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?= htmlspecialchars($returnUrl) ?>" class="btn btn-outline-secondary py-2 px-3 fw-semibold text-nowrap">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-semibold">
                            <i class="bi bi-save me-1"></i>Simpan Pembaruan & Catat Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php else: ?>
        <div class="card shadow-sm mb-4 bg-light border">
            <div class="card-body p-4 text-center">
                <i class="bi bi-shield-check text-success fs-1 mb-2 d-block"></i>
                <h6 class="fw-bold text-dark mb-1">Mode Pemantauan Pemilik (Owner)</h6>
                <p class="text-muted mb-3" style="font-size: 0.85rem;">
                    Akun pemilik berada dalam mode pemantauan (*read-only*). Pembaruan progres pengerjaan anyaman dilakukan oleh Pengrajin penanggung jawab atau Admin operasional.
                </p>
                <a href="<?= htmlspecialchars($returnUrl) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Sebelumnya
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Alokasi Pengrajin Card (Admin Only) -->
        <?php if ($userRole === 'admin'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-person-gear text-success me-2"></i>Alokasi Penanggung Jawab Pengrajin</h6>
                </div>
                <div class="card-body">
                    <form action="index.php?page=production_assign_worker" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                        <input type="hidden" name="return_url" value="<?= htmlspecialchars($returnUrl) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Pengrajin Temor Leke / Klampar</label>
                            <select name="worker_id" class="form-select">
                                <option value="">-- Belum Ditugaskan --</option>
                                <?php foreach ($workers as $w): ?>
                                    <option value="<?= $w['id'] ?>" <?= $job['worker_id'] == $w['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($w['name']) ?> (<?= $w['code'] ?>) &bull; <?= htmlspecialchars($w['skill_specialty']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-outline-success w-100 btn-sm py-2">
                            <i class="bi bi-check-lg me-1"></i>Tugaskan Pengrajin
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Kolom Kanan: Timeline Riwayat Perubahan Status (Production Logs) -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-journal-text text-success me-2"></i>Riwayat Perubahan Status & Log Aktivitas</h6>
                <span class="badge bg-light text-dark border"><?= count($logs) ?> Catatan</span>
            </div>
            <div class="card-body p-4">
                <?php if (empty($logs)): ?>
                    <p class="text-muted text-center my-4">Belum ada riwayat aktivitas tercatat.</p>
                <?php else: ?>
                    <div class="timeline position-relative">
                        <?php foreach ($logs as $l): ?>
                            <div class="d-flex gap-3 mb-4 position-relative">
                                <div>
                                    <span class="badge bg-success-subtle text-success p-2 rounded-circle fs-6">
                                        <i class="bi bi-clock"></i>
                                    </span>
                                </div>
                                <div class="card p-3 shadow-none border bg-light w-100 mb-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted" style="font-size: 0.75rem;">Status:</span>
                                            <?= getProductionStatusBadge($l['new_status']) ?>
                                        </div>
                                        <small class="text-muted" style="font-size: 0.72rem;">
                                            <i class="bi bi-calendar3 me-1"></i><?= formatDate($l['created_at'], true) ?>
                                        </small>
                                    </div>
                                    <div class="text-dark fw-medium my-1" style="font-size: 0.88rem;">
                                        <?= nl2br(htmlspecialchars($l['remarks'] ?? '-')) ?>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-person me-1"></i>Diperbarui oleh: 
                                        <strong><?= htmlspecialchars($l['user_name'] ?? 'Sistem') ?></strong> 
                                        (<?= htmlspecialchars($l['user_role'] ?? 'user') ?>)
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
