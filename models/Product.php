<?php
require_once __DIR__ . '/../config/database.php';

class Product
{
    public static function count(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }

    public static function countLowStock(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM products WHERE quantity <= reorderLevel')->fetchColumn();
    }

    public static function all(): array
    {
        return db()->query('SELECT * FROM products ORDER BY productID')->fetchAll();
    }

    /** 库存等于或低于 reorder level 的产品 */
    public static function lowStock(): array
    {
        return db()->query('SELECT * FROM products WHERE quantity <= reorderLevel ORDER BY quantity')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE productID = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare(
            'INSERT INTO products (productName, sku, description, price, quantity, reorderLevel, supplierID, categoryID)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['productName'], $data['sku'], $data['description'], $data['price'],
            $data['quantity'], $data['reorderLevel'], $data['supplierID'], $data['categoryID'],
        ]);
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare(
            'UPDATE products SET productName = ?, sku = ?, description = ?, price = ?,
                    quantity = ?, reorderLevel = ?, supplierID = ?, categoryID = ?
             WHERE productID = ?'
        );
        $stmt->execute([
            $data['productName'], $data['sku'], $data['description'], $data['price'],
            $data['quantity'], $data['reorderLevel'], $data['supplierID'], $data['categoryID'], $id,
        ]);
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM products WHERE productID = ?')->execute([$id]);
    }
}
