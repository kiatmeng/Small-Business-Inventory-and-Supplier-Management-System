<?php
require_once __DIR__ . '/../config/database.php';

class StockTransaction
{
    /** 最近 7 天的进出货次数 */
    public static function countRecent(): int
    {
        return (int) db()->query(
            'SELECT COUNT(*) FROM stock_transactions WHERE transactionDate >= NOW() - INTERVAL 7 DAY'
        )->fetchColumn();
    }

    public static function latest(int $limit = 5): array
    {
        $stmt = db()->prepare(
            'SELECT t.transactionID, p.productName, t.transactionType, t.quantity, t.transactionDate, u.fullName
             FROM stock_transactions t
             JOIN products p ON p.productID = t.productID
             JOIN users u    ON u.userID    = t.userID
             ORDER BY t.transactionDate DESC, t.transactionID DESC
             LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * 记录进出货，同时更新产品库存。库存不够时返回 false。
     * 两个动作放在同一个 transaction：一个失败，另一个也会取消。
     */
    public static function record(array $data, int $userID): bool
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            if ($data['transactionType'] === 'OUT') {
                // quantity >= ? 确保库存不会变成负数
                $stmt = $pdo->prepare(
                    'UPDATE products SET quantity = quantity - ? WHERE productID = ? AND quantity >= ?'
                );
                $stmt->execute([$data['quantity'], $data['productID'], $data['quantity']]);
            } else {
                $stmt = $pdo->prepare('UPDATE products SET quantity = quantity + ? WHERE productID = ?');
                $stmt->execute([$data['quantity'], $data['productID']]);
            }

            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $pdo->prepare(
                'INSERT INTO stock_transactions (productID, userID, transactionType, quantity, remarks)
                 VALUES (?, ?, ?, ?, ?)'
            )->execute([
                $data['productID'], $userID, $data['transactionType'], $data['quantity'], $data['remarks'],
            ]);
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
