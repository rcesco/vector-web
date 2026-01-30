<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class EpiConfirmation extends Model
{
    protected static string $table = 'epi_confirmations';

    public static function getByRequest(int $requestId): ?array
    {
        return self::findBy('request_id', $requestId);
    }

    public static function createConfirmation(array $data): int
    {
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null;
        $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? null;

        return self::create($data);
    }

    public static function hasConfirmation(int $requestId): bool
    {
        return self::getByRequest($requestId) !== null;
    }
}
