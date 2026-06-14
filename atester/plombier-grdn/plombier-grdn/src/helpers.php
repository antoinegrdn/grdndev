<?php
declare(strict_types=1);

function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

function is_post(): bool {
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function base_url(string $path = ''): string {
    $base = rtrim(app('APP_BASE_URL', ''), '/');
    $path = '/' . ltrim($path, '/');
    return $base . $path;
}

function flash_set(string $type, string $message): void {
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array {
    if (empty($_SESSION['_flash'])) return null;
    $f = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return is_array($f) ? $f : null;
}

function money_ht(float $n): string {
    return number_format($n, 2, ',', ' ') . ' €';
}
