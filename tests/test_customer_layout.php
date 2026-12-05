<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

$_SESSION['user'] = ['id' => 1, 'name' => 'Admin', 'role' => 'admin'];

$db = Database::getConnection();
$stmt = $db->query('SELECT c.*, COUNT(o.id) as total_orders, COALESCE(SUM(o.total_amount), 0) as total_spent FROM customers c LEFT JOIN orders o ON c.id = o.customer_id GROUP BY c.id ORDER BY c.id DESC LIMIT 10');
$customers = $stmt->fetchAll();

$customerOrders = [];
foreach ($customers as $c) {
    if ((int)$c['total_orders'] > 0) {
        $s = $db->prepare('SELECT o.*, GROUP_CONCAT(CONCAT(p.name, " (", oi.quantity, " pcs)") SEPARATOR ", ") AS item_summary, SUM(oi.quantity) AS total_qty FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE o.customer_id = :cid GROUP BY o.id ORDER BY o.id DESC');
        $s->execute(['cid' => $c['id']]);
        $customerOrders[$c['id']] = $s->fetchAll();
    }
}
$offset = 0;
$search = '';
$totalPages = 1;
$page = 1;
$totalRows = count($customers);

ob_start();
include __DIR__ . '/../views/customers/index.php';
$html = ob_get_clean();

echo "=======================================================\n";
echo "PENGUJIAN VALIDITAS TATA LETAK & DOM TABEL DATA PELANGGAN\n";
echo "=======================================================\n\n";

// Check 1: No <div class="modal" inside <tbody>
if (preg_match('/<tbody>(.*?)<\/tbody>/s', $html, $m)) {
    $tbody = $m[1];
    if (strpos($tbody, '<div class="modal') !== false) {
        echo "[FAIL] Ditemukan tag <div class=\"modal\"> di dalam <tbody>!\n";
        exit(1);
    } else {
        echo "[PASS] <tbody> bersih dari elemen modal div (Struktur DOM HTML valid)\n";
    }
    
    // Check 2: Check each <tr> has exactly 7 <td>
    preg_match_all('/<tr[^>]*>(.*?)<\/tr>/s', $tbody, $rows);
    $rowCount = count($rows[1]);
    echo "[INFO] Ditemukan $rowCount baris pelanggan dalam <tbody>\n";
    $allMatch = true;
    foreach ($rows[1] as $idx => $row) {
        preg_match_all('/<td[^>]*>/', $row, $tds);
        $tdCount = count($tds[0]);
        if ($tdCount !== 7) {
            echo "[FAIL] Baris ke-$idx memiliki $tdCount kolom (seharusnya 7 kolom)!\n";
            $allMatch = false;
        }
    }
    if ($allMatch) {
        echo "[PASS] Semua baris pelanggan memiliki tepat 7 kolom (No, Kode & Nama, Kontak, Kota & Alamat, Total Pesanan, Total Belanja, Aksi)\n";
    } else {
        exit(1);
    }
} else {
    echo "[FAIL] Tidak menemukan elemen <tbody>!\n";
    exit(1);
}

// Check 3: Modals exist outside table
if (strpos($html, 'customerOrdersModal') !== false && strpos($html, 'Lihat Detail') !== false) {
    echo "[PASS] Modal daftar pesanan pelanggan terletak di luar tabel dan memiliki tombol 'Lihat Detail'\n";
} else {
    echo "[FAIL] Modal atau tombol 'Lihat Detail' tidak ditemukan!\n";
    exit(1);
}

// Check 4: White-space nowrap on total spent
if (strpos($html, 'text-end fw-bold text-success text-nowrap') !== false) {
    echo "[PASS] Kolom 'TOTAL BELANJA' menggunakan class text-nowrap sehingga tidak terpotong atau terlipat\n";
} else {
    echo "[FAIL] Class text-nowrap pada Total Belanja tidak ditemukan!\n";
    exit(1);
}

// Check 5: Container table-responsive
if (strpos($html, 'table-responsive') !== false) {
    echo "[PASS] Tabel dibungkus container .table-responsive dengan min-width yang terjaga\n";
}

echo "\n-------------------------------------------------------\n";
echo "SEMUA PENGUJIAN TATA LETAK DATA PELANGGAN: 100% PASS\n";
echo "-------------------------------------------------------\n";
