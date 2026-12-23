<?php
/**
 * StockFlow 入口（Front Controller）
 * 所有页面都经过这里：index.php?page=xxx
 */
session_start();

require __DIR__ . '/config/helpers.php';
require __DIR__ . '/controllers/HomeController.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/controllers/DashboardController.php';
require __DIR__ . '/controllers/ResourceController.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;

    case 'login':
        $auth = new AuthController();
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $auth->login() : $auth->showLogin();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'dashboard':
        (new DashboardController())->index();
        break;

    case 'products':
    case 'suppliers':
    case 'categories':
    case 'transactions':
    case 'users':
        (new ResourceController($page))->handle($_GET['action'] ?? 'index');
        break;

    case 'low-stock':
        (new DashboardController())->lowStock();
        break;

    default:
        http_response_code(404);
        echo 'Page not found';
}
