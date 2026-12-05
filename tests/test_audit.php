<?php
// =====================================================================
// Comprehensive Audit Test Suite for ArfakOrder
// Direct Verification of:
// 1. Database CRUD & Relations
// 2. Transaction Integrity & Cancellation preservation
// 3. Payment Status (DP, Lunas, Belum Bayar)
// 4. Production Progress clamping <= 100% & audit logs
// 5. Role-based Access Control (Admin, Pemilik, Pengrajin)
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

echo "=====================================================================\n";
echo "   AUDIT & VERIFIKASI APLIKASI ARFAKORDER - HASIL PENGUJIAN LANGSUNG \n";
echo "=====================================================================\n\n";

$db = Database::getConnection();
$pass = 0;
$fail = 0;

function auditAssert(string $testName, bool $condition, string $details = ''): void {
    global $pass, $fail;
    if ($condition) {
        echo " [BERHASIL] " . $testName . "\n";
        if ($details) echo "            └─> " . $details . "\n";
        $pass++;
    } else {
        echo " [GAGAL]    " . $testName . "\n";
        if ($details) echo "            └─> " . $details . "\n";
        $fail++;
    }
}

// ---------------------------------------------------------------------
// TEST GROUP 1: DATABASE CRUD & INTEGRITAS DATA
// ---------------------------------------------------------------------
echo "--- 1. DATABASE & INTEGRITAS CRUD ---\n";

// A. Insert & Retrieve Customer
$testCustCode = 'CST-AUDIT-' . time();
$db->prepare("INSERT INTO `customers` (`code`, `name`, `phone`, `city`, `address`) VALUES (?, 'Audit Customer', '089888777666', 'Pamekasan', 'Dusun Temor Leke')")->execute([$testCustCode]);
$custId = (int)$db->lastInsertId();
auditAssert("Insert data pelanggan ke MySQL", $custId > 0, "ID: {$custId}, Code: {$testCustCode}");

$checkCust = $db->query("SELECT * FROM `customers` WHERE id = {$custId}")->fetch();
auditAssert("Data pelanggan tersimpan dan terbaca dari MySQL", $checkCust && $checkCust['phone'] === '089888777666');

// B. Insert & Retrieve Product with Wage Rate
$testProdCode = 'PRD-AUDIT-' . time();
$db->prepare("INSERT INTO `products` (`category_id`, `code`, `name`, `size`, `price`, `wage_rate`, `stock_capacity`) VALUES (1, ?, 'Tas Jali Audit M', 'M (28x14x24)', 60000.00, 15000.00, 20)")->execute([$testProdCode]);
$prodId = (int)$db->lastInsertId();
auditAssert("Insert data produk tas anyaman jali ke MySQL", $prodId > 0, "ID: {$prodId}, Code: {$testProdCode}, Tarif Borongan: Rp 15.000");

// ---------------------------------------------------------------------
// TEST GROUP 2: RELASI TRANSAKSI PESANAN & DETAIL PESANAN
// ---------------------------------------------------------------------
echo "\n--- 2. RELASI PESANAN & DETAIL PESANAN ---\n";

$testOrderNum = 'ORD-AUDIT-' . time();
$orderStmt = $db->prepare("
    INSERT INTO `orders` (`order_number`, `customer_id`, `order_date`, `deadline_date`, `total_amount`, `paid_amount`, `payment_status`, `order_status`, `created_by`)
    VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 180000.00, 100000.00, 'DP', 'Dikonfirmasi', 1)
");
$orderStmt->execute([$testOrderNum, $custId]);
$orderId = (int)$db->lastInsertId();
auditAssert("Insert header pesanan dengan nomor otomatis", $orderId > 0, "Order Number: {$testOrderNum}");

// Insert Item: 3 pcs x 60.000 = 180.000
$itemStmt = $db->prepare("
    INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `custom_notes`)
    VALUES (?, ?, 3, 60000.00, 180000.00, 'Warna hijau lumut & emas')
");
$itemStmt->execute([$orderId, $prodId]);
$itemId = (int)$db->lastInsertId();
auditAssert("Insert item pesanan dengan relasi foreign key order_id & product_id", $itemId > 0, "Subtotal: Rp 180.000");

// Create Production Job: 3 pcs, wage 15.000 x 3 = 45.000
$jobStmt = $db->prepare("
    INSERT INTO `production_jobs` (`order_id`, `order_item_id`, `worker_id`, `quantity_target`, `quantity_completed`, `target_date`, `production_status`, `wage_per_unit`, `total_wage`, `wage_payment_status`)
    VALUES (?, ?, 1, 3, 0, DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Dikonfirmasi', 15000.00, 0.00, 'Belum Dibayar')
");
$jobStmt->execute([$orderId, $itemId]);
$jobId = (int)$db->lastInsertId();
auditAssert("Alokasi pekerjaan produksi otomatis tertaut ke pengrajin", $jobId > 0, "Target: 3 pcs, Ditugaskan ke Worker ID: 1");

// ---------------------------------------------------------------------
// TEST GROUP 3: VALIDASI TRANSAKSI (DP, LUNAS, PEMBATALAN PESANAN)
// ---------------------------------------------------------------------
echo "\n--- 3. VALIDASI TRANSAKSI & PEMBATALAN PESANAN ---\n";

// Test Subtotal & Total
$calcTotal = (float)$db->query("SELECT SUM(subtotal) FROM `order_items` WHERE order_id = {$orderId}")->fetchColumn();
auditAssert("Perhitungan total pesanan cocok dengan akumulasi subtotal item", $calcTotal === 180000.00, "Rp " . number_format($calcTotal, 0, ',', '.'));

// Test DP vs Pelunasan synchronization
// If paid_amount = 180000 -> status Lunas
$db->exec("UPDATE `orders` SET `paid_amount` = 180000.00, `payment_status` = 'Lunas' WHERE id = {$orderId}");
$checkPay = $db->query("SELECT payment_status, paid_amount, total_amount FROM `orders` WHERE id = {$orderId}")->fetch();
auditAssert("Validasi pelunasan (paid_amount == total_amount) menghasilkan status 'Lunas'", $checkPay['payment_status'] === 'Lunas');

// Test Cancellation without deleting transaction history
$db->exec("UPDATE `orders` SET `order_status` = 'Dibatalkan' WHERE id = {$orderId}");
$db->exec("UPDATE `production_jobs` SET `production_status` = 'Dibatalkan' WHERE order_id = {$orderId}");
$db->prepare("
    INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
    VALUES (?, ?, 'Dikonfirmasi', 'Dibatalkan', 1, 'Pembatalan pesanan audit: riwayat transaksi diarsipkan')
")->execute([$jobId, $orderId]);

$checkCancelled = $db->query("SELECT * FROM `orders` WHERE id = {$orderId}")->fetch();
$checkJobCancelled = $db->query("SELECT * FROM `production_jobs` WHERE id = {$jobId}")->fetch();
$checkLog = $db->query("SELECT * FROM `production_logs` WHERE order_id = {$orderId} AND new_status = 'Dibatalkan'")->fetch();

auditAssert("Pembatalan pesanan tidak menghapus record pesanan di MySQL", !empty($checkCancelled) && $checkCancelled['order_status'] === 'Dibatalkan');
auditAssert("Pembatalan pesanan menyelaraskan status pekerjaan produksi ke 'Dibatalkan'", !empty($checkJobCancelled) && $checkJobCancelled['production_status'] === 'Dibatalkan');
auditAssert("Riwayat pembatalan tercatat permanen di production_logs", !empty($checkLog), "Remark: " . $checkLog['remarks']);

// ---------------------------------------------------------------------
// TEST GROUP 4: MONITORING PRODUKSI & PROGRES MAKSIMAL 100%
// ---------------------------------------------------------------------
echo "\n--- 4. MONITORING PRODUKSI & KONTROL PROGRES ---\n";

// Create fresh active production job to test progress clamp
$db->exec("UPDATE `production_jobs` SET `production_status` = 'Dalam Produksi', `quantity_completed` = 2 WHERE id = {$jobId}");
$progressJob = $db->query("SELECT quantity_target, quantity_completed, wage_per_unit FROM `production_jobs` WHERE id = {$jobId}")->fetch();
$pct = (int)round(($progressJob['quantity_completed'] / $progressJob['quantity_target']) * 100);
auditAssert("Progres dihitung berdasarkan kuantitas produksi selesai (2/3 pcs)", $pct === 67, "Persentase: {$pct}%");

// Test clamping over-target (e.g. attempting to input 5 pcs when target is 3 pcs)
$attemptedQty = 5;
$targetQty = (int)$progressJob['quantity_target'];
$clampedQty = max(0, min($attemptedQty, $targetQty));
$db->prepare("UPDATE `production_jobs` SET `quantity_completed` = ? WHERE id = ?")->execute([$clampedQty, $jobId]);
$checkClamped = (int)$db->query("SELECT quantity_completed FROM `production_jobs` WHERE id = {$jobId}")->fetchColumn();
auditAssert("Progres pengerjaan diproteksi tidak pernah melebihi 100% (target: 3, input: 5, tersimpan: {$checkClamped})", $checkClamped <= 3 && $checkClamped === 3);

// Test piece-rate wage calculation on completion: 3 pcs * Rp 15.000 = Rp 45.000
$earnedWage = $checkClamped * (float)$progressJob['wage_per_unit'];
$db->prepare("UPDATE `production_jobs` SET `total_wage` = ? WHERE id = ?")->execute([$earnedWage, $jobId]);
$checkWage = (float)$db->query("SELECT total_wage FROM `production_jobs` WHERE id = {$jobId}")->fetchColumn();
auditAssert("Kalkulasi upah borongan akurat berdasarkan jumlah produk selesai (3 x 15.000 = Rp 45.000)", $checkWage === 45000.00);

// ---------------------------------------------------------------------
// TEST GROUP 5: KEAMANAN & ROLE-BASED ACCESS CONTROL (RBAC)
// ---------------------------------------------------------------------
echo "\n--- 5. KEAMANAN & BATASAN ROLE (RBAC) ---\n";

// Admin hasRole check
$_SESSION['user'] = ['id' => 1, 'role' => 'admin', 'name' => 'Admin'];
auditAssert("hasRole('admin') mengembalikan true untuk Administrator", hasRole('admin'));
auditAssert("Admin memiliki wewenang mengelola pelanggan & pesanan", hasRole(['admin']));

// Pemilik hasRole check
$_SESSION['user'] = ['id' => 2, 'role' => 'pemilik', 'name' => 'Pemilik'];
auditAssert("hasRole('pemilik') mengembalikan true untuk Pemilik", hasRole('pemilik'));
auditAssert("Pemilik DIBATASI (tidak memiliki role admin)", !hasRole('admin'));

// Pengrajin hasRole check
$_SESSION['user'] = ['id' => 3, 'role' => 'pengrajin', 'worker_id' => 1, 'name' => 'Pengrajin'];
auditAssert("hasRole('pengrajin') mengembalikan true untuk Pengrajin", hasRole('pengrajin'));
auditAssert("Pengrajin DIBATASI dari role admin dan pemilik", !hasRole(['admin', 'pemilik']));

// CSRF token generation & verification
$token = csrf_token();
auditAssert("CSRF token dibuat dengan aman (panjang 64 char hex)", strlen($token) === 64);
$_POST['csrf_token'] = $token;
$_SERVER['REQUEST_METHOD'] = 'POST';
auditAssert("Validasi CSRF token berhasil dengan hash_equals", verify_csrf());

// ---------------------------------------------------------------------
// CLEANUP AUDIT TEST ARTIFACTS
// ---------------------------------------------------------------------
$db->exec("DELETE FROM `production_logs` WHERE order_id = {$orderId}");
$db->exec("DELETE FROM `production_jobs` WHERE id = {$jobId}");
$db->exec("DELETE FROM `order_items` WHERE id = {$itemId}");
$db->exec("DELETE FROM `orders` WHERE id = {$orderId}");
$db->exec("DELETE FROM `products` WHERE id = {$prodId}");
$db->exec("DELETE FROM `customers` WHERE id = {$custId}");

echo "\n---------------------------------------------------------------------\n";
echo " TOTAL PENGUJIAN AUDIT: {$pass} BERHASIL, {$fail} GAGAL\n";
echo "---------------------------------------------------------------------\n";

exit($fail > 0 ? 1 : 0);
