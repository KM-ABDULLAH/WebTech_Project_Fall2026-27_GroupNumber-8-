<?php
$base   = preg_replace('~/(View/html/[^/]+|index\.php)$~', '', $_SERVER['SCRIPT_NAME']);
$view   = $base . '/View';
$router = $base . '/index.php';

return ['view' => $view, 'router' => $router];
