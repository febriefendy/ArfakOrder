<?php
// =====================================================================
// Helper Functions for Security, Formatting & Sessions
// =====================================================================

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// --- AUTHENTICATION & ROLE HELPERS ---

function auth(): ?array {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function hasRole(array|string $roles): bool {
    if (!isLoggedIn()) return false;
    $currentRole = $_SESSION['user']['role'] ?? '';
    if (is_string($roles)) {
        return $currentRole === $roles;
    }
    return in_array($currentRole, $roles, true);
}

function requireAuth(): void {
    if (!isLoggedIn()) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
        redirect('index.php?page=login');
    }
}

function requireRole(array|string $roles): void {
    requireAuth();
    if (!hasRole($roles)) {
        set_flash('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        redirect('index.php?page=dashboard');
    }
}

// --- CSRF PROTECTION ---

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function verify_csrf(): bool {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            set_flash('error', 'Validasi token keamanan CSRF gagal. Silakan coba kembali.');
            redirect($_SERVER['HTTP_REFERER'] ?? 'index.php?page=dashboard');
            return false;
        }
    }
    return true;
}

// --- FLASH MESSAGES ---

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'danger'/'error', 'warning', 'info'
        'message' => $message
    ];
}

function get_flash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// --- FORMATTING HELPERS ---

function formatRupiah(float|int|string|null $amount): string {
    $num = (float)($amount ?? 0);
    return 'Rp ' . number_format($num, 0, ',', '.');
}

function formatDate(?string $date, bool $withTime = false): string {
    if (empty($date)) return '-';
    $timestamp = strtotime($date);
    if (!$timestamp) return '-';
    $bulanIndo = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $d = date('d', $timestamp);
    $m = (int)date('m', $timestamp);
    $y = date('Y', $timestamp);
    $formatted = "{$d} {$bulanIndo[$m]} {$y}";
    if ($withTime) {
        $formatted .= ' ' . date('H:i', $timestamp) . ' WIB';
    }
    return $formatted;
}

function sanitize(?string $data): string {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header("Location: {$url}");
    exit;
}

/**
 * Sanitize and validate internal return URL to prevent open redirect and self-referencing loops.
 *
 * @param string|null $candidateUrl Candidate URL from GET, POST, or HTTP_REFERER.
 * @param string $defaultFallback Default safe internal URL.
 * @param array $disallowedSubstrings Substrings that should not appear in the URL (e.g. self-referencing actions).
 * @return string Safe relative or internal URL.
 */
function getSafeReturnUrl(?string $candidateUrl, string $defaultFallback = 'index.php?page=production', array $disallowedSubstrings = []): string {
    if (empty($candidateUrl)) {
        return $defaultFallback;
    }

    $candidateUrl = trim($candidateUrl);

    // If candidate has scheme/host
    $parsed = parse_url($candidateUrl);
    if (!empty($parsed['host'])) {
        $currentHost = $_SERVER['HTTP_HOST'] ?? '';
        $currentHostOnly = explode(':', $currentHost)[0];
        $targetHostOnly = explode(':', $parsed['host'])[0];
        if (strcasecmp($currentHostOnly, $targetHostOnly) !== 0) {
            return $defaultFallback;
        }

        // Keep relative path and query
        $path = $parsed['path'] ?? 'index.php';
        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
        $idxPos = strpos($path, 'index.php');
        if ($idxPos !== false) {
            $candidateUrl = substr($path, $idxPos) . $query;
        } else {
            $candidateUrl = ltrim($path, '/') . $query;
        }
    }

    // Must not start with // or \\ (protocol-relative / UNC)
    if (str_starts_with($candidateUrl, '//') || str_starts_with($candidateUrl, '\\\\')) {
        return $defaultFallback;
    }

    // Reject control characters or HTML injection characters
    if (preg_match('/[\x00-\x1F\x7F<>"\']/', $candidateUrl)) {
        return $defaultFallback;
    }

    // Disallow self-referencing actions or update endpoints
    foreach ($disallowedSubstrings as $disallowed) {
        if (!empty($disallowed) && stripos($candidateUrl, $disallowed) !== false) {
            return $defaultFallback;
        }
    }

    if (empty($candidateUrl)) {
        return $defaultFallback;
    }

    return $candidateUrl;
}

// --- BADGE HELPERS ---

function getOrderStatusBadge(string $status): string {
    return match ($status) {
        'Menunggu' => '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" title="Alur: Antrean / Belum Mulai &rarr; Siap Dikerjakan &rarr; Sedang Dikerjakan &rarr; Selesai"><i class="bi bi-hourglass me-1"></i>Antrean / Belum Mulai</span>',
        'Dikonfirmasi' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1" title="Alur: Antrean / Belum Mulai &rarr; Siap Dikerjakan &rarr; Sedang Dikerjakan &rarr; Selesai"><i class="bi bi-clipboard-check me-1"></i>Siap Dikerjakan</span>',
        'Dalam Produksi' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1" title="Alur: Antrean / Belum Mulai &rarr; Siap Dikerjakan &rarr; Sedang Dikerjakan &rarr; Selesai"><i class="bi bi-gear-wide-connected me-1"></i>Sedang Dikerjakan</span>',
        'Selesai' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" title="Alur: Antrean / Belum Mulai &rarr; Siap Dikerjakan &rarr; Sedang Dikerjakan &rarr; Selesai"><i class="bi bi-check-all me-1"></i>Selesai</span>',
        'Diserahkan' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="bi bi-box-seam me-1"></i>Diserahkan</span>',
        'Dibatalkan' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>',
        default => '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>'
    };
}

function getProductionStatusBadge(string $status): string {
    return match ($status) {
        'Menunggu' => '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="bi bi-hourglass me-1"></i>Antrean / Belum Mulai</span>',
        'Dikonfirmasi' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1"><i class="bi bi-clipboard-check me-1"></i>Siap Dikerjakan</span>',
        'Dalam Produksi' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="bi bi-gear-wide-connected me-1"></i>Sedang Dikerjakan</span>',
        'Selesai' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Selesai (100%)</span>',
        'Diserahkan' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="bi bi-box-seam me-1"></i>Diserahkan</span>',
        'Dibatalkan' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>',
        default => '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>'
    };
}

function getPaymentStatusBadge(string $status): string {
    return match ($status) {
        'Belum Bayar' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-exclamation-triangle me-1"></i>Belum Bayar</span>',
        'DP' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="bi bi-pie-chart me-1"></i>DP (Uang Muka)</span>',
        'Lunas' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check2-circle me-1"></i>Lunas</span>',
        default => '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>'
    };
}

function getWageStatusBadge(string $status): string {
    return match ($status) {
        'Belum Dibayar' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="bi bi-clock-history me-1"></i>Belum Dibayar</span>',
        'Sudah Dibayar' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-cash-stack me-1"></i>Sudah Dibayar</span>',
        default => '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>'
    };
}
