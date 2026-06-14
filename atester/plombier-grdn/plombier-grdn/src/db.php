<?php
declare(strict_types=1);

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $host = $GLOBALS['ENV']['DB_HOST'] ?? '127.0.0.1';
    $name = $GLOBALS['ENV']['DB_NAME'] ?? '';
    $user = $GLOBALS['ENV']['DB_USER'] ?? '';
    $pass = $GLOBALS['ENV']['DB_PASS'] ?? '';

    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
