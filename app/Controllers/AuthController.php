<?php
// =====================================================================
// AuthController - Login, Logout, Profile, Password Management
// =====================================================================

require_once __DIR__ . '/../helpers.php';

class AuthController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function showLogin(): void {
        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }
        $pageTitle = 'Login';
        require_once BASE_PATH . '/views/auth/login.php';
    }

    public function processLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=login');
        }
        verify_csrf();

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            set_flash('error', 'Username dan password wajib diisi.');
            redirect('index.php?page=login');
        }

        $stmt = $this->db->prepare("SELECT * FROM `users` WHERE `username` = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && $user['is_active'] && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'worker_id' => $user['worker_id'],
                'phone' => $user['phone']
            ];

            set_flash('success', "Selamat datang kembali, {$user['name']}! Login berhasil sebagai " . ucfirst($user['role']) . ".");
            redirect('index.php?page=dashboard');
        } else {
            set_flash('error', 'Username atau password tidak valid, atau akun dinonaktifkan.');
            redirect('index.php?page=login');
        }
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        set_flash('success', 'Anda telah berhasil keluar dari sistem.');
        redirect('index.php?page=login');
    }

    public function profile(): void {
        requireAuth();
        $userSession = auth();
        $stmt = $this->db->prepare("SELECT * FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $userSession['id']]);
        $user = $stmt->fetch();

        $pageTitle = 'Profil Pengguna';
        require_once BASE_PATH . '/views/layouts/header.php';
        require_once BASE_PATH . '/views/layouts/sidebar.php';
        require_once BASE_PATH . '/views/layouts/navbar.php';
        require_once BASE_PATH . '/views/auth/profile.php';
        require_once BASE_PATH . '/views/layouts/footer.php';
    }

    public function updateProfile(): void {
        requireAuth();
        verify_csrf();

        $userId = auth()['id'];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($name)) {
            set_flash('error', 'Nama lengkap wajib diisi.');
            redirect('index.php?page=profile');
        }

        $stmt = $this->db->prepare("UPDATE `users` SET `name` = :name, `email` = :email, `phone` = :phone WHERE `id` = :id");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':id' => $userId
        ]);

        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['phone'] = $phone;

        set_flash('success', 'Informasi profil berhasil diperbarui.');
        redirect('index.php?page=profile');
    }

    public function changePassword(): void {
        requireAuth();
        verify_csrf();

        $userId = auth()['id'];
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 6) {
            set_flash('error', 'Password baru minimal harus 6 karakter.');
            redirect('index.php?page=profile');
        }

        if ($newPass !== $confirmPass) {
            set_flash('error', 'Konfirmasi password baru tidak cocok.');
            redirect('index.php?page=profile');
        }

        $stmt = $this->db->prepare("SELECT `password` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $userId]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($currentPass, $row['password'])) {
            set_flash('error', 'Password saat ini salah.');
            redirect('index.php?page=profile');
        }

        $newHash = password_hash($newPass, PASSWORD_BCRYPT);
        $updateStmt = $this->db->prepare("UPDATE `users` SET `password` = :pass WHERE `id` = :id");
        $updateStmt->execute([':pass' => $newHash, ':id' => $userId]);

        set_flash('success', 'Password berhasil diubah. Silakan gunakan password baru pada login berikutnya.');
        redirect('index.php?page=profile');
    }
}
