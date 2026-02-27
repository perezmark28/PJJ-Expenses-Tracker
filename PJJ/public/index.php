<?php
require_once '../config/database.php';

// Autoload Controllers & Models
spl_autoload_register(function ($class) {
    $controllerPath = "../app/Controllers/$class.php";
    $modelPath = "../app/Models/$class.php";
    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    } elseif (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

// Get URL
$url = $_GET['url'] ?? 'dashboard';
$url = explode('/', trim($url, '/'));

$controllerName = ucfirst($url[0]) . 'Controller';
$method = $url[1] ?? 'index';
$param = $url[2] ?? null;

if (!class_exists($controllerName)) {
    // Try singular form (remove trailing 's')
    $singular = rtrim($url[0], 's');
    $controllerName = ucfirst($singular) . 'Controller';
}
if (!class_exists($controllerName)) {
    die("Controller '$controllerName' not found");
}
$controller = new $controllerName();

if (method_exists($controller, $method)) {
    $controller->$method($param);
} else {
    die("Method '$method' not found in $controllerName");
}
?>