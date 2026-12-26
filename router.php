<?php
/**
 * Local development router for PHP's built-in server (`php -S`).
 * Safely returns 404 if accidentally accessed on Apache/production.
 */
if (php_sapi_name() !== 'cli-server') {
    http_response_code(404);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rawurldecode($path);
$file = __DIR__ . $path;

// Serve existing static files (CSS, JS, images, etc.) directly
if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

// Serve directory index.php (e.g., /adminpanel or /adminpanel/)
if (is_dir($file)) {
    $index = rtrim($file, '/\\') . '/index.php';
    if (file_exists($index)) {
        require $index;
        return true;
    }
}

$trimmed = trim($path, '/');

// Root homepage
if ($trimmed === '') {
    require __DIR__ . '/index.php';
    return true;
}

// Dynamic project URL: /projects/<slug>
if (preg_match('#^projects/([^/]+)$#', $trimmed, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/project-details.php';
    return true;
}

// Blog URLs: /blogs/<slug> -> <slug>.php or blogs/<slug>.php
if (preg_match('#^blogs/([^/]+)$#', $trimmed, $m)) {
    if (file_exists(__DIR__ . '/' . $m[1] . '.php')) {
        require __DIR__ . '/' . $m[1] . '.php';
        return true;
    }
    if (file_exists(__DIR__ . '/blogs/' . $m[1] . '.php')) {
        require __DIR__ . '/blogs/' . $m[1] . '.php';
        return true;
    }
}

// Extensionless PHP files (e.g., /services, /event-management, /about)
if (file_exists(__DIR__ . '/' . $trimmed . '.php')) {
    require __DIR__ . '/' . $trimmed . '.php';
    return true;
}

// Fallback to 404 page
http_response_code(404);
if (file_exists(__DIR__ . '/404.php')) {
    require __DIR__ . '/404.php';
}
return true;
