<?php
$sales = $data['sales'];
$wage = $data['wage'];
$orders = $data['orders'];
$workers = $data['workers'];
$startDate = $data['start_date'];
$endDate = $data['end_date'];

$grossMargin = (float)$sales['total_sales'] - (float)$wage['total_wages'];
?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-bar-graph-fill text-success me-2"></i>Laporan Operasional UMKM Arfak Craft</h6>
            <small class="text-muted">Analisis rekap penjualan, beban upah borongan, serta produktivitas pengrajin.</small>
        </div>
        <div>
            <a href="index.php?page=reports_print&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>" target="_blank" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="bi bi-printer-fill me-1"></i>Cetak Laporan (PDF)
            </a>
        </div>
    </div>

    <!-- Filter Periode Form -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="reports">
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <span class="input-group-text bg-white" style="font-size: 0.8rem;">Dari:</span>
                    <input type="date" name="start_date" class="form-control bg-white" value="<?= htmlspecialchars($startDate) ?>" required>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <span class="input-group-text bg-white" style="font-size: 0.8rem;">Sampai:</span>
                    <input type="date" name="end_date" class="form-control bg-white" value="<?= htmlspecialchars($endDate) ?>" required>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Tampilkan Laporan</button>
                <a href="index.php?page=reports" class="btn btn-outline-secondary" title="Reset ke Bulan Berjalan"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- FINANCIAL KPI STATS -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid var(--arfak-primary);">
            <div class="stat-label">Total Biaya Pesanan Masuk</div>
            <div class="stat-value text-dark"><?= formatRupiah($sales['total_sales']) ?></div>
            <small class="text-muted">Dari <?= $sales['total_orders'] ?> pesanan masuk</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #10b981;">
            <div class="stat-label">Total Kas Diterima</div>
            <div class="stat-value text-success"><?= formatRupiah($sales['total_paid']) ?></div>
            <small class="text-muted">Realisasi uang masuk</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #f59e0b;">
            <div class="stat-label">Beban Upah Borongan</div>
            <div class="stat-value text-warning-emphasis"><?= formatRupiah($wage['total_wages']) ?></div>
            <small class="text-muted">Alokasi upah pengrajin</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left: 4px solid #0284c7;">
            <div class="stat-label">Estimasi Margin Kas Kotor</div>
            <div class="stat-value text-primary"><?= formatRupiah($grossMargin) ?></div>
            <small class="text-muted">Nilai pesanan dikurangi upah</small>
        </div>
    </div>
</div>

<!-- TABS SECTION: LAPORAN PENJUALAN & PRODUKTIVITAS PENGRAJIN -->
<ul class="nav nav-tabs mb-3" id="reportTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold text-dark" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales-pane" type="button" role="tab">
            <i class="bi bi-receipt me-1 text-success"></i>Rekap Pesanan & Penjualan (<?= count($orders) ?>)
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold text-dark" id="workers-tab" data-bs-toggle="tab" data-bs-target="#workers-pane" type="button" role="tab">
            <i class="bi bi-people me-1 text-primary"></i>Produktivitas Pengrajin (<?= count($workers) ?>)
        </button>
    </li>
</ul>

<div class="tab-content" id="reportTabsContent">
    <!-- Tab 1: Pesanan & Penjualan -->
    <div class="tab-pane fade show active" id="sales-pane" role="tabpanel">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>No. Pesanan</th>
                                <th>Tanggal</th>
                                <th>Pelanggan & Kota</th>
                                <th>Kuantitas</th>
                                <th>Total Biaya</th>
                                <th>Sudah Dibayar</th>
                                <th>Status Bayar</th>
                                <th>Status Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada data pesanan pada periode tanggal ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($orders as $idx => $o): ?>
                                    <tr>
                                        <td><?= $idx + 1 ?></td>
                                        <td class="font-monospace fw-bold">
                                            <a href="index.php?page=orders_detail&id=<?= $o['id'] ?>" class="text-decoration-none text-dark">
                                                <?= htmlspecialchars($o['order_number']) ?>
                                            </a>
                                        </td>
                                        <td><?= formatDate($o['order_date']) ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($o['customer_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($o['customer_city'] ?? 'Pamekasan') ?></small>
                                        </td>
                                        <td><?= $o['total_qty'] ?> pcs (<?= $o['item_count'] ?> item)</td>
                                        <td class="fw-bold text-success"><?= formatRupiah($o['total_amount']) ?></td>
                                        <td class="text-primary fw-semibold"><?= formatRupiah($o['paid_amount']) ?></td>
                                        <td><?= getPaymentStatusBadge($o['payment_status']) ?></td>
                                        <td><?= getOrderStatusBadge($o['order_status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Kinerja Pengrajin -->
    <div class="tab-pane fade" id="workers-pane" role="tabpanel">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama Pengrajin</th>
                                <th>Keahlian Khusus</th>
                                <th class="text-center">Jumlah Tugas</th>
                                <th class="text-center">Total Pcs Selesai Dianyam</th>
                                <th class="text-end">Akumulasi Upah Diterima</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($workers)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data aktivitas pengrajin pada periode ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($workers as $idx => $w): ?>
                                    <tr>
                                        <td><?= $idx + 1 ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace me-1"><?= htmlspecialchars($w['code']) ?></span>
                                            <strong class="text-dark"><?= htmlspecialchars($w['name']) ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($w['skill_specialty'] ?? 'Anyaman Umum') ?></td>
                                        <td class="text-center fw-medium"><?= $w['jobs_count'] ?></td>
                                        <td class="text-center fw-bold text-success fs-6"><?= $w['pcs_completed'] ?> pcs</td>
                                        <td class="text-end fw-extrabold text-success"><?= formatRupiah($w['total_earned']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
