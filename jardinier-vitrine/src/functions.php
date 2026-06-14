<?php
declare(strict_types=1);

function e(string $value): string {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string {
  // Simple helper si tu héberges le projet dans un sous-dossier
  $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
  $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
  return $dir . '/' . ltrim($path, '/');
}

function active(string $current, string $expected): string {
  return $current === $expected ? 'active' : '';
}

function ensure_dir(string $dir): void {
  if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
  }
}

function save_message(string $dir, array $payload): bool {
  ensure_dir($dir);
  $id = date('Ymd_His') . '_' . bin2hex(random_bytes(4));
  $file = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $id . '.json';
  $payload['id'] = $id;
  $payload['created_at'] = date('c');
  return (bool)file_put_contents($file, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function is_post(): bool {
  return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf_token(): string {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf'];
}

function csrf_validate(?string $token): bool {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
