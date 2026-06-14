<?php
// seed_admin.php
// Run once, then delete this file.
// Usage: php seed_admin.php admin@example.com StrongPassword123

require_once __DIR__ . '/lib/db.php';

if (php_sapi_name() !== 'cli') {
  http_response_code(403);
  exit("CLI only.");
}

$email = $argv[1] ?? '';
$pass  = $argv[2] ?? '';

if (!$email || !$pass) {
  echo "Usage: php seed_admin.php admin@example.com StrongPassword123\n";
  exit(1);
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$pdo = db();
$stmt = $pdo->prepare("INSERT INTO admin_users (email, password_hash) VALUES (?, ?)");
$stmt->execute([$email, $hash]);

echo "Admin created: {$email}\n";
