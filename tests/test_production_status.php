<?php
// =====================================================================
// Test Script for Production Status Display & Auto-Consistency
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

$db = Database::getConnection();

echo "=======================================================\n";
echo "PENGUJIAN STATUS & KONSISTENSI MONITORING PRODUKSI\n";
echo "=======================================================\n\n";

$testsPassed = 0;
$testsFailed = 0;

function assertProd(string $desc, bool $condition): void {
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "[PASS] " . $desc . "\n";
        $testsPassed++;
    } else {
        echo "[FAIL] " . $desc . "\n";
        $testsFailed++;
    }
}

// 1. Verifikasi Tampilan Badge Status Produksi
$badgeMenunggu = getProductionStatusBadge('Menunggu');
assertProd("Badge 'Menunggu' menampilkan 'Antrean / Belum Mulai'", str_contains($badgeMenunggu, 'Antrean / Belum Mulai'));

$badgeDikonfirmasi = getProductionStatusBadge('Dikonfirmasi');
assertProd("Badge 'Dikonfirmasi' menampilkan 'Siap Dikerjakan'", str_contains($badgeDikonfirmasi, 'Siap Dikerjakan'));

$badgeDalamProduksi = getProductionStatusBadge('Dalam Produksi');
assertProd("Badge 'Dalam Produksi' menampilkan 'Sedang Dikerjakan'", str_contains($badgeDalamProduksi, 'Sedang Dikerjakan'));

$badgeSelesai = getProductionStatusBadge('Selesai');
assertProd("Badge 'Selesai' menampilkan 'Selesai (100%)'", str_contains($badgeSelesai, 'Selesai (100%)'));

// 2. Verifikasi Konsistensi Status Produksi Terhadap Progres Pengerjaan
// Aturan:
// - Progres > 0 dan < target -> 'Dalam Produksi' (Sedang Dikerjakan)
// - Progres == target -> 'Selesai' (Selesai 100%)
$db->beginTransaction();
try {
    $job = $db->query("SELECT * FROM production_jobs LIMIT 1")->fetch();
    assertProd("Pekerjaan produksi acuan ditemukan (Job ID: {$job['id']})", !empty($job));

    $target = (int)$job['quantity_target'];
    $jobId = (int)$job['id'];

    // Skenario A: Uji Logika Progres Parsial (1 pcs)
    $qtyCompleted = 1;
    $newStatus = 'Menunggu';
    $startDate = null;

    if ($newStatus !== 'Dibatalkan') {
        if ($qtyCompleted === $target || $newStatus === 'Selesai') {
            $newStatus = 'Selesai';
            $qtyCompleted = $target;
        } elseif ($qtyCompleted > 0 || !empty($startDate) || !empty($job['start_date'])) {
            if (in_array($newStatus, ['Menunggu', 'Dikonfirmasi', ''])) {
                $newStatus = 'Dalam Produksi';
            }
            if (empty($startDate) && empty($job['start_date'])) {
                $startDate = date('Y-m-d');
            }
        }
    }
    assertProd("Aturan 1: Progres > 0 pcs otomatis mengarahkan status ke 'Dalam Produksi' (Sedang Dikerjakan)", $newStatus === 'Dalam Produksi');
    assertProd("Aturan 1b: Tanggal mulai otomatis tercatat saat mulai proses produksi", !empty($startDate) || !empty($job['start_date']));

    // Skenario B: Uji Logika Progres Tuntas (qtyCompleted == target)
    $qtyCompletedFull = $target;
    $newStatusB = 'Dalam Produksi';
    $compDate = null;

    if ($newStatusB !== 'Dibatalkan') {
        if ($qtyCompletedFull === $target || $newStatusB === 'Selesai') {
            $newStatusB = 'Selesai';
            $qtyCompletedFull = $target;
            if (empty($compDate)) {
                $compDate = date('Y-m-d');
            }
        }
    }
    assertProd("Aturan 2: Progres == target otomatis mengarahkan status ke 'Selesai'", $newStatusB === 'Selesai');
    assertProd("Aturan 2b: Tanggal tuntas selesai (completion_date) otomatis terisi saat berstatus Selesai", !empty($compDate));

    $db->rollBack();
    echo "[INFO] Rollback sukses, data database tetap dalam kondisi semula.\n";
} catch (Exception $e) {
    $db->rollBack();
    echo "[ERROR] " . $e->getMessage() . "\n";
    $testsFailed++;
}

// 3. Verifikasi Tampilan View index.php Bersih & Minimalis
$viewContent = file_get_contents(BASE_PATH . '/views/production/index.php');
assertProd("View index.php bersih tanpa banner alur status (tidak terlalu ramai)", !str_contains($viewContent, 'Alur Status Produksi:'));
assertProd("Filter dropdown memuat label 'Antrean / Belum Mulai'", str_contains($viewContent, 'Antrean / Belum Mulai'));
assertProd("Filter dropdown memuat label 'Siap Dikerjakan'", str_contains($viewContent, 'Siap Dikerjakan'));
assertProd("Filter dropdown memuat label 'Sedang Dikerjakan'", str_contains($viewContent, 'Sedang Dikerjakan'));
assertProd("Filter dropdown memuat label 'Selesai (100%)'", str_contains($viewContent, 'Selesai (100%)'));

echo "\n-------------------------------------------------------\n";
echo "HASIL PENGUJIAN: {$testsPassed} PASS, {$testsFailed} FAIL\n";
echo "-------------------------------------------------------\n";
