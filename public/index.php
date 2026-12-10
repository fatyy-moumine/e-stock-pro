<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/Core/Router.php';

$route = isset($_GET['route']) ? trim($_GET['route']) : 'auth/login';

$router = new Router();
$router->dispatch($route);