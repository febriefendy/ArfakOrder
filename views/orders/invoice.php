<?php
$totalAmount = (float)$order['total_amount'];
$paidAmount = (float)$order['paid_amount'];
$remaining = max(0, $totalAmount - $paidAmount);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota_<?= htmlspecialchars($order['order_number']) ?>_ArfakCraft</title>
    <link rel="icon" type="image/svg+xml" href="public/assets/img/logo-arfak-craft.svg">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            padding: 2rem 0;
        }
        .invoice-card {
            max-width: 820px;
            margin: auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            padding: 2.5rem;
        }
        .invoice-header {
            border-bottom: 2px solid #1b4332;
            padding-bottom: 1.5rem;
            margin-bottom: 1.75rem;
        }
        .table-invoice thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
        }
        .table-invoice td {
            vertical-align: middle;
            font-size: 0.9rem;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .invoice-card {
                box-shadow: none;
                border: none;
                padding: 1rem;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Action Bar (Hidden on Print) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print" style="max-width: 820px; margin: auto;">
        <a href="index.php?page=orders_detail&id=<?= $order['id'] ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail
        </a>
        <button onclick="window.print()" class="btn btn-success btn-sm shadow-sm px-3">
            <i class="bi bi-printer-fill me-1"></i>Cetak Nota / Download PDF
        </button>
    </div>

    <div class="invoice-card">
        <!-- HEADER KOP SURAT -->
        <div class="invoice-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <img src="public/assets/img/logo-arfak-craft.svg" alt="Logo UMKM Arfak Craft" style="width: 66px; height: 66px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                <div>
                    <h3 class="fw-extrabold mb-0" style="color: #1b4332; letter-spacing: -0.5px;">ARFAK CRAFT</h3>
                    <div class="text-muted" style="font-size: 0.85rem;">Sentra Kerajinan Tas Anyaman Tali Jali Berkualitas</div>
                    <div style="font-size: 0.78rem;" class="text-muted mt-1">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>Dusun Temor Leke, Desa Klampar, Kec. Proppo, Kab. Pamekasan - Madura<br>
                        <i class="bi bi-whatsapp text-success me-1"></i>WhatsApp: 0852-3190-0111 &bull; Email: arfakcraft@gmail.com
                    </div>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-dark px-3 py-2 fs-6 font-monospace mb-2">NOTA PESANAN</span>
                <div class="fw-bold text-dark font-monospace"><?= htmlspecialchars($order['order_number']) ?></div>
                <div class="text-muted" style="font-size: 0.8rem;">Tanggal: <?= formatDate($order['order_date']) ?></div>
            </div>
        </div>

        <!-- INFO PELANGGAN & DETAIL -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <span class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Kepada Yth (Pemesan):</span>
                    <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($order['customer_name']) ?></h6>
                    <div style="font-size: 0.85rem;" class="text-muted">
                        <i class="bi bi-whatsapp me-1 text-success"></i><?= htmlspecialchars($order['customer_phone']) ?><br>
                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($order['customer_city'] ?? 'Pamekasan') ?><br>
                        <?= nl2br(htmlspecialchars($order['customer_address'] ?? '-')) ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <span class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.72rem;">Informasi Pengerjaan & Status:</span>
                    <table class="table table-sm table-borderless mb-0" style="font-size: 0.85rem;">
                        <tr>
                            <td class="text-muted ps-0">Target Selesai:</td>
                            <td class="fw-bold text-danger"><?= formatDate($order['deadline_date']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Status Produksi:</td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($order['order_status']) ?></span></td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Status Bayar:</td>
                            <td><span class="badge bg-success"><?= htmlspecialchars($order['payment_status']) ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- TABEL RINCIAN ITEM -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-invoice mb-0">
                <thead>
                    <tr>
                        <th style="width: 40px;" class="text-center">No</th>
                        <th>Model Tas Anyaman Jali</th>
                        <th>Ukuran / Catatan Warna</th>
                        <th class="text-center" style="width: 80px;">Qty</th>
                        <th class="text-end" style="width: 140px;">Harga Satuan</th>
                        <th class="text-end" style="width: 140px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $idx => $it): ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <td class="fw-semibold text-dark"><?= htmlspecialchars($it['product_name']) ?></td>
                            <td>
                                <div><?= htmlspecialchars($it['product_size'] ?? '-') ?></div>
                                <?php if (!empty($it['custom_notes'])): ?>
                                    <small class="text-muted fst-italic">Kombinasi: <?= htmlspecialchars($it['custom_notes']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center fw-bold"><?= $it['quantity'] ?></td>
                            <td class="text-end"><?= formatRupiah($it['unit_price']) ?></td>
                            <td class="text-end fw-bold"><?= formatRupiah($it['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">TOTAL TAGIHAN:</td>
                        <td class="text-end fw-extrabold text-success fs-6"><?= formatRupiah($totalAmount) ?></td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end text-muted">Uang Muka (DP) / Dibayar:</td>
                        <td class="text-end text-primary fw-bold"><?= formatRupiah($paidAmount) ?></td>
                    </tr>
                    <tr class="table-light">
                        <td colspan="5" class="text-end fw-bold">SISA KEKURANGAN:</td>
                        <td class="text-end fw-bold <?= $remaining > 0 ? 'text-danger' : 'text-muted' ?>">
                            <?= formatRupiah($remaining) ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- CATATAN KHUSUS & REKENING PEMBAYARAN -->
        <div class="row g-3 mb-5">
            <div class="col-8">
                <div class="p-3 border rounded-3 bg-light" style="font-size: 0.8rem;">
                    <div class="fw-bold mb-1"><i class="bi bi-info-circle me-1 text-primary"></i>Ketentuan & Rekening Pembayaran:</div>
                    <ul class="mb-0 ps-3">
                        <li>Pelunasan sisa tagihan dilakukan saat barang diserahkan atau siap dikirim.</li>
                        <li>Pembayaran transfer dapat melalui: <strong>Bank BRI Rek. 0061-01-089765-50-1 a.n. Arfak Craft</strong></li>
                        <li>Konfirmasi bukti bayar melalui WhatsApp: <strong>0852-3190-0111</strong>.</li>
                    </ul>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 border rounded-3 text-center" style="font-size: 0.8rem;">
                    <div class="text-muted">Kondisi Barang:</div>
                    <div class="fw-bold text-success mt-1"><i class="bi bi-check-circle-fill me-1"></i>QC Standard Arfak</div>
                    <small class="text-muted">Anyaman Rapat & Rapi</small>
                </div>
            </div>
        </div>

        <!-- TANDA TANGAN DUA PIHAK -->
        <div class="row text-center mt-4">
            <div class="col-6">
                <div class="text-muted mb-4" style="font-size: 0.85rem;">Penerima / Pemesan,</div>
                <div style="height: 60px;"></div>
                <div class="fw-bold text-dark border-top d-inline-block pt-1" style="min-width: 180px;">
                    ( <?= htmlspecialchars($order['customer_name']) ?> )
                </div>
            </div>
            <div class="col-6">
                <div class="text-muted mb-4" style="font-size: 0.85rem;">Hormat Kami, <strong>UMKM Arfak Craft</strong></div>
                <div style="height: 60px;"></div>
                <div class="fw-bold text-dark border-top d-inline-block pt-1" style="min-width: 180px;">
                    ( Pengelola Arfak Craft )
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
