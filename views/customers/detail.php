<div class="row g-4">
    <!-- Customer Profile Card -->
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-lines-fill text-success me-2"></i>Profil Pelanggan</h6>
                <span class="badge bg-light text-dark font-monospace"><?= htmlspecialchars($customer['code']) ?></span>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="user-avatar mx-auto mb-2" style="width: 64px; height: 64px; font-size: 1.6rem;">
                        <?= strtoupper(substr($customer['name'], 0, 1)) ?>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($customer['name']) ?></h5>
                    <span class="badge bg-secondary-subtle text-secondary"><?= htmlspecialchars($customer['city'] ?? 'Pamekasan') ?></span>
                </div>

                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted"><i class="bi bi-whatsapp text-success me-2"></i>No. HP / WA</span>
                        <span class="fw-semibold"><?= htmlspecialchars($customer['phone']) ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted"><i class="bi bi-envelope text-primary me-2"></i>Email</span>
                        <span><?= htmlspecialchars($customer['email'] ?? '-') ?></span>
                    </li>
                    <li class="list-group-item px-0">
                        <span class="text-muted d-block mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Alamat Lengkap</span>
                        <div class="text-dark fw-medium"><?= htmlspecialchars($customer['address'] ?? 'Belum ada data jalan') ?></div>
                        <?php if (!empty($customer['rt_rw'])): ?>
                            <div class="small text-muted mt-1"><i class="bi bi-dot"></i><?= htmlspecialchars($customer['rt_rw']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($customer['subdistrict'])): ?>
                            <div class="small text-muted"><i class="bi bi-dot"></i><?= htmlspecialchars($customer['subdistrict']) ?></div>
                        <?php endif; ?>
                        <div class="small text-muted"><i class="bi bi-dot"></i><?= htmlspecialchars($customer['city'] ?? 'Kab. Pamekasan') ?></div>
                    </li>
                    <li class="list-group-item px-0">
                        <span class="text-muted d-block mb-1"><i class="bi bi-info-circle text-info me-2"></i>Catatan</span>
                        <div class="text-muted fst-italic"><?= nl2br(htmlspecialchars($customer['notes'] ?? 'Tidak ada catatan khusus')) ?></div>
                    </li>
                </ul>

                <a href="index.php?page=customers" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    <!-- Orders History Card -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="bi bi-receipt text-success me-2"></i>Riwayat Pesanan Pelanggan</h6>
                    <small class="text-muted">Daftar transaksi pesanan yang pernah dibuat oleh pelanggan ini.</small>
                </div>
                <?php if (hasRole('admin')): ?>
                    <a href="index.php?page=orders_create&customer_id=<?= $customer['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Buat Pesanan
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tgl Pesanan</th>
                                <th>Target Selesai</th>
                                <th>Total Biaya</th>
                                <th>Status Bayar</th>
                                <th>Status Pesanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">Pelanggan ini belum memiliki riwayat pesanan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($orders as $o): ?>
                                    <tr>
                                        <td>
                                            <a href="index.php?page=orders_detail&id=<?= $o['id'] ?>" class="fw-bold text-decoration-none text-dark">
                                                <?= htmlspecialchars($o['order_number']) ?>
                                            </a>
                                        </td>
                                        <td><?= formatDate($o['order_date']) ?></td>
                                        <td><?= formatDate($o['deadline_date']) ?></td>
                                        <td class="fw-bold text-success"><?= formatRupiah($o['total_amount']) ?></td>
                                        <td><?= getPaymentStatusBadge($o['payment_status']) ?></td>
                                        <td><?= getOrderStatusBadge($o['order_status']) ?></td>
                                        <td class="text-end">
                                            <a href="index.php?page=orders_detail&id=<?= $o['id'] ?>" class="btn btn-sm btn-light border" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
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
