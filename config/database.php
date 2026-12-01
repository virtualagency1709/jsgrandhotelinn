<?php
declare(strict_types=1);

/**
 * JS Grand Inn - Database & Core Application Configuration
 * Compatible with PHP 8.0+, MySQL 5.7+/8.0+, cPanel, Hostinger, GoDaddy, and Apache.
 */

if (defined('JSG_APP_LOADED')) {
    return;
}
define('JSG_APP_LOADED', true);

// -----------------------------------------------------------------------------
// Environment & Error Reporting
// Set JSG_DEBUG to false in production (cPanel / Hostinger)
// -----------------------------------------------------------------------------
define('JSG_DEBUG', false);

if (JSG_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

date_default_timezone_set('Asia/Kolkata');

// -----------------------------------------------------------------------------
// Database Credentials (Update these for your cPanel / Hostinger MySQL DB)
// -----------------------------------------------------------------------------
define('DB_HOST', getenv('JSG_DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('JSG_DB_PORT') ?: '3306');
define('DB_NAME', getenv('JSG_DB_NAME') ?: 'js_grand_inn');
define('DB_USER', getenv('JSG_DB_USER') ?: 'root');
define('DB_PASS', getenv('JSG_DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// -----------------------------------------------------------------------------
// Project Paths & Dynamic Base URL Detection
// -----------------------------------------------------------------------------
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');
define('IS_VERCEL', getenv('VERCEL') !== false && getenv('VERCEL') !== '');

$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);

$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if (IS_VERCEL) {
    $basePath = '';
} else {
    // Calculate relative base path reliably from filesystem vs DOCUMENT_ROOT
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: '') : '';
    $appRoot = str_replace('\\', '/', realpath(ROOT_PATH) ?: ROOT_PATH);

    $basePath = '';
    if ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) {
        $basePath = substr($appRoot, strlen($docRoot));
    }
    $basePath = '/' . trim($basePath, '/');
    if ($basePath === '/') {
        $basePath = '';
    }
}

define('BASE_PATH', $basePath);
define('SITE_URL', $scheme . '://' . $host . BASE_PATH);
define('IS_HTTPS', $isHttps);
define('IS_VERCEL_DEMO_DB', IS_VERCEL && empty(getenv('JSG_DB_HOST')));

// -----------------------------------------------------------------------------
// Secure Session Initialization
// -----------------------------------------------------------------------------
function init_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_PATH !== '' ? BASE_PATH . '/' : '/',
        'domain'   => '',
        'secure'   => IS_HTTPS,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_name('JSGRAND_SESSID');
    session_start();
}

init_secure_session();

// -----------------------------------------------------------------------------
// PDO Singleton Connection
// -----------------------------------------------------------------------------
function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    if (IS_VERCEL_DEMO_DB) {
        try {
            $pdo = new PDO('sqlite:/tmp/js_grand_inn_v2.sqlite', null, null, $options);
            require_once __DIR__ . '/vercel-demo-seed.php';
            init_vercel_sqlite_demo($pdo);
            return $pdo;
        } catch (Throwable $e) {
            error_log('Vercel SQLite Demo Init Failed: ' . $e->getMessage());
        }
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        $pdo->exec("SET time_zone = '+05:30'");
    } catch (PDOException $e) {
        error_log('Database Connection Failed: ' . $e->getMessage());
        if (JSG_DEBUG) {
            die('Database connection error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
        http_response_code(503);
        die('<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>Service Temporarily Unavailable</title></head><body style="font-family:sans-serif;text-align:center;padding:60px 20px;color:#0f2038;"><h2>JS Grand Inn</h2><p>We are currently completing a brief system setup. Please check back shortly or contact our front desk.</p></body></html>');
    }

    return $pdo;
}
