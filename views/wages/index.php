<?php
$userRole = auth()['role'];
?>
<!-- KPI CARDS SUMMARY UPAH BORONGAN -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid var(--arfak-primary);">
            <div class="stat-label">Total Upah Borongan</div>
            <div class="stat-value text-dark"><?= formatRupiah($summary['grand_total_wage']) ?></div>
            <small class="text-muted">Total beban kerja dihitung</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #10b981;">
            <div class="stat-label">Upah Sudah Dibayar</div>
            <div class="stat-value text-success"><?= formatRupiah($summary['total_paid_wage']) ?></div>
            <small class="text-muted">Telah ditransfer / diserahkan</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #f59e0b;">
            <div class="stat-label">Upah Belum Dibayar</div>
            <div class="stat-value text-warning-emphasis"><?= formatRupiah($summary['total_unpaid_wage']) ?></div>
            <small class="text-muted">Menunggu pencairan UMKM</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #3b82f6;">
            <div class="stat-label">Total Produk Selesai</div>
            <div class="stat-value text-primary"><?= (int)$summary['total_items_completed'] ?> <span style="font-size: 1rem;">pcs</span></div>
            <small class="text-muted">Akumulasi hasil anyaman</small>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-cash-coin text-success me-2"></i>Daftar Perhitungan Upah Borongan Pengrajin</h6>
            <small class="text-muted">Perhitungan upah otomatis berdasarkan jumlah produk yang diselesaikan & tarif borongan per model tas.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?page=wages_print<?= !empty($selectedWorker) ? '&worker_id='.$selectedWorker : '' ?><?= !empty($paymentStatus) ? '&status='.$paymentStatus : '' ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak Rekap / Slip Upah
            </a>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="wages">
            <?php if ($userRole !== 'pengrajin'): ?>
                <div class="col-md-4 col-sm-6">
                    <select name="worker_id" class="form-select bg-white">
                        <option value="">-- Semua Pengrajin --</option>
                        <?php foreach ($workers as $w): ?>
                            <option value="<?= $w['id'] ?>" <?= ($selectedWorker ?? 0) == $w['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($w['name']) ?> (<?= $w['code'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-4 col-sm-6">
                <select name="status" class="form-select bg-white">
                    <option value="">-- Semua Status Pembayaran Upah --</option>
                    <option value="Belum Dibayar" <?= ($paymentStatus ?? '') === 'Belum Dibayar' ? 'selected' : '' ?>>Belum Dibayar</option>
                    <option value="Sudah Dibayar" <?= ($paymentStatus ?? '') === 'Sudah Dibayar' ? 'selected' : '' ?>>Sudah Dibayar</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success w-100">Filter</button>
                <?php if (!empty($selectedWorker) || !empty($paymentStatus)): ?>
                    <a href="index.php?page=wages" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-circle"></i></a>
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
                        <th>Pengrajin</th>
                        <th>No. Pesanan & Pelanggan</th>
                        <th>Model Produk Tas Jali</th>
                        <th class="text-center">Target</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-end">Tarif Borongan</th>
                        <th class="text-end">Total Upah</th>
                        <th>Status Upah</th>
                        <?php if ($userRole === 'admin'): ?>
                            <th class="text-end" style="width: 140px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($wages)): ?>
                        <tr><td colspan="10" class="text-center py-4 text-muted">Belum ada catatan pekerjaan borongan yang sesuai.</td></tr>
                    <?php else: ?>
                        <?php foreach ($wages as $idx => $wg): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($wg['worker_name']) ?></div>
                                    <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.68rem;"><?= htmlspecialchars($wg['worker_code']) ?></span>
                                </td>
                                <td>
                                    <a href="index.php?page=orders_detail&id=<?= $wg['order_id'] ?>" class="fw-bold text-decoration-none text-dark font-monospace">
                                        <?= htmlspecialchars($wg['order_number']) ?>
                                    </a>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($wg['customer_name']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($wg['product_name']) ?></div>
                                    <small class="badge bg-light text-dark border"><?= htmlspecialchars($wg['product_size'] ?? '-') ?></small>
                                </td>
                                <td class="text-center fw-medium"><?= $wg['quantity_target'] ?> pcs</td>
                                <td class="text-center fw-bold text-success"><?= $wg['quantity_completed'] ?> pcs</td>
                                <td class="text-end"><?= formatRupiah($wg['wage_per_unit']) ?> <small class="text-muted">/pcs</small></td>
                                <td class="text-end fw-extrabold text-success"><?= formatRupiah($wg['total_wage']) ?></td>
                                <td><?= getWageStatusBadge($wg['wage_payment_status']) ?></td>
                                <?php if ($userRole === 'admin'): ?>
                                    <td class="text-end text-nowrap">
                                        <form action="index.php?page=wages_update_status" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="job_id" value="<?= $wg['id'] ?>">
                                            <?php if ($wg['wage_payment_status'] === 'Belum Dibayar'): ?>
                                                <input type="hidden" name="wage_payment_status" value="Sudah Dibayar">
                                                <button type="submit" class="btn btn-sm btn-success" title="Tandai Sudah Dibayar">
                                                    <i class="bi bi-check2"></i> Bayar
                                                </button>
                                            <?php else: ?>
                                                <input type="hidden" name="wage_payment_status" value="Belum Dibayar">
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Ubah ke Belum Dibayar">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Batal
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
