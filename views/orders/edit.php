<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-success me-2"></i>Edit Pesanan: <?= htmlspecialchars($order['order_number']) ?></h6>
                    <small class="text-muted">Pelanggan: <?= htmlspecialchars($order['customer_name']) ?></small>
                </div>
                <a href="index.php?page=orders_detail&id=<?= $order['id'] ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
            </div>
            <div class="card-body p-4">
                <form action="index.php?page=orders_update" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $order['id'] ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Target Selesai (Deadline) <span class="text-danger">*</span></label>
                            <input type="date" name="deadline_date" class="form-control" value="<?= $order['deadline_date'] ?>" required>
                        </div>
                        <div class="col-md-6">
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
                                    foreach ($orderStatusOptions as $val => $lbl):
                                ?>
                                    <option value="<?= $val ?>" <?= $order['order_status'] === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Total Biaya Pesanan</label>
                            <input type="text" class="form-control bg-light fw-bold text-success" value="<?= formatRupiah($order['total_amount']) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Dibayarkan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="paid_amount" class="form-control" value="<?= $order['paid_amount'] ?>" min="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_status" class="form-select" required>
                            <option value="Belum Bayar" <?= $order['payment_status'] === 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                            <option value="DP" <?= $order['payment_status'] === 'DP' ? 'selected' : '' ?>>DP (Uang Muka)</option>
                            <option value="Lunas" <?= $order['payment_status'] === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan Pesanan</label>
                        <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($order['notes'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php?page=orders_detail&id=<?= $order['id'] ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
