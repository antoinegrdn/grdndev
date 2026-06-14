<?php
// lib/db.php
require_once __DIR__ . '/helpers.php';

function db(): PDO {
  static $pdo = null;
  if ($pdo !== null) return $pdo;

  $cfg = config();
  $db = $cfg['db'];

  $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}";
  $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];

  try {
    $pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
  } catch (Throwable $e) {
    http_response_code(500);
    exit('Database connection error.');
  }

  return $pdo;
}
