<?php
class Product
{
    /** TODO(Backend): SELECT COUNT(*) FROM Products */
    public static function count(): int
    {
        return 128;
    }

    /** TODO(Backend): SELECT COUNT(*) FROM Products WHERE quantity <= reorderLevel */
    public static function countLowStock(): int
    {
        return 6;
    }

    /** TODO(Backend): SELECT * FROM Products */
    public static function all(): array
    {
        return [
            ['productID' => 1, 'productName' => 'Wireless Mouse', 'sku' => 'WM-001', 'description' => '', 'price' => 39.9, 'quantity' => 65, 'reorderLevel' => 10, 'supplierID' => 1, 'categoryID' => 1],
            ['productID' => 2, 'productName' => 'USB-C Cable (1m)', 'sku' => 'UC-002', 'description' => '', 'price' => 15.0, 'quantity' => 8, 'reorderLevel' => 20, 'supplierID' => 1, 'categoryID' => 2],
            ['productID' => 3, 'productName' => 'Laptop Stand', 'sku' => 'LS-003', 'description' => '', 'price' => 89.0, 'quantity' => 42, 'reorderLevel' => 10, 'supplierID' => 2, 'categoryID' => 1],
            ['productID' => 4, 'productName' => 'HDMI Cable', 'sku' => 'HD-004', 'description' => '', 'price' => 22.5, 'quantity' => 3, 'reorderLevel' => 10, 'supplierID' => 1, 'categoryID' => 2],
            ['productID' => 5, 'productName' => 'A4 Paper Ream', 'sku' => 'PP-005', 'description' => '', 'price' => 14.9, 'quantity' => 5, 'reorderLevel' => 30, 'supplierID' => 3, 'categoryID' => 3],
            ['productID' => 6, 'productName' => 'Ballpoint Pen Box', 'sku' => 'BP-006', 'description' => '', 'price' => 9.9, 'quantity' => 10, 'reorderLevel' => 10, 'supplierID' => 3, 'categoryID' => 3],
            ['productID' => 7, 'productName' => 'Mechanical Keyboard', 'sku' => 'KB-007', 'description' => '', 'price' => 199.0, 'quantity' => 2, 'reorderLevel' => 5, 'supplierID' => 2, 'categoryID' => 1],
            ['productID' => 8, 'productName' => 'Packing Tape', 'sku' => 'PT-008', 'description' => '', 'price' => 4.5, 'quantity' => 0, 'reorderLevel' => 15, 'supplierID' => 3, 'categoryID' => 4],
        ];
    }

    /** TODO(Backend): SELECT * FROM Products WHERE quantity <= reorderLevel */
    public static function lowStock(): array
    {
        return array_values(array_filter(self::all(), fn ($p) => $p['quantity'] <= $p['reorderLevel']));
    }
}
