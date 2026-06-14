<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/csrf.php';
require_once __DIR__ . '/../lib/slots.php';
require_once __DIR__ . '/../lib/db.php';

csrf_validate();

function clean($s){ return trim((string)$s); }

$first = clean($_POST['first_name'] ?? '');
$last  = clean($_POST['last_name'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$email = clean($_POST['email'] ?? '');
$date  = clean($_POST['date'] ?? '');
$time  = clean($_POST['time'] ?? '');
$note  = clean($_POST['note'] ?? '');

if ($first === '' || $last === '' || $phone === '' || !is_valid_date($date) || !is_valid_time_hm($time)) {
  http_response_code(400);
  exit("Champs invalides.");
}

// Check slot availability at save time
$available = get_available_slots($date);
if (!in_array($time, $available, true)) {
  http_response_code(409);
  exit("Ce créneau n'est plus disponible. Recharge la page et choisis un autre créneau.");
}

$pdo = db();

try {
  $stmt = $pdo->prepare("INSERT INTO appointments
    (first_name,last_name,phone,email,date,time,note,status)
    VALUES (?,?,?,?,?,?,?, 'pending')");
  $stmt->execute([$first, $last, $phone, $email ?: null, $date, $time . ':00', $note ?: null]);

  redirect('/rendezvous_success.php');
} catch (PDOException $e) {
  // Unique key on (date,time) => prevents double booking
  if ((int)($e->errorInfo[1] ?? 0) === 1062) {
    http_response_code(409);
    exit("Ce créneau vient d'être pris. Recharge la page et choisis un autre créneau.");
  }
  http_response_code(500);
  exit("Erreur serveur.");
}
