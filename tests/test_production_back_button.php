<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

echo "=================================================================\n";
echo "PENGUJIAN TOMBOL KEMBALI & PELACAKAN RETURN_URL MONITORING PRODUKSI\n";
echo "=================================================================\n\n";

$_SERVER['HTTP_HOST'] = 'localhost';
$testsPassed = 0;
$testsFailed = 0;

function assertTest(string $desc, bool $cond): void {
    global $testsPassed, $testsFailed;
    if ($cond) {
        echo "[PASS] " . $desc . "\n";
        $testsPassed++;
    } else {
        echo "[FAIL] " . $desc . "\n";
        $testsFailed++;
    }
}

// 1. Uji Sanitasi dan Keamanan URL (Open Redirect Prevention)
assertTest(
    "Fallback aman saat candidate URL kosong",
    getSafeReturnUrl('', 'index.php?page=production') === 'index.php?page=production'
);

assertTest(
    "Menerima internal relative URL yang valid",
    getSafeReturnUrl('index.php?page=orders_detail&id=4') === 'index.php?page=orders_detail&id=4'
);

assertTest(
    "Mengonversi full internal URL (localhost) menjadi path aman",
    getSafeReturnUrl('http://localhost/ArfakOrder/index.php?page=production&status=Dalam+Produksi') === 'index.php?page=production&status=Dalam+Produksi'
);

assertTest(
    "Menolak external host (mencegah Open Redirect ke situs berbahaya)",
    getSafeReturnUrl('https://evil-phishing.com/login', 'index.php?page=production') === 'index.php?page=production'
);

assertTest(
    "Menolak protocol-relative URL (//evil.com)",
    getSafeReturnUrl('//evil.com/hack', 'index.php?page=production') === 'index.php?page=production'
);

assertTest(
    "Menolak self-referencing production_detail untuk mencegah loop redirect",
    getSafeReturnUrl('index.php?page=production_detail&id=2', 'index.php?page=production', ['page=production_detail']) === 'index.php?page=production'
);

assertTest(
    "Menolak URL aksi update progress",
    getSafeReturnUrl('index.php?page=production_update_progress', 'index.php?page=production', ['page=production_update_progress']) === 'index.php?page=production'
);

// 2. Uji Render Template views/production/detail.php
$_SESSION['user'] = ['id' => 1, 'name' => 'Admin', 'role' => 'admin'];
$job = [
    'id' => 2,
    'order_id' => 1,
    'order_number' => 'ORD-20261115-0002',
    'production_status' => 'Sedang Dikerjakan',
    'product_name' => 'Tas Jali Belah Ketupat',
    'quantity_target' => 20,
    'quantity_completed' => 14,
    'customer_name' => 'Ibu Ratna Dewi',
    'worker_name' => 'Ibu Halimah',
    'worker_id' => 1,
    'target_date' => '2026-11-24',
    'deadline_date' => '2026-11-24',
    'start_date' => '2026-11-16',
    'completion_date' => null,
    'notes' => ''
];
$logs = [];
$workers = [];
$returnUrl = 'index.php?page=production&status=Dalam+Produksi';

ob_start();
include __DIR__ . '/../views/production/detail.php';
$html = ob_get_clean();

assertTest(
    "Header kartu memiliki tombol 'Kembali ke Halaman Sebelumnya' mengarah ke return_url",
    strpos($html, 'Kembali ke Halaman Sebelumnya') !== false &&
    strpos($html, 'href="' . htmlspecialchars($returnUrl) . '"') !== false
);

assertTest(
    "Form update progres memiliki input hidden return_url",
    strpos($html, '<input type="hidden" name="return_url" value="' . htmlspecialchars($returnUrl) . '">') !== false
);

assertTest(
    "Bagian bawah form update progres memiliki tombol 'Kembali' di samping tombol Simpan",
    strpos($html, '<a href="' . htmlspecialchars($returnUrl) . '" class="btn btn-outline-secondary py-2 px-3 fw-semibold text-nowrap"') !== false
);

assertTest(
    "Form alokasi pengrajin memiliki input hidden return_url",
    substr_count($html, '<input type="hidden" name="return_url"') >= 2
);

// 3. Uji Mode Pemilik (Read-Only)
$_SESSION['user'] = ['id' => 3, 'name' => 'Owner', 'role' => 'pemilik'];
ob_start();
include __DIR__ . '/../views/production/detail.php';
$htmlOwner = ob_get_clean();

assertTest(
    "Mode pemilik menampilkan tombol 'Kembali ke Halaman Sebelumnya'",
    strpos($htmlOwner, 'Mode Pemantauan Pemilik (Owner)') !== false &&
    strpos($htmlOwner, 'Kembali ke Halaman Sebelumnya') !== false
);

echo "\n-----------------------------------------------------------------\n";
echo "HASIL PENGUJIAN: {$testsPassed} PASS, {$testsFailed} FAIL\n";
echo "-----------------------------------------------------------------\n";

if ($testsFailed > 0) {
    exit(1);
}
