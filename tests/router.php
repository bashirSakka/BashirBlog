<?php
// Stands in for .htaccess when the tests run the site on PHP's built-in server.
if (PHP_SAPI !== 'cli-server') {
    exit;
}
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($path !== '/' && is_file(__DIR__ . '/..' . $path)) {
    return false;
}
if ($path !== '/') {
    $_GET['url'] = ltrim($path, '/');
}
require __DIR__ . '/../index.php';
