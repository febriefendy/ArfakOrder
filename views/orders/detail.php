<?php
$userRole = auth()['role'];
$isAdmin = hasRole('admin');
$totalAmount = (float)$order['total_amount'];
$paidAmount = (float)$order['paid_amount'];
$remaining = max(0, $totalAmount - $paidAmount);
?>
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card bg-white shadow-sm border-0">
            <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge bg-light text-dark border font-monospace fs-6 px-2 py-1"><?= htmlspecialchars($order['order_number']) ?></span>
                        <?= getOrderStatusBadge($order['order_status']) ?>
                        <?= getPaymentStatusBadge($order['payment_status']) ?>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark">Pesanan: <?= htmlspecialchars($order['customer_name']) ?></h4>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Tgl Masuk: <strong><?= formatDate($order['order_date']) ?></strong> &bull; 
                        Target Deadline: <strong class="text-danger"><?= formatDate($order['deadline_date']) ?></strong> &bull;
                        Dibuat oleh: <?= htmlspecialchars($order['creator_name'] ?? 'Sistem') ?>
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= htmlspecialchars($returnUrl) ?>" class="btn btn-outline-secondary btn-sm" title="Kembali ke halaman sebelumnya">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="index.php?page=orders_invoice&id=<?= $order['id'] ?>" target="_blank" class="btn btn-outline-success btn-sm" title="Cetak Nota / Surat Jalan">
                        <i class="bi bi-printer me-1"></i>Cetak Invoice
                    </a>
                    <?php if ($isAdmin && $order['order_status'] !== 'Dibatalkan'): ?>
                        <form action="index.php?page=orders_cancel" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan <?= htmlspecialchars($order['order_number']) ?>? Seluruh riwayat transaksi dan log produksi tetap aman diarsipkan.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $order['id'] ?>">
                            <input type="hidden" name="return_url" value="<?= htmlspecialchars($returnUrl) ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Batalkan Pesanan">
                                <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FINANCIAL KPI SUMMARY -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-left: 4px solid var(--arfak-primary);">
            <div class="stat-label">Total Biaya Pesanan</div>
            <div class="stat-value text-success" id="summary_total_amount"><?= formatRupiah($totalAmount) ?></div>
            <small class="text-muted">Akumulasi seluruh item produk yang dipesan</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left: 4px solid #0284c7;">
            <div class="stat-label">Sudah Dibayarkan</div>
            <div class="stat-value text-primary"><?= formatRupiah($paidAmount) ?></div>
            <small class="text-muted">Status: <?= htmlspecialchars($order['payment_status']) ?></small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left: 4px solid #ef4444;">
            <div class="stat-label">Sisa Tagihan (Kekurangan)</div>
            <div class="stat-value <?= $remaining > 0 ? 'text-danger' : 'text-muted' ?>">
                <?= formatRupiah($remaining) ?>
            </div>
            <small class="text-muted"><?= $remaining > 0 ? 'Wajib dilunasi saat penyerahan pesanan' : 'Tagihan sudah lunas sepenuhnya' ?></small>
        </div>
    </div>
</div>

<?php if ($isAdmin): ?>
<!-- ========================================================================= -->
<!-- ADMIN MODE: FORM TERPADU EDIT ITEM, STATUS, TARGET & PEMBAYARAN          -->
<!-- ========================================================================= -->
<form action="index.php?page=orders_update" method="POST" id="orderManageForm">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $order['id'] ?>">
    <input type="hidden" name="return_url" value="<?= htmlspecialchars($returnUrl) ?>">

    <div class="row g-4">
        <!-- Kolom Kiri: Rincian Item Produk & Riwayat Log -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold"><i class="bi bi-bag-check-fill text-success me-2"></i>Rincian Item Pesanan</h6>
                        <small class="text-muted">Anda dapat mengubah jumlah dan catatan motif per item langsung dari tabel ini.</small>
                    </div>
                    <span class="badge bg-light text-dark border"><?= count($items) ?> Item Produk</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk & Motif</th>
                                    <th style="width: 110px;" class="text-center">Jumlah (pcs)</th>
                                    <th style="width: 130px;" class="text-end">Harga Satuan</th>
                                    <th style="width: 140px;" class="text-end">Subtotal</th>
                                    <th style="min-width: 160px;">Pengrajin & Progres</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <?php 
                                        $target = (int)$item['quantity'];
                                        $done = (int)($item['quantity_completed'] ?? 0);
                                        $pct = $target > 0 ? min(100, round(($done / $target) * 100)) : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($item['product_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                <span class="badge bg-light text-dark border me-1 font-monospace"><?= htmlspecialchars($item['product_code']) ?></span>
                                                <?= htmlspecialchars($item['product_size'] ?? '') ?>
                                            </div>
                                            <div class="mt-1">
                                                <input type="text" 
                                                       name="item_notes[<?= $item['id'] ?>]" 
                                                       class="form-control form-control-sm" 
                                                       value="<?= htmlspecialchars($item['custom_notes'] ?? '') ?>" 
                                                       placeholder="Catatan kombinasi warna / motif / kancing..."
                                                       style="font-size: 0.78rem;">
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="item_qty[<?= $item['id'] ?>]" 
                                                   id="item_qty_<?= $item['id'] ?>"
                                                   class="form-control form-control-sm text-center fw-bold item-qty-input" 
                                                   value="<?= $target ?>" 
                                                   min="1" 
                                                   data-unit-price="<?= (float)$item['unit_price'] ?>"
                                                   data-item-id="<?= $item['id'] ?>"
                                                   oninput="recalcOrderTotals()">
                                        </td>
                                        <td class="text-end text-nowrap text-muted" style="font-size: 0.85rem;">
                                            <?= formatRupiah($item['unit_price']) ?>
                                        </td>
                                        <td class="text-end fw-bold text-success text-nowrap" id="item_subtotal_<?= $item['id'] ?>">
                                            <?= formatRupiah($item['subtotal']) ?>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="fw-semibold text-dark text-truncate" style="max-width: 100px;">
                                                    <?= htmlspecialchars($item['worker_name'] ?? 'Belum Ditugaskan') ?>
                                                </small>
                                                <span class="badge bg-light text-dark border" style="font-size: 0.68rem;"><?= $done ?>/<?= $target ?> pcs</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                            </div>
                                            <div class="mt-1 d-flex justify-content-between align-items-center">
                                                <span style="font-size: 0.7rem;"><?= getProductionStatusBadge($item['production_status'] ?? 'Menunggu') ?></span>
                                                <?php if (!empty($item['job_id'])): ?>
                                                    <a href="index.php?page=production_detail&id=<?= $item['job_id'] ?>&return_url=<?= urlencode('index.php?page=orders_detail&id=' . $order['id']) ?>" class="btn btn-xs btn-outline-secondary p-0 px-1" style="font-size: 0.68rem;" title="Buka Detail Pekerjaan Produksi">
                                                        <i class="bi bi-gear-wide"></i> Kelola
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td colspan="3" class="text-end fw-bold">TOTAL KESELURUHAN BIAYA:</td>
                                    <td class="text-end fw-extrabold text-success fs-5 text-nowrap" id="table_grand_total">
                                        <?= formatRupiah($totalAmount) ?>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RIWAYAT LOG PRODUKSI AUDIT TRAIL -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Perubahan Status & Log Aktivitas Produksi</h6>
                </div>
                <div class="card-body p-3">
                    <?php if (empty($logs)): ?>
                        <p class="text-muted text-center my-3">Belum ada riwayat perubahan status untuk pesanan ini.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu Log</th>
                                        <th>Status Baru</th>
                                        <th>Produk Terkait</th>
                                        <th>Catatan / Keterangan</th>
                                        <th>Diperbarui Oleh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $l): ?>
                                        <tr>
                                            <td class="text-nowrap"><?= formatDate($l['created_at'], true) ?></td>
                                            <td class="text-nowrap"><?= getOrderStatusBadge($l['new_status']) ?></td>
                                            <td><?= htmlspecialchars($l['product_name'] ?? 'Semua Item') ?></td>
                                            <td><?= htmlspecialchars($l['remarks'] ?? '-') ?></td>
                                            <td class="text-nowrap"><span class="badge bg-light text-dark border"><?= htmlspecialchars($l['user_name'] ?? 'Sistem') ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Info Pelanggan & Form Kelola Status / Pembayaran -->
        <div class="col-lg-4">
            <!-- Customer Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-person-circle text-success me-2"></i>Data Pelanggan</h6>
                </div>
                <div class="card-body">
                    <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($order['customer_name']) ?></h5>
                    <p class="text-muted mb-2" style="font-size: 0.85rem;">
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $order['customer_phone']) ?>" target="_blank" class="text-decoration-none text-success fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i><?= htmlspecialchars($order['customer_phone']) ?>
                        </a>
                    </p>

                    <div class="mb-2">
                        <small class="text-muted d-block fw-semibold">Kota / Wilayah:</small>
                        <div class="text-dark fw-medium"><?= htmlspecialchars($order['customer_city'] ?? 'Kab. Pamekasan') ?></div>
                    </div>

                    <div class="mb-0">
                        <small class="text-muted d-block fw-semibold">Alamat Lengkap Pengiriman:</small>
                        <div class="text-dark small">
                            <?= nl2br(htmlspecialchars($order['customer_address'] ?? '-')) ?>
                            <?php if (!empty($order['customer_rt_rw'])): ?>
                                <span class="badge bg-light text-dark border ms-1 font-monospace"><?= htmlspecialchars($order['customer_rt_rw']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($order['customer_subdistrict'])): ?>
                                <div class="text-muted mt-1" style="font-size: 0.75rem;"><i class="bi bi-pin-map text-danger me-1"></i><?= htmlspecialchars($order['customer_subdistrict']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Kelola Status, Target & Pembayaran -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-sliders text-primary me-2"></i>Kelola Status & Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Target Selesai (Deadline) <span class="text-danger">*</span></label>
                        <input type="date" name="deadline_date" class="form-control" value="<?= $order['deadline_date'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pesanan <span class="text-danger">*</span></label>
                        <select name="order_status" class="form-select" required>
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
                                <option value="<?= $stVal ?>" <?= $order['order_status'] === $stVal ? 'selected' : '' ?>><?= $stLbl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0">Jumlah Dibayarkan (Rp) <span class="text-danger">*</span></label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-success py-0 px-2" style="font-size: 0.72rem;" onclick="setPaidFull()">Lunaskan</button>
                                <button type="button" class="btn btn-outline-secondary py-0 px-2" style="font-size: 0.72rem;" onclick="setPaidZero()">Rp 0</button>
                            </div>
                        </div>
                        <input type="number" 
                               name="paid_amount" 
                               id="paid_amount_input" 
                               class="form-control" 
                               value="<?= $paidAmount ?>" 
                               min="0" 
                               step="500" 
                               required
                               oninput="syncPaymentStatus()">
                        <small class="text-muted" id="paid_helper_text">Sisa tagihan: <?= formatRupiah($remaining) ?></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_status" id="payment_status_sel" class="form-select" required>
                            <option value="Belum Bayar" <?= $order['payment_status'] === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                            <option value="DP" <?= $order['payment_status'] === 'DP' ? 'selected' : '' ?>>DP (Uang Muka)</option>
                            <option value="Lunas" <?= $order['payment_status'] === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Khusus Pesanan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Catatan pengiriman, kemasan hampers, dll..."><?= htmlspecialchars($order['notes'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <a href="<?= htmlspecialchars($returnUrl) ?>" class="btn btn-outline-secondary py-2 px-3 fw-semibold text-nowrap">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 py-2 fw-semibold">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function formatRupiahJs(number) {
    return 'Rp ' + Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function recalcOrderTotals() {
    let grandTotal = 0;
    const inputs = document.querySelectorAll('.item-qty-input');
    inputs.forEach(input => {
        const qty = parseInt(input.value) || 0;
        const price = parseFloat(input.getAttribute('data-unit-price')) || 0;
        const sub = qty * price;
        grandTotal += sub;
        const itemId = input.getAttribute('data-item-id');
        const subEl = document.getElementById('item_subtotal_' + itemId);
        if (subEl) subEl.textContent = formatRupiahJs(sub);
    });

    const grandEl = document.getElementById('table_grand_total');
    if (grandEl) grandEl.textContent = formatRupiahJs(grandTotal);
    const summaryEl = document.getElementById('summary_total_amount');
    if (summaryEl) summaryEl.textContent = formatRupiahJs(grandTotal);

    syncPaymentStatus();
}

function syncPaymentStatus() {
    const paidInput = document.getElementById('paid_amount_input');
    const statusSel = document.getElementById('payment_status_sel');
    const helper = document.getElementById('paid_helper_text');
    if (!paidInput || !statusSel) return;

    let grandTotal = 0;
    document.querySelectorAll('.item-qty-input').forEach(input => {
        grandTotal += (parseInt(input.value) || 0) * (parseFloat(input.getAttribute('data-unit-price')) || 0);
    });

    const paid = parseFloat(paidInput.value) || 0;
    const sisa = Math.max(0, grandTotal - paid);

    if (helper) {
        helper.textContent = 'Sisa tagihan: ' + formatRupiahJs(sisa);
    }

    if (paid >= grandTotal && grandTotal > 0) {
        statusSel.value = 'Lunas';
    } else if (paid > 0) {
        statusSel.value = 'DP';
    } else {
        statusSel.value = 'Belum Bayar';
    }
}

function setPaidFull() {
    let grandTotal = 0;
    document.querySelectorAll('.item-qty-input').forEach(input => {
        grandTotal += (parseInt(input.value) || 0) * (parseFloat(input.getAttribute('data-unit-price')) || 0);
    });
    const paidInput = document.getElementById('paid_amount_input');
    if (paidInput) {
        paidInput.value = grandTotal;
        syncPaymentStatus();
    }
}

function setPaidZero() {
    const paidInput = document.getElementById('paid_amount_input');
    if (paidInput) {
        paidInput.value = 0;
        syncPaymentStatus();
    }
}
</script>

<?php else: ?>
<!-- ========================================================================= -->
<!-- OWNER / VIEW-ONLY MODE: TAMPILAN BACA-SAJA                                -->
<!-- ========================================================================= -->
<div class="row g-4">
    <!-- Kolom Kiri: Rincian Item Produk & Riwayat Log -->
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="bi bi-bag-check-fill text-success me-2"></i>Rincian Item Pesanan</h6>
                </div>
                <span class="badge bg-light text-dark border"><?= count($items) ?> Item Produk</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk & Catatan Motif</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                                <th>Pengrajin & Progres</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <?php 
                                    $target = (int)$item['quantity'];
                                    $done = (int)($item['quantity_completed'] ?? 0);
                                    $pct = $target > 0 ? min(100, round(($done / $target) * 100)) : 0;
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($item['product_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <span class="badge bg-light text-dark border me-1"><?= htmlspecialchars($item['product_code']) ?></span>
                                            <?= htmlspecialchars($item['product_size'] ?? '') ?>
                                        </div>
                                        <?php if (!empty($item['custom_notes'])): ?>
                                            <div class="text-primary mt-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-palette me-1"></i><?= htmlspecialchars($item['custom_notes']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-bold"><?= $item['quantity'] ?> pcs</td>
                                    <td class="text-end text-nowrap"><?= formatRupiah($item['unit_price']) ?></td>
                                    <td class="text-end fw-bold text-success text-nowrap"><?= formatRupiah($item['subtotal']) ?></td>
                                    <td style="min-width: 170px;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="fw-semibold text-dark">
                                                <?= htmlspecialchars($item['worker_name'] ?? 'Belum Ditugaskan') ?>
                                            </small>
                                            <span class="badge bg-light text-dark border" style="font-size: 0.68rem;"><?= $done ?>/<?= $target ?> pcs</span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                        <div class="mt-1 d-flex justify-content-between align-items-center">
                                            <span style="font-size: 0.7rem;"><?= getProductionStatusBadge($item['production_status'] ?? 'Menunggu') ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="3" class="text-end fw-bold">TOTAL KESELURUHAN:</td>
                                <td class="text-end fw-extrabold text-success fs-5 text-nowrap"><?= formatRupiah($totalAmount) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIWAYAT LOG PRODUKSI AUDIT TRAIL -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Perubahan Status & Log Aktivitas Produksi</h6>
            </div>
            <div class="card-body p-3">
                <?php if (empty($logs)): ?>
                    <p class="text-muted text-center my-3">Belum ada riwayat perubahan status untuk pesanan ini.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu Log</th>
                                    <th>Status Baru</th>
                                    <th>Produk Terkait</th>
                                    <th>Catatan / Keterangan</th>
                                    <th>Diperbarui Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $l): ?>
                                    <tr>
                                        <td class="text-nowrap"><?= formatDate($l['created_at'], true) ?></td>
                                        <td class="text-nowrap"><?= getOrderStatusBadge($l['new_status']) ?></td>
                                        <td><?= htmlspecialchars($l['product_name'] ?? 'Semua Item') ?></td>
                                        <td><?= htmlspecialchars($l['remarks'] ?? '-') ?></td>
                                        <td class="text-nowrap"><span class="badge bg-light text-dark border"><?= htmlspecialchars($l['user_name'] ?? 'Sistem') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Info Pelanggan & Catatan -->
    <div class="col-lg-4">
        <!-- Customer Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-circle text-success me-2"></i>Data Pelanggan</h6>
            </div>
            <div class="card-body">
                <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($order['customer_name']) ?></h5>
                <p class="text-muted mb-2" style="font-size: 0.85rem;">
                    <i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($order['customer_phone']) ?>
                </p>

                <div class="mb-2">
                    <small class="text-muted d-block fw-semibold">Kota / Wilayah:</small>
                    <div class="text-dark"><?= htmlspecialchars($order['customer_city'] ?? 'Kab. Pamekasan') ?></div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block fw-semibold">Alamat Pengiriman:</small>
                    <div class="text-dark small">
                        <?= nl2br(htmlspecialchars($order['customer_address'] ?? '-')) ?>
                        <?php if (!empty($order['customer_rt_rw'])): ?>
                            <span class="badge bg-light text-dark border ms-1 font-monospace"><?= htmlspecialchars($order['customer_rt_rw']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($order['customer_subdistrict'])): ?>
                            <div class="text-muted mt-1" style="font-size: 0.75rem;"><i class="bi bi-pin-map text-danger me-1"></i><?= htmlspecialchars($order['customer_subdistrict']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <div class="mb-0">
                    <small class="text-muted d-block fw-semibold">Catatan Khusus Pesanan:</small>
                    <div class="p-2 bg-light rounded text-dark fst-italic" style="font-size: 0.85rem;">
                        <?= nl2br(htmlspecialchars($order['notes'] ?? 'Tidak ada catatan tambahan.')) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mode Pemantauan Card -->
        <div class="card shadow-sm bg-light border">
            <div class="card-body p-4 text-center">
                <i class="bi bi-shield-check text-success fs-1 mb-2 d-block"></i>
                <h6 class="fw-bold text-dark mb-1">Mode Pemantauan Pemilik (Owner)</h6>
                <p class="text-muted mb-3" style="font-size: 0.85rem;">
                    Akun pemilik berada dalam mode pemantauan (*read-only*). Pengubahan item pesanan, jadwal deadline, serta pencatatan pembayaran dikelola oleh staf Administrator.
                </p>
                <a href="<?= htmlspecialchars($returnUrl) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Halaman Sebelumnya
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
