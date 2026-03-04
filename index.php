<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'config/database.php';

spl_autoload_register(function ($class) {
    $paths = ['controllers/', 'models/', 'config/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParts = explode('/', $url);

$controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'DashboardController';
$methodName = !empty($urlParts[1]) ? $urlParts[1] : 'index';
$param = $urlParts[2] ?? null;

if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $methodName)) {
        $controller->$methodName($param);
    } else {
        die("Method not found: " . $methodName . " in " . $controllerName);
    }
} else {
    die("Controller not found: " . $controllerName);
}
?>