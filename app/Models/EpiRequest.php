<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class EpiRequest extends Model
{
    protected static string $table = 'epi_requests';

    public static function getByUser(int $userId): array
    {
        $sql = "SELECT r.*,
                       (SELECT COUNT(*) FROM epi_request_items WHERE request_id = r.id) as items_count
                FROM epi_requests r
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC";
        return Database::query($sql, [$userId])->fetchAll();
    }

    public static function getByStatus(string $status): array
    {
        $sql = "SELECT r.*, u.name as user_name, u.email as user_email,
                       (SELECT COUNT(*) FROM epi_request_items WHERE request_id = r.id) as items_count
                FROM epi_requests r
                JOIN users u ON r.user_id = u.id
                WHERE r.status = ?
                ORDER BY r.created_at DESC";
        return Database::query($sql, [$status])->fetchAll();
    }

    public static function getPending(): array
    {
        return self::getByStatus('pendente');
    }

    public static function getApproved(): array
    {
        return self::getByStatus('aprovada');
    }

    public static function getWithDetails(int $id): ?array
    {
        $sql = "SELECT r.*, u.name as user_name, u.email as user_email, u.department,
                       a.name as approved_by_name
                FROM epi_requests r
                JOIN users u ON r.user_id = u.id
                LEFT JOIN users a ON r.approved_by = a.id
                WHERE r.id = ?";

        $request = Database::query($sql, [$id])->fetch();

        if ($request) {
            $request['items'] = EpiRequestItem::getByRequest($id);
        }

        return $request ?: null;
    }

    public static function getUserPendingRequests(int $userId): array
    {
        $sql = "SELECT r.*,
                       (SELECT COUNT(*) FROM epi_request_items WHERE request_id = r.id) as items_count
                FROM epi_requests r
                WHERE r.user_id = ? AND r.status = 'pendente'
                ORDER BY r.created_at DESC";
        return Database::query($sql, [$userId])->fetchAll();
    }

    public static function getUserApprovedRequests(int $userId): array
    {
        $sql = "SELECT r.*,
                       (SELECT COUNT(*) FROM epi_request_items WHERE request_id = r.id) as items_count
                FROM epi_requests r
                WHERE r.user_id = ? AND r.status = 'aprovada'
                ORDER BY r.created_at DESC";
        return Database::query($sql, [$userId])->fetchAll();
    }

    public static function approve(int $id, int $approvedBy): bool
    {
        $sql = "UPDATE epi_requests SET status = 'aprovada', approved_by = ?, approved_at = NOW() WHERE id = ?";
        Database::query($sql, [$approvedBy, $id]);
        return true;
    }

    public static function reject(int $id, int $approvedBy, string $reason): bool
    {
        $sql = "UPDATE epi_requests SET status = 'rejeitada', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE id = ?";
        Database::query($sql, [$approvedBy, $reason, $id]);
        return true;
    }

    public static function markAsDelivered(int $id): bool
    {
        return self::update($id, ['status' => 'entregue']);
    }

    public static function countByStatus(string $status): int
    {
        return self::countWhere('status', $status);
    }

    public static function getStats(): array
    {
        $sql = "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as pendentes,
                    SUM(CASE WHEN status = 'aprovada' THEN 1 ELSE 0 END) as aprovadas,
                    SUM(CASE WHEN status = 'rejeitada' THEN 1 ELSE 0 END) as rejeitadas,
                    SUM(CASE WHEN status = 'entregue' THEN 1 ELSE 0 END) as entregues
                FROM epi_requests";
        return Database::query($sql)->fetch();
    }

    public static function getAll(?string $status = null): array
    {
        $sql = "SELECT r.*, u.name as user_name, u.email as user_email, u.department,
                       a.name as approved_by_name,
                       (SELECT COUNT(*) FROM epi_request_items WHERE request_id = r.id) as items_count
                FROM epi_requests r
                JOIN users u ON r.user_id = u.id
                LEFT JOIN users a ON r.approved_by = a.id";

        $params = [];
        if ($status) {
            $sql .= " WHERE r.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY r.created_at DESC";

        return Database::query($sql, $params)->fetchAll();
    }

    public static function getByUserWithConfirmations(int $userId): array
    {
        $sql = "SELECT r.*,
                       a.name as approved_by_name,
                       c.id as confirmation_id, c.signature_image, c.selfie_image, c.confirmed_at
                FROM epi_requests r
                LEFT JOIN users a ON r.approved_by = a.id
                LEFT JOIN epi_confirmations c ON c.request_id = r.id
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC";

        $requests = Database::query($sql, [$userId])->fetchAll();

        foreach ($requests as &$request) {
            $request['items'] = EpiRequestItem::getByRequest($request['id']);
        }

        return $requests;
    }
}
