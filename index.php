<?php
session_start();

$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
$controllerPath = __DIR__ . '/app/controllers/' . $controllerName . '.php';


/////////////////
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'HomeController';
$actionName = isset($_GET['action']) ? $_GET['action'] : 'index';

require_once "app/controllers/$controllerName.php";
$controller = new $controllerName();
$controller->$actionName();
//////////////////


if (!file_exists($controllerPath)) {
    die("❌ Không tìm thấy controller: $controllerName");
}

require_once $controllerPath;

$controllerObject = new $controllerName();

if (!method_exists($controllerObject, $action)) {
    die("❌ Không tìm thấy action: $action");
}

$controllerObject->$action();
