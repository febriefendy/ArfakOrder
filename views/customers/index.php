<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-0 fw-bold"><i class="bi bi-people-fill text-success me-2"></i>Daftar Pelanggan Arfak Craft</h6>
            <small class="text-muted">Kelola data pemesan tas anyaman tali jali (toko souvenir, grosir, perorangan) beserta riwayat transaksi.</small>
        </div>
        <?php if (hasRole('admin')): ?>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                <i class="bi bi-person-plus-fill me-1"></i>Tambah Pelanggan
            </button>
        <?php endif; ?>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="customers">
            <div class="col-md-5 col-sm-8">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-white" placeholder="Cari nama, no. HP, alamat, RT/RW, kota, kode..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
            </div>
            <div class="col-md-2 col-sm-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-success w-100">Cari</button>
                <?php if (!empty($search)): ?>
                    <a href="index.php?page=customers" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-circle"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 900px;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th style="min-width: 170px;">Kode & Nama Pelanggan</th>
                        <th style="min-width: 150px;">Kontak</th>
                        <th style="min-width: 230px;">Kota & Alamat Lengkap</th>
                        <th class="text-center" style="width: 130px;">Total Pesanan</th>
                        <th class="text-end text-nowrap" style="width: 140px;">Total Belanja</th>
                        <th class="text-end text-nowrap" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data pelanggan yang sesuai dengan pencarian.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $idx => $c): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $offset + $idx + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($c['code']) ?></span>
                                        <a href="index.php?page=customers_detail&id=<?= $c['id'] ?>" class="fw-bold text-decoration-none text-dark">
                                            <?= htmlspecialchars($c['name']) ?>
                                        </a>
                                    </div>
                                    <?php if (!empty($c['notes'])): ?>
                                        <div class="text-muted small mt-1" style="font-size: 0.75rem;"><?= htmlspecialchars($c['notes']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark text-nowrap"><i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($c['phone']) ?></div>
                                    <?php if (!empty($c['email'])): ?>
                                        <small class="text-muted d-block text-truncate" style="max-width: 170px;"><?= htmlspecialchars($c['email']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1 mb-1 flex-wrap">
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($c['city'] ?? 'Kab. Pamekasan') ?>
                                        </span>
                                        <?php if (!empty($c['rt_rw'])): ?>
                                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem;">
                                                <?= htmlspecialchars($c['rt_rw']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-dark small fw-medium"><?= htmlspecialchars($c['address'] ?? '-') ?></div>
                                    <?php if (!empty($c['subdistrict'])): ?>
                                        <small class="text-muted d-block" style="font-size: 0.73rem;">
                                            <i class="bi bi-pin-map me-1 text-danger"></i><?= htmlspecialchars($c['subdistrict']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ((int)$c['total_orders'] > 0): ?>
                                        <button type="button" 
                                                class="btn p-0 border-0 bg-transparent" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#customerOrdersModal<?= $c['id'] ?>" 
                                                title="Klik untuk melihat daftar pesanan pelanggan ini">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 shadow-sm d-inline-flex align-items-center gap-1" style="cursor: pointer; transition: transform 0.15s ease;">
                                                <i class="bi bi-receipt"></i>
                                                <span class="fw-bold"><?= $c['total_orders'] ?> Pesanan</span>
                                                <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.65rem;"></i>
                                            </span>
                                        </button>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border px-2 py-1" style="cursor: default;" title="Pelanggan ini belum memiliki pesanan">
                                            0 Pesanan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-bold text-success text-nowrap">
                                    <?= formatRupiah($c['total_spent']) ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="index.php?page=customers_detail&id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-info me-1" title="Lihat Profil & Riwayat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if (hasRole('admin')): ?>
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editCustomerModal<?= $c['id'] ?>" title="Edit Pelanggan">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="index.php?page=customers_delete" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan <?= htmlspecialchars($c['name']) ?>?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Pelanggan">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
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
            <small class="text-muted">Menampilkan <?= min($offset + 1, $totalRows) ?> - <?= min($offset + $limit, $totalRows) ?> dari <?= $totalRows ?> pelanggan</small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=customers&p=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Prev</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?page=customers&p=<?= $p ?>&search=<?= urlencode($search) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?page=customers&p=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================================================= -->
<!-- MODALS SECTION: Diletakkan di luar tabel agar DOM & tata letak tabel valid -->
<!-- ========================================================================= -->

<?php if (!empty($customers)): ?>
    <?php foreach ($customers as $c): ?>
        <!-- 1. Modal Daftar Pesanan Pelanggan -->
        <?php if ((int)$c['total_orders'] > 0): ?>
            <div class="modal fade" id="customerOrdersModal<?= $c['id'] ?>" tabindex="-1" aria-labelledby="customerOrdersModalLabel<?= $c['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <div>
                                <h5 class="modal-title fw-bold text-dark" id="customerOrdersModalLabel<?= $c['id'] ?>">
                                    <i class="bi bi-receipt text-success me-2"></i>Daftar Pesanan: <?= htmlspecialchars($c['name']) ?>
                                </h5>
                                <small class="text-muted">Kode: <span class="font-monospace fw-bold"><?= htmlspecialchars($c['code']) ?></span> &bull; WhatsApp: <?= htmlspecialchars($c['phone']) ?></small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-0">
                            <!-- Ringkasan Info Alamat Pelanggan -->
                            <div class="p-3 bg-white border-bottom">
                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                    <span class="badge bg-secondary-subtle text-secondary"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($c['city'] ?? 'Kab. Pamekasan') ?></span>
                                    <?php if (!empty($c['rt_rw'])): ?>
                                        <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($c['rt_rw']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-muted">
                                    <strong>Alamat:</strong> <?= htmlspecialchars($c['address'] ?? '-') ?>
                                    <?php if (!empty($c['subdistrict'])): ?>
                                        , <?= htmlspecialchars($c['subdistrict']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-nowrap">No. Pesanan</th>
                                            <th class="text-nowrap">Tanggal & Target</th>
                                            <th>Item Produk Dipesan</th>
                                            <th class="text-nowrap">Total Biaya</th>
                                            <th class="text-nowrap">Pembayaran</th>
                                            <th class="text-nowrap">Status</th>
                                            <th class="text-end text-nowrap">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $ordersList = $customerOrders[$c['id']] ?? [];
                                            if (empty($ordersList)): 
                                        ?>
                                            <tr><td colspan="7" class="text-center py-3 text-muted">Belum ada rincian pesanan.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($ordersList as $ord): ?>
                                                <tr>
                                                    <td>
                                                        <a href="index.php?page=orders_detail&id=<?= $ord['id'] ?>" class="font-monospace fw-bold text-dark text-decoration-none text-nowrap">
                                                            <?= htmlspecialchars($ord['order_number']) ?>
                                                        </a>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <div><?= formatDate($ord['order_date']) ?></div>
                                                        <small class="text-danger"><i class="bi bi-flag-fill me-1"></i><?= formatDate($ord['deadline_date']) ?></small>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($ord['item_summary'] ?? '-') ?></div>
                                                        <small class="text-muted">Total: <?= (int)($ord['total_qty'] ?? 0) ?> pcs</small>
                                                    </td>
                                                    <td class="fw-bold text-success text-nowrap">
                                                        <?= formatRupiah($ord['total_amount']) ?>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <?= getPaymentStatusBadge($ord['payment_status']) ?>
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <?= getOrderStatusBadge($ord['order_status']) ?>
                                                    </td>
                                                    <td class="text-end text-nowrap">
                                                        <a href="index.php?page=orders_detail&id=<?= $ord['id'] ?>" class="btn btn-sm btn-outline-primary" title="Lihat Detail Pesanan">
                                                            <i class="bi bi-eye me-1"></i>Lihat Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer bg-light py-2">
                            <a href="index.php?page=customers_detail&id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-info me-auto">
                                <i class="bi bi-person-lines-fill me-1"></i>Buka Profil Lengkap Pelanggan
                            </a>
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 2. Modal Edit Pelanggan -->
        <?php if (hasRole('admin')): ?>
            <div class="modal fade" id="editCustomerModal<?= $c['id'] ?>" tabindex="-1" aria-labelledby="editCustomerModalLabel<?= $c['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="index.php?page=customers_update" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="editCustomerModalLabel<?= $c['id'] ?>">Edit Pelanggan: <?= htmlspecialchars($c['name']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Kode Pelanggan</label>
                                        <input type="text" class="form-control bg-light font-monospace" value="<?= htmlspecialchars($c['code']) ?>" readonly>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Nama Pelanggan / Toko <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($c['name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($c['phone']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Email (Opsional)</label>
                                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($c['email'] ?? '') ?>">
                                    </div>

                                    <!-- Alamat Terstruktur -->
                                    <div class="col-12">
                                        <hr class="my-1">
                                        <h6 class="fw-bold text-success mb-2" style="font-size: 0.9rem;"><i class="bi bi-geo-alt-fill me-1"></i>Detail Alamat Lengkap</h6>
                                    </div>

                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Alamat Jalan / Dusun / Perumahan <span class="text-danger">*</span></label>
                                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($c['address'] ?? '') ?>" required placeholder="Contoh: Jl. Jokotole No. 45 / Dusun Temor Leke">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">RT / RW</label>
                                        <input type="text" name="rt_rw" class="form-control" value="<?= htmlspecialchars($c['rt_rw'] ?? '') ?>" placeholder="Contoh: RT 002 / RW 001">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Desa / Kelurahan & Kecamatan</label>
                                        <input type="text" name="subdistrict" class="form-control" value="<?= htmlspecialchars($c['subdistrict'] ?? '') ?>" placeholder="Contoh: Desa Klampar, Kec. Proppo">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Kota / Kabupaten</label>
                                        <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($c['city'] ?? 'Kab. Pamekasan') ?>" placeholder="Contoh: Kab. Pamekasan">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Catatan Khusus</label>
                                        <textarea name="notes" class="form-control" rows="2" placeholder="Langganan souvenir, motif favorit, dll"><?= htmlspecialchars($c['notes'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<!-- 3. Modal Tambah Pelanggan Baru -->
<?php if (hasRole('admin')): ?>
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="index.php?page=customers_store" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addCustomerModalLabel">Tambah Pelanggan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Pelanggan / Toko <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Toko Berkah Souvenir / Ibu Dewi">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. WhatsApp / HP <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email (Opsional)</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kota / Kabupaten <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" value="Kab. Pamekasan" required placeholder="Contoh: Kab. Pamekasan">
                        </div>

                        <!-- Detail Alamat Lengkap -->
                        <div class="col-12">
                            <hr class="my-1">
                            <h6 class="fw-bold text-success mb-2" style="font-size: 0.9rem;"><i class="bi bi-geo-alt-fill me-1"></i>Detail Alamat Lengkap Sampai RT/RW</h6>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Alamat Jalan / Dusun / No. Rumah <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control" required placeholder="Contoh: Jl. Jokotole No. 45 / Dusun Temor Leke">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">RT / RW</label>
                            <input type="text" name="rt_rw" class="form-control" placeholder="Contoh: RT 002 / RW 001">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Desa / Kelurahan & Kecamatan</label>
                            <input type="text" name="subdistrict" class="form-control" placeholder="Contoh: Desa Klampar, Kec. Proppo">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan Pelanggan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Langganan grosir, acara arisan, souvenir pernikahan, dll"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
