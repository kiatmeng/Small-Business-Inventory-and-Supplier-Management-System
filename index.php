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

    // TODO(Backend): CRUD 页面做好后，把对应的 case 换成自己的 Controller
    case 'products':
    case 'suppliers':
    case 'categories':
    case 'transactions':
    case 'users':
        require_login();
        $activePage = $page;
        $pageTitle  = $page === 'transactions' ? 'Stock Transactions' : ucfirst($page);
        require __DIR__ . '/views/placeholder.php';
        break;

    default:
        http_response_code(404);
        echo 'Page not found';
}
