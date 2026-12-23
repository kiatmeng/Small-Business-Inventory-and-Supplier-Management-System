<?php
class StockTransaction
{
    /**
     * TODO(Backend): 例如最近 7 天
     *   SELECT COUNT(*) FROM Stock_Transactions
     *   WHERE transactionDate >= NOW() - INTERVAL 7 DAY
     */
    public static function countRecent(): int
    {
        return 24;
    }

    /**
     * 返回的每一行必须有这些 key：
     * transactionID, productName, transactionType ('IN' | 'OUT'),
     * quantity, transactionDate, fullName
     *
     * TODO(Backend):
     *   SELECT t.transactionID, p.productName, t.transactionType,
     *          t.quantity, t.transactionDate, u.fullName
     *   FROM Stock_Transactions t
     *   JOIN Products p ON p.productID = t.productID
     *   JOIN Users u    ON u.userID    = t.userID
     *   ORDER BY t.transactionDate DESC
     *   LIMIT :limit     （用 bindValue + PDO::PARAM_INT）
     */
    public static function latest(int $limit = 5): array
    {
        $rows = [
            ['transactionID' => 143, 'productName' => 'Wireless Mouse', 'transactionType' => 'IN',
             'quantity' => 50, 'transactionDate' => '2025-01-28 10:24:00', 'fullName' => 'Admin'],
            ['transactionID' => 142, 'productName' => 'USB-C Cable (1m)', 'transactionType' => 'OUT',
             'quantity' => 20, 'transactionDate' => '2025-01-28 09:17:00', 'fullName' => 'John Doe'],
            ['transactionID' => 141, 'productName' => 'Laptop Stand', 'transactionType' => 'IN',
             'quantity' => 30, 'transactionDate' => '2025-01-27 16:36:00', 'fullName' => 'Admin'],
        ];
        return array_slice($rows, 0, $limit);
    }
}
