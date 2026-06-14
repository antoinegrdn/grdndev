<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

final class Program
{
    public static function all(): array
    {
        return db()->query("SELECT * FROM programs ORDER BY sort_order ASC, id DESC")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare("SELECT * FROM programs WHERE id=:id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $sql = "INSERT INTO programs (title, subtitle, price_eur, duration_weeks, description, is_featured, sort_order, created_at)
                VALUES (:title,:subtitle,:price,:duration,:description,:featured,:sort_order,NOW())";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            ':title' => $data['title'],
            ':subtitle' => $data['subtitle'],
            ':price' => $data['price_eur'],
            ':duration' => $data['duration_weeks'],
            ':description' => $data['description'],
            ':featured' => $data['is_featured'],
            ':sort_order' => $data['sort_order'],
        ]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $sql = "UPDATE programs
                SET title=:title, subtitle=:subtitle, price_eur=:price, duration_weeks=:duration,
                    description=:description, is_featured=:featured, sort_order=:sort_order
                WHERE id=:id";
        $stmt = db()->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':subtitle' => $data['subtitle'],
            ':price' => $data['price_eur'],
            ':duration' => $data['duration_weeks'],
            ':description' => $data['description'],
            ':featured' => $data['is_featured'],
            ':sort_order' => $data['sort_order'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = db()->prepare("DELETE FROM programs WHERE id=:id");
        $stmt->execute([':id' => $id]);
    }
}
