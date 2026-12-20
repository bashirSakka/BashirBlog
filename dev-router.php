<?php
// Local development only. Does the job of .htaccess for PHP's built-in server:
//   php -S localhost:8081 dev-router.php
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}
$path = ltrim(rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), '/');
if ($path !== '' && is_file(__DIR__ . '/' . $path)) {
    return false; // let the server send CSS, scripts and images itself
}
if ($path !== '') {
    $_GET['url'] = $path;
}
require __DIR__ . '/index.php';
