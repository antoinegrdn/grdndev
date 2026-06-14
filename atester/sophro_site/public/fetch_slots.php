<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/slots.php';

header('Content-Type: application/json; charset=utf-8');

$date = $_GET['date'] ?? '';
if (!is_valid_date($date)) {
  echo json_encode(['ok' => false, 'error' => 'Date invalide.']);
  exit;
}

try {
  $slots = get_available_slots($date);
  echo json_encode(['ok' => true, 'slots' => $slots]);
} catch (Throwable $e) {
  echo json_encode(['ok' => false, 'error' => 'Erreur serveur.']);
}
