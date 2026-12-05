<?php
// =====================================================================
// Database Migration & Seeder CLI Script for ArfakOrder
// =====================================================================

$host = '127.0.0.1';
$port = '3306';
$user = 'root';
$pass = '';
$dbname = 'arfakorder_db';

echo ">>> Connecting to MySQL server...\n";

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo ">>> Connected to MySQL successfully.\n";

    echo ">>> Executing database/schema.sql...\n";
    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($schemaSql);
    echo ">>> Schema created successfully.\n";

    // Switch to database
    $pdo->exec("USE `{$dbname}`");

    echo ">>> Executing database/seed.sql...\n";
    $seedSql = file_get_contents(__DIR__ . '/seed.sql');
    $pdo->exec($seedSql);

    // Update demo user passwords with fresh verified password_hash('password123')
    $passwordHash = password_hash('password123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE `users` SET `password` = :pass");
    $stmt->execute([':pass' => $passwordHash]);

    echo ">>> Seed data loaded and user passwords initialized ('password123').\n";
    echo ">>> Migration & Seeding completed successfully!\n";

} catch (PDOException $e) {
    echo "!!! Database Error: " . $e->getMessage() . "\n";
    exit(1);
}
