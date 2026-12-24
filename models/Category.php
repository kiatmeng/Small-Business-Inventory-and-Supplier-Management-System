<?php
require_once __DIR__ . '/../config/database.php';

class Category
{
    public static function count(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }

    public static function all(): array
    {
        return db()->query('SELECT * FROM categories ORDER BY categoryID')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM categories WHERE categoryID = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare('INSERT INTO categories (categoryName, description) VALUES (?, ?)');
        $stmt->execute([$data['categoryName'], $data['description']]);
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare('UPDATE categories SET categoryName = ?, description = ? WHERE categoryID = ?');
        $stmt->execute([$data['categoryName'], $data['description'], $id]);
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM categories WHERE categoryID = ?')->execute([$id]);
    }
}
