<?php
declare(strict_types=1);

/**
 * Vercel Serverless Front Controller for JS Grand Inn
 * Routes incoming HTTP requests to the matching PHP page or API endpoint.
 */

$rootDir = dirname(__DIR__);
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$path = '/' . ltrim($path, '/');

// Support friendly room URLs: /rooms/ac-rooms
if (preg_match('#^/rooms/([a-z0-9-]+)/?$#i', $path, $m)) {
    $_GET['slug'] = $m[1];
    chdir($rootDir);
    require $rootDir . '/room-details.php';
    exit;
}

// Resolve target PHP file
if ($path === '/' || $path === '/index.php') {
    $relative = 'index.php';
} elseif ($path === '/admin' || $path === '/admin/') {
    $relative = 'admin/index.php';
} else {
    $trimmed = trim($path, '/');
    if (str_ends_with($trimmed, '.php')) {
        $relative = $trimmed;
    } else {
        $relative = $trimmed . '.php';
    }
}

$target = realpath($rootDir . DIRECTORY_SEPARATOR . $relative);
$realRoot = realpath($rootDir);

if (
    $target === false
    || $realRoot === false
    || !str_starts_with($target, $realRoot)
    || !is_file($target)
    || !str_ends_with($target, '.php')
    || str_ends_with($target, 'vercel-router.php')
    || str_contains($relative, 'includes/')
    || str_contains($relative, 'config/')
    || str_contains($relative, 'database/')
) {
    http_response_code(404);
    chdir($rootDir);
    require $rootDir . '/index.php';
    exit;
}

chdir(dirname($target));
require $target;
