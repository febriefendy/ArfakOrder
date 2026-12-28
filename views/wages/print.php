<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap_Upah_Borongan_ArfakCraft_<?= date('Ymd') ?></title>
    <link rel="icon" type="image/svg+xml" href="public/assets/img/logo-arfak-craft.svg">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #1e293b; padding: 2rem 0; }
        .slip-card { max-width: 860px; margin: auto; background: #fff; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .slip-header { border-bottom: 2px solid #1b4332; padding-bottom: 1.25rem; margin-bottom: 1.5rem; }
        @media print {
            body { background: #fff; padding: 0; }
            .slip-card { box-shadow: none; border: none; padding: 1rem; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print" style="max-width: 860px; margin: auto;">
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Tutup</button>
        <button onclick="window.print()" class="btn btn-success btn-sm shadow-sm"><i class="bi bi-printer-fill me-1"></i>Cetak Slip Upah</button>
    </div>

    <div class="slip-card">
        <!-- HEADER KOP UMKM -->
        <div class="slip-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <img src="public/assets/img/logo-arfak-craft.svg" alt="Logo UMKM Arfak Craft" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                <div>
                    <h4 class="fw-bold mb-0 text-success" style="color: #1b4332 !important;">UMKM ARFAK CRAFT</h4>
                    <div class="text-muted" style="font-size: 0.85rem;">Sentra Kerajinan Tas Anyaman Tali Jali</div>
                    <small class="text-muted">Dusun Temor Leke, Desa Klampar, Kec. Proppo, Kab. Pamekasan &bull; WA: 0852-3190-0111</small>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-dark px-3 py-2 font-monospace mb-1">REKAP UPAH BORONGAN</span>
                <div class="text-muted" style="font-size: 0.8rem;">Tanggal Cetak: <?= date('d M Y') ?></div>
            </div>
        </div>

        <?php if ($worker): ?>
            <div class="p-3 bg-light rounded-3 mb-4 border">
                <div class="row">
                    <div class="col-sm-6">
                        <small class="text-muted text-uppercase fw-bold">Nama Pengrajin:</small>
                        <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($worker['name']) ?> (<?= htmlspecialchars($worker['code']) ?>)</h6>
                        <small class="text-muted"><i class="bi bi-whatsapp me-1 text-success"></i><?= htmlspecialchars($worker['phone']) ?></small>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <small class="text-muted text-uppercase fw-bold">Alamat:</small>
                        <div class="text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($worker['address'] ?? 'Dusun Temor Leke, Desa Klampar') ?></div>
                        <small class="text-muted">Spesialisasi: <?= htmlspecialchars($worker['skill_specialty'] ?? 'Anyaman Jali') ?></small>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- TABEL RINCIAN PEKERJAAN BORONGAN -->
        <table class="table table-bordered align-middle mb-4" style="font-size: 0.88rem;">
            <thead class="table-light">
                <tr>
                    <th style="width: 40px;" class="text-center">No</th>
                    <?php if (!$worker): ?>
                        <th>Pengrajin</th>
                    <?php endif; ?>
                    <th>No. Pesanan</th>
                    <th>Model Produk Tas Jali</th>
                    <th class="text-center">Selesai (pcs)</th>
                    <th class="text-end">Tarif / pcs</th>
                    <th class="text-end">Subtotal Upah</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $grandTotal = 0;
                    $totalQty = 0;
                ?>
                <?php if (empty($items)): ?>
                    <tr><td colspan="<?= $worker ? '7' : '8' ?>" class="text-center py-4 text-muted">Tidak ada data rincian pekerjaan.</td></tr>
                <?php else: ?>
                    <?php foreach ($items as $idx => $it): ?>
                        <?php 
                            $grandTotal += (float)$it['total_wage'];
                            $totalQty += (int)$it['quantity_completed'];
                        ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <?php if (!$worker): ?>
                                <td class="fw-semibold"><?= htmlspecialchars($it['worker_name']) ?></td>
                            <?php endif; ?>
                            <td class="font-monospace fw-bold"><?= htmlspecialchars($it['order_number']) ?></td>
                            <td><?= htmlspecialchars($it['product_name']) ?> (<?= htmlspecialchars($it['product_size'] ?? '') ?>)</td>
                            <td class="text-center fw-bold text-success"><?= $it['quantity_completed'] ?></td>
                            <td class="text-end"><?= formatRupiah($it['wage_per_unit']) ?></td>
                            <td class="text-end fw-bold"><?= formatRupiah($it['total_wage']) ?></td>
                            <td class="text-center">
                                <span class="badge <?= $it['wage_payment_status'] === 'Sudah Dibayar' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= htmlspecialchars($it['wage_payment_status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <td colspan="<?= $worker ? '3' : '4' ?>" class="text-end fw-bold">TOTAL KUANTITAS & UPAH:</td>
                    <td class="text-center fw-extrabold text-success"><?= $totalQty ?> pcs</td>
                    <td></td>
                    <td class="text-end fw-extrabold text-success fs-6"><?= formatRupiah($grandTotal) ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <!-- TANDA TANGAN -->
        <div class="row text-center mt-5">
            <div class="col-6">
                <div class="text-muted mb-4" style="font-size: 0.85rem;">Penerima Upah Borongan,</div>
                <div style="height: 50px;"></div>
                <div class="fw-bold text-dark border-top d-inline-block pt-1" style="min-width: 170px;">
                    ( <?= $worker ? htmlspecialchars($worker['name']) : 'Pengrajin' ?> )
                </div>
            </div>
            <div class="col-6">
                <div class="text-muted mb-4" style="font-size: 0.85rem;">Pengelola UMKM Arfak Craft,</div>
                <div style="height: 50px;"></div>
                <div class="fw-bold text-dark border-top d-inline-block pt-1" style="min-width: 170px;">
                    ( Hj. Syarifah / Admin )
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
