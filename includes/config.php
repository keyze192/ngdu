<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'surgut_birthdays';

// Подключение
$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Настройки сайта (динамические пути)
define('SITE_NAME', 'НГДУ «Сургутнефть»');
define('SITE_URL', 'http://localhost/surgutneft');
define('BASE_PATH', dirname(__DIR__));

// Для обратной совместимости
if (!defined('DB_HOST')) {
    define('DB_HOST', $host);
    define('DB_NAME', $database);
    define('DB_USER', $user);
    define('DB_PASS', $password);
}
?>