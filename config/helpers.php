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

/** 只用来决定画面显示什么；真正写入数据时 backend 也要检查 */
function is_admin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'Admin';
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Access denied. Admin only. <a href="index.php?page=dashboard">Back</a>');
    }
}

/** 存一则讯息，下一页显示一次。$type：success / danger */
function flash(string $message, string $type): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
