<?php
declare(strict_types=1);

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function is_post(): bool { return (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'); }

function session_start_safe(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}

function url(array $config, string $path = ''): string {
  $base = rtrim($config['paths']['base_url'] ?? '', '/');
  if ($path === '' || $path === '/') return $base;
  return $base . '/' . ltrim($path, '/');
}

function csrf_token(array $config): string {
  session_start_safe();
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return hash_hmac('sha256', $_SESSION['csrf'], $config['security']['csrf_key']);
}

function csrf_validate(array $config, ?string $token): bool {
  session_start_safe();
  if (empty($_SESSION['csrf']) || !$token) return false;
  $expected = hash_hmac('sha256', $_SESSION['csrf'], $config['security']['csrf_key']);
  return hash_equals($expected, $token);
}

function valid_email(string $email): bool {
  return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function valid_phone(string $phone): bool {
  $p = preg_replace('/\s+/', '', $phone);
  return (bool) preg_match('/^\+?[0-9().-]{8,20}$/', $p);
}

function log_write(string $path, string $line): void {
  $dir = dirname($path);
  if (!is_dir($dir)) @mkdir($dir, 0775, true);
  @file_put_contents($path, $line . PHP_EOL, FILE_APPEND);
}

function normalize_linebreaks(string $s): string {
  return str_replace(["\r\n", "\r"], "\n", $s);
}

function header_injection_guard(array $data, array $fields): bool {
  foreach ($fields as $k) {
    if (isset($data[$k]) && preg_match("/\r|\n/", (string)$data[$k])) return false;
  }
  return true;
}

function build_contact_body(array $data): string {
  $msg = normalize_linebreaks((string)($data['message'] ?? ''));
  return "Nouvelle demande — Électricien Urgence\n\n"
    . "Nom: " . ($data['name'] ?? '') . "\n"
    . "Email: " . ($data['email'] ?? '') . "\n"
    . "Téléphone: " . ($data['phone'] ?? '') . "\n"
    . "Ville: " . ($data['city'] ?? '') . "\n"
    . "Type: " . ($data['service'] ?? '') . "\n"
    . "Urgence: " . ($data['urgency'] ?? '') . "\n\n"
    . "Message:\n" . $msg . "\n\n"
    . "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'n/a') . "\n"
    . "User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'n/a') . "\n";
}

function send_contact_mail(array $config, array $data): bool {
  $subject = 'Urgence électricité — ' . ($data['service'] ?? 'Demande');
  $body = build_contact_body($data);

  if (!empty($config['mail']['dry_run'])) {
    log_write(__DIR__ . '/../storage/logs/mail.log', date('c') . " DRY RUN\n" . $subject . "\n" . $body . "\n---");
    return true;
  }

  if (!header_injection_guard($data, ['name','email','phone','city','service','urgency'])) return false;

  if (!empty($config['mail']['smtp_enabled'])) {
    return send_contact_mail_smtp_phpmailer($config, $data, $subject, $body);
  }

  $to = $config['site']['email_to'];
  $from = $config['mail']['from_email'];

  $headers = [];
  $headers[] = "From: {$config['site']['name']} <{$from}>";
  $headers[] = "Reply-To: " . ($data['email'] ?? $from);
  $headers[] = "Content-Type: text/plain; charset=UTF-8";

  return mail($to, $subject, $body, implode("\r\n", $headers));
}

function send_contact_mail_smtp_phpmailer(array $config, array $data, string $subject, string $body): bool {
  $autoload = __DIR__ . '/../vendor/autoload.php';
  if (!file_exists($autoload)) {
    log_write(__DIR__ . '/../storage/logs/mail-error.log', date('c') . " PHPMailer missing vendor/autoload.php");
    return false;
  }
  require_once $autoload;

  $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host       = $config['mail']['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['mail']['smtp_username'];
    $mail->Password   = $config['mail']['smtp_password'];
    $mail->SMTPSecure = $config['mail']['smtp_secure'];
    $mail->Port       = (int) $config['mail']['smtp_port'];

    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['mail']['from_email'], $config['site']['name']);
    $mail->addAddress($config['site']['email_to']);
    $mail->addReplyTo((string)$data['email'], (string)$data['name']);

    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = $body;

    return $mail->send();
  } catch (\Throwable $e) {
    log_write(__DIR__ . '/../storage/logs/mail-error.log', date('c') . " PHPMailer error: " . $e->getMessage());
    return false;
  }
}
