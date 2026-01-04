<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// BASE_PATH đúng theo URL bạn chạy
define('BASE_PATH', '/web_dien_lanh/public');

// Autoload theo thư mục gốc project
spl_autoload_register(function ($class) {
    $baseDir = dirname(__DIR__); // C:\xampp\htdocs\web_dien_lanh
    $file = $baseDir . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load routes
$routes = require dirname(__DIR__) . '/config/routes.php';

// Gọi ĐÚNG namespace + class (đều chữ thường theo code của bạn)
$router = new app\core\router($routes);
$router->dispatch();
?>
