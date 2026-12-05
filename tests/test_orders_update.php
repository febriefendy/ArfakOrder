<?php
// =====================================================================
// Test Script for Order View Total Biaya & Status Consistency
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

echo "=======================================================\n";
echo "PENGUJIAN MODUL PESANAN MASUK & KONSISTENSI STATUS\n";
echo "=======================================================\n\n";

$testsPassed = 0;
$testsFailed = 0;

function assertOrder(string $desc, bool $condition): void {
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "[PASS] " . $desc . "\n";
        $testsPassed++;
    } else {
        echo "[FAIL] " . $desc . "\n";
        $testsFailed++;
    }
}

// 1. Verifikasi getOrderStatusBadge
$bMenunggu = getOrderStatusBadge('Menunggu');
assertOrder("getOrderStatusBadge 'Menunggu' memuat 'Antrean / Belum Mulai'", str_contains($bMenunggu, 'Antrean / Belum Mulai'));

$bDikonfirmasi = getOrderStatusBadge('Dikonfirmasi');
assertOrder("getOrderStatusBadge 'Dikonfirmasi' memuat 'Siap Dikerjakan'", str_contains($bDikonfirmasi, 'Siap Dikerjakan'));

$bDalamProduksi = getOrderStatusBadge('Dalam Produksi');
assertOrder("getOrderStatusBadge 'Dalam Produksi' memuat 'Sedang Dikerjakan'", str_contains($bDalamProduksi, 'Sedang Dikerjakan'));

$bSelesai = getOrderStatusBadge('Selesai');
assertOrder("getOrderStatusBadge 'Selesai' memuat 'Selesai'", str_contains($bSelesai, 'Selesai'));

$bDibatalkan = getOrderStatusBadge('Dibatalkan');
assertOrder("getOrderStatusBadge 'Dibatalkan' memuat 'Dibatalkan'", str_contains($bDibatalkan, 'Dibatalkan'));

// 2. Verifikasi Kolom 'Total Biaya' di views/orders/index.php
$ordersIndex = file_get_contents(BASE_PATH . '/views/orders/index.php');
assertOrder("views/orders/index.php memuat header kolom 'Total Biaya'", str_contains($ordersIndex, '<th>Total Biaya</th>'));
assertOrder("views/orders/index.php memuat keterangan 'Alur Status: Antrean / Belum Mulai'", str_contains($ordersIndex, 'Alur Status: Antrean / Belum Mulai'));
assertOrder("Filter status memuat opsi 'Antrean / Belum Mulai'", str_contains($ordersIndex, 'Antrean / Belum Mulai'));
assertOrder("Filter status memuat opsi 'Siap Dikerjakan'", str_contains($ordersIndex, 'Siap Dikerjakan'));
assertOrder("Filter status memuat opsi 'Sedang Dikerjakan'", str_contains($ordersIndex, 'Sedang Dikerjakan'));

// 3. Verifikasi Label 'Total Biaya' di Detail, Edit, Customer, dan Laporan
$ordersDetail = file_get_contents(BASE_PATH . '/views/orders/detail.php');
assertOrder("views/orders/detail.php memuat 'Total Biaya Pesanan'", str_contains($ordersDetail, 'Total Biaya Pesanan'));

$ordersEdit = file_get_contents(BASE_PATH . '/views/orders/edit.php');
assertOrder("views/orders/edit.php memuat 'Total Biaya Pesanan'", str_contains($ordersEdit, 'Total Biaya Pesanan'));

$custDetail = file_get_contents(BASE_PATH . '/views/customers/detail.php');
assertOrder("views/customers/detail.php memuat 'Total Biaya'", str_contains($custDetail, '<th>Total Biaya</th>'));

$repIndex = file_get_contents(BASE_PATH . '/views/reports/index.php');
assertOrder("views/reports/index.php memuat 'Total Biaya Pesanan Masuk'", str_contains($repIndex, 'Total Biaya Pesanan Masuk'));

$dashIndex = file_get_contents(BASE_PATH . '/views/dashboard/index.php');
assertOrder("Dashboard memuat kartu 'Antrean / Belum Mulai'", str_contains($dashIndex, 'Antrean / Belum Mulai'));
assertOrder("Dashboard memuat kartu 'Sedang Dikerjakan'", str_contains($dashIndex, 'Sedang Dikerjakan'));

echo "\n-------------------------------------------------------\n";
echo "HASIL PENGUJIAN: {$testsPassed} PASS, {$testsFailed} FAIL\n";
echo "-------------------------------------------------------\n";
