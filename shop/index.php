<?php
session_start();

// Autoload đơn giản cho Models và Controllers
spl_autoload_register(function ($class) {
    foreach (['app/Models/', 'app/Controllers/'] as $dir) {
        $file = __DIR__ . '/' . $dir . $class . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

// Hàm escape HTML chống XSS
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$action = $_GET['action'] ?? 'index';
$allowed = ['index', 'create', 'store', 'delete'];
if (!in_array($action, $allowed, true)) {
    $action = 'index';
}

$controller = new ProductController();
$controller->$action();
