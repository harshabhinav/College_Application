<?php
/**
 * Local-only router for `php -S localhost:8000 dev-router.php`.
 *
 * - Serves anything inside public/ as a static file.
 * - Maps /         -> api/index.php
 * - Maps /submit   -> api/submit.php
 *
 * Not used on Vercel (rewrites in vercel.json do the routing there)
 * or on Render (.htaccess + Apache do the routing there).
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Serve static assets from public/ if they exist on disk.
$publicPath = __DIR__ . '/public' . $uri;
if ($uri !== '/' && is_file($publicPath)) {
    $ext = strtolower(pathinfo($publicPath, PATHINFO_EXTENSION));
    $types = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'svg'  => 'image/svg+xml',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'ico'  => 'image/x-icon',
    ];
    if (isset($types[$ext])) {
        header('Content-Type: ' . $types[$ext]);
    }
    readfile($publicPath);
    return true;
}

// Route the two app entry points.
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/api/index.php';
    return true;
}
if ($uri === '/submit') {
    require __DIR__ . '/api/submit.php';
    return true;
}

http_response_code(404);
echo '<!doctype html><title>404</title><h1>404 Not Found</h1><p><a href="/">Back to the form</a></p>';
return true;
