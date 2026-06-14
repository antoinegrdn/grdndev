<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/csrf.php';

admin_require_login();
csrf_validate();

$id = (int)($_POST['id'] ?? 0);
$status = (string)($_POST['status'] ?? '');

$allowed = ['pending','confirmed','cancelled'];
if (!in_array($status, $allowed, true)) {
  http_response_code(400);
  exit('Status invalide.');
}

$pdo = db();
$stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
$stmt->execute([$status, $id]);

header("Location: /admin/rdv_show.php?id={$id}");
exit;
