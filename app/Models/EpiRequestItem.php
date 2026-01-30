<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class EpiRequestItem extends Model
{
    protected static string $table = 'epi_request_items';

    public static function getByRequest(int $requestId): array
    {
        $sql = "SELECT i.*, t.name as type_name, t.category
                FROM epi_request_items i
                LEFT JOIN epi_types t ON i.epi_type_id = t.id
                WHERE i.request_id = ?
                ORDER BY i.id";
        return Database::query($sql, [$requestId])->fetchAll();
    }

    public static function createMany(int $requestId, array $items): void
    {
        foreach ($items as $item) {
            self::create([
                'request_id' => $requestId,
                'epi_type_id' => $item['epi_type_id'] ?? null,
                'epi_name' => $item['epi_name'],
                'quantity' => $item['quantity'],
            ]);
        }
    }

    public static function deleteByRequest(int $requestId): void
    {
        $sql = "DELETE FROM epi_request_items WHERE request_id = ?";
        Database::query($sql, [$requestId]);
    }
}
