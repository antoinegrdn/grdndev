<?php
// lib/helpers.php

function config(): array {
  static $cfg = null;
  if ($cfg === null) {
    $cfg = require __DIR__ . '/../config.php';
    date_default_timezone_set($cfg['timezone'] ?? 'Europe/Paris');
  }
  return $cfg;
}

function e(string $value): string {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
  header('Location: ' . $path);
  exit;
}

function is_valid_date(string $date): bool {
  return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $date);
}

function is_valid_time_hm(string $time): bool {
  return (bool)preg_match('/^\d{2}:\d{2}$/', $time);
}
