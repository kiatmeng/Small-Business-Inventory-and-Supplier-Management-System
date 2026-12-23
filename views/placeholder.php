<?php
$bodyClass = 'app';
require __DIR__ . '/layouts/header.php';
require __DIR__ . '/layouts/sidebar.php';
?>
<div class="main">
    <?php require __DIR__ . '/layouts/topbar.php'; ?>
    <main class="p-3 p-lg-4">
        <div class="card"><div class="card-body text-center text-secondary py-5">
            <?= e($pageTitle) ?> page is not built yet.
        </div></div>
    </main>
</div>
<?php require __DIR__ . '/layouts/footer.php'; ?>
