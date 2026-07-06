<?php
require_once __DIR__ . '/app.php';
/**
 * Database connection (PDO) + small query helper layer.
 *
 * Every query in the app should go through query()/queryOne()/execute()
 * below instead of building SQL strings by hand. This is what closes
 * the SQL-injection holes that existed throughout the old codebase.
 */

// ---- Config (move these to real environment variables in production) ----
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'expense_management');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Never leak DB details to the browser in production.
    error_log("DB connection failed: " . $e->getMessage());
    die("We're having trouble connecting right now. Please try again shortly.");
}

/**
 * Run a SELECT and return all matching rows.
 * Usage: query("SELECT * FROM expenses WHERE user_id = ?", [$userId]);
 */
function query(string $sql, array $params = []): array
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Run a SELECT and return only the first row (or null). */
function queryOne(string $sql, array $params = []): ?array
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

/** Run an INSERT/UPDATE/DELETE. Returns affected row count. */
function execute(string $sql, array $params = []): int
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

/** Run an INSERT and return the new row's id. */
function insertGetId(string $sql, array $params = []): string
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $pdo->lastInsertId();
}

/** Admin audit log helper (kept from the original project, now injection-safe). */
function log_admin_action($admin_id, string $action): void
{
    execute(
        "INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)",
        [(int)$admin_id, $action]
    );
}
