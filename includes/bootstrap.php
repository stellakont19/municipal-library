<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'secure' => $isHttps,
    'httponly' => true, 'samesite' => 'Lax'
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf_token'] ?? '', $sent)) {
        http_response_code(400);
        exit('Μη έγκυρο αίτημα (CSRF). Επιστρέψτε στην προηγούμενη σελίδα.');
    }
}
function current_user(): ?array {
    return isset($_SESSION['user_id']) ? [
        'user_id' => (int)$_SESSION['user_id'],
        'username' => (string)$_SESSION['username'],
        'role_id' => (int)$_SESSION['role_id'],
        'role' => (string)$_SESSION['role']
    ] : null;
}
function require_login(): array {
    $user = current_user();
    if (!$user) redirect('/library/auth/login.php');
    return $user;
}
function require_role(string $role): array {
    $user = require_login();
    if ($user['role'] !== $role) {
        http_response_code(403);
        require __DIR__ . '/header.php';
        echo '<main class="container"><section class="panel"><h1>Forbidden Action</h1><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p><a class="button" href="/library/dashboard.php">Επιστροφή στο dashboard</a></section></main>';
        require __DIR__ . '/footer.php';
        exit;
    }
    return $user;
}
