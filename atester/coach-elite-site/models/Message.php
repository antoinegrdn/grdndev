<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

final class Message
{
    public static function create(array $data): int
    {
        $sql = "INSERT INTO messages (name, email, subject, message, created_at)
                VALUES (:name, :email, :subject, :message, NOW())";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':subject' => $data['subject'],
            ':message' => $data['message'],
        ]);
        return (int)db()->lastInsertId();
    }

    public static function all(int $limit = 100): array
    {
        $stmt = db()->prepare("SELECT * FROM messages ORDER BY id DESC LIMIT :lim");
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
