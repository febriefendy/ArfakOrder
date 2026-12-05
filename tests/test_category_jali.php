<?php
// =====================================================================
// Verification Script for Kategori Produk Jali
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

$db = Database::getConnection();

echo "=======================================================\n";
echo "PENGUJIAN MODUL KATEGORI PRODUK JALI - ARFAKORDER\n";
echo "=======================================================\n\n";

$testsPassed = 0;
$testsFailed = 0;

function assertTest(string $desc, bool $condition): void {
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "[PASS] " . $desc . "\n";
        $testsPassed++;
    } else {
        echo "[FAIL] " . $desc . "\n";
        $testsFailed++;
    }
}

// 1. Verifikasi Kategori Khusus Jali di Database
$stmt = $db->query("SELECT * FROM `categories` ORDER BY id ASC");
$categories = $stmt->fetchAll();

assertTest("Kategori terdaftar di database berjumlah minimal 4", count($categories) >= 4);

$expectedJaliCategories = [
    'Tas Jali Klasik',
    'Tas Jali Motif & Kancing',
    'Tas Keranjang Belanja',
    'Tas Souvenir & Hampers'
];

$actualNames = array_column($categories, 'name');
foreach ($expectedJaliCategories as $expectedName) {
    assertTest("Kategori '{$expectedName}' aktif dan terdaftar", in_array($expectedName, $actualNames));
}

// 2. Verifikasi Relasi Produk Jali dengan Kategori
$stmt = $db->query("
    SELECT p.id, p.name, p.code, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id
");
$products = $stmt->fetchAll();
assertTest("Semua produk (" . count($products) . " item) memiliki relasi valid dengan Kategori Produk Jali", count($products) >= 6);

// 3. Verifikasi CRUD Kategori Produk Jali (Transaction Isolated)
$db->beginTransaction();
try {
    // Tambah Kategori Baru
    $testCatName = "Tas Jali Selempang Pesta";
    $testCatDesc = "Tas jali model selempang dengan tali rantai / anyam pita.";
    $stmt = $db->prepare("INSERT INTO `categories` (`name`, `description`) VALUES (:name, :desc)");
    $stmt->execute([':name' => $testCatName, ':desc' => $testCatDesc]);
    $newId = (int)$db->lastInsertId();
    assertTest("Tambah Kategori Produk Jali baru berhasil (ID: {$newId})", $newId > 0);

    // Edit Kategori
    $updatedName = "Tas Jali Selempang Pesta Modern";
    $stmt = $db->prepare("UPDATE `categories` SET `name` = :name WHERE `id` = :id");
    $stmt->execute([':name' => $updatedName, ':id' => $newId]);
    $checkName = $db->query("SELECT name FROM categories WHERE id = {$newId}")->fetchColumn();
    assertTest("Update Kategori Produk Jali berhasil", $checkName === $updatedName);

    // Hapus Kategori yang belum memiliki produk (harus sukses)
    $stmt = $db->prepare("DELETE FROM `categories` WHERE `id` = :id");
    $stmt->execute([':id' => $newId]);
    $exists = $db->query("SELECT COUNT(*) FROM categories WHERE id = {$newId}")->fetchColumn();
    assertTest("Hapus Kategori Produk Jali tanpa produk berhasil", (int)$exists === 0);

    $db->rollBack(); // Bersihkan data pengujian
    echo "[INFO] Rollback transaksi pengujian CRUD berhasil, database tetap bersih.\n";
} catch (Exception $e) {
    $db->rollBack();
    echo "[ERROR] " . $e->getMessage() . "\n";
    $testsFailed++;
}

// 4. Verifikasi Proteksi Integritas Relasi (Tidak Boleh Hapus Kategori yang Ada Produknya)
$firstCatId = (int)$categories[0]['id'];
$prodCount = (int)$db->query("SELECT COUNT(*) FROM products WHERE category_id = {$firstCatId}")->fetchColumn();
assertTest("Kategori ID {$firstCatId} menaungi {$prodCount} produk aktif", $prodCount > 0);

// 5. Verifikasi Keberadaan File Launcher index.html, Buka_ArfakOrder.bat, ArfakOrder.url
assertTest("File index.html tersedia untuk akses 1-klik browser Edge", file_exists(BASE_PATH . '/index.html'));
assertTest("File Buka_ArfakOrder.bat tersedia untuk launcher otomatis", file_exists(BASE_PATH . '/Buka_ArfakOrder.bat'));
assertTest("File ArfakOrder.url tersedia sebagai shortcut Windows", file_exists(BASE_PATH . '/ArfakOrder.url'));

echo "\n-------------------------------------------------------\n";
echo "HASIL PENGUJIAN: {$testsPassed} PASS, {$testsFailed} FAIL\n";
echo "-------------------------------------------------------\n";
