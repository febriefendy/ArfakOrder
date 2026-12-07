<?php
$currentReturnUrl = 'index.php?page=orders';
if (!empty($_SERVER['QUERY_STRING'])) {
    $currentReturnUrl = 'index.php?' . $_SERVER['QUERY_STRING'];
}
?>
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-receipt text-success me-2"></i>Daftar Pesanan Masuk</h6>
            <small class="text-muted">Pencatatan dan pemantauan status pesanan anyaman tali jali UMKM Arfak Craft &bull; <span class="text-success fw-medium">Alur Status: Antrean / Belum Mulai &rarr; Siap Dikerjakan &rarr; Sedang Dikerjakan &rarr; Selesai</span></small>
        </div>
        <?php if (hasRole('admin')): ?>
            <a href="index.php?page=orders_create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Buat Pesanan Baru
            </a>
        <?php endif; ?>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="orders">
            <div class="col-md-3 col-sm-6">
                <input type="text" name="search" class="form-control bg-white" placeholder="No. pesanan, pelanggan, HP..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="status" class="form-select bg-white">
                    <option value="">-- Semua Status Pesanan --</option>
                    <?php 
                        $orderStatusOptions = [
                            'Menunggu' => 'Antrean / Belum Mulai',
                            'Dikonfirmasi' => 'Siap Dikerjakan',
                            'Dalam Produksi' => 'Sedang Dikerjakan',
                            'Selesai' => 'Selesai',
                            'Diserahkan' => 'Diserahkan',
                            'Dibatalkan' => 'Dibatalkan'
                        ];
                        foreach ($orderStatusOptions as $stVal => $stLbl): 
                    ?>
                        <option value="<?= $stVal ?>" <?= ($status ?? '') === $stVal ? 'selected' : '' ?>><?= $stLbl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="payment" class="form-select bg-white">
                    <option value="">-- Status Pembayaran --</option>
                    <option value="Belum Bayar" <?= ($payment ?? '') === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                    <option value="DP" <?= ($payment ?? '') === 'DP' ? 'selected' : '' ?>>DP (Uang Muka)</option>
                    <option value="Lunas" <?= ($payment ?? '') === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success w-100">Filter</button>
                <?php if (!empty($search) || !empty($status) || !empty($payment)): ?>
                    <a href="index.php?page=orders" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-circle"></i></a>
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
                        <th style="min-width: 145px;">No. Pesanan</th>
                        <th style="min-width: 160px;">Pelanggan</th>
                        <th style="min-width: 155px;">Tgl Masuk / Target</th>
                        <th style="width: 120px;" class="text-center">Total Item</th>
                        <th style="width: 135px;" class="text-end text-nowrap">Total Biaya</th>
                        <th style="width: 135px;">Pembayaran</th>
                        <th style="width: 155px;" title="Alur Status: Antrean / Belum Mulai &rarr; Siap Dikerjakan &rarr; Sedang Dikerjakan &rarr; Selesai">STATUS <i class="bi bi-info-circle text-muted" style="font-size: 0.72rem;"></i></th>
                        <th class="text-end text-nowrap" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data pesanan yang sesuai dengan filter.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $idx => $o): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $offset + $idx + 1 ?></td>
                                <td>
                                    <a href="index.php?page=orders_detail&id=<?= $o['id'] ?>&return_url=<?= urlencode($currentReturnUrl) ?>" class="fw-bold text-dark text-decoration-none font-monospace">
                                        <?= htmlspecialchars($o['order_number']) ?>
                                    </a>
                                    <?php if (!empty($o['notes'])): ?>
                                        <div class="text-muted d-block text-truncate" style="max-width: 180px; font-size: 0.72rem;">
                                            <?= htmlspecialchars($o['notes']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($o['customer_name']) ?></div>
                                    <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($o['customer_phone']) ?></small>
                                </td>
                                <td>
                                    <div style="font-size: 0.82rem;"><i class="bi bi-calendar-event me-1 text-muted"></i><?= formatDate($o['order_date']) ?></div>
                                    <div class="text-danger fw-semibold" style="font-size: 0.75rem;"><i class="bi bi-flag-fill me-1"></i><?= formatDate($o['deadline_date']) ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <?= (int)($o['total_qty'] ?? 0) ?> pcs (<?= $o['item_count'] ?> item)
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-success text-nowrap">
                                    <?= formatRupiah($o['total_amount']) ?>
                                </td>
                                <td>
                                    <?= getPaymentStatusBadge($o['payment_status']) ?>
                                    <?php if ($o['payment_status'] === 'DP'): ?>
                                        <div class="text-muted" style="font-size: 0.7rem;">Masuk: <?= formatRupiah($o['paid_amount']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= getOrderStatusBadge($o['order_status']) ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="index.php?page=orders_detail&id=<?= $o['id'] ?>&return_url=<?= urlencode($currentReturnUrl) ?>" class="btn btn-sm btn-outline-primary" title="Kelola / Detail Pesanan">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    <?php if (hasRole('admin')): ?>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger ms-1 btn-delete-order"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteOrderModal"
                                                data-id="<?= $o['id'] ?>"
                                                data-number="<?= htmlspecialchars($o['order_number']) ?>"
                                                title="Hapus Pesanan">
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
            <small class="text-muted">Menampilkan <?= min($offset + 1, $totalRows) ?> - <?= min($offset + $limit, $totalRows) ?> dari <?= $totalRows ?> pesanan</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=orders&p=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&payment=<?= urlencode($payment) ?>">Prev</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?page=orders&p=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&payment=<?= urlencode($payment) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=orders&p=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&payment=<?= urlencode($payment) ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<?php if (hasRole('admin')): ?>
<!-- Modal Konfirmasi Hapus Pesanan -->
<div class="modal fade" id="deleteOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?page=orders_delete" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="delOrderId" value="">
                <div class="modal-header bg-danger-subtle text-danger">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Apakah Anda yakin ingin menghapus pesanan <strong id="delOrderNumber" class="font-monospace"></strong>?
                        Data ini beserta data di <strong>Monitoring Produksi</strong> dan <strong>Upah Borongan</strong> (jika ada) akan terhapus permanen.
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
    document.querySelectorAll('.btn-delete-order').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('delOrderId').value = this.dataset.id;
            document.getElementById('delOrderNumber').textContent = this.dataset.number;
        });
    });
});
</script>
<?php endif; ?>
