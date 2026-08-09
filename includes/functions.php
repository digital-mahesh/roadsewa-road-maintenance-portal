<?php
require_once __DIR__ . '/../config/config.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function verify_csrf(): bool {
    return isset($_POST['_csrf'], $_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $_POST['_csrf']);
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function require_admin(): void {
    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        flash('error', 'Administrator access is required.');
        redirect('../login.php');
    }
}

function generate_request_code(PDO $pdo): string {
    do {
        $code = 'RM-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM requests WHERE request_code = ?');
        $stmt->execute([$code]);
    } while ((int)$stmt->fetchColumn() > 0);
    return $code;
}

function status_class(string $status): string {
    return match ($status) {
        'submitted' => 'badge-submitted',
        'under_review' => 'badge-review',
        'assigned' => 'badge-assigned',
        'in_progress' => 'badge-progress',
        'resolved' => 'badge-resolved',
        'rejected' => 'badge-rejected',
        default => 'badge-submitted'
    };
}

function status_label(string $status): string {
    return ucwords(str_replace('_', ' ', $status));
}
