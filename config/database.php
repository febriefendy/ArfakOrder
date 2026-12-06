<?php
// =====================================================================
// Database Connection Singleton (PDO)
// Supports Local XAMPP, cPanel/Shared Hosting, and Railway/Render Env Vars
// =====================================================================

class Database {
    private static ?PDO $instance = null;

    public static function getConfig(): array {
        $url = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
        if (!empty($url)) {
            $parsed = parse_url($url);
            if ($parsed && !empty($parsed['host'])) {
                return [
                    'host' => $parsed['host'],
                    'port' => (string)($parsed['port'] ?? '3306'),
                    'dbname' => ltrim($parsed['path'] ?? 'arfakorder_db', '/'),
                    'username' => urldecode($parsed['user'] ?? 'root'),
                    'password' => urldecode($parsed['pass'] ?? ''),
                ];
            }
        }

        $envHost = getenv('DB_HOST');
        $mysqlHost = getenv('MYSQLHOST');
        $envPort = getenv('DB_PORT');
        $mysqlPort = getenv('MYSQLPORT');
        $envDb = getenv('DB_NAME');
        $mysqlDb = getenv('MYSQLDATABASE');
        $envUser = getenv('DB_USER');
        $mysqlUser = getenv('MYSQLUSER');
        $envPass = getenv('DB_PASS');
        $mysqlPass = getenv('MYSQLPASSWORD');

        return [
            'host' => ($envHost !== false && $envHost !== '') ? $envHost : (($mysqlHost !== false && $mysqlHost !== '') ? $mysqlHost : '127.0.0.1'),
            'port' => ($envPort !== false && $envPort !== '') ? $envPort : (($mysqlPort !== false && $mysqlPort !== '') ? $mysqlPort : '3306'),
            'dbname' => ($envDb !== false && $envDb !== '') ? $envDb : (($mysqlDb !== false && $mysqlDb !== '') ? $mysqlDb : 'arfakorder_db'),
            'username' => ($envUser !== false && $envUser !== '') ? $envUser : (($mysqlUser !== false && $mysqlUser !== '') ? $mysqlUser : 'root'),
            'password' => ($envPass !== false) ? $envPass : (($mysqlPass !== false) ? $mysqlPass : ''),
        ];
    }

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $cfg = self::getConfig();

            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], $options);
            } catch (PDOException $e) {
                die("<div style='font-family:sans-serif;padding:20px;background:#fee2e2;color:#991b1b;border-radius:8px;'>
                    <h3>Gagal Terhubung ke Database MySQL</h3>
                    <p>Pastikan layanan MySQL aktif dan konfigurasi koneksi database (<code>arfakorder_db</code> / Environment Variables) sudah benar.</p>
                    <small>Detail error: " . htmlspecialchars($e->getMessage()) . "</small>
                </div>");
            }
        }

        return self::$instance;
    }
}
