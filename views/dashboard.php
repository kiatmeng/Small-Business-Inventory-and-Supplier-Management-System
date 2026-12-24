<?php
$bodyClass = 'app';
require __DIR__ . '/layouts/header.php';
require __DIR__ . '/layouts/sidebar.php';

$stats = [
    ['bi-box',              'Total Products',      $totalProducts,  ''],
    ['bi-people',           'Total Suppliers',     $totalSuppliers, ''],
    ['bi-layers',           'Total Categories',    $totalCategories, ''],
    ['bi-bell',             'Low Stock Alerts',    $lowStockCount,  'text-danger'],
    ['bi-arrow-left-right', 'Recent Transactions', $recentCount,    ''],
];
?>
<div class="main">
    <?php require __DIR__ . '/layouts/topbar.php'; ?>

    <main class="p-3 p-lg-4">
        <div class="row g-3 mb-3">
            <?php foreach ($stats as [$icon, $label, $value, $color]): ?>
                <div class="col-sm-6 col-lg-4 col-xxl">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon <?= $color ?>"><i class="bi <?= $icon ?>"></i></div>
                            <div>
                                <div class="small fw-semibold"><?= $label ?></div>
                                <div class="stat-value <?= $color ?>"><?= e($value) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 fw-bold mb-0">Recent Stock Transactions</h2>
                    <a class="btn btn-primary" href="index.php?page=transactions&amp;action=create">
                        <i class="bi bi-plus-lg"></i> Add Transaction
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Transaction ID</th><th>Product Name</th><th>Type</th>
                                <th>Quantity</th><th>Date</th><th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($recentTransactions)): ?>
                            <tr><td colspan="6" class="text-center text-secondary py-4">No transactions yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentTransactions as $row): ?>
                            <tr>
                                <?php foreach (['transactionID', 'productName', 'transactionType', 'quantity', 'transactionDate', 'fullName'] as $column): ?>
                                    <td><?php require __DIR__ . '/partials/transaction_cells.php'; ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Low Stock Products</h2>
                    <a href="index.php?page=low-stock">View all</a>
                </div>
                <?php require __DIR__ . '/partials/low_stock_table.php'; ?>
            </div>
        </div>
    </main>
</div>
<?php require __DIR__ . '/layouts/footer.php'; ?>
