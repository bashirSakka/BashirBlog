<?php
// Server settings. On a live host, copy config.local.example.php to config.local.php and fill
// it in (git ignores it, so passwords stay out of the repo). Without it, local defaults are used.
// The automated tests set BLOG_CONFIG to use their own database.
$configFile = getenv('BLOG_CONFIG') ?: __DIR__ . '/config.local.php';
$config = (is_file($configFile) ? require $configFile : []) + [
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'blog',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    'ROOT' => 'http://localhost/Blog_System/', // full site address, ending in a slash
    'MAIL_FROM' => 'no-reply@localhost', // sender of the site's emails
    'VERIFY_EMAIL' => false, // true: new members must confirm their address before posting (needs working email)
];

foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'ROOT', 'MAIL_FROM', 'VERIFY_EMAIL'] as $key) {
    define($key, $config[$key]);
}
define('FILELOAD', __DIR__ . '/../../public/');
unset($config, $configFile, $key);
