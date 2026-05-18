<?php
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Xác định Controller
$controllerName = (isset($url[0]) && $url[0] != '')
    ? ucfirst($url[0]) . 'Controller'
    : 'ProductController';

// Xác định Action
$action = (isset($url[1]) && $url[1] != '') ? $url[1] : 'index';

// Load controller
$controllerFile = 'app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerFile)) {
    die('<h2>Controller không tồn tại: ' . htmlspecialchars($controllerName) . '</h2>');
}
require_once $controllerFile;

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('<h2>Action không tồn tại: ' . htmlspecialchars($action) . '</h2>');
}

// Gọi action với các tham số còn lại
call_user_func_array([$controller, $action], array_slice($url, 2));
