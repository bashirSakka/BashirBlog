<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/app/core/config.php';

use Blog\Core\App;
// ini_set('display_errors', 1);
// error_reporting(E_ALL);
$app = new App();
$app->loadController();