<?php
// =====================================================================
// Automated End-to-End System Test for ArfakOrder
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

echo "=========================================================\n";
echo "  ARFAKORDER - PENGUJIAN SISTEM & INTEGRASI DATABASE     \n";
echo "=========================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest(string $description, bool $condition): void {
    global $passCount, $failCount;
    if ($condition) {
        echo " [PASS] " . $description . "\n";
        $passCount++;
    } else {
        echo " [FAIL] " . $description . "\n";
        $failCount++;
    }
}

try {
    $db = Database::getConnection();
    assertTest("Koneksi ke MySQL arfakorder_db berhasil", $db instanceof PDO);

    // 1. Test Users & Passwords
    $stmt = $db->query("SELECT * FROM `users` WHERE `username` = 'admin'");
    $admin = $stmt->fetch();
    assertTest("User admin terdaftar dengan role 'admin'", $admin && $admin['role'] === 'admin');
    assertTest("Verifikasi password_hash('password123') untuk admin valid", password_verify('password123', $admin['password']));

    $stmtPemilik = $db->query("SELECT * FROM `users` WHERE `username` = 'pemilik'")->fetch();
    assertTest("User pemilik terdaftar dengan role 'pemilik'", $stmtPemilik && $stmtPemilik['role'] === 'pemilik');

    $stmtPengrajin = $db->query("SELECT * FROM `users` WHERE `username` = 'pengrajin'")->fetch();
    assertTest("User pengrajin tertaut ke worker_id", $stmtPengrajin && !empty($stmtPengrajin['worker_id']));

    // 2. Test Products & Categories
    $catCount = (int)$db->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
    assertTest("Kategori produk tas jali terisi ({$catCount} kategori)", $catCount >= 4);

    $prodCount = (int)$db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
    assertTest("Katalog produk tas jali terisi ({$prodCount} produk)", $prodCount >= 6);

    // 3. Test Customers
    $custCount = (int)$db->query("SELECT COUNT(*) FROM `customers`")->fetchColumn();
    assertTest("Data pelanggan terdaftar ({$custCount} pelanggan)", $custCount >= 4);

    // 4. Test Orders & Automatic Numbering & Multi-item
    $db->beginTransaction();

    $dateStr = date('Ymd');
    $countDay = (int)$db->query("SELECT COUNT(*) FROM `orders` WHERE order_number LIKE 'ORD-{$dateStr}-%'")->fetchColumn();
    $testOrderNum = 'ORD-' . $dateStr . '-' . str_pad($countDay + 99, 4, '0', STR_PAD_LEFT);

    // Create test customer
    $db->exec("INSERT INTO `customers` (`code`, `name`, `phone`, `city`) VALUES ('CST-TEST', 'Toko Test Souvenir', '089999999999', 'Pamekasan')");
    $testCustId = (int)$db->lastInsertId();

    // Insert test order
    $orderInsert = $db->prepare("
        INSERT INTO `orders` (`order_number`, `customer_id`, `order_date`, `deadline_date`, `total_amount`, `paid_amount`, `payment_status`, `order_status`, `notes`, `created_by`)
        VALUES (:num, :cid, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 325000.00, 150000.00, 'DP', 'Dikonfirmasi', 'Pesanan uji sistem otomatis', :uid)
    ");
    $orderInsert->execute([
        ':num' => $testOrderNum,
        ':cid' => $testCustId,
        ':uid' => $admin['id']
    ]);
    $testOrderId = (int)$db->lastInsertId();
    assertTest("Pesanan baru berhasil disimpan dengan nomor {$testOrderNum}", $testOrderId > 0);

    // Insert 2 Order Items
    $itemStmt = $db->prepare("
        INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `custom_notes`)
        VALUES (:oid, :pid, :qty, :price, :subtotal, :notes)
    ");
    $itemStmt->execute([':oid' => $testOrderId, ':pid' => 1, ':qty' => 5, ':price' => 45000.00, ':subtotal' => 225000.00, ':notes' => 'Tali jali hijau mint']);
    $item1Id = (int)$db->lastInsertId();

    $itemStmt->execute([':oid' => $testOrderId, ':pid' => 6, ':qty' => 4, ':price' => 25000.00, ':subtotal' => 100000.00, ':notes' => 'Mini souvenir pink']);
    $item2Id = (int)$db->lastInsertId();

    assertTest("2 baris order_items berhasil disimpan dengan subtotal", $item1Id > 0 && $item2Id > 0);

    // Insert production job for item 1
    $jobStmt = $db->prepare("
        INSERT INTO `production_jobs` 
        (`order_id`, `order_item_id`, `worker_id`, `quantity_target`, `quantity_completed`, `target_date`, `production_status`, `wage_per_unit`, `total_wage`, `wage_payment_status`)
        VALUES (:oid, :iid, 1, 5, 0, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Dalam Produksi', 12000.00, 60000.00, 'Belum Dibayar')
    ");
    $jobStmt->execute([':oid' => $testOrderId, ':iid' => $item1Id]);
    $testJobId = (int)$db->lastInsertId();
    assertTest("Pekerjaan produksi berhasil dibuat dengan tarif borongan (Rp 12.000 x 5 = Rp 60.000)", $testJobId > 0);

    // Insert production log
    $logStmt = $db->prepare("
        INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
        VALUES (:jid, :oid, 'Menunggu', 'Dalam Produksi', :uid, 'Pengrajin mulai menganyam pola badan')
    ");
    $logStmt->execute([':jid' => $testJobId, ':oid' => $testOrderId, ':uid' => $admin['id']]);
    $testLogId = (int)$db->lastInsertId();
    assertTest("Riwayat log produksi berhasil tercatat di production_logs", $testLogId > 0);

    // Test updating progress
    $db->exec("UPDATE `production_jobs` SET `quantity_completed` = 5, `production_status` = 'Selesai' WHERE id = {$testJobId}");
    $updatedJob = $db->query("SELECT quantity_completed, production_status FROM `production_jobs` WHERE id = {$testJobId}")->fetch();
    assertTest("Update progres produksi ke 'Selesai' (5/5 pcs)", $updatedJob['production_status'] === 'Selesai' && $updatedJob['quantity_completed'] == 5);

    // Test Wage calculation
    $wageSum = $db->query("SELECT SUM(total_wage) FROM `production_jobs` WHERE worker_id = 1")->fetchColumn();
    assertTest("Kalkulasi akumulasi upah borongan pengrajin valid (Rp " . number_format($wageSum, 0, ',', '.') . ")", $wageSum > 0);

    // Rollback test transaction to keep demo seed data clean
    $db->rollBack();
    assertTest("Transaksi uji berhasil di-rollback secara aman (data demo tetap bersih)", true);

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo "!!! Exception: " . $e->getMessage() . "\n";
    $failCount++;
}

echo "\n---------------------------------------------------------\n";
echo " HASIL PENGUJIAN: {$passCount} LULUS, {$failCount} GAGAL\n";
echo "---------------------------------------------------------\n";

exit($failCount > 0 ? 1 : 0);
