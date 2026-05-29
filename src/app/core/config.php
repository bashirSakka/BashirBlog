<?php

if ($_SERVER["SERVER_NAME"] == "localhost") {
    define("FILELOAD", __DIR__ . "/../../public/");
    define("DB_HOST", "localhost");
    define("DB_NAME", "blog");
    define("DB_USER", "root");
    define("DB_PASS", "");
    define("ROOT", "http://localhost/Blog_System/");
} else {
    define('FILELOAD', $_SERVER['DOCUMENT_ROOT'] . '/src/public/');
    define("DB_HOST", "CHANGE_ME");
    define("DB_NAME", "CHANGE_ME");
    define("DB_USER", "CHANGE_ME");
    define("DB_PASS", "CHANGE_ME");
    define("ROOT", "https://bashirblog.42web.io/");
}