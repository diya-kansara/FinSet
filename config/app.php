<?php
/**
 * App config — detects base URL from DOCUMENT_ROOT.
 * Works on any folder name, any depth, Windows or Linux.
 */
if (!defined('APP_URL')) {
    $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $doc_root = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
    $proj_dir = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/'); // finset/config/../ = finset/
    $relative = str_replace($doc_root, '', $proj_dir);
    define('APP_URL',      rtrim($scheme . '://' . $host . $relative, '/'));
    define('APP_ROOT_DIR', $proj_dir);
}

/**
 * Return a CSS/asset path relative to the current page file.
 * Works at any folder depth.
 */
function asset(string $path): string {
    if (!defined('APP_ROOT_DIR')) return $path;
    $script   = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    $root     = rtrim(APP_ROOT_DIR, '/');
    $page_dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    // Count how many levels the current page is below project root
    $rel   = str_replace($root, '', $page_dir);
    $depth = ($rel === '' || $rel === '/') ? 0 : substr_count(trim($rel, '/'), '/') + 1;
    return str_repeat('../', $depth) . ltrim($path, '/');
}
