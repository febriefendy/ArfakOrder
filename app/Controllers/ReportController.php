<?php
// =====================================================================
// ReportController - Laporan Terintegrasi Pesanan, Penjualan & Produksi
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class ReportController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        requireRole(['admin', 'pemilik']);
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $type = $_GET['type'] ?? 'sales';

        $data = $this->fetchReportData($startDate, $endDate);

        $pageTitle = 'Laporan & Rekap Operasional';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/reports/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function print(): void {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $type = $_GET['type'] ?? 'all';

        $data = $this->fetchReportData($startDate, $endDate);

        require_once BASE_PATH . '/views/reports/print.php';
    }

    private function fetchReportData(string $startDate, string $endDate): array {
        // 1. Orders / Sales Summary
        $salesStmt = $this->db->prepare("
            SELECT 
                COUNT(id) as total_orders,
                COALESCE(SUM(total_amount), 0) as total_sales,
                COALESCE(SUM(paid_amount), 0) as total_paid
            FROM `orders`
            WHERE order_date BETWEEN :s AND :e
        ");
        $salesStmt->execute([':s' => $startDate, ':e' => $endDate]);
        $salesSummary = $salesStmt->fetch();

        // 2. Production & Wage Summary (konsisten dengan Upah Borongan: hanya pekerjaan aktif yang ditugaskan, hitung selesai * tarif)
        $wageStmt = $this->db->prepare("
            SELECT 
                COUNT(pj.id) as total_jobs,
                COALESCE(SUM(pj.quantity_target), 0) as total_target_qty,
                COALESCE(SUM(pj.quantity_completed), 0) as total_done_qty,
                COALESCE(SUM(pj.quantity_completed * pj.wage_per_unit), 0) as total_wages
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            WHERE o.order_date BETWEEN :s AND :e
              AND pj.worker_id IS NOT NULL
              AND pj.production_status != 'Dibatalkan'
              AND o.order_status != 'Dibatalkan'
        ");
        $wageStmt->execute([':s' => $startDate, ':e' => $endDate]);
        $wageSummary = $wageStmt->fetch();

        // 3. Orders List in Period
        $ordersStmt = $this->db->prepare("
            SELECT o.*, c.name as customer_name, c.city as customer_city,
                   COUNT(oi.id) as item_count, SUM(oi.quantity) as total_qty
            FROM `orders` o
            JOIN `customers` c ON o.customer_id = c.id
            LEFT JOIN `order_items` oi ON o.id = oi.order_id
            WHERE o.order_date BETWEEN :s AND :e
            GROUP BY o.id
            ORDER BY o.order_date DESC, o.id DESC
        ");
        $ordersStmt->execute([':s' => $startDate, ':e' => $endDate]);
        $ordersList = $ordersStmt->fetchAll();

        // 4. Production by Worker in Period
        $workerStatsStmt = $this->db->prepare("
            SELECT w.name, w.code, w.skill_specialty,
                   COUNT(pj.id) as jobs_count,
                   COALESCE(SUM(pj.quantity_completed), 0) as pcs_completed,
                   COALESCE(SUM(pj.quantity_completed * pj.wage_per_unit), 0) as total_earned
            FROM `workers` w
            JOIN `production_jobs` pj ON w.id = pj.worker_id
            JOIN `orders` o ON pj.order_id = o.id
            WHERE o.order_date BETWEEN :s AND :e
              AND pj.production_status != 'Dibatalkan'
              AND o.order_status != 'Dibatalkan'
            GROUP BY w.id
            ORDER BY pcs_completed DESC
        ");
        $workerStatsStmt->execute([':s' => $startDate, ':e' => $endDate]);
        $workerStats = $workerStatsStmt->fetchAll();

        return [
            'sales' => $salesSummary,
            'wage' => $wageSummary,
            'orders' => $ordersList,
            'workers' => $workerStats,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
    }
}
