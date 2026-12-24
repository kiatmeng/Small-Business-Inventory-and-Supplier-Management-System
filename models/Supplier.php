<?php
require_once __DIR__ . '/../config/database.php';

class Supplier
{
    public static function count(): int
    {
        return (int) db()->query('SELECT COUNT(*) FROM suppliers')->fetchColumn();
    }

    public static function all(): array
    {
        return db()->query('SELECT * FROM suppliers ORDER BY supplierID')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM suppliers WHERE supplierID = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = db()->prepare(
            'INSERT INTO suppliers (supplierName, contactPerson, phone, email, address) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['supplierName'], $data['contactPerson'], $data['phone'], $data['email'], $data['address'],
        ]);
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare(
            'UPDATE suppliers SET supplierName = ?, contactPerson = ?, phone = ?, email = ?, address = ?
             WHERE supplierID = ?'
        );
        $stmt->execute([
            $data['supplierName'], $data['contactPerson'], $data['phone'], $data['email'], $data['address'], $id,
        ]);
    }

    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM suppliers WHERE supplierID = ?')->execute([$id]);
    }
}
