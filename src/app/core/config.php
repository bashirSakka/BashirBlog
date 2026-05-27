<?php
define("FILELOAD", __DIR__ . "/../../public/");
if ($_SERVER["SERVER_NAME"] == "localhost") {
    define("DB_HOST", "localhost");
    define("DB_NAME", "blog");
    define("DB_USER", "root");
    define("DB_PASS", "");
    define("ROOT", "http://localhost:8080/php_projects/Blog_System/");
} else {
    define("DB_HOST", "localhost");
    define("DB_NAME", "blog");
    define("DB_USER", "root");
    define("DB_PASS", "");
    define("ROOT", "https://www.yourdomain.com");
}