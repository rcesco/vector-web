<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class User extends Model
{
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array
    {
        return self::findBy('email', $email);
    }

    public static function authenticate(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }

        return null;
    }

    public static function createUser(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return self::create($data);
    }

    public static function updatePassword(int $id, string $newPassword): bool
    {
        return self::update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }

    public static function getActiveUsers(): array
    {
        $sql = "SELECT * FROM users WHERE is_active = 1 ORDER BY name";
        return Database::query($sql)->fetchAll();
    }

    public static function getSupervisors(): array
    {
        $sql = "SELECT * FROM users WHERE role IN ('admin', 'supervisor') AND is_active = 1 ORDER BY name";
        return Database::query($sql)->fetchAll();
    }
}
