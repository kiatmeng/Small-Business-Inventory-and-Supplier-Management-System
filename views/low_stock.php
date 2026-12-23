<?php
$bodyClass = 'app';
require __DIR__ . '/layouts/header.php';
require __DIR__ . '/layouts/sidebar.php';
?>
<div class="main">
    <?php require __DIR__ . '/layouts/topbar.php'; ?>
    <main class="p-3 p-lg-4">
        <div class="card"><div class="card-body">
            <?php require __DIR__ . '/partials/low_stock_table.php'; ?>
        </div></div>
    </main>
</div>
<?php require __DIR__ . '/layouts/footer.php'; ?>
