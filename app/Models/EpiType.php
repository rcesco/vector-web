<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class EpiType extends Model
{
    protected static string $table = 'epi_types';

    public static function getActive(): array
    {
        $sql = "SELECT * FROM epi_types WHERE is_active = 1 ORDER BY name";
        return Database::query($sql)->fetchAll();
    }

    public static function getByCategory(string $category): array
    {
        $sql = "SELECT * FROM epi_types WHERE category = ? AND is_active = 1 ORDER BY name";
        return Database::query($sql, [$category])->fetchAll();
    }

    public static function getCategories(): array
    {
        $sql = "SELECT DISTINCT category FROM epi_types WHERE category IS NOT NULL ORDER BY category";
        return Database::query($sql)->fetchAll(\PDO::FETCH_COLUMN);
    }
}
