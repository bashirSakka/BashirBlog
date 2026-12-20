<?php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/app/core/config.php';

use Blog\Core\App;
use Blog\Core\Auth;
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
Auth::restore();
$app = new App();
$app->loadController();