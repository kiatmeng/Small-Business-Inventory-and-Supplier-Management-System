<?php
$menu = [
    'dashboard'    => ['Dashboard',          'bi-speedometer2'],
    'products'     => ['Products',           'bi-box'],
    'suppliers'    => ['Suppliers',          'bi-people'],
    'categories'   => ['Categories',         'bi-layers'],
    'transactions' => ['Stock Transactions', 'bi-arrow-left-right'],
    'low-stock'    => ['Low Stock Alerts',   'bi-bell'],
    'users'        => ['Users',              'bi-person'],
];
if (!is_admin()) {
    unset($menu['users']);
}
?>
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
    <div class="d-flex align-items-center justify-content-between p-3">
        <a class="brand text-white" href="index.php?page=dashboard"><i class="bi bi-box"></i> StockFlow</a>
        <button type="button" class="btn-close btn-close-white d-lg-none"
                data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
    </div>
    <nav class="nav flex-column px-2 pb-3">
        <?php foreach ($menu as $key => [$label, $icon]): ?>
            <a class="nav-link <?= $activePage === $key ? 'active' : '' ?>" href="index.php?page=<?= $key ?>">
                <i class="bi <?= $icon ?>"></i> <?= $label ?>
            </a>
        <?php endforeach; ?>
        <hr>
        <a class="nav-link" href="index.php?page=logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
</aside>
