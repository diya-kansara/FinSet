<?php
/**
 * Shared helpers: session bootstrap, auth guards, CSRF protection,
 * flash messages, and a short escape() helper for output.
 *
 * Include this AFTER config/database.php on every protected page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Shorthand for htmlspecialchars() so views stay readable. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Require a logged-in regular user; redirect to login otherwise. */
function require_user(): void
{
    if (empty($_SESSION['user_id'])) {
        $base = defined('APP_BASE') ? APP_BASE : '';
        header("Location: {$base}/login.php");
        exit();
    }
}

/** Require a logged-in admin; redirect to admin login otherwise. */
function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}

/* ================= CSRF ================= */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Call at the top of every POST handler. Dies on mismatch. */
function csrf_verify(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Invalid or expired form submission. Please go back and try again.');
    }
}

/* ================= Flash messages ================= */

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_get(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}
