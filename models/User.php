<?php
class User
{
    /**
     * 成功返回 ['userID','username','fullName','role']，失败返回 null
     *
     * TODO(Backend): 换成数据库查询，并删掉下面的测试账号
     *   require_once __DIR__ . '/../config/database.php';
     *   $stmt = db()->prepare('SELECT * FROM Users WHERE username = ?');
     *   $stmt->execute([$username]);
     *   $row = $stmt->fetch();
     *   if (!$row || !password_verify($password, $row['password'])) return null;
     *   unset($row['password']);
     *   return $row;
     */
    public static function verify(string $username, string $password): ?array
    {
        // 测试账号，只给前端预览用
        if ($username === 'admin' && $password === 'admin123') {
            return ['userID' => 1, 'username' => 'admin', 'fullName' => 'Admin', 'role' => 'Admin'];
        }
        if ($username === 'staff' && $password === 'staff123') {
            return ['userID' => 2, 'username' => 'staff', 'fullName' => 'John Doe', 'role' => 'Staff'];
        }
        return null;
    }

    /** TODO(Backend): SELECT userID, username, fullName, email, role FROM Users */
    public static function all(): array
    {
        return [
            ['userID' => 1, 'username' => 'admin', 'fullName' => 'Admin', 'email' => 'admin@example.com', 'role' => 'Admin'],
            ['userID' => 2, 'username' => 'staff', 'fullName' => 'John Doe', 'email' => 'john@example.com', 'role' => 'Staff'],
        ];
    }
}
