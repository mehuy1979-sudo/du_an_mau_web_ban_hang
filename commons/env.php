<?php

// Biến môi trường, dùng chung toàn hệ thống
// Khai báo dưới dạng HẰNG SỐ để không phải dùng $GLOBALS

// BASE_URL được tính tự động theo request hiện tại, nhờ vậy project chạy được
// ở bất kỳ tên thư mục nào (localhost/du_an_mau_web_ban_hang/, php -S 127.0.0.1:8000/, ...)
if (!defined('BASE_URL')) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Thư mục chứa index.php so với document root, ví dụ '/du_an_mau_web_ban_hang'
    $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $basePath = rtrim($basePath, '/');

    define('BASE_URL', $scheme . '://' . $host . $basePath . '/');
}

define('DB_HOST'    , 'localhost');
define('DB_PORT'    , 3306);
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME'    , 'web_ban_nuoc_hoa');  // Tên database

define('PATH_ROOT'    , __DIR__ . '/../');
