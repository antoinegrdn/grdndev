<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

final class Reservation
{
    public static function create(array $data): int
    {
        $sql = "INSERT INTO reservations (name, email, phone, program_id, session_type, reserved_date, reserved_time, status, created_at)
                VALUES (:name,:email,:phone,:program_id,:session_type,:rdate,:rtime,'pending',NOW())";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':program_id' => $data['program_id'],
            ':session_type' => $data['session_type'],
            ':rdate' => $data['reserved_date'],
            ':rtime' => $data['reserved_time'],
        ]);
        return (int)db()->lastInsertId();
    }

    public static function all(int $limit = 200): array
    {
        $sql = "SELECT r.*, p.title AS program_title
                FROM reservations r
                LEFT JOIN programs p ON p.id = r.program_id
                ORDER BY r.id DESC
                LIMIT :lim";
        $stmt = db()->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): void
    {
        $allowed = ['pending','confirmed','cancelled'];
        if (!in_array($status, $allowed, true)) return;

        $stmt = db()->prepare("UPDATE reservations SET status=:s WHERE id=:id");
        $stmt->execute([':s' => $status, ':id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare("DELETE FROM reservations WHERE id=:id");
        $stmt->execute([':id' => $id]);
    }
}
