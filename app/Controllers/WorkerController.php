<?php
// =====================================================================
// WorkerController - CRUD Data Pengrajin Temor Leke & Klampar
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class WorkerController {
    private PDO $db;

    public function __construct() {
        requireAuth();
        $this->db = Database::getConnection();
    }

    public function index(): void {
        requireRole(['admin']);

        $search = trim($_GET['search'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $params = [];
        $whereSql = "WHERE 1=1";

        if (!empty($search)) {
            $whereSql .= " AND (w.name LIKE :s1 OR w.code LIKE :s2 OR w.skill_specialty LIKE :s3 OR w.phone LIKE :s4)";
            $params[':s1'] = "%{$search}%";
            $params[':s2'] = "%{$search}%";
            $params[':s3'] = "%{$search}%";
            $params[':s4'] = "%{$search}%";
        }

        if (!empty($status)) {
            $whereSql .= " AND w.status = :st";
            $params[':st'] = $status;
        }

        $sql = "
            SELECT w.*, 
                   COUNT(pj.id) as total_jobs,
                   SUM(CASE WHEN pj.production_status IN ('Dikonfirmasi', 'Dalam Produksi') THEN 1 ELSE 0 END) as active_jobs,
                   SUM(CASE WHEN pj.production_status IN ('Selesai', 'Diserahkan') THEN 1 ELSE 0 END) as completed_jobs,
                   COALESCE(SUM(pj.total_wage), 0) as total_wages
            FROM `workers` w
            LEFT JOIN `production_jobs` pj ON w.id = pj.worker_id
            {$whereSql}
            GROUP BY w.id
            ORDER BY w.id ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $workers = $stmt->fetchAll();

        $pageTitle = 'Data Pengrajin Arfak Craft';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/workers/index.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function store(): void {
        requireRole(['admin']);
        verify_csrf();

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $skill = trim($_POST['skill_specialty'] ?? '');
        $status = $_POST['status'] ?? 'aktif';

        if (empty($name) || empty($phone)) {
            set_flash('error', 'Nama pengrajin dan nomor HP/WA wajib diisi.');
            redirect('index.php?page=workers');
        }

        // Auto code e.g. WRK-005
        $lastId = (int)$this->db->query("SELECT MAX(id) FROM `workers`")->fetchColumn();
        $code = 'WRK-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $stmt = $this->db->prepare("
            INSERT INTO `workers` (`code`, `name`, `phone`, `address`, `skill_specialty`, `status`)
            VALUES (:code, :name, :phone, :address, :skill, :status)
        ");
        $stmt->execute([
            ':code' => $code,
            ':name' => $name,
            ':phone' => $phone,
            ':address' => $address ?: 'Dusun Temor Leke, Desa Klampar',
            ':skill' => $skill ?: 'Anyaman Tali Jali',
            ':status' => $status
        ]);

        set_flash('success', "Data pengrajin '{$name}' ({$code}) berhasil ditambahkan.");
        redirect('index.php?page=workers');
    }

    public function update(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $skill = trim($_POST['skill_specialty'] ?? '');
        $status = $_POST['status'] ?? 'aktif';

        if ($id <= 0 || empty($name) || empty($phone)) {
            set_flash('error', 'Data tidak lengkap.');
            redirect('index.php?page=workers');
        }

        $stmt = $this->db->prepare("
            UPDATE `workers` 
            SET `name` = :name, `phone` = :phone, `address` = :address, 
                `skill_specialty` = :skill, `status` = :status
            WHERE `id` = :id
        ");
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':address' => $address ?: null,
            ':skill' => $skill ?: null,
            ':status' => $status,
            ':id' => $id
        ]);

        set_flash('success', "Data pengrajin '{$name}' berhasil diperbarui.");
        redirect('index.php?page=workers');
    }

    public function delete(): void {
        requireRole(['admin']);
        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        // Check if worker has active jobs
        $jobCount = (int)$this->db->query("SELECT COUNT(*) FROM `production_jobs` WHERE `worker_id` = {$id}")->fetchColumn();
        if ($jobCount > 0) {
            set_flash('error', "Pengrajin tidak dapat dihapus karena tercatat dalam {$jobCount} riwayat pekerjaan produksi.");
            redirect('index.php?page=workers');
        }

        $stmt = $this->db->prepare("DELETE FROM `workers` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);

        set_flash('success', 'Pengrajin berhasil dihapus.');
        redirect('index.php?page=workers');
    }
}
