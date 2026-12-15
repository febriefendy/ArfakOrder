<?php
// =====================================================================
// WageController - Pengupahan Borongan Pengrajin Anyaman Tali Jali
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class WageController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $user = auth();
        $role = $user['role'];
        $workerId = $user['worker_id'] ?? null;

        $selectedWorker = !empty($_GET['worker_id']) ? (int)$_GET['worker_id'] : 0;
        $paymentStatus = trim($_GET['status'] ?? '');

        // If pengrajin, restrict to their own records
        if ($role === 'pengrajin' && $workerId) {
            $selectedWorker = $workerId;
        }

        $params = [];
        $whereSql = "WHERE pj.worker_id IS NOT NULL AND pj.production_status != 'Dibatalkan' AND o.order_status != 'Dibatalkan'";

        if ($selectedWorker > 0) {
            $whereSql .= " AND pj.worker_id = :wid";
            $params[':wid'] = $selectedWorker;
        }

        if (!empty($paymentStatus)) {
            $whereSql .= " AND pj.wage_payment_status = :st";
            $params[':st'] = $paymentStatus;
        }

        // Summary calculations: total upah = jumlah selesai * tarif borongan
        $summarySql = "
            SELECT 
                COALESCE(SUM(pj.quantity_completed * pj.wage_per_unit), 0) as grand_total_wage,
                COALESCE(SUM(CASE WHEN pj.wage_payment_status = 'Sudah Dibayar' THEN (pj.quantity_completed * pj.wage_per_unit) ELSE 0 END), 0) as total_paid_wage,
                COALESCE(SUM(CASE WHEN pj.wage_payment_status = 'Belum Dibayar' THEN (pj.quantity_completed * pj.wage_per_unit) ELSE 0 END), 0) as total_unpaid_wage,
                COALESCE(SUM(pj.quantity_completed), 0) as total_items_completed
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            {$whereSql}
        ";
        $summaryStmt = $this->db->prepare($summarySql);
        $summaryStmt->execute($params);
        $summary = $summaryStmt->fetch();

        // Fetch piece-rate wage records
        $sql = "
            SELECT pj.*, 
                   (pj.quantity_completed * pj.wage_per_unit) as total_wage,
                   o.order_number, o.order_date,
                   c.name as customer_name,
                   p.name as product_name, p.code as product_code, p.size as product_size,
                   w.name as worker_name, w.code as worker_code, w.phone as worker_phone
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            JOIN `customers` c ON o.customer_id = c.id
            JOIN `order_items` oi ON pj.order_item_id = oi.id
            JOIN `products` p ON oi.product_id = p.id
            JOIN `workers` w ON pj.worker_id = w.id
            {$whereSql}
            ORDER BY pj.id DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $wages = $stmt->fetchAll();

        // Get workers list for filter dropdown
        $workers = $this->db->query("SELECT id, code, name FROM `workers` ORDER BY name ASC")->fetchAll();

        $pageTitle = 'Rekap Upah Borongan Pengrajin';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/wages/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function updateStatus(): void {
        requireRole(['admin']);
        verify_csrf();

        $jobId = (int)($_POST['job_id'] ?? 0);
        $status = $_POST['wage_payment_status'] ?? 'Belum Dibayar';

        $stmt = $this->db->prepare("UPDATE `production_jobs` SET `wage_payment_status` = :st WHERE `id` = :id");
        $stmt->execute([':st' => $status, ':id' => $jobId]);

        set_flash('success', "Status pembayaran upah berhasil diubah menjadi {$status}.");
        redirect($_SERVER['HTTP_REFERER'] ?? 'index.php?page=wages');
    }

    public function printSlip(): void {
        $workerId = (int)($_GET['worker_id'] ?? 0);
        $status = trim($_GET['status'] ?? '');

        $params = [];
        $whereSql = "WHERE pj.worker_id IS NOT NULL AND pj.production_status != 'Dibatalkan' AND o.order_status != 'Dibatalkan'";

        if ($workerId > 0) {
            $whereSql .= " AND pj.worker_id = :wid";
            $params[':wid'] = $workerId;
        }
        if (!empty($status)) {
            $whereSql .= " AND pj.wage_payment_status = :st";
            $params[':st'] = $status;
        }

        $worker = null;
        if ($workerId > 0) {
            $wStmt = $this->db->prepare("SELECT * FROM `workers` WHERE id = :wid");
            $wStmt->execute([':wid' => $workerId]);
            $worker = $wStmt->fetch();
        }

        $sql = "
            SELECT pj.*, 
                   (pj.quantity_completed * pj.wage_per_unit) as total_wage,
                   o.order_number, o.order_date,
                   p.name as product_name, p.size as product_size,
                   w.name as worker_name, w.code as worker_code, w.address as worker_address
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            JOIN `order_items` oi ON pj.order_item_id = oi.id
            JOIN `products` p ON oi.product_id = p.id
            JOIN `workers` w ON pj.worker_id = w.id
            {$whereSql}
            ORDER BY pj.id ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        require_once BASE_PATH . '/views/wages/print.php';
    }
}
