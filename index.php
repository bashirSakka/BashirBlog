<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/app/core/config.php';

use Blog\Core\App;

$app = new App();
$app->loadController();