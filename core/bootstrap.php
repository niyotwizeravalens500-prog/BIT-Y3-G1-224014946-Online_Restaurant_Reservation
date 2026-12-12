<?php
declare(strict_types=1);
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}
session_start();

// Baseline browser protections. Keep these compatible with local XAMPP development.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
const BASE = __DIR__ . '/..';

// Core classes live directly in the lowercase core/ directory.
spl_autoload_register(static function (string $class): void {
    $prefix = 'Restaurantly\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    if (strncmp($relative, 'Core\\', strlen('Core\\')) === 0) {
        $relative = substr($relative, strlen('Core\\'));
    }
    $file = BASE . '/core/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

function db(): PDO {
    return \Restaurantly\Core\Database::connection();
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) { http_response_code(419); exit('Invalid or missing CSRF token.'); }
}
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function url(string $page, array $q = []): string { return 'index.php?' . http_build_query(['page' => $page] + $q); }
function redirect(string $page, array $q = []): never { header('Location: ' . url($page, $q)); exit; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function is_staff(): bool { return (user()['role'] ?? '') === 'staff'; }
function require_login(): void { if (!user()) { flash('error', 'Please log in to continue.'); redirect('login'); } }
function require_staff(): void { require_login(); if (!is_staff()) { http_response_code(403); exit('403 - Staff only.'); } }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function render(string $view, array $d = []): void {
    extract($d);
    ob_start();
    require BASE . '/views/' . $view . '.php';   // view runs first so it can set $title
    $content = ob_get_clean();
    require BASE . '/views/layout_top.php';
    echo $content;
    require BASE . '/views/layout_bottom.php';
}