<?php
declare(strict_types=1);

/**
 * 1) Charger .env d'abord
 */
require_once __DIR__ . '/env.php';
$GLOBALS['ENV'] = env_load(__DIR__ . '/../.env');

function app(string $key, string $default = ''): string {
  return $GLOBALS['ENV'][$key] ?? $default;
}

/**
 * Mode démo (portfolio)
 * Mets DEMO_MODE=1 dans .env pour activer le bouton "Accéder à la démo"
 */
function demo_mode(): bool {
  return app('DEMO_MODE', '0') === '1';
}

/**
 * 2) Logs PHP -> fichier (mutualisé)
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

$logDir = __DIR__ . '/../storage/logs';
if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
ini_set('error_log', $logDir . '/php-error.log');

/**
 * 3) Sessions (mutualisé OVH + sous-dossier)
 */
$sessionDir = __DIR__ . '/../storage/sessions';
if (!is_dir($sessionDir)) @mkdir($sessionDir, 0775, true);
ini_set('session.save_path', $sessionDir);

// IMPORTANT: ton site tourne dans /plombier-grdn
$basePath = app('BASE_PATH', '/plombier-grdn'); // optionnel dans .env
session_name('PLMBSESSID');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
  'lifetime' => 0,
  'path' => rtrim($basePath, '/') . '/',
  'domain' => '',
  'secure' => $https,   // auto
  'httponly' => true,
  'samesite' => 'Lax',
]);

session_start();

/**
 * 4) Charger le reste
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
