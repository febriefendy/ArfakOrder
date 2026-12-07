<?php
$userRole = auth()['role'];
?>
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-gear-wide-connected text-success me-2"></i><?= $userRole === 'pengrajin' ? 'Tugas Produksi Saya - Anyaman Jali' : 'Monitoring Produksi Anyaman Jali' ?></h6>
            <small class="text-muted">Pantau progres pengerjaan pesanan tas jali, alokasi pengrajin, dan riwayat status kerja.</small>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-light text-dark border align-self-center py-2 px-3">
                Total: <?= $totalRows ?> Pekerjaan
            </span>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="production">
            <div class="col-md-3 col-sm-6">
                <input type="text" name="search" class="form-control bg-white" placeholder="No. order, produk, pengrajin..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="status" class="form-select bg-white">
                    <option value="">-- Semua Status Produksi --</option>
                    <?php 
                        $productionStatusOptions = [
                            'Menunggu' => 'Antrean / Belum Mulai',
                            'Dikonfirmasi' => 'Siap Dikerjakan',
                            'Dalam Produksi' => 'Sedang Dikerjakan',
                            'Selesai' => 'Selesai (100%)',
                            'Diserahkan' => 'Diserahkan',
                            'Dibatalkan' => 'Dibatalkan'
                        ];
                        foreach ($productionStatusOptions as $val => $lbl): 
                    ?>
                        <option value="<?= $val ?>" <?= ($status ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($userRole !== 'pengrajin'): ?>
                <div class="col-md-3 col-sm-6">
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
            <div class="col-md-<?= ($userRole !== 'pengrajin') ? '3' : '6' ?> col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success w-100">Filter</button>
                <?php if (!empty($search) || !empty($status) || !empty($selectedWorker)): ?>
                    <a href="index.php?page=production" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-circle"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 950px;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">No</th>
                        <th style="min-width: 150px;">No. Pesanan & Pelanggan</th>
                        <th style="min-width: 170px;">Produk & Motif</th>
                        <th style="min-width: 150px;">Penanggung Jawab</th>
                        <th style="width: 135px;">Target Selesai</th>
                        <th style="width: 140px;">Progres Anyaman</th>
                        <th style="width: 155px;">Status</th>
                        <th class="text-end text-nowrap" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jobs)): ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada tugas pekerjaan produksi yang sesuai dengan filter.</td></tr>
                    <?php else: ?>
                        <?php foreach ($jobs as $idx => $j): ?>
                            <?php 
                                $target = (int)$j['quantity_target'];
                                $done = (int)$j['quantity_completed'];
                                $pct = $target > 0 ? min(100, round(($done / $target) * 100)) : 0;
                            ?>
                            <tr>
                                <td class="text-center text-muted"><?= $offset + $idx + 1 ?></td>
                                <td>
                                    <a href="index.php?page=orders_detail&id=<?= $j['order_id'] ?>" class="fw-bold text-dark text-decoration-none font-monospace">
                                        <?= htmlspecialchars($j['order_number']) ?>
                                    </a>
                                    <div class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($j['customer_name']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($j['product_name']) ?></div>
                                    <small class="badge bg-light text-dark border"><?= htmlspecialchars($j['product_size'] ?? '-') ?></small>
                                    <?php if (!empty($j['item_notes'])): ?>
                                        <div class="text-primary" style="font-size: 0.72rem;">
                                            <i class="bi bi-palette me-1"></i><?= htmlspecialchars($j['item_notes']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($j['worker_name'])): ?>
                                        <div class="fw-semibold text-dark"><i class="bi bi-person me-1 text-success"></i><?= htmlspecialchars($j['worker_name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($j['worker_phone']) ?></small>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                            <i class="bi bi-exclamation-circle me-1"></i>Belum Ditugaskan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-danger" style="font-size: 0.82rem;">
                                        <i class="bi bi-flag-fill me-1"></i><?= formatDate($j['target_date'] ?: $j['deadline_date']) ?>
                                    </div>
                                    <?php if (!empty($j['start_date'])): ?>
                                        <small class="text-muted">Mulai: <?= formatDate($j['start_date']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="fw-bold text-dark"><?= $done ?> / <?= $target ?> pcs</small>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;"><?= $pct ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                    </div>
                                </td>
                                <td><?= getProductionStatusBadge($j['production_status']) ?></td>
<?php
$currentReturnUrl = 'index.php?page=production';
if (!empty($_SERVER['QUERY_STRING'])) {
    $currentReturnUrl = 'index.php?' . $_SERVER['QUERY_STRING'];
}
?>
                                <td class="text-end text-nowrap">
                                    <a href="index.php?page=production_detail&id=<?= $j['id'] ?>&return_url=<?= urlencode($currentReturnUrl) ?>" class="btn btn-sm btn-outline-primary" title="Kelola / Detail Pekerjaan Produksi">
                                        <i class="bi bi-gear-wide me-1"></i>Kelola
                                    </a>
                                    <?php if ($userRole === 'admin'): ?>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger ms-1 btn-delete-prod"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteProductionModal"
                                                data-id="<?= $j['id'] ?>"
                                                data-order="<?= htmlspecialchars($j['order_number']) ?>"
                                                data-product="<?= htmlspecialchars($j['product_name']) ?>"
                                                title="Hapus Data Produksi">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
            <small class="text-muted">Menampilkan <?= min($offset + 1, $totalRows) ?> - <?= min($offset + $limit, $totalRows) ?> dari <?= $totalRows ?> pekerjaan</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=production&p=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&worker_id=<?= $selectedWorker ?>">Prev</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?page=production&p=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&worker_id=<?= $selectedWorker ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=production&p=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&worker_id=<?= $selectedWorker ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php if ($userRole === 'admin'): ?>
<!-- Modal Konfirmasi Hapus Data Produksi -->
<div class="modal fade" id="deleteProductionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?page=production_delete" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="delProdId" value="">
                <div class="modal-header bg-danger-subtle text-danger">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Data Produksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Apakah Anda yakin ingin menghapus pekerjaan produksi <strong id="delProdName"></strong> (Pesanan <strong id="delProdOrder" class="font-monospace"></strong>)?
                        Data progres produksi, catatan upah borongan, serta pesanan terkait (jika hanya 1 item) akan ikut terhapus permanen.
                    </p>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i>Ya, Hapus Permanen</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-delete-prod').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('delProdId').value = this.dataset.id;
            document.getElementById('delProdName').textContent = this.dataset.product;
            document.getElementById('delProdOrder').textContent = this.dataset.order;
        });
    });
});
</script>
<?php endif; ?>
