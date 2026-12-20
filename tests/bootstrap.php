<?php
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../vendor/autoload.php';

putenv('BLOG_CONFIG=' . __DIR__ . '/config.php');
require __DIR__ . '/../src/app/core/config.php';

// The tables are dropped on every run, so never accept a database that could hold real posts.
if (!preg_match('/^\w+_test$/', DB_NAME)) {
    fwrite(STDERR, "The test database name must end in _test.\n");
    exit(1);
}

$pdo = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4');
$pdo->exec('USE `' . DB_NAME . '`');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('DROP TABLE IF EXISTS saved_posts, likes, comments, posts, category, accounts');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
$pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
unset($pdo);
