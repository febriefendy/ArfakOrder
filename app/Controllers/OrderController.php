<?php
// =====================================================================
// OrderController - Multi-item Order Management, Automation & Invoice
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class OrderController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        requireRole(['admin', 'pemilik']);

        $search = trim($_GET['search'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $payment = trim($_GET['payment'] ?? '');
        $page = max(1, (int)($_GET['p'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $params = [];
        $whereSql = "WHERE 1=1";

        if (!empty($search)) {
            $whereSql .= " AND (o.order_number LIKE :s1 OR c.name LIKE :s2 OR c.phone LIKE :s3)";
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
            $params[':s3'] = "%{$search}%";
        }
        if (!empty($status)) {
            $whereSql .= " AND o.order_status = :st";
            $params[':st'] = $status;
        }
        if (!empty($payment)) {
            $whereSql .= " AND o.payment_status = :pm";
            $params[':pm'] = $payment;
        }

        $countStmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM `orders` o 
            JOIN `customers` c ON o.customer_id = c.id 
            {$whereSql}
        ");
        $countStmt->execute($params);
        $totalRows = (int)$countStmt->fetchColumn();
        $totalPages = ceil($totalRows / $limit);

        $sql = "
            SELECT o.*, c.name as customer_name, c.phone as customer_phone, c.city as customer_city,
                   COUNT(oi.id) as item_count,
                   SUM(oi.quantity) as total_qty
            FROM `orders` o
            JOIN `customers` c ON o.customer_id = c.id
            LEFT JOIN `order_items` oi ON o.id = oi.order_id
            {$whereSql}
            GROUP BY o.id
            ORDER BY o.id DESC
            LIMIT {$limit} OFFSET {$offset}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();

        $pageTitle = 'Manajemen Pesanan';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/orders/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function create(): void {
        requireRole(['admin']);
        $preselectedCustomer = (int)($_GET['customer_id'] ?? 0);
        $customers = $this->db->query("SELECT id, code, name, phone, city FROM `customers` ORDER BY name ASC")->fetchAll();
        $products = $this->db->query("SELECT id, code, name, size, price, wage_rate FROM `products` ORDER BY name ASC")->fetchAll();
        $workers = $this->db->query("SELECT id, code, name, skill_specialty FROM `workers` WHERE status = 'aktif' ORDER BY name ASC")->fetchAll();

        // Generate preliminary auto order number
        $dateStr = date('Ymd');
        $countToday = (int)$this->db->query("SELECT COUNT(*) FROM `orders` WHERE order_number LIKE 'ORD-{$dateStr}-%'")->fetchColumn();
        $autoOrderNumber = 'ORD-' . $dateStr . '-' . str_pad($countToday + 1, 4, '0', STR_PAD_LEFT);

        $pageTitle = 'Buat Pesanan Baru';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/orders/create.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function store(): void {
        requireRole(['admin']);
        verify_csrf();

        $customerId = (int)($_POST['customer_id'] ?? 0);
        $orderDate = $_POST['order_date'] ?? date('Y-m-d');
        $deadlineDate = $_POST['deadline_date'] ?? date('Y-m-d', strtotime('+7 days'));
        $paidAmount = (float)($_POST['paid_amount'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');
        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $customNotes = $_POST['custom_notes'] ?? [];
        $workerIds = $_POST['worker_id'] ?? [];

        if ($customerId <= 0 || empty($productIds)) {
            set_flash('error', 'Pilih pelanggan dan minimal satu produk pesanan.');
            redirect('index.php?page=orders_create');
        }

        $customer = $this->db->query("SELECT id FROM `customers` WHERE id = {$customerId}")->fetch();
        if (!$customer) {
            set_flash('error', 'Pelanggan tidak valid.');
            redirect('index.php?page=orders_create');
        }

        // Generate atomic order number
        $dateStr = str_replace('-', '', $orderDate);
        $countDay = (int)$this->db->query("SELECT COUNT(*) FROM `orders` WHERE order_number LIKE 'ORD-{$dateStr}-%'")->fetchColumn();
        $orderNumber = 'ORD-' . $dateStr . '-' . str_pad($countDay + 1, 4, '0', STR_PAD_LEFT);

        try {
            $this->db->beginTransaction();

            // Calculate total amount from validated products
            $totalAmount = 0.0;
            $itemsData = [];

            foreach ($productIds as $idx => $pId) {
                $pId = (int)$pId;
                $qty = max(1, (int)($quantities[$idx] ?? 1));
                if ($pId <= 0) continue;

                $prod = $this->db->query("SELECT price, wage_rate FROM `products` WHERE id = {$pId}")->fetch();
                if (!$prod) continue;

                $unitPrice = (float)$prod['price'];
                $subtotal = $unitPrice * $qty;
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'product_id' => $pId,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'custom_notes' => trim($customNotes[$idx] ?? ''),
                    'wage_rate' => (float)$prod['wage_rate'],
                    'assigned_worker_id' => !empty($workerIds[$idx]) ? (int)$workerIds[$idx] : null
                ];
            }

            if (empty($itemsData)) {
                throw new Exception("Tidak ada item produk valid yang dipilih.");
            }

            // Determine validated payment status
            if ($paidAmount >= $totalAmount && $totalAmount > 0) {
                $paymentStatus = 'Lunas';
                $paidAmount = $totalAmount;
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'DP';
            } else {
                $paymentStatus = 'Belum Bayar';
                $paidAmount = 0.0;
            }

            // Order status default
            $orderStatus = ($paidAmount > 0) ? 'Dikonfirmasi' : 'Menunggu';

            // Insert into orders
            $orderStmt = $this->db->prepare("
                INSERT INTO `orders` 
                (`order_number`, `customer_id`, `order_date`, `deadline_date`, `total_amount`, `paid_amount`, `payment_status`, `order_status`, `notes`, `created_by`)
                VALUES (:order_num, :customer_id, :order_date, :deadline_date, :total, :paid, :pay_status, :ord_status, :notes, :created_by)
            ");
            $orderStmt->execute([
                ':order_num' => $orderNumber,
                ':customer_id' => $customerId,
                ':order_date' => $orderDate,
                ':deadline_date' => $deadlineDate,
                ':total' => $totalAmount,
                ':paid' => $paidAmount,
                ':pay_status' => $paymentStatus,
                ':ord_status' => $orderStatus,
                ':notes' => $notes ?: null,
                ':created_by' => auth()['id']
            ]);

            $orderId = (int)$this->db->lastInsertId();

            // Insert order items & create corresponding production jobs
            $itemStmt = $this->db->prepare("
                INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `custom_notes`)
                VALUES (:order_id, :product_id, :quantity, :unit_price, :subtotal, :custom_notes)
            ");

            $jobStmt = $this->db->prepare("
                INSERT INTO `production_jobs` 
                (`order_id`, `order_item_id`, `worker_id`, `quantity_target`, `quantity_completed`, `target_date`, `production_status`, `wage_per_unit`, `total_wage`, `wage_payment_status`, `notes`)
                VALUES (:order_id, :item_id, :worker_id, :target, 0, :target_date, :status, :wage_unit, :total_wage, 'Belum Dibayar', :notes)
            ");

            $logStmt = $this->db->prepare("
                INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
                VALUES (:job_id, :order_id, NULL, :status, :user_id, :remarks)
            ");

            foreach ($itemsData as $item) {
                $itemStmt->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $item['product_id'],
                    ':quantity' => $item['quantity'],
                    ':unit_price' => $item['unit_price'],
                    ':subtotal' => $item['subtotal'],
                    ':custom_notes' => $item['custom_notes'] ?: null
                ]);
                $itemId = (int)$this->db->lastInsertId();

                $totalJobWage = $item['quantity'] * $item['wage_rate'];
                $jobStatus = $item['assigned_worker_id'] ? 'Dikonfirmasi' : 'Menunggu';

                $jobStmt->execute([
                    ':order_id' => $orderId,
                    ':item_id' => $itemId,
                    ':worker_id' => $item['assigned_worker_id'],
                    ':target' => $item['quantity'],
                    ':target_date' => $deadlineDate,
                    ':status' => $jobStatus,
                    ':wage_unit' => $item['wage_rate'],
                    ':total_wage' => $totalJobWage,
                    ':notes' => $item['custom_notes'] ?: null
                ]);
                $jobId = (int)$this->db->lastInsertId();

                $logRemark = "Pesanan {$orderNumber} dibuat. Target pengerjaan: {$item['quantity']} pcs.";
                if ($item['assigned_worker_id']) {
                    $logRemark .= " Ditugaskan ke pengrajin.";
                }
                $logStmt->execute([
                    ':job_id' => $jobId,
                    ':order_id' => $orderId,
                    ':status' => $jobStatus,
                    ':user_id' => auth()['id'],
                    ':remarks' => $logRemark
                ]);
            }

            $this->db->commit();
            set_flash('success', "Pesanan baru {$orderNumber} berhasil dibuat dan dialokasikan ke antrean produksi.");
            redirect("index.php?page=orders_detail&id={$orderId}");

        } catch (Exception $e) {
            $this->db->rollBack();
            set_flash('error', "Gagal menyimpan pesanan: " . $e->getMessage());
            redirect('index.php?page=orders_create');
        }
    }

    public function detail(): void {
        requireRole(['admin', 'pemilik']);
        $id = (int)($_GET['id'] ?? 0);

        $orderStmt = $this->db->prepare("
            SELECT o.*, c.name as customer_name, c.phone as customer_phone, 
                   c.email as customer_email, c.city as customer_city, c.address as customer_address,
                   u.name as creator_name
            FROM `orders` o
            JOIN `customers` c ON o.customer_id = c.id
            LEFT JOIN `users` u ON o.created_by = u.id
            WHERE o.id = :id
            LIMIT 1
        ");
        $orderStmt->execute([':id' => $id]);
        $order = $orderStmt->fetch();

        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('index.php?page=orders');
        }

        // Fetch Order Items & Production Jobs
        $itemsStmt = $this->db->prepare("
            SELECT oi.*, p.name as product_name, p.code as product_code, p.size as product_size, p.image as product_image,
                   pj.id as job_id, pj.production_status, pj.quantity_completed, pj.worker_id, pj.total_wage,
                   w.name as worker_name, w.phone as worker_phone
            FROM `order_items` oi
            JOIN `products` p ON oi.product_id = p.id
            LEFT JOIN `production_jobs` pj ON oi.id = pj.order_item_id
            LEFT JOIN `workers` w ON pj.worker_id = w.id
            WHERE oi.order_id = :oid
            ORDER BY oi.id ASC
        ");
        $itemsStmt->execute([':oid' => $id]);
        $items = $itemsStmt->fetchAll();

        // Fetch Production Logs
        $logsStmt = $this->db->prepare("
            SELECT pl.*, u.name as user_name, p.name as product_name
            FROM `production_logs` pl
            LEFT JOIN `users` u ON pl.changed_by_user_id = u.id
            LEFT JOIN `production_jobs` pj ON pl.production_job_id = pj.id
            LEFT JOIN `order_items` oi ON pj.order_item_id = oi.id
            LEFT JOIN `products` p ON oi.product_id = p.id
            WHERE pl.order_id = :oid
            ORDER BY pl.id DESC
        ");
        $logsStmt->execute([':oid' => $id]);
        $logs = $logsStmt->fetchAll();

        // Resolve return_url
        $defaultReturn = 'index.php?page=orders';
        $disallowed = [
            'page=orders_detail',
            'page=orders_update',
            'page=orders_cancel'
        ];
        $candidateReturn = null;
        if (!empty($_GET['return_url'])) {
            $candidateReturn = $_GET['return_url'];
        } elseif (!empty($_SERVER['HTTP_REFERER'])) {
            $candidateReturn = $_SERVER['HTTP_REFERER'];
        } elseif (!empty($_SESSION['orders_return_url'][$id])) {
            $candidateReturn = $_SESSION['orders_return_url'][$id];
        }

        $returnUrl = getSafeReturnUrl($candidateReturn, $defaultReturn, $disallowed);
        $_SESSION['orders_return_url'][$id] = $returnUrl;

        $pageTitle = 'Detail & Kelola Pesanan: ' . $order['order_number'];
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/orders/detail.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        // Unified workflow: redirect seamlessly to orders_detail
        redirect("index.php?page=orders_detail&id={$id}");
    }

    public function update(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $returnUrl = $_POST['return_url'] ?? ($_SESSION['orders_return_url'][$id] ?? 'index.php?page=orders');
        $safeReturnUrl = getSafeReturnUrl($returnUrl, 'index.php?page=orders', [
            'page=orders_update',
            'page=orders_cancel',
            "page=orders_detail&id={$id}"
        ]);
        $_SESSION['orders_return_url'][$id] = $safeReturnUrl;

        $deadlineDate = $_POST['deadline_date'] ?? '';
        $paidAmount = (float)($_POST['paid_amount'] ?? 0);
        $orderStatus = $_POST['order_status'] ?? 'Menunggu';
        $notes = trim($_POST['notes'] ?? '');
        $itemQuantities = $_POST['item_qty'] ?? [];
        $itemNotes = $_POST['item_notes'] ?? [];

        $order = $this->db->query("SELECT * FROM `orders` WHERE id = {$id}")->fetch();
        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('index.php?page=orders');
        }

        $prevStatus = $order['order_status'];

        try {
            $this->db->beginTransaction();

            // Update item quantities & notes if provided
            $totalAmount = (float)$order['total_amount'];
            if (!empty($itemQuantities) && is_array($itemQuantities)) {
                $calcTotal = 0.0;
                foreach ($itemQuantities as $itemId => $qty) {
                    $itemId = (int)$itemId;
                    $qty = max(1, (int)$qty);
                    $cNotes = isset($itemNotes[$itemId]) ? trim($itemNotes[$itemId]) : null;

                    $itStmt = $this->db->prepare("SELECT unit_price FROM `order_items` WHERE id = :iid AND order_id = :oid LIMIT 1");
                    $itStmt->execute([':iid' => $itemId, ':oid' => $id]);
                    $unitPrice = (float)$itStmt->fetchColumn();

                    $subtotal = $qty * $unitPrice;
                    $calcTotal += $subtotal;

                    $upItem = $this->db->prepare("UPDATE `order_items` SET `quantity` = :qty, `subtotal` = :sub, `custom_notes` = :cn WHERE id = :iid");
                    $upItem->execute([':qty' => $qty, ':sub' => $subtotal, ':cn' => $cNotes, ':iid' => $itemId]);

                    // Sync production job target
                    $this->db->prepare("UPDATE `production_jobs` SET `quantity_target` = :tgt WHERE order_item_id = :iid")->execute([':tgt' => $qty, ':iid' => $itemId]);
                }

                $this->db->prepare("UPDATE `orders` SET `total_amount` = :tot WHERE id = :id")->execute([':tot' => $calcTotal, ':id' => $id]);
                $totalAmount = $calcTotal;
            }

            // Synchronize payment status accurately
            $paidAmount = max(0, min($paidAmount, $totalAmount));
            if ($paidAmount >= $totalAmount && $totalAmount > 0) {
                $paymentStatus = 'Lunas';
            } elseif ($paidAmount > 0) {
                $paymentStatus = 'DP';
            } else {
                $paymentStatus = 'Belum Bayar';
            }

            $stmt = $this->db->prepare("
                UPDATE `orders`
                SET `deadline_date` = :deadline, `paid_amount` = :paid, `payment_status` = :payment,
                    `order_status` = :order_status, `notes` = :notes
                WHERE `id` = :id
            ");
            $stmt->execute([
                ':deadline' => $deadlineDate ?: $order['deadline_date'],
                ':paid' => $paidAmount,
                ':payment' => $paymentStatus,
                ':order_status' => $orderStatus,
                ':notes' => $notes ?: null,
                ':id' => $id
            ]);

            // If order status changed to 'Dibatalkan', cascade cancel production jobs and log without deleting records
            if ($orderStatus === 'Dibatalkan' && $prevStatus !== 'Dibatalkan') {
                $this->db->exec("UPDATE `production_jobs` SET `production_status` = 'Dibatalkan' WHERE `order_id` = {$id}");

                // Find jobs for this order to record log
                $jobs = $this->db->query("SELECT id FROM `production_jobs` WHERE `order_id` = {$id}")->fetchAll();
                $logStmt = $this->db->prepare("
                    INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
                    VALUES (:jid, :oid, :prev, 'Dibatalkan', :uid, :rem)
                ");
                foreach ($jobs as $j) {
                    $logStmt->execute([
                        ':jid' => $j['id'],
                        ':oid' => $id,
                        ':prev' => $prevStatus,
                        ':uid' => auth()['id'],
                        ':rem' => "Pesanan {$order['order_number']} dibatalkan. Riwayat transaksi tetap diarsipkan."
                    ]);
                }
            }

            $this->db->commit();
            set_flash('success', "Pesanan {$order['order_number']} berhasil diperbarui.");
            redirect("index.php?page=orders_detail&id={$id}&return_url=" . urlencode($safeReturnUrl));

        } catch (Exception $e) {
            $this->db->rollBack();
            set_flash('error', "Gagal memperbarui pesanan: " . $e->getMessage());
            redirect("index.php?page=orders_detail&id={$id}&return_url=" . urlencode($safeReturnUrl));
        }
    }

    public function cancel(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $returnUrl = $_POST['return_url'] ?? ($_SESSION['orders_return_url'][$id] ?? 'index.php?page=orders');
        $safeReturnUrl = getSafeReturnUrl($returnUrl, 'index.php?page=orders', [
            'page=orders_update',
            'page=orders_cancel',
            "page=orders_detail&id={$id}"
        ]);
        $_SESSION['orders_return_url'][$id] = $safeReturnUrl;

        $order = $this->db->query("SELECT * FROM `orders` WHERE id = {$id}")->fetch();

        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('index.php?page=orders');
        }

        try {
            $this->db->beginTransaction();

            $prevStatus = $order['order_status'];
            $this->db->exec("UPDATE `orders` SET `order_status` = 'Dibatalkan' WHERE `id` = {$id}");
            $this->db->exec("UPDATE `production_jobs` SET `production_status` = 'Dibatalkan' WHERE `order_id` = {$id}");

            $jobs = $this->db->query("SELECT id FROM `production_jobs` WHERE `order_id` = {$id}")->fetchAll();
            $logStmt = $this->db->prepare("
                INSERT INTO `production_logs` (`production_job_id`, `order_id`, `previous_status`, `new_status`, `changed_by_user_id`, `remarks`)
                VALUES (:jid, :oid, :prev, 'Dibatalkan', :uid, :rem)
            ");
            foreach ($jobs as $j) {
                $logStmt->execute([
                    ':jid' => $j['id'],
                    ':oid' => $id,
                    ':prev' => $prevStatus,
                    ':uid' => auth()['id'],
                    ':rem' => "Pesanan {$order['order_number']} dibatalkan oleh Admin. Seluruh riwayat transaksi tetap tersimpan."
                ]);
            }

            $this->db->commit();
            set_flash('warning', "Pesanan {$order['order_number']} telah dibatalkan. Riwayat data tetap tersimpan di sistem.");
            redirect("index.php?page=orders_detail&id={$id}&return_url=" . urlencode($safeReturnUrl));

        } catch (Exception $e) {
            $this->db->rollBack();
            set_flash('error', "Gagal membatalkan pesanan: " . $e->getMessage());
            redirect("index.php?page=orders_detail&id={$id}&return_url=" . urlencode($safeReturnUrl));
        }
    }

    public function delete(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $order = $this->db->query("SELECT * FROM `orders` WHERE id = {$id}")->fetch();

        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('index.php?page=orders');
        }

        // Prevent deleting order if payments made or production completed pieces exist
        if ((float)$order['paid_amount'] > 0) {
            set_flash('error', "Pesanan {$order['order_number']} tidak dapat dihapus karena memiliki riwayat pembayaran masuk (Rp " . number_format($order['paid_amount'], 0, ',', '.') . "). Silakan gunakan status 'Dibatalkan' untuk menjaga validitas pembukuan.");
            redirect("index.php?page=orders_detail&id={$id}");
        }

        $completedPcs = (int)$this->db->query("SELECT COALESCE(SUM(quantity_completed), 0) FROM `production_jobs` WHERE order_id = {$id}")->fetchColumn();
        if ($completedPcs > 0) {
            set_flash('error', "Pesanan {$order['order_number']} tidak dapat dihapus karena telah memiliki hasil pengerjaan produksi ({$completedPcs} pcs). Gunakan opsi 'Batalkan' agar riwayat kerja pengrajin tetap tercatat.");
            redirect("index.php?page=orders_detail&id={$id}");
        }

        $stmt = $this->db->prepare("DELETE FROM `orders` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);
        set_flash('success', "Pesanan baru {$order['order_number']} berhasil dihapus.");
        redirect('index.php?page=orders');
    }

    public function invoice(): void {
        requireRole(['admin', 'pemilik']);
        $id = (int)($_GET['id'] ?? 0);

        $orderStmt = $this->db->prepare("
            SELECT o.*, c.name as customer_name, c.phone as customer_phone, c.address as customer_address, c.city as customer_city,
                   u.name as creator_name
            FROM `orders` o
            JOIN `customers` c ON o.customer_id = c.id
            LEFT JOIN `users` u ON o.created_by = u.id
            WHERE o.id = :id
            LIMIT 1
        ");
        $orderStmt->execute([':id' => $id]);
        $order = $orderStmt->fetch();

        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('index.php?page=orders');
        }

        $itemsStmt = $this->db->prepare("
            SELECT oi.*, p.name as product_name, p.code as product_code, p.size as product_size
            FROM `order_items` oi
            JOIN `products` p ON oi.product_id = p.id
            WHERE oi.order_id = :oid
        ");
        $itemsStmt->execute([':oid' => $id]);
        $items = $itemsStmt->fetchAll();

        // Printable standalone invoice page
        require_once BASE_PATH . '/views/orders/invoice.php';
    }
}
