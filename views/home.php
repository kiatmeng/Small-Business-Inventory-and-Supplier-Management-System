<?php
$pageTitle = 'Home';
$bodyClass = 'home';
require __DIR__ . '/layouts/header.php';

$features = [
    ['bi-boxes',  'Stock Tracking',     'Monitor product quantities and stock levels in real time.'],
    ['bi-people', 'Supplier Directory', 'Manage supplier information, contacts, and performance.'],
    ['bi-bell',   'Low Stock Alerts',   'Get notified when stock levels fall below your set threshold.'],
];
?>
<nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="index.php"><i class="bi bi-box text-primary"></i> StockFlow</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav" aria-label="Toggle menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav me-auto ms-md-4">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            </ul>
            <a class="btn btn-navy px-4" href="index.php?page=login">Login</a>
        </div>
    </div>
</nav>

<main>
    <section class="container py-4 py-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="hero-title">Smart Inventory &amp;<br>Supplier Management</h1>
                <p class="lead text-secondary">Track stock levels, suppliers, and transactions in real time.</p>
                <a class="btn btn-primary btn-lg fw-semibold" href="index.php?page=login">Get Started / Login</a>
            </div>
            <div class="col-lg-6 text-center">
                <img class="img-fluid" src="assets/img/hero.svg" alt="Warehouse with stacked boxes and a stock chart">
            </div>
        </div>
    </section>

    <section class="container pb-4" id="features">
        <div class="row g-3">
            <?php foreach ($features as [$icon, $title, $text]): ?>
                <div class="col-md-4">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon"><i class="bi <?= $icon ?>"></i></div>
                            <div>
                                <h2 class="h6 fw-bold mb-1"><?= $title ?></h2>
                                <p class="small text-secondary mb-0"><?= $text ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="container py-4 text-center" id="about">
        <h2 class="h4 fw-bold">About StockFlow</h2>
        <p class="text-secondary mb-0">StockFlow keeps products, suppliers, and stock movements in one place.</p>
    </section>
</main>
<?php require __DIR__ . '/layouts/footer.php'; ?>
