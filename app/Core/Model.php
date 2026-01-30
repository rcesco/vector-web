<?php

namespace App\Core;

abstract class Model
{
    protected static string $table;
    protected static string $primaryKey = 'id';

    public static function all(): array
    {
        $sql = "SELECT * FROM " . static::$table;
        return Database::query($sql)->fetchAll();
    }

    public static function find($id): ?array
    {
        $sql = "SELECT * FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?";
        $result = Database::query($sql, [$id])->fetch();
        return $result ?: null;
    }

    public static function findBy(string $column, $value): ?array
    {
        $sql = "SELECT * FROM " . static::$table . " WHERE {$column} = ?";
        $result = Database::query($sql, [$value])->fetch();
        return $result ?: null;
    }

    public static function where(string $column, $value): array
    {
        $sql = "SELECT * FROM " . static::$table . " WHERE {$column} = ?";
        return Database::query($sql, [$value])->fetchAll();
    }

    public static function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO " . static::$table . " ({$columns}) VALUES ({$placeholders})";
        Database::query($sql, array_values($data));

        return (int) Database::lastInsertId();
    }

    public static function update($id, array $data): bool
    {
        $sets = implode(' = ?, ', array_keys($data)) . ' = ?';

        $sql = "UPDATE " . static::$table . " SET {$sets} WHERE " . static::$primaryKey . " = ?";
        $params = array_merge(array_values($data), [$id]);

        Database::query($sql, $params);
        return true;
    }

    public static function delete($id): bool
    {
        $sql = "DELETE FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?";
        Database::query($sql, [$id]);
        return true;
    }

    public static function count(): int
    {
        $sql = "SELECT COUNT(*) as total FROM " . static::$table;
        return (int) Database::query($sql)->fetch()['total'];
    }

    public static function countWhere(string $column, $value): int
    {
        $sql = "SELECT COUNT(*) as total FROM " . static::$table . " WHERE {$column} = ?";
        return (int) Database::query($sql, [$value])->fetch()['total'];
    }
}
