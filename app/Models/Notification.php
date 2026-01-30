<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Notification extends Model
{
    protected static string $table = 'notifications';

    public static function getByUser(int $userId, int $limit = 10): array
    {
        $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
        return Database::query($sql, [$userId, $limit])->fetchAll();
    }

    public static function getUnreadByUser(int $userId): array
    {
        $sql = "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC";
        return Database::query($sql, [$userId])->fetchAll();
    }

    public static function countUnread(int $userId): int
    {
        $sql = "SELECT COUNT(*) as total FROM notifications WHERE user_id = ? AND is_read = 0";
        return (int) Database::query($sql, [$userId])->fetch()['total'];
    }

    public static function markAsRead(int $id): bool
    {
        return self::update($id, ['is_read' => 1]);
    }

    public static function markAllAsRead(int $userId): void
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
        Database::query($sql, [$userId]);
    }

    public static function notify(int $userId, string $title, string $message, string $type = 'info', ?string $link = null): int
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
        ]);
    }
}
