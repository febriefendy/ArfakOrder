<?php
// =====================================================================
// CustomerController - CRUD Pelanggan UMKM Arfak Craft
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class CustomerController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        requireRole(['admin', 'pemilik']);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['p'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $params = [];
        $whereSql = "WHERE 1=1";
        if (!empty($search)) {
            $whereSql .= " AND (c.name LIKE :s1 OR c.phone LIKE :s2 OR c.city LIKE :s3 OR c.code LIKE :s4 OR c.address LIKE :s5 OR c.rt_rw LIKE :s6 OR c.subdistrict LIKE :s7)";
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
            $params[':s3'] = "%{$search}%";
            $params[':s4'] = "%{$search}%";
            $params[':s5'] = "%{$search}%";
            $params[':s6'] = "%{$search}%";
            $params[':s7'] = "%{$search}%";
        }

        // Total count for pagination
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM `customers` c {$whereSql}");
        $countStmt->execute($params);
        $totalRows = (int)$countStmt->fetchColumn();
        $totalPages = ceil($totalRows / $limit);

        // Fetch customers with total orders count
        $sql = "
            SELECT c.*, 
                   COUNT(o.id) as total_orders, 
                   COALESCE(SUM(o.total_amount), 0) as total_spent
            FROM `customers` c
            LEFT JOIN `orders` o ON c.id = o.customer_id
            {$whereSql}
            GROUP BY c.id
            ORDER BY c.id DESC
            LIMIT {$limit} OFFSET {$offset}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $customers = $stmt->fetchAll();

        // Fetch orders and items for modal preview
        $customerIds = array_column($customers, 'id');
        $customerOrders = [];
        if (!empty($customerIds)) {
            $inClause = implode(',', array_map('intval', $customerIds));
            $ordersSql = "
                SELECT o.id, o.order_number, o.customer_id, o.order_date, o.deadline_date, 
                       o.total_amount, o.paid_amount, o.payment_status, o.order_status,
                       GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ' pcs)') SEPARATOR ', ') as item_summary,
                       SUM(oi.quantity) as total_qty
                FROM `orders` o
                LEFT JOIN `order_items` oi ON o.id = oi.order_id
                LEFT JOIN `products` p ON oi.product_id = p.id
                WHERE o.customer_id IN ({$inClause})
                GROUP BY o.id
                ORDER BY o.id DESC
            ";
            $rawOrders = $this->db->query($ordersSql)->fetchAll();
            foreach ($rawOrders as $ro) {
                $customerOrders[$ro['customer_id']][] = $ro;
            }
        }

        $pageTitle = 'Manajemen Pelanggan';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/customers/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function detail(): void {
        requireRole(['admin', 'pemilik']);
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $this->db->prepare("SELECT * FROM `customers` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $customer = $stmt->fetch();

        if (!$customer) {
            set_flash('error', 'Data pelanggan tidak ditemukan.');
            redirect('index.php?page=customers');
        }

        // Get orders history
        $ordersStmt = $this->db->prepare("
            SELECT o.*, COUNT(oi.id) as item_count 
            FROM `orders` o 
            LEFT JOIN `order_items` oi ON o.id = oi.order_id 
            WHERE o.customer_id = :cid 
            GROUP BY o.id 
            ORDER BY o.id DESC
        ");
        $ordersStmt->execute([':cid' => $id]);
        $orders = $ordersStmt->fetchAll();

        $pageTitle = 'Detail Pelanggan: ' . $customer['name'];
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/customers/detail.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function store(): void {
        requireRole(['admin']);
        verify_csrf();

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $rtRw = trim($_POST['rt_rw'] ?? '');
        $subdistrict = trim($_POST['subdistrict'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (empty($name) || empty($phone)) {
            set_flash('error', 'Nama pelanggan dan nomor telepon wajib diisi.');
            redirect('index.php?page=customers');
        }

        // Generate automatic customer code (e.g. CST-005)
        $lastId = (int)$this->db->query("SELECT MAX(id) FROM `customers`")->fetchColumn();
        $code = 'CST-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $stmt = $this->db->prepare("
            INSERT INTO `customers` (`code`, `name`, `phone`, `email`, `address`, `rt_rw`, `subdistrict`, `city`, `notes`)
            VALUES (:code, :name, :phone, :email, :address, :rt_rw, :subdistrict, :city, :notes)
        ");
        $stmt->execute([
            ':code' => $code,
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email ?: null,
            ':address' => $address ?: null,
            ':rt_rw' => $rtRw ?: null,
            ':subdistrict' => $subdistrict ?: null,
            ':city' => $city ?: 'Kab. Pamekasan',
            ':notes' => $notes ?: null
        ]);

        set_flash('success', "Pelanggan '{$name}' ({$code}) berhasil ditambahkan.");
        redirect('index.php?page=customers');
    }

    public function update(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $rtRw = trim($_POST['rt_rw'] ?? '');
        $subdistrict = trim($_POST['subdistrict'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if ($id <= 0 || empty($name) || empty($phone)) {
            set_flash('error', 'Data pelanggan tidak lengkap.');
            redirect('index.php?page=customers');
        }

        $stmt = $this->db->prepare("
            UPDATE `customers`
            SET `name` = :name, `phone` = :phone, `email` = :email, 
                `address` = :address, `rt_rw` = :rt_rw, `subdistrict` = :subdistrict, `city` = :city, `notes` = :notes
            WHERE `id` = :id
        ");
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email ?: null,
            ':address' => $address ?: null,
            ':rt_rw' => $rtRw ?: null,
            ':subdistrict' => $subdistrict ?: null,
            ':city' => $city ?: null,
            ':notes' => $notes ?: null,
            ':id' => $id
        ]);

        set_flash('success', "Data pelanggan berhasil diperbarui.");
        redirect('index.php?page=customers');
    }

    public function delete(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        // Check if customer has any orders
        $orderCount = (int)$this->db->query("SELECT COUNT(*) FROM `orders` WHERE `customer_id` = {$id}")->fetchColumn();
        if ($orderCount > 0) {
            set_flash('error', "Pelanggan tidak dapat dihapus karena memiliki riwayat {$orderCount} pesanan di sistem.");
            redirect('index.php?page=customers');
        }

        $stmt = $this->db->prepare("DELETE FROM `customers` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);

        set_flash('success', 'Data pelanggan berhasil dihapus.');
        redirect('index.php?page=customers');
    }
}
