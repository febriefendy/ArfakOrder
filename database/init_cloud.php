<?php
// =====================================================================
// Cloud / Docker Auto-Migration & Seeder (Idempotent)
// Safely initializes schema & seed data only if `users` table does not exist.
// =====================================================================

require_once __DIR__ . '/../config/database.php';

$cfg = Database::getConfig();
$dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset=utf8mb4";

$pdo = null;
for ($attempt = 1; $attempt <= 5; $attempt++) {
    try {
        $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        break;
    } catch (PDOException $e) {
        echo "[WAIT] Menunggu koneksi MySQL ({$attempt}/5)...\n";
        sleep(2);
    }
}

if (!$pdo) {
    echo "[WARN] Tidak dapat terhubung ke MySQL untuk auto-init.\n";
    exit(0);
}

try {
    $exists = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
    if ($exists) {
        echo "[OK] Database sudah terinisialisasi.\n";
        exit(0);
    }

    echo "[INFO] Menginisialisasi skema database...\n";
    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
    $schemaSql = preg_replace('/^\s*CREATE\s+DATABASE\b.*?;\s*$/mi', '', $schemaSql);
    $schemaSql = preg_replace('/^\s*USE\s+`?[^`;]+`?\s*;\s*$/mi', '', $schemaSql);
    $pdo->exec($schemaSql);

    echo "[INFO] Mengisi data awal (seed.sql)...\n";
    $seedSql = file_get_contents(__DIR__ . '/seed.sql');
    $seedSql = preg_replace('/^\s*USE\s+`?[^`;]+`?\s*;\s*$/mi', '', $seedSql);
    $pdo->exec($seedSql);

    $passwordHash = password_hash('password123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE `users` SET `password` = :pass");
    $stmt->execute([':pass' => $passwordHash]);

    echo "[OK] Inisialisasi database cloud selesai!\n";
} catch (PDOException $e) {
    echo "[ERR] Gagal inisialisasi database: " . $e->getMessage() . "\n";
    exit(1);
}
