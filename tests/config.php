<?php
// Settings for the test run. Override them with BLOG_TEST_* environment variables.
return [
    'DB_HOST' => getenv('BLOG_TEST_DB_HOST') ?: 'localhost',
    'DB_NAME' => getenv('BLOG_TEST_DB_NAME') ?: 'blog_test',
    'DB_USER' => getenv('BLOG_TEST_DB_USER') ?: 'root',
    'DB_PASS' => getenv('BLOG_TEST_DB_PASS') ?: '',
    'ROOT' => 'http://127.0.0.1:' . (getenv('BLOG_TEST_PORT') ?: '8765') . '/',
    'VERIFY_EMAIL' => true,
];
