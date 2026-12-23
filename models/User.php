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
        return null;
    }
}
