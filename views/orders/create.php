<form action="index.php?page=orders_store" method="POST" id="create-order-form">
    <?= csrf_field() ?>

    <div class="row g-4">
        <!-- Kolom Kiri: Informasi Pelanggan & Tanggal -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-person-check-fill text-success me-2"></i>Informasi Pelanggan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($preselectedCustomer == $c['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?> (<?= $c['code'] ?>) - <?= htmlspecialchars($c['city'] ?? 'Pamekasan') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Belum ada pelanggan? <a href="index.php?page=customers" target="_blank">Tambah di sini</a>.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Pesanan Otomatis</label>
                        <input type="text" class="form-control bg-light font-monospace fw-bold" value="<?= $autoOrderNumber ?>" readonly>
                        <small class="text-muted">Nomor urut resmi digenerate otomatis.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Pesanan <span class="text-danger">*</span></label>
                        <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Target Selesai (Deadline) <span class="text-danger">*</span></label>
                        <input type="date" name="deadline_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                        <small class="text-muted">Estimasi penyelesaian oleh pengrajin.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan Umum Pesanan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Misal: Kemasan plastik per pcs, untuk souvenir acara hajatan hari Minggu..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Finansial Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-wallet-fill text-success me-2"></i>Pembayaran & Kasir</h6>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="text-muted" style="font-size: 0.8rem;">TOTAL ESTIMASI PESANAN</div>
                        <div class="fs-3 fw-extrabold text-success" id="grand-total-display">Rp 0</div>
                        <input type="hidden" name="total_amount" id="total-amount-input" value="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Uang Muka / Bayar (Rp)</label>
                        <input type="number" name="paid_amount" id="paid-amount-input" class="form-control fw-bold" value="0" min="0">
                        <small class="text-muted">Masukkan 0 jika belum bayar, atau nominal DP/Lunas.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pembayaran</label>
                        <select name="payment_status" id="payment-status-select" class="form-select">
                            <option value="Belum Bayar">Belum Bayar</option>
                            <option value="DP">DP (Uang Muka)</option>
                            <option value="Lunas">Lunas</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Pesanan Masuk
                    </button>
                    <a href="index.php?page=orders" class="btn btn-light w-100 mt-2 border">Batal</a>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Multi-item Produk Pesanan -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <div>
                        <h6 class="mb-0 fw-bold"><i class="bi bi-bag-plus-fill text-success me-2"></i>Daftar Item Produk Anyaman Jali</h6>
                        <small class="text-muted">Tentukan model tas, jumlah pcs, catatan warna motif, serta penanggung jawab pengrajin.</small>
                    </div>
                    <button type="button" id="btn-add-item" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Baris Produk
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="order-items-table">
                            <thead>
                                <tr>
                                    <th style="min-width: 260px;">Produk Anyaman Jali</th>
                                    <th style="min-width: 105px; width: 105px;">Jumlah</th>
                                    <th style="min-width: 155px; width: 155px;">Harga Satuan</th>
                                    <th style="min-width: 130px;">Subtotal</th>
                                    <th style="min-width: 180px;">Pengrajin & Catatan Motif</th>
                                    <th style="width: 48px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Baris Pertama Default -->
                                <tr class="order-item-row">
                                    <td>
                                        <select name="product_id[]" class="form-select product-select" style="min-width: 245px;" required>
                                            <option value="">-- Pilih Model Tas --</option>
                                            <?php foreach ($products as $p): ?>
                                                <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-wage="<?= $p['wage_rate'] ?>">
                                                    <?= htmlspecialchars($p['name']) ?> (<?= $p['size'] ?? 'All Size' ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[]" class="form-control qty-input text-center fw-semibold px-2" style="min-width: 85px;" value="1" min="1" required>
                                    </td>
                                    <td>
                                        <div class="input-group flex-nowrap">
                                            <span class="input-group-text bg-light px-2" style="font-size: 0.78rem;">Rp</span>
                                            <input type="number" name="unit_price[]" class="form-control price-input text-end fw-semibold px-2" style="min-width: 95px;" value="0" min="0" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success subtotal-display text-nowrap">Rp 0</div>
                                        <input type="hidden" class="subtotal-input" value="0">
                                    </td>
                                    <td>
                                        <select name="worker_id[]" class="form-select form-select-sm mb-1">
                                            <option value="">-- Alokasikan Pengrajin --</option>
                                            <?php foreach ($workers as $w): ?>
                                                <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?> (<?= $w['skill_specialty'] ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="text" name="custom_notes[]" class="form-control form-control-sm" placeholder="Catatan motif/warna (opsional)">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus baris">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Pekerjaan produksi akan otomatis dibuat untuk setiap item pesanan.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
