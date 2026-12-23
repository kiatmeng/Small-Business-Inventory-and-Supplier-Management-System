<?php
class Category
{
    /** TODO(Backend): SELECT COUNT(*) FROM Categories */
    public static function count(): int
    {
        return count(self::all());
    }

    /** TODO(Backend): SELECT * FROM Categories */
    public static function all(): array
    {
        return [
            ['categoryID' => 1, 'categoryName' => 'Computer Accessories', 'description' => 'Mice, keyboards and stands'],
            ['categoryID' => 2, 'categoryName' => 'Cables', 'description' => 'USB and display cables'],
            ['categoryID' => 3, 'categoryName' => 'Stationery', 'description' => 'Paper and pens'],
            ['categoryID' => 4, 'categoryName' => 'Packaging', 'description' => 'Tape and boxes'],
        ];
    }
}
