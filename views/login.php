<?php
$pageTitle = 'Login';
$bodyClass = 'login';
require __DIR__ . '/layouts/header.php';
?>
<main class="min-vh-100 d-flex align-items-center justify-content-center p-3">
    <div class="card login-card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <div class="brand"><i class="bi bi-box text-primary"></i> StockFlow</div>
                <h1 class="h3 fw-bold mb-0">Welcome Back</h1>
                <p class="text-secondary mb-0">Sign in to your account.</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger py-2" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php?page=login" class="needs-validation" novalidate>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                <label for="username" class="form-label fw-semibold">Username</label>
                <div class="input-group has-validation mb-3">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                           value="<?= e($username) ?>" placeholder="Enter your username"
                           autocomplete="username" required>
                    <div class="invalid-feedback">Username is required.</div>
                </div>

                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="input-group has-validation mb-3">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Enter your password" autocomplete="current-password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                            aria-label="Show password"><i class="bi bi-eye"></i></button>
                    <div class="invalid-feedback">Password is required.</div>
                </div>

                <button type="submit" class="btn btn-navy w-100">Login</button>
            </form>
            <div class="text-center mt-3"><a href="index.php">Back to Home</a></div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/layouts/footer.php'; ?>
