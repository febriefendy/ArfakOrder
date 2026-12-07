<?php
// =====================================================================
// ProductionController - Monitoring Produksi, Alokasi Pengrajin & Log
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class ProductionController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $user = auth();
        $role = $user['role'];
        $workerId = $user['worker_id'] ?? null;

        $search = trim($_GET['search'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $selectedWorker = !empty($_GET['worker_id']) ? (int)$_GET['worker_id'] : 0;
        $page = max(1, (int)($_GET['p'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $params = [];
        $whereSql = "WHERE 1=1";

        // If role is pengrajin, only show jobs assigned to this worker
        if ($role === 'pengrajin') {
            if ($workerId) {
                $whereSql .= " AND pj.worker_id = :wid";
                $params[':wid'] = $workerId;
            } else {
                $whereSql .= " AND 1=0"; // No worker profile linked
            }
        } elseif ($selectedWorker > 0) {
            $whereSql .= " AND pj.worker_id = :wid";
            $params[':wid'] = $selectedWorker;
        }

        if (!empty($search)) {
            $whereSql .= " AND (o.order_number LIKE :s1 OR p.name LIKE :s2 OR c.name LIKE :s3 OR w.name LIKE :s4)";
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
            $params[':s3'] = "%{$search}%";
            $params[':s4'] = "%{$search}%";
        }

        if (!empty($status)) {
            $whereSql .= " AND pj.production_status = :st";
            $params[':st'] = $status;
        }

        // Count total
        $countStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            JOIN `customers` c ON o.customer_id = c.id
            JOIN `order_items` oi ON pj.order_item_id = oi.id
            JOIN `products` p ON oi.product_id = p.id
            LEFT JOIN `workers` w ON pj.worker_id = w.id
            {$whereSql}
        ");
        $countStmt->execute($params);
        $totalRows = (int)$countStmt->fetchColumn();
        $totalPages = ceil($totalRows / $limit);

        // Fetch jobs
        $sql = "
            SELECT pj.*, 
                   o.order_number, o.order_date, o.deadline_date, o.order_status as parent_order_status,
                   c.name as customer_name, c.phone as customer_phone,
                   oi.custom_notes as item_notes,
                   p.name as product_name, p.code as product_code, p.size as product_size, p.image as product_image,
                   w.name as worker_name, w.phone as worker_phone, w.code as worker_code
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            JOIN `customers` c ON o.customer_id = c.id
            JOIN `order_items` oi ON pj.order_item_id = oi.id
            JOIN `products` p ON oi.product_id = p.id
            LEFT JOIN `workers` w ON pj.worker_id = w.id
            {$whereSql}
            ORDER BY 
                CASE pj.production_status
                    WHEN 'Dalam Produksi' THEN 1
                    WHEN 'Dikonfirmasi' THEN 2
                    WHEN 'Menunggu' THEN 3
                    WHEN 'Selesai' THEN 4
                    WHEN 'Diserahkan' THEN 5
                    ELSE 6
                END,
                pj.id DESC
            LIMIT {$limit} OFFSET {$offset}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $jobs = $stmt->fetchAll();

        // Get active workers list for assignment
        $workers = $this->db->query("SELECT id, code, name, skill_specialty FROM `workers` WHERE status = 'aktif' ORDER BY name ASC")->fetchAll();

        $pageTitle = (auth()['role'] ?? '') === 'pengrajin' ? 'Tugas Produksi Saya' : 'Monitoring Produksi & Penugasan';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/production/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function detail(): void {
        $id = (int)($_GET['id'] ?? 0);
        $user = auth();

        $jobStmt = $this->db->prepare("
            SELECT pj.*, 
                   o.order_number, o.order_date, o.deadline_date, o.order_status as parent_order_status,
                   c.name as customer_name, c.phone as customer_phone, c.city as customer_city,
                   oi.custom_notes as item_notes, oi.unit_price, oi.subtotal,
                   p.name as product_name, p.code as product_code, p.size as product_size, p.image as product_image,
                   w.name as worker_name, w.phone as worker_phone, w.code as worker_code, w.address as worker_address
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            JOIN `customers` c ON o.customer_id = c.id
            JOIN `order_items` oi ON pj.order_item_id = oi.id
            JOIN `products` p ON oi.product_id = p.id
            LEFT JOIN `workers` w ON pj.worker_id = w.id
            WHERE pj.id = :id
            LIMIT 1
        ");
        $jobStmt->execute([':id' => $id]);
        $job = $jobStmt->fetch();

        if (!$job) {
            set_flash('error', 'Pekerjaan produksi tidak ditemukan.');
            redirect('index.php?page=production');
        }

        // Check if pengrajin is restricted to their own job
        if ($user['role'] === 'pengrajin' && $job['worker_id'] != $user['worker_id']) {
            set_flash('error', 'Anda tidak memiliki hak akses melihat pekerjaan pengrajin lain.');
            redirect('index.php?page=production');
        }

        // Fetch production logs for this job
        $logsStmt = $this->db->prepare("
            SELECT pl.*, u.name as user_name, u.role as user_role
            FROM `production_logs` pl
            LEFT JOIN `users` u ON pl.changed_by_user_id = u.id
            WHERE pl.production_job_id = :jid
            ORDER BY pl.id DESC
        ");
        $logsStmt->execute([':jid' => $id]);
        $logs = $logsStmt->fetchAll();

        $workers = $this->db->query("SELECT id, code, name, skill_specialty FROM `workers` WHERE status = 'aktif' ORDER BY name ASC")->fetchAll();

        // Resolve return_url safely to track where user came from
        $defaultReturn = 'index.php?page=production';
        $disallowed = [
            'page=production_detail',
            'page=production_update_progress',
            'page=production_assign_worker'
        ];

        $candidateReturn = null;
        if (!empty($_GET['return_url'])) {
            $candidateReturn = $_GET['return_url'];
        } elseif (!empty($_SERVER['HTTP_REFERER'])) {
            $candidateReturn = $_SERVER['HTTP_REFERER'];
        } elseif (!empty($_SESSION['production_return_url'][$id])) {
            $candidateReturn = $_SESSION['production_return_url'][$id];
        }

        $returnUrl = getSafeReturnUrl($candidateReturn, $defaultReturn, $disallowed);
        $_SESSION['production_return_url'][$id] = $returnUrl;

        $pageTitle = 'Detail Pekerjaan Produksi #' . $job['id'];
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/production/detail.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function updateProgress(): void {
        requireRole(['admin', 'pengrajin']);
        verify_csrf();

        $jobId = (int)($_POST['job_id'] ?? 0);
        $returnUrl = $_POST['return_url'] ?? ($_SESSION['production_return_url'][$jobId] ?? 'index.php?page=production');
        $safeReturnUrl = getSafeReturnUrl($returnUrl, 'index.php?page=production', [
            'page=production_update_progress',
            'page=production_assign_worker',
            "page=production_detail&id={$jobId}"
        ]);
        $_SESSION['production_return_url'][$jobId] = $safeReturnUrl;

        $newStatus = $_POST['production_status'] ?? '';
        $qtyCompleted = (int)($_POST['quantity_completed'] ?? 0);
        $remarks = trim($_POST['remarks'] ?? '');
        $startDate = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $completionDate = !empty($_POST['completion_date']) ? $_POST['completion_date'] : null;

        // Fetch current job
        $jobStmt = $this->db->prepare("SELECT * FROM `production_jobs` WHERE `id` = :id LIMIT 1");
        $jobStmt->execute([':id' => $jobId]);
        $currentJob = $jobStmt->fetch();

        if (!$currentJob) {
            set_flash('error', 'Pekerjaan produksi tidak ditemukan.');
            redirect('index.php?page=production');
        }

        // Check permission if user is pengrajin
        $user = auth();
        if ($user['role'] === 'pengrajin' && $currentJob['worker_id'] != $user['worker_id']) {
            set_flash('error', 'Anda hanya dapat memperbarui pekerjaan yang ditugaskan kepada Anda.');
            redirect('index.php?page=production');
        }

        $prevStatus = $currentJob['production_status'];
        $targetQty = (int)$currentJob['quantity_target'];
        $wageRate = (float)$currentJob['wage_per_unit'];

        // Strict clamp: never below 0 and never above target (ensures progress never exceeds 100%)
        $qtyCompleted = max(0, min($qtyCompleted, $targetQty));

        // Auto date and status synchronization consistent rules:
        if ($newStatus !== 'Dibatalkan') {
            if ($qtyCompleted === $targetQty || $newStatus === 'Selesai') {
                $newStatus = 'Selesai';
                $qtyCompleted = $targetQty; // Enforce full target when marked Selesai
                if (empty($completionDate)) {
                    $completionDate = date('Y-m-d');
                }
            } elseif ($qtyCompleted > 0 || !empty($startDate) || !empty($currentJob['start_date'])) {
                // Jika sudah ada progres > 0 atau tanggal mulai sudah ada tapi belum mencapai target,
                // maka status produksi konsisten menjadi 'Dalam Produksi' (Sedang Dikerjakan)
                if (in_array($newStatus, ['Menunggu', 'Dikonfirmasi', ''])) {
                    $newStatus = 'Dalam Produksi';
                }
                if (empty($startDate) && empty($currentJob['start_date'])) {
                    $startDate = date('Y-m-d');
                }
            }
        }

        // Recalculate piece-rate wage strictly: completed pieces * wage per unit
        $calculatedWage = $qtyCompleted * $wageRate;

        try {
            $this->db->beginTransaction();

            $updateStmt = $this->db->prepare("
                UPDATE `production_jobs`
                SET `production_status` = :st, 
                    `quantity_completed` = :qty,
                    `total_wage` = :total_wage,
                    `start_date` = COALESCE(:start, `start_date`),
                    `completion_date` = COALESCE(:comp, `completion_date`),
                    `notes` = :notes
                WHERE `id` = :id
            ");
            $updateStmt->execute([
                ':st' => $newStatus,
                ':qty' => $qtyCompleted,
                ':total_wage' => $calculatedWage,
                ':start' => $startDate,
                ':comp' => $completionDate,
                ':notes' => $remarks ?: $currentJob['notes'],
                ':id' => $jobId
            ]);

            // Insert into production_logs
            $logRemark = $remarks ?: "Progres diupdate: {$qtyCompleted}/{$targetQty} pcs selesai. Status: {$newStatus}.";
            $logStmt = $this->db->prepare("
                INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
                VALUES (:jid, :oid, :prev, :new, :uid, :rem)
            ");
            $logStmt->execute([
                ':jid' => $jobId,
                ':oid' => $currentJob['order_id'],
                ':prev' => $prevStatus,
                ':new' => $newStatus,
                ':uid' => $user['id'],
                ':rem' => $logRemark
            ]);

            // Sync parent order status based on all jobs of this order
            $orderId = $currentJob['order_id'];
            $allJobs = $this->db->query("SELECT production_status FROM `production_jobs` WHERE `order_id` = {$orderId}")->fetchAll(PDO::FETCH_COLUMN);

            $allDone = true;
            $anyInProd = false;
            foreach ($allJobs as $st) {
                if ($st !== 'Selesai' && $st !== 'Diserahkan') {
                    $allDone = false;
                }
                if ($st === 'Dalam Produksi') {
                    $anyInProd = true;
                }
            }

            if ($allDone && count($allJobs) > 0) {
                $this->db->exec("UPDATE `orders` SET `order_status` = 'Selesai' WHERE `id` = {$orderId} AND `order_status` NOT IN ('Diserahkan', 'Dibatalkan')");
            } elseif ($anyInProd) {
                $this->db->exec("UPDATE `orders` SET `order_status` = 'Dalam Produksi' WHERE `id` = {$orderId} AND `order_status` = 'Menunggu'");
            }

            $this->db->commit();
            set_flash('success', "Progres pekerjaan berhasil diperbarui ({$qtyCompleted}/{$targetQty} pcs) dan tercatat dalam riwayat log.");
            redirect("index.php?page=production_detail&id={$jobId}&return_url=" . urlencode($safeReturnUrl));

        } catch (Exception $e) {
            $this->db->rollBack();
            set_flash('error', "Gagal memperbarui progres: " . $e->getMessage());
            redirect("index.php?page=production_detail&id={$jobId}&return_url=" . urlencode($safeReturnUrl));
        }
    }

    public function assignWorker(): void {
        requireRole(['admin']);
        verify_csrf();

        $jobId = (int)($_POST['job_id'] ?? 0);
        $returnUrl = $_POST['return_url'] ?? ($_SESSION['production_return_url'][$jobId] ?? 'index.php?page=production');
        $safeReturnUrl = getSafeReturnUrl($returnUrl, 'index.php?page=production', [
            'page=production_assign_worker',
            "page=production_detail&id={$jobId}"
        ]);
        $_SESSION['production_return_url'][$jobId] = $safeReturnUrl;

        $workerId = !empty($_POST['worker_id']) ? (int)$_POST['worker_id'] : null;

        $job = $this->db->query("SELECT * FROM `production_jobs` WHERE id = {$jobId}")->fetch();
        if (!$job) {
            set_flash('error', 'Pekerjaan tidak ditemukan.');
            redirect('index.php?page=production');
        }

        $workerName = 'Belum Ditugaskan';
        if ($workerId) {
            $w = $this->db->query("SELECT name FROM `workers` WHERE id = {$workerId}")->fetch();
            if ($w) $workerName = $w['name'];
        }

        $newStatus = ($workerId && $job['production_status'] === 'Menunggu') ? 'Dikonfirmasi' : $job['production_status'];
        $stmt = $this->db->prepare("UPDATE `production_jobs` SET `worker_id` = :wid, `production_status` = :st WHERE `id` = :id");
        $stmt->execute([':wid' => $workerId, ':st' => $newStatus, ':id' => $jobId]);

        // Log assignment
        $logStmt = $this->db->prepare("
            INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
            VALUES (:jid, :oid, :prev, :new, :uid, :rem)
        ");
        $logStmt->execute([
            ':jid' => $jobId,
            ':oid' => $job['order_id'],
            ':prev' => $job['production_status'],
            ':new' => $newStatus,
            ':uid' => auth()['id'],
            ':rem' => "Penugasan pengrajin diatur ke: {$workerName}."
        ]);

        set_flash('success', "Pengrajin penanggung jawab berhasil dialokasikan ke {$workerName}.");
        redirect("index.php?page=production_detail&id={$jobId}&return_url=" . urlencode($safeReturnUrl));
    }

    public function delete(): void {
        requireRole(['admin']);
        verify_csrf();

        $jobId = (int)($_POST['id'] ?? 0);
        $stmt = $this->db->prepare("
            SELECT pj.*, o.order_number, o.paid_amount
            FROM `production_jobs` pj
            JOIN `orders` o ON pj.order_id = o.id
            WHERE pj.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $jobId]);
        $job = $stmt->fetch();

        if (!$job) {
            set_flash('error', 'Data pekerjaan produksi tidak ditemukan.');
            redirect('index.php?page=production');
        }

        $orderId = (int)$job['order_id'];
        $orderItemId = (int)$job['order_item_id'];

        try {
            $this->db->beginTransaction();

            // 1. Delete production logs & job (and wage data inside production_jobs)
            $this->db->prepare("DELETE FROM `production_logs` WHERE `production_job_id` = :jid")->execute([':jid' => $jobId]);
            $this->db->prepare("DELETE FROM `production_jobs` WHERE `id` = :jid")->execute([':jid' => $jobId]);

            // 2. Delete associated order_item
            $this->db->prepare("DELETE FROM `order_items` WHERE `id` = :oiid")->execute([':oiid' => $orderItemId]);

            // 3. Check if parent order has any remaining items
            $remStmt = $this->db->prepare("SELECT COUNT(*) FROM `order_items` WHERE `order_id` = :oid");
            $remStmt->execute([':oid' => $orderId]);
            $remainingItems = (int)$remStmt->fetchColumn();

            if ($remainingItems === 0) {
                $this->db->prepare("DELETE FROM `orders` WHERE `id` = :oid")->execute([':oid' => $orderId]);
                $msg = "Pekerjaan produksi & pesanan {$job['order_number']} beserta data upah borongan berhasil dihapus permanen.";
            } else {
                // Recalculate parent order total_amount & payment_status
                $sumStmt = $this->db->prepare("SELECT COALESCE(SUM(subtotal), 0) FROM `order_items` WHERE `order_id` = :oid");
                $sumStmt->execute([':oid' => $orderId]);
                $newTotal = (float)$sumStmt->fetchColumn();
                $paid = min((float)$job['paid_amount'], $newTotal);
                $payStatus = ($paid >= $newTotal && $newTotal > 0) ? 'Lunas' : (($paid > 0) ? 'DP' : 'Belum Bayar');

                $this->db->prepare("UPDATE `orders` SET `total_amount` = :tot, `paid_amount` = :paid, `payment_status` = :pst WHERE `id` = :oid")
                         ->execute([':tot' => $newTotal, ':paid' => $paid, ':pst' => $payStatus, ':oid' => $orderId]);
                $msg = "Item produksi dari pesanan {$job['order_number']} berhasil dihapus dan total pesanan telah disinkronkan.";
            }

            $this->db->commit();
            set_flash('success', $msg);
        } catch (Exception $e) {
            $this->db->rollBack();
            set_flash('error', "Gagal menghapus data produksi: " . $e->getMessage());
        }

        redirect('index.php?page=production');
    }
}
