<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/csrf.php';

csrf_validate();

// Honeypot
if (!empty($_POST['website'] ?? '')) {
  redirect('/contact_success.php');
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
  http_response_code(400);
  exit('Champs invalides.');
}

// Minimal email send (you can replace with PHPMailer)
$cfg = config();
$to = $cfg['contact']['to_email'] ?? '';
if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
  $subject = "Nouveau message — " . ($cfg['site_name'] ?? 'Site');
  $body = "Nom: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";
  @mail($to, $subject, $body, "From: {$to}\r\nReply-To: {$email}");
}

redirect('/contact_success.php');
