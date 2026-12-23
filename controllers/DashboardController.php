<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Supplier.php';
require_once __DIR__ . '/../models/StockTransaction.php';
require_once __DIR__ . '/../models/Category.php';

class DashboardController
{
    public function index(): void
    {
        require_login();

        // View 只认这几个变量，数据来源在 models/ 里替换即可
        $totalProducts      = Product::count();
        $totalSuppliers     = Supplier::count();
        $totalCategories    = Category::count();
        $lowStockProducts   = Product::lowStock();
        $lowStockCount      = Product::countLowStock();
        $recentCount        = StockTransaction::countRecent();
        $recentTransactions = StockTransaction::latest(5);

        $activePage = 'dashboard';
        $pageTitle  = 'Dashboard Overview';
        require __DIR__ . '/../views/dashboard.php';
    }

    public function lowStock(): void
    {
        require_login();
        $lowStockProducts = Product::lowStock();
        $activePage = 'low-stock';
        $pageTitle  = 'Low Stock Alerts';
        require __DIR__ . '/../views/low_stock.php';
    }
}
