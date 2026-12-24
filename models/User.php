<?php
require_once __DIR__ . '/../config/database.php';

class User
{
    /** 登录检查：成功返回 user 资料（没有 password），失败返回 null */
    public static function verify(string $username, string $password): ?array
    {
        $stmt = db()->prepare('SELECT userID, username, password, fullName, role FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($password, $row['password'])) {
            return null;
        }
        unset($row['password']);   // 不要把 password 放进 session
        return $row;
    }

    public static function all(): array
    {
        return db()->query('SELECT userID, username, fullName, email, role FROM users ORDER BY userID')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT userID, username, fullName, email, role FROM users WHERE userID = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare(
            'INSERT INTO users (username, password, fullName, email, role) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['username'], password_hash($data['password'], PASSWORD_DEFAULT),
            $data['fullName'], $data['email'], $data['role'],
        ]);
    }

    /** password 留空 = 不改密码 */
    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare('UPDATE users SET username = ?, fullName = ?, email = ?, role = ? WHERE userID = ?');
        $stmt->execute([$data['username'], $data['fullName'], $data['email'], $data['role'], $id]);

        if ((string) $data['password'] !== '') {
            db()->prepare('UPDATE users SET password = ? WHERE userID = ?')
                ->execute([password_hash($data['password'], PASSWORD_DEFAULT), $id]);
        }
    }
}
