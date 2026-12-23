<?php
/** 输出到 HTML 前一律用 e()，防止 XSS */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void
{
    header('Location: index.php?page=' . urlencode($page));
    exit;
}

/** 需要登录的页面，在最前面调用 */
function require_login(): void
{
    if (empty($_SESSION['user'])) {
        redirect('login');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
