<?php
/** 数据库连接：所有 Model 都用 db() 取得同一个 PDO 连接 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=inventory_system;charset=utf8mb4',
            'root',   // XAMPP 默认账号
            '',       // XAMPP 默认没有密码
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}
