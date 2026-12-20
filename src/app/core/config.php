<?php
// Server settings. On a live host, copy config.local.example.php to config.local.php and fill
// it in (git ignores it, so passwords stay out of the repo). Without it, local defaults are used.
$config = (is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : []) + [
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'blog',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    'ROOT' => 'http://localhost/Blog_System/', // full site address, ending in a slash
];

foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'ROOT'] as $key) {
    define($key, $config[$key]);
}
define('FILELOAD', __DIR__ . '/../../public/');
unset($config, $key);
