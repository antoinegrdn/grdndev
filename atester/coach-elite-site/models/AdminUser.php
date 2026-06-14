<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

final class AdminUser
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare("SELECT * FROM admin_users WHERE email=:email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function verifyPassword(array $admin, string $password): bool
    {
        return password_verify($password, $admin['password_hash'] ?? '');
    }
}
