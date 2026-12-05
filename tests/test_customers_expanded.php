<?php
// =====================================================================
// Test Script for Customers Expanded Address & Order List Modal
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

$db = Database::getConnection();

echo "=======================================================\n";
echo "PENGUJIAN DETAIL ALAMAT RT/RW & MODAL PESANAN PELANGGAN\n";
echo "=======================================================\n\n";

$testsPassed = 0;
$testsFailed = 0;

function assertCust(string $desc, bool $condition): void {
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "[PASS] " . $desc . "\n";
        $testsPassed++;
    } else {
        echo "[FAIL] " . $desc . "\n";
        $testsFailed++;
    }
}

// 1. Verifikasi Kolom Database
$cols = $db->query("SHOW COLUMNS FROM `customers` LIKE 'rt_rw'")->fetchAll();
assertCust("Kolom `rt_rw` tersedia di tabel customers", !empty($cols));

$colsSub = $db->query("SHOW COLUMNS FROM `customers` LIKE 'subdistrict'")->fetchAll();
assertCust("Kolom `subdistrict` tersedia di tabel customers", !empty($colsSub));

// 2. Verifikasi Data Dummy Pelanggan Berisi RT/RW Lengkap
$stmt = $db->query("SELECT * FROM customers WHERE id = 1")->fetch();
assertCust("Pelanggan 1 memiliki RT/RW (" . ($stmt['rt_rw'] ?? '') . ")", !empty($stmt['rt_rw']));
assertCust("Pelanggan 1 memiliki Desa/Kecamatan (" . ($stmt['subdistrict'] ?? '') . ")", !empty($stmt['subdistrict']));

// 3. Verifikasi CRUD Customer dengan Detail Alamat Lengkap
$db->beginTransaction();
try {
    $testCode = 'CST-TEST-' . time();
    $stmt = $db->prepare("
        INSERT INTO `customers` (`code`, `name`, `phone`, `email`, `address`, `rt_rw`, `subdistrict`, `city`, `notes`)
        VALUES (:code, 'Ibu Hj. Aminah', '081234999888', 'aminah@gmail.com', 'Dusun Klampar Timur No. 12', 'RT 003 / RW 001', 'Desa Klampar, Kec. Proppo', 'Kab. Pamekasan', 'Langganan tas hampers')
    ");
    $stmt->execute([':code' => $testCode]);
    $newId = (int)$db->lastInsertId();
    assertCust("Insert customer baru dengan RT/RW dan Desa/Kecamatan berhasil (ID: {$newId})", $newId > 0);

    // Verifikasi Update Alamat
    $stmtUp = $db->prepare("
        UPDATE `customers`
        SET `rt_rw` = 'RT 005 / RW 002', `subdistrict` = 'Desa Samatan, Kec. Proppo'
        WHERE `id` = :id
    ");
    $stmtUp->execute([':id' => $newId]);
    $checkUp = $db->query("SELECT rt_rw, subdistrict FROM customers WHERE id = {$newId}")->fetch();
    assertCust("Update field `rt_rw` berhasil tersimpan di database", $checkUp['rt_rw'] === 'RT 005 / RW 002');
    assertCust("Update field `subdistrict` berhasil tersimpan di database", $checkUp['subdistrict'] === 'Desa Samatan, Kec. Proppo');

    // 4. Verifikasi Pencarian berdasarkan RT/RW dan Alamat
    $searchKey = "RT 005";
    $searchStmt = $db->prepare("SELECT COUNT(*) FROM customers WHERE rt_rw LIKE :s1 OR address LIKE :s2 OR subdistrict LIKE :s3");
    $searchStmt->execute([':s1' => "%{$searchKey}%", ':s2' => "%{$searchKey}%", ':s3' => "%{$searchKey}%"]);
    $searchCount = (int)$searchStmt->fetchColumn();
    assertCust("Pencarian berdasarkan RT/RW berhasil menemukan data", $searchCount > 0);

    $db->rollBack();
    echo "[INFO] Rollback sukses, data database tetap bersih.\n";
} catch (Exception $e) {
    $db->rollBack();
    echo "[ERROR] " . $e->getMessage() . "\n";
    $testsFailed++;
}

// 5. Verifikasi Template View
$viewContent = file_get_contents(BASE_PATH . '/views/customers/index.php');
assertCust("View memuat kolom 'Kota & Alamat Lengkap'", str_contains($viewContent, 'Kota & Alamat Lengkap'));
assertCust("View memuat badge clickable pesanan (data-bs-toggle='modal')", str_contains($viewContent, 'customerOrdersModal'));
assertCust("View memuat modal dialog daftar pesanan pelanggan", str_contains($viewContent, 'Daftar Pesanan:'));
assertCust("View memuat input form RT / RW", str_contains($viewContent, 'name="rt_rw"'));
assertCust("View memuat input form Desa / Kelurahan & Kecamatan", str_contains($viewContent, 'name="subdistrict"'));

echo "\n-------------------------------------------------------\n";
echo "HASIL PENGUJIAN: {$testsPassed} PASS, {$testsFailed} FAIL\n";
echo "-------------------------------------------------------\n";
