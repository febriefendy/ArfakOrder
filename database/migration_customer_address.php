<?php
// =====================================================================
// Migration: Add RT/RW and Subdistrict to customers table
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getConnection();

echo "Running Migration: customers table address expansion...\n";

// Check columns
$cols = $db->query("SHOW COLUMNS FROM `customers` LIKE 'rt_rw'")->fetchAll();
if (empty($cols)) {
    $db->exec("ALTER TABLE `customers` ADD COLUMN `rt_rw` VARCHAR(30) NULL DEFAULT NULL AFTER `address`");
    echo "[OK] Added column `rt_rw` to customers table.\n";
} else {
    echo "[SKIP] Column `rt_rw` already exists.\n";
}

$colsSub = $db->query("SHOW COLUMNS FROM `customers` LIKE 'subdistrict'")->fetchAll();
if (empty($colsSub)) {
    $db->exec("ALTER TABLE `customers` ADD COLUMN `subdistrict` VARCHAR(100) NULL DEFAULT NULL AFTER `rt_rw`");
    echo "[OK] Added column `subdistrict` to customers table.\n";
} else {
    echo "[SKIP] Column `subdistrict` already exists.\n";
}

// Update existing seed customers with realistic complete addresses
$updates = [
    1 => [
        'address' => 'Jl. Jokotole No. 45',
        'rt_rw' => 'RT 003 / RW 002',
        'subdistrict' => 'Kel. Barurambat Kota, Kec. Kota Pamekasan',
        'city' => 'Kab. Pamekasan'
    ],
    2 => [
        'address' => 'Perum Lawangan Daya Blok C-12',
        'rt_rw' => 'RT 004 / RW 001',
        'subdistrict' => 'Desa Lawangan Daya, Kec. Pademawu',
        'city' => 'Kab. Pamekasan'
    ],
    3 => [
        'address' => 'Jl. Trunojoyo No. 102',
        'rt_rw' => 'RT 001 / RW 003',
        'subdistrict' => 'Kel. Pajagalan, Kec. Kota Sumenep',
        'city' => 'Kab. Sumenep'
    ],
    4 => [
        'address' => 'Jl. Raya Camplong No. 18',
        'rt_rw' => 'RT 002 / RW 004',
        'subdistrict' => 'Desa Camplong, Kec. Camplong',
        'city' => 'Kab. Sampang'
    ]
];

$stmt = $db->prepare("
    UPDATE `customers` 
    SET `address` = :addr, `rt_rw` = :rt_rw, `subdistrict` = :subdistrict, `city` = :city 
    WHERE `id` = :id
");

foreach ($updates as $id => $data) {
    $stmt->execute([
        ':addr' => $data['address'],
        ':rt_rw' => $data['rt_rw'],
        ':subdistrict' => $data['subdistrict'],
        ':city' => $data['city'],
        ':id' => $id
    ]);
}

echo "[OK] Updated seed customers with detailed addresses down to RT/RW.\n";
echo "Migration finished successfully.\n";
