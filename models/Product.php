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
}
