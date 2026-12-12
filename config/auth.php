<?php
/**
 * Authentication & Session Management
 */

function startAppSession(): void {
    if (!ob_get_level()) {
        ob_start();
    }
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 86400 * 7,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

function getAdminUrl(string $path = ''): string {
    $path = ltrim($path, '/');
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = trim(str_replace('\\', '/', $scriptDir), '/');
    if (str_ends_with($scriptDir, 'admin')) {
        $prefix = substr($scriptDir, 0, -5);
        $prefix = trim($prefix, '/');
    } else {
        $prefix = $scriptDir;
    }
    $base = !empty($prefix) ? '/' . $prefix : '';
    return $base . '/admin/' . $path;
}

function isLoggedIn(): bool {
    startAppSession();
    return !empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_user']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . getAdminUrl('login.php'));
        exit;
    }
}

function getLoggedInUser(): ?array {
    startAppSession();
    return $_SESSION['admin_user'] ?? null;
}

function csrfToken(): string {
    startAppSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken(?string $token): bool {
    startAppSession();
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function setFlashMessage(string $type, string $message): void {
    startAppSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlashMessage(): ?array {
    startAppSession();
    if (isset($_SESSION['flash'])) {
        $msg = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $msg;
    }
    return null;
}
