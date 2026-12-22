<?php
// Session cookie settings, then start the session (must run before any HTML is sent)
session_set_cookie_params([
    'lifetime' => 0,          // session cookie ends when the browser closes
    'path'     => '/',
    'httponly' => true,       // JavaScript cannot read the session cookie
    'samesite' => 'Lax',
]);
session_start();

// page => [controller, method]
$routes = [
    'business'  => ['BusinessController',  'index'],
    'signup'    => ['SignupController',    'index'],
    'dashboard' => ['DashboardController', 'index'],
    'login'     => ['AuthController',      'login'],
    'logout'    => ['AuthController',      'logout'],
];

$page = $_GET['page'] ?? 'business';

if (!isset($routes[$page])) {
    http_response_code(404);
    echo "Page not found";
    exit;
}

[$controllerName, $method] = $routes[$page];
require __DIR__ . '/app/controllers/' . $controllerName . '.php';

$controller = new $controllerName();
$controller->$method();
