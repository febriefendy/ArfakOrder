<?php
// =====================================================================
// DashboardController - Analytics, KPIs, Chart.js Data & Recent Activities
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class DashboardController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $user = auth();
        $role = $user['role'];
        $workerId = $user['worker_id'] ?? null;

        // KPI Counts
        $totalCustomers = (int)$this->db->query("SELECT COUNT(*) FROM `customers`")->fetchColumn();
        $totalProducts = (int)$this->db->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
        $totalOrders = (int)$this->db->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();

        $ordersWaiting = (int)$this->db->query("SELECT COUNT(*) FROM `orders` WHERE `order_status` = 'Menunggu'")->fetchColumn();
        $ordersInProduction = (int)$this->db->query("SELECT COUNT(*) FROM `orders` WHERE `order_status` = 'Dalam Produksi'")->fetchColumn();
        $ordersCompleted = (int)$this->db->query("SELECT COUNT(*) FROM `orders` WHERE `order_status` IN ('Selesai', 'Diserahkan')")->fetchColumn();

        $totalRevenue = (float)$this->db->query("SELECT COALESCE(SUM(paid_amount), 0) FROM `orders`")->fetchColumn();
        $activeWorkers = (int)$this->db->query("SELECT COUNT(*) FROM `workers` WHERE `status` = 'aktif'")->fetchColumn();

        // If logged in as Pengrajin, fetch their specific statistics
        $myActiveJobs = 0;
        $myCompletedJobs = 0;
        $myUnpaidWages = 0;
        if ($role === 'pengrajin' && $workerId) {
            $myActiveJobs = (int)$this->db->query("
                SELECT COUNT(*) FROM `production_jobs` 
                WHERE `worker_id` = {$workerId} AND `production_status` IN ('Dikonfirmasi', 'Dalam Produksi')
            ")->fetchColumn();

            $myCompletedJobs = (int)$this->db->query("
                SELECT COUNT(*) FROM `production_jobs` 
                WHERE `worker_id` = {$workerId} AND `production_status` IN ('Selesai', 'Diserahkan')
            ")->fetchColumn();

            $myUnpaidWages = (float)$this->db->query("
                SELECT COALESCE(SUM(total_wage), 0) FROM `production_jobs` 
                WHERE `worker_id` = {$workerId} AND `wage_payment_status` = 'Belum Dibayar'
            ")->fetchColumn();
        }

        // Monthly Orders & Sales Chart Data (Continuous Last 6 Months)
        $startDate = date('Y-m-01', strtotime('-5 months', strtotime(date('Y-m-01'))));
        $monthlyStmt = $this->db->prepare("
            SELECT 
                DATE_FORMAT(order_date, '%Y-%m') as ym,
                COUNT(id) as total_orders,
                COALESCE(SUM(total_amount), 0) as total_sales
            FROM `orders`
            WHERE order_date >= :start_date
            GROUP BY ym
            ORDER BY ym ASC
        ");
        $monthlyStmt->execute([':start_date' => $startDate]);
        $rawMonthly = [];
        foreach ($monthlyStmt->fetchAll() as $row) {
            $rawMonthly[$row['ym']] = $row;
        }

        $shortMonths = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $monthlyData = [];
        $baseMonth = strtotime(date('Y-m-01'));
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime("-{$i} months", $baseMonth);
            $ym = date('Y-m', $ts);
            $label = $shortMonths[(int)date('n', $ts)] . ' ' . date('Y', $ts);
            $monthlyData[] = [
                'ym' => $ym,
                'month_label' => $label,
                'total_orders' => isset($rawMonthly[$ym]) ? (int)$rawMonthly[$ym]['total_orders'] : 0,
                'total_sales' => isset($rawMonthly[$ym]) ? (float)$rawMonthly[$ym]['total_sales'] : 0.0,
            ];
        }

        // Order Status Distribution Chart Data
        $statusQuery = $this->db->query("
            SELECT order_status, COUNT(*) as count 
            FROM `orders` 
            GROUP BY order_status
        ");
        $statusDistribution = $statusQuery->fetchAll();

        // Recent Orders (Last 5)
        $recentOrdersStmt = $this->db->query("
            SELECT o.*, c.name as customer_name, c.phone as customer_phone
            FROM `orders` o
            JOIN `customers` c ON o.customer_id = c.id
            ORDER BY o.id DESC
            LIMIT 5
        ");
        $recentOrders = $recentOrdersStmt->fetchAll();

        // Recent Production Activities (Last 6 logs)
        $recentLogsStmt = $this->db->query("
            SELECT pl.*, pj.production_status as current_job_status, o.order_number, 
                   p.name as product_name, u.name as user_name, w.name as worker_name
            FROM `production_logs` pl
            JOIN `orders` o ON pl.order_id = o.id
            JOIN `production_jobs` pj ON pl.production_job_id = pj.id
            JOIN `order_items` oi ON pj.order_item_id = oi.id
            JOIN `products` p ON oi.product_id = p.id
            LEFT JOIN `users` u ON pl.changed_by_user_id = u.id
            LEFT JOIN `workers` w ON pj.worker_id = w.id
            ORDER BY pl.id DESC
            LIMIT 6
        ");
        $recentLogs = $recentLogsStmt->fetchAll();

        $pageTitle = 'Dashboard Utama';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/dashboard/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }
}
