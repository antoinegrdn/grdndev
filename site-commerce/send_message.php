<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php'; // si le dossier est au-dessus

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function loadEnv($path = '.env') {
    if (!file_exists($path)) return [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $env[trim($key)] = trim($value);
        }
    }
    return $env;
}

try {
    $env = loadEnv(__DIR__ . '/.env');
    if (!isset($env['SMTP_HOST'], $env['SMTP_USERNAME'], $env['SMTP_PASSWORD'], $env['SMTP_PORT'], $env['SMTP_FROM_EMAIL'], $env['SMTP_FROM_NAME'])) {
        throw new Exception("Configuration .env incomplète.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST['botcheck'])) {
            die("Spam détecté.");
        }

        $name    = htmlspecialchars($_POST['name'] ?? '');
        $email   = htmlspecialchars($_POST['email'] ?? '');
        $message = htmlspecialchars($_POST['message'] ?? '');

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = $env['SMTP_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $env['SMTP_USERNAME'];
        $mail->Password   = $env['SMTP_PASSWORD'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $env['SMTP_PORT'];

        $mail->setFrom($env['SMTP_FROM_EMAIL'], $env['SMTP_FROM_NAME']);
        $mail->addAddress($env['SMTP_FROM_EMAIL']);
        $mail->addReplyTo($email, $name);

        $mail->isHTML(false);
        $mail->Subject = "Nouveau message de $name via formulaire contact";
        $mail->Body    = "Nom : $name\nEmail : $email\n\nMessage :\n$message";

        $mail->send();
        header ('Location:  index.php');
        exit;
    }
} catch (Throwable $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
