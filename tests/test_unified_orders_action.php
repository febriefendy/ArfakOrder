<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

echo "=================================================================\n";
echo "PENGUJIAN PENYATUAN FITUR DETAIL & KELOLA PESANAN / MONITORING\n";
echo "=================================================================\n\n";

$testsPassed = 0;
$testsFailed = 0;

function assertUnified(string $desc, bool $cond): void {
    global $testsPassed, $testsFailed;
    if ($cond) {
        echo "[PASS] " . $desc . "\n";
        $testsPassed++;
    } else {
        echo "[FAIL] " . $desc . "\n";
        $testsFailed++;
    }
}

// 1. Verifikasi views/orders/index.php
$ordersHtml = file_get_contents(__DIR__ . '/../views/orders/index.php');
assertUnified(
    "Daftar Pesanan hanya memiliki 1 tombol 'Detail' di kolom AKSI",
    strpos($ordersHtml, '<i class="bi bi-eye me-1"></i>Detail') !== false &&
    strpos($ordersHtml, 'orders_invoice') === false &&
    strpos($ordersHtml, 'orders_edit') === false &&
    strpos($ordersHtml, 'orders_cancel') === false
);

assertUnified(
    "Daftar Pesanan memiliki struktur tabel responsif dengan min-width 950px",
    strpos($ordersHtml, 'min-width: 950px') !== false
);

// 2. Verifikasi views/production/index.php
$prodHtml = file_get_contents(__DIR__ . '/../views/production/index.php');
assertUnified(
    "Monitoring Produksi hanya memiliki 1 tombol 'Kelola' di kolom AKSI",
    strpos($prodHtml, '<i class="bi bi-gear-wide me-1"></i>Kelola') !== false &&
    strpos($prodHtml, 'id="updateModal') === false
);

// 3. Verifikasi views/orders/detail.php (Admin Mode)
$_SESSION['user'] = ['id' => 1, 'name' => 'Admin', 'role' => 'admin'];
$order = [
    'id' => 1,
    'order_number' => 'ORD-20261122-0004',
    'customer_name' => 'Koperasi Wanita Mandiri',
    'customer_phone' => '087711223344',
    'customer_city' => 'Kab. Sampang',
    'customer_address' => 'Jl. Raya Camplong No. 18',
    'customer_rt_rw' => 'RT 002 / RW 004',
    'customer_subdistrict' => 'Desa Camplong, Kec. Camplong',
    'order_date' => '2026-11-22',
    'deadline_date' => '2026-12-02',
    'total_amount' => 1500000,
    'paid_amount' => 0,
    'payment_status' => 'Belum Bayar',
    'order_status' => 'Menunggu',
    'notes' => 'Pesanan seragam tali jali motif',
    'creator_name' => 'Admin'
];
$items = [
    [
        'id' => 10,
        'product_id' => 1,
        'product_name' => 'Tas Jali Motif Belah Ketupat',
        'product_code' => 'JAL-M-001',
        'product_size' => 'M (30 x 15 x 26 cm)',
        'quantity' => 20,
        'unit_price' => 75000,
        'subtotal' => 1500000,
        'custom_notes' => 'Motif belah ketupat hijau mint',
        'job_id' => 5,
        'worker_name' => 'Ibu Halimah',
        'production_status' => 'Menunggu',
        'quantity_completed' => 0
    ]
];
$logs = [];
$returnUrl = 'index.php?page=orders';

ob_start();
include __DIR__ . '/../views/orders/detail.php';
$adminDetailHtml = ob_get_clean();

assertUnified(
    "Detail Pesanan memuat form terpadu pembaruan pesanan (orders_update)",
    strpos($adminDetailHtml, 'action="index.php?page=orders_update"') !== false
);

assertUnified(
    "Detail Pesanan memungkinkan Admin mengubah item/jumlah langsung (item_qty)",
    strpos($adminDetailHtml, 'name="item_qty[10]"') !== false &&
    strpos($adminDetailHtml, 'name="item_notes[10]"') !== false
);

assertUnified(
    "Detail Pesanan memiliki input target deadline, status pesanan, dan form pembayaran",
    strpos($adminDetailHtml, 'name="deadline_date"') !== false &&
    strpos($adminDetailHtml, 'name="order_status"') !== false &&
    strpos($adminDetailHtml, 'name="paid_amount"') !== false &&
    strpos($adminDetailHtml, 'name="payment_status"') !== false
);

assertUnified(
    "Detail Pesanan memiliki tombol Cetak Invoice dan Batalkan Pesanan",
    strpos($adminDetailHtml, 'Cetak Invoice') !== false &&
    strpos($adminDetailHtml, 'Batalkan Pesanan') !== false
);

assertUnified(
    "Detail Pesanan memiliki tombol 'Kembali' di header atas dan di bawah form",
    strpos($adminDetailHtml, 'Kembali') !== false &&
    substr_count($adminDetailHtml, 'href="' . htmlspecialchars($returnUrl) . '"') >= 2
);

// 4. Verifikasi views/orders/detail.php (Owner Mode)
$_SESSION['user'] = ['id' => 3, 'name' => 'Owner', 'role' => 'pemilik'];
ob_start();
include __DIR__ . '/../views/orders/detail.php';
$ownerDetailHtml = ob_get_clean();

assertUnified(
    "Mode Pemilik menampilkan status baca-saja dan menyembunyikan form edit/batal",
    strpos($ownerDetailHtml, 'Mode Pemantauan Pemilik (Owner)') !== false &&
    strpos($ownerDetailHtml, 'action="index.php?page=orders_update"') === false &&
    strpos($ownerDetailHtml, 'Batalkan Pesanan') === false
);

echo "\n-----------------------------------------------------------------\n";
echo "HASIL PENGUJIAN: {$testsPassed} PASS, {$testsFailed} FAIL\n";
echo "-----------------------------------------------------------------\n";

if ($testsFailed > 0) {
    exit(1);
}
