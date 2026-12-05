<?php
// =====================================================================
// Database Connection Singleton (PDO)
// =====================================================================

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $host = '127.0.0.1';
            $port = '3306';
            $dbname = 'arfakorder_db';
            $username = 'root';
            $password = '';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                self::$instance = new PDO($dsn, $username, $password, $options);
            } catch (PDOException $e) {
                die("<div style='font-family:sans-serif;padding:20px;background:#fee2e2;color:#991b1b;border-radius:8px;'>
                    <h3>Gagal Terhubung ke Database MySQL</h3>
                    <p>Pastikan layanan MySQL di XAMPP telah dijalankan dan database <code>arfakorder_db</code> sudah dimigrasikan.</p>
                    <small>Detail error: " . htmlspecialchars($e->getMessage()) . "</small>
                </div>");
            }
        }

        return self::$instance;
    }
}
