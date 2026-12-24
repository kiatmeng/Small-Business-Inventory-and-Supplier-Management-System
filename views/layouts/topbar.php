
<header class="topbar d-flex align-items-center gap-2 px-3 px-lg-4">
    <button class="btn btn-outline-secondary d-lg-none" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu">
        <i class="bi bi-list"></i>
    </button>
    <h1 class="page-title me-auto"><?= e($pageTitle) ?></h1>
    <div class="dropdown">
        <button class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person"></i> <span class="d-none d-sm-inline"><?= e($_SESSION['user']['fullName']) ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-secondary">Role: <?= e($_SESSION['user']['role']) ?></span></li>
            <li><a class="dropdown-item" href="index.php?page=logout">Logout</a></li>
        </ul>
    </div>
</header>