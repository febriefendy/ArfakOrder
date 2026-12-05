<?php
// =====================================================================
// ProductController - CRUD Produk Tas Anyaman Jali & Kategori
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class ProductController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $search = trim($_GET['search'] ?? '');
        $categoryId = !empty($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        $page = max(1, (int)($_GET['p'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $params = [];
        $whereSql = "WHERE 1=1";
        if (!empty($search)) {
            $whereSql .= " AND (p.name LIKE :s1 OR p.code LIKE :s2 OR p.size LIKE :s3)";
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
            $params[':s3'] = "%{$search}%";
        }
        if ($categoryId > 0) {
            $whereSql .= " AND p.category_id = :cid";
            $params[':cid'] = $categoryId;
        }

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM `products` p {$whereSql}");
        $countStmt->execute($params);
        $totalRows = (int)$countStmt->fetchColumn();
        $totalPages = ceil($totalRows / $limit);

        $sql = "
            SELECT p.*, c.name as category_name
            FROM `products` p
            JOIN `categories` c ON p.category_id = c.id
            {$whereSql}
            ORDER BY p.id DESC
            LIMIT {$limit} OFFSET {$offset}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        // Get categories with product count for filter & category modal
        $categories = $this->db->query("
            SELECT c.*, COUNT(p.id) as product_count
            FROM `categories` c
            LEFT JOIN `products` p ON c.id = p.category_id
            GROUP BY c.id
            ORDER BY c.name ASC
        ")->fetchAll();

        $pageTitle = 'Katalog Produk';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/products/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function store(): void {
        requireRole(['admin']);
        verify_csrf();

        $name = trim($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $size = trim($_POST['size'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $wageRate = (float)($_POST['wage_rate'] ?? 0);
        $stockCapacity = (int)($_POST['stock_capacity'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if (empty($name) || $categoryId <= 0 || $price <= 0) {
            set_flash('error', 'Nama produk, kategori, dan harga jual wajib diisi dengan benar.');
            redirect('index.php?page=products');
        }

        // Auto-generate code e.g. PRD-JAL-007
        $lastId = (int)$this->db->query("SELECT MAX(id) FROM `products`")->fetchColumn();
        $code = 'PRD-JAL-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        // Handle image upload
        $imageName = $this->handleImageUpload($_FILES['image'] ?? null);

        $stmt = $this->db->prepare("
            INSERT INTO `products` (`category_id`, `code`, `name`, `size`, `description`, `price`, `wage_rate`, `stock_capacity`, `image`)
            VALUES (:category_id, :code, :name, :size, :description, :price, :wage_rate, :stock_capacity, :image)
        ");
        $stmt->execute([
            ':category_id' => $categoryId,
            ':code' => $code,
            ':name' => $name,
            ':size' => $size ?: null,
            ':description' => $description ?: null,
            ':price' => $price,
            ':wage_rate' => $wageRate,
            ':stock_capacity' => $stockCapacity,
            ':image' => $imageName
        ]);

        set_flash('success', "Produk '{$name}' ({$code}) berhasil ditambahkan ke katalog.");
        redirect('index.php?page=products');
    }

    public function update(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $size = trim($_POST['size'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $wageRate = (float)($_POST['wage_rate'] ?? 0);
        $stockCapacity = (int)($_POST['stock_capacity'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || empty($name) || $categoryId <= 0 || $price <= 0) {
            set_flash('error', 'Data produk tidak lengkap.');
            redirect('index.php?page=products');
        }

        // Fetch current product
        $curr = $this->db->query("SELECT image FROM `products` WHERE id = {$id}")->fetch();
        $imageName = $curr['image'] ?? null;

        // Check if new image uploaded
        if (!empty($_FILES['image']['name'])) {
            $newImage = $this->handleImageUpload($_FILES['image']);
            if ($newImage) {
                // Delete old image if exists
                if ($imageName && file_exists(UPLOAD_DIR . $imageName)) {
                    @unlink(UPLOAD_DIR . $imageName);
                }
                $imageName = $newImage;
            }
        }

        $stmt = $this->db->prepare("
            UPDATE `products`
            SET `category_id` = :category_id, `name` = :name, `size` = :size, 
                `description` = :description, `price` = :price, `wage_rate` = :wage_rate, 
                `stock_capacity` = :stock_capacity, `image` = :image
            WHERE `id` = :id
        ");
        $stmt->execute([
            ':category_id' => $categoryId,
            ':name' => $name,
            ':size' => $size ?: null,
            ':description' => $description ?: null,
            ':price' => $price,
            ':wage_rate' => $wageRate,
            ':stock_capacity' => $stockCapacity,
            ':image' => $imageName,
            ':id' => $id
        ]);

        set_flash('success', "Data produk '{$name}' berhasil diperbarui.");
        redirect('index.php?page=products');
    }

    public function delete(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        // Check if product used in any order items
        $orderCount = (int)$this->db->query("SELECT COUNT(*) FROM `order_items` WHERE `product_id` = {$id}")->fetchColumn();
        if ($orderCount > 0) {
            set_flash('error', "Produk tidak dapat dihapus karena sudah tercatat dalam {$orderCount} item pesanan.");
            redirect('index.php?page=products');
        }

        $curr = $this->db->query("SELECT image FROM `products` WHERE id = {$id}")->fetch();
        if ($curr && !empty($curr['image']) && file_exists(UPLOAD_DIR . $curr['image'])) {
            @unlink(UPLOAD_DIR . $curr['image']);
        }

        $stmt = $this->db->prepare("DELETE FROM `products` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);

        set_flash('success', 'Produk berhasil dihapus dari katalog.');
        redirect('index.php?page=products');
    }

    // --- CATEGORIES (Terintegrasi ke dalam Katalog Produk Jali) ---

    public function categories(): void {
        redirect('index.php?page=products');
    }

    public function categoryStore(): void {
        requireRole(['admin']);
        verify_csrf();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            set_flash('error', 'Nama kategori produk jali wajib diisi.');
            redirect('index.php?page=products');
        }

        $stmt = $this->db->prepare("INSERT INTO `categories` (`name`, `description`) VALUES (:name, :desc)");
        $stmt->execute([':name' => $name, ':desc' => $description ?: null]);

        set_flash('success', "Kategori Produk Jali '{$name}' berhasil ditambahkan.");
        redirect('index.php?page=products');
    }

    public function categoryUpdate(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || empty($name)) {
            set_flash('error', 'Data kategori produk jali tidak lengkap.');
            redirect('index.php?page=products');
        }

        $stmt = $this->db->prepare("UPDATE `categories` SET `name` = :name, `description` = :desc WHERE `id` = :id");
        $stmt->execute([':name' => $name, ':desc' => $description ?: null, ':id' => $id]);

        set_flash('success', 'Kategori Produk Jali berhasil diperbarui.');
        redirect('index.php?page=products');
    }

    public function categoryDelete(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $productCount = (int)$this->db->query("SELECT COUNT(*) FROM `products` WHERE `category_id` = {$id}")->fetchColumn();

        if ($productCount > 0) {
            set_flash('error', "Kategori Produk Jali tidak dapat dihapus karena masih menaungi {$productCount} produk aktif.");
            redirect('index.php?page=products');
        }

        $stmt = $this->db->prepare("DELETE FROM `categories` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);

        set_flash('success', 'Kategori Produk Jali berhasil dihapus.');
        redirect('index.php?page=products');
    }

    // Helper: Handle Image Upload safely
    private function handleImageUpload(?array $file): ?string {
        if (!$file || empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        // Validate size
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            set_flash('error', 'Ukuran foto produk maksimal adalah 2 MB.');
            return null;
        }

        // Validate MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
            set_flash('error', 'Format foto tidak valid. Gunakan file JPG, PNG, atau WEBP.');
            return null;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = 'prod_' . bin2hex(random_bytes(8)) . '.' . strtolower($extension);
        $targetPath = UPLOAD_DIR . $newFilename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $newFilename;
        }

        return null;
    }
}
