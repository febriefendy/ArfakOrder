<?php
// =====================================================================
// UserController - Manage System Users (Admin Role Only)
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class UserController {
    private PDO $db;

    public function __construct() {
        requireRole('admin');
        $this->db = Database::getConnection();
    }

    public function index(): void {
        $stmt = $this->db->query("
            SELECT u.*, w.name as worker_name 
            FROM `users` u 
            LEFT JOIN `workers` w ON u.worker_id = w.id 
            ORDER BY u.id ASC
        ");
        $users = $stmt->fetchAll();

        // Get workers for assignment
        $workers = $this->db->query("SELECT id, name, code FROM `workers` WHERE status = 'aktif' ORDER BY name ASC")->fetchAll();

        $pageTitle = 'Manajemen Pengguna';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/users/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function store(): void {
        verify_csrf();

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? 'pengrajin';
        $workerId = !empty($_POST['worker_id']) ? (int)$_POST['worker_id'] : null;
        $phone = trim($_POST['phone'] ?? '');

        if (empty($name) || empty($username) || empty($password)) {
            set_flash('error', 'Nama, username, dan password wajib diisi.');
            redirect('index.php?page=users');
        }

        // Check unique username
        $check = $this->db->prepare("SELECT id FROM `users` WHERE `username` = :username");
        $check->execute([':username' => $username]);
        if ($check->fetch()) {
            set_flash('error', 'Username sudah digunakan, silakan pilih username lain.');
            redirect('index.php?page=users');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("
            INSERT INTO `users` (`name`, `username`, `email`, `password`, `role`, `worker_id`, `phone`, `is_active`)
            VALUES (:name, :username, :email, :password, :role, :worker_id, :phone, 1)
        ");
        $stmt->execute([
            ':name' => $name,
            ':username' => $username,
            ':email' => $email ?: null,
            ':password' => $hash,
            ':role' => $role,
            ':worker_id' => $workerId,
            ':phone' => $phone ?: null
        ]);

        set_flash('success', "Pengguna '{$username}' berhasil ditambahkan.");
        redirect('index.php?page=users');
    }

    public function update(): void {
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'pengrajin';
        $workerId = !empty($_POST['worker_id']) ? (int)$_POST['worker_id'] : null;
        $phone = trim($_POST['phone'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $password = trim($_POST['password'] ?? '');

        if ($id <= 0 || empty($name)) {
            set_flash('error', 'Data tidak valid.');
            redirect('index.php?page=users');
        }

        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("
                UPDATE `users` 
                SET `name` = :name, `email` = :email, `role` = :role, `worker_id` = :worker_id, 
                    `phone` = :phone, `is_active` = :is_active, `password` = :password
                WHERE `id` = :id
            ");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email ?: null,
                ':role' => $role,
                ':worker_id' => $workerId,
                ':phone' => $phone ?: null,
                ':is_active' => $isActive,
                ':password' => $hash,
                ':id' => $id
            ]);
        } else {
            $stmt = $this->db->prepare("
                UPDATE `users` 
                SET `name` = :name, `email` = :email, `role` = :role, `worker_id` = :worker_id, 
                    `phone` = :phone, `is_active` = :is_active
                WHERE `id` = :id
            ");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email ?: null,
                ':role' => $role,
                ':worker_id' => $workerId,
                ':phone' => $phone ?: null,
                ':is_active' => $isActive,
                ':id' => $id
            ]);
        }

        set_flash('success', "Data pengguna berhasil diperbarui.");
        redirect('index.php?page=users');
    }

    public function delete(): void {
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);

        if ($id === auth()['id']) {
            set_flash('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
            redirect('index.php?page=users');
        }

        $stmt = $this->db->prepare("DELETE FROM `users` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);

        set_flash('success', 'Pengguna berhasil dihapus.');
        redirect('index.php?page=users');
    }
}
