<?php
$sales = $data['sales'];
$wage = $data['wage'];
$orders = $data['orders'];
$workers = $data['workers'];
$startDate = $data['start_date'];
$endDate = $data['end_date'];
$grossMargin = (float)$sales['total_sales'] - (float)$wage['total_wages'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan_Operasional_ArfakCraft_<?= $startDate ?>_sd_<?= $endDate ?></title>
    <link rel="icon" type="image/svg+xml" href="public/assets/img/logo-arfak-craft.svg">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; color: #1e293b; padding: 2rem 0; }
        .report-card { max-width: 900px; margin: auto; background: #fff; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .report-header { border-bottom: 2px solid #1b4332; padding-bottom: 1.25rem; margin-bottom: 1.5rem; }
        @media print {
            body { background: #fff; padding: 0; }
            .report-card { box-shadow: none; border: none; padding: 0.5rem; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print" style="max-width: 900px; margin: auto;">
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Tutup</button>
        <button onclick="window.print()" class="btn btn-success btn-sm shadow-sm"><i class="bi bi-printer-fill me-1"></i>Cetak Dokumen Laporan</button>
    </div>

    <div class="report-card">
        <!-- HEADER KOP UMKM -->
        <div class="report-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <img src="public/assets/img/logo-arfak-craft.svg" alt="Logo UMKM Arfak Craft" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                <div>
                    <h4 class="fw-bold mb-0 text-success" style="color: #1b4332 !important;">UMKM ARFAK CRAFT</h4>
                    <div class="text-muted" style="font-size: 0.85rem;">Sentra Kerajinan Tas Anyaman Tali Jali Berkualitas</div>
                    <small class="text-muted">Dusun Temor Leke, Desa Klampar, Kec. Proppo, Kab. Pamekasan - Madura &bull; WA: 0852-3190-0111</small>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-dark px-3 py-2 font-monospace mb-1">LAPORAN OPERASIONAL</span>
                <div class="text-muted" style="font-size: 0.8rem;">Periode: <?= formatDate($startDate) ?> s/d <?= formatDate($endDate) ?></div>
            </div>
        </div>

        <!-- RINGKASAN FINANSIAL TABLE -->
        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-pie-chart-fill text-success me-2"></i>1. Ringkasan Kinerja & Finansial</h6>
        <div class="row g-2 mb-4">
            <div class="col-3">
                <div class="p-2 border rounded bg-light text-center">
                    <small class="text-muted text-uppercase d-block" style="font-size: 0.7rem;">Total Biaya Pesanan</small>
                    <strong class="text-dark"><?= formatRupiah($sales['total_sales']) ?></strong>
                </div>
            </div>
            <div class="col-3">
                <div class="p-2 border rounded bg-light text-center">
                    <small class="text-muted text-uppercase d-block" style="font-size: 0.7rem;">Kas Diterima</small>
                    <strong class="text-success"><?= formatRupiah($sales['total_paid']) ?></strong>
                </div>
            </div>
            <div class="col-3">
                <div class="p-2 border rounded bg-light text-center">
                    <small class="text-muted text-uppercase d-block" style="font-size: 0.7rem;">Beban Upah Borongan</small>
                    <strong class="text-warning-emphasis"><?= formatRupiah($wage['total_wages']) ?></strong>
                </div>
            </div>
            <div class="col-3">
                <div class="p-2 border rounded bg-light text-center">
                    <small class="text-muted text-uppercase d-block" style="font-size: 0.7rem;">Margin Kas Kotor</small>
                    <strong class="text-primary"><?= formatRupiah($grossMargin) ?></strong>
                </div>
            </div>
        </div>

        <!-- DAFTAR TRANSAKSI PESANAN -->
        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-receipt text-success me-2"></i>2. Rekap Pesanan Masuk (<?= count($orders) ?> Transaksi)</h6>
        <table class="table table-bordered table-sm align-middle mb-4" style="font-size: 0.82rem;">
            <thead class="table-light">
                <tr>
                    <th style="width: 35px;" class="text-center">No</th>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Qty (pcs)</th>
                    <th class="text-end">Total Biaya</th>
                    <th class="text-end">Dibayar</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="8" class="text-center py-3 text-muted">Tidak ada pesanan tercatat.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $idx => $o): ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <td class="font-monospace fw-bold"><?= htmlspecialchars($o['order_number']) ?></td>
                            <td><?= formatDate($o['order_date']) ?></td>
                            <td><?= htmlspecialchars($o['customer_name']) ?> (<?= htmlspecialchars($o['customer_city'] ?? 'Pamekasan') ?>)</td>
                            <td class="text-center"><?= $o['total_qty'] ?></td>
                            <td class="text-end fw-bold"><?= formatRupiah($o['total_amount']) ?></td>
                            <td class="text-end text-success"><?= formatRupiah($o['paid_amount']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($o['order_status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="5" class="text-end">TOTAL KESELURUHAN:</td>
                    <td class="text-end text-success"><?= formatRupiah($sales['total_sales']) ?></td>
                    <td class="text-end text-primary"><?= formatRupiah($sales['total_paid']) ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <!-- REKAP PRODUKTIVITAS PENGRAJIN -->
        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-people-fill text-success me-2"></i>3. Produktivitas & Upah Borongan Pengrajin</h6>
        <table class="table table-bordered table-sm align-middle mb-4" style="font-size: 0.82rem;">
            <thead class="table-light">
                <tr>
                    <th style="width: 35px;" class="text-center">No</th>
                    <th>Nama Pengrajin</th>
                    <th>Keahlian Spesialisasi</th>
                    <th class="text-center">Tugas Selesai (pcs)</th>
                    <th class="text-end">Akumulasi Upah Borongan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($workers)): ?>
                    <tr><td colspan="5" class="text-center py-3 text-muted">Tidak ada catatan pengerjaan pengrajin.</td></tr>
                <?php else: ?>
                    <?php foreach ($workers as $idx => $w): ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($w['name']) ?> (<?= htmlspecialchars($w['code']) ?>)</td>
                            <td><?= htmlspecialchars($w['skill_specialty'] ?? '-') ?></td>
                            <td class="text-center fw-bold text-success"><?= $w['pcs_completed'] ?> pcs</td>
                            <td class="text-end fw-bold"><?= formatRupiah($w['total_earned']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="3" class="text-end">TOTAL BEBAN BORONGAN:</td>
                    <td class="text-center text-success"><?= $wage['total_done_qty'] ?> pcs</td>
                    <td class="text-end text-success"><?= formatRupiah($wage['total_wages']) ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- SIGNATURE BLOCK -->
        <div class="row text-center mt-5">
            <div class="col-6">
                <div class="text-muted mb-4" style="font-size: 0.85rem;">Disiapkan Oleh (Admin Operasional),</div>
                <div style="height: 50px;"></div>
                <div class="fw-bold text-dark border-top d-inline-block pt-1" style="min-width: 180px;">
                    ( Administrator Arfak )
                </div>
            </div>
            <div class="col-6">
                <div class="text-muted mb-4" style="font-size: 0.85rem;">Mengetahui & Menyetujui (Pemilik UMKM),</div>
                <div style="height: 50px;"></div>
                <div class="fw-bold text-dark border-top d-inline-block pt-1" style="min-width: 180px;">
                    ( Hj. Syarifah )
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
