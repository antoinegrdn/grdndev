<?php
require_once __DIR__ . '/Env.php';

function project_root(): string {
    return realpath(__DIR__ . '/..');
}

function env_load(): void {
    Env::load(project_root() . '/.env');
}

function envv(string $key, ?string $default = null): ?string {
    return Env::get($key, $default);
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function data_path(string $file): string {
    return project_root() . '/data/' . ltrim($file, '/');
}

function read_json(string $file, array $default = []): array {
    $path = data_path($file);
    if (!is_file($path)) return $default;
    $raw = file_get_contents($path);
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $default;
}

function write_json(string $file, array $data): void {
    $path = data_path($file);
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function require_admin(): void {
    session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: /admin/login.php');
        exit;
    }
}
