<?php
require_once __DIR__ . '/includes/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/includes/phpmailer/phpmailer/src/Exception.php';
require_once __DIR__ . '/includes/phpmailer/phpmailer/src/SMTP.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();


function sendPasswordResetEmail($toEmail, $resetLink) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $_ENV['SMTP_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['SMTP_USERNAME'];
        $mail->Password   = $_ENV['SMTP_PASSWORD'];
        $mail->SMTPSecure = 'tls';
        $mail->Port       = $_ENV['SMTP_PORT'];

        $mail->setFrom($_ENV['SMTP_FROM_EMAIL'], $_ENV['SMTP_FROM_NAME']);
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Réinitialisation de votre mot de passe';
        $mail->Body    = "Bonjour,<br><br>Veuillez cliquer sur le lien ci-dessous pour réinitialiser votre mot de passe :<br><br>
                         <a href='$resetLink'>$resetLink</a><br><br>Ce lien expirera dans 1 heure.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Erreur mail : " . $mail->ErrorInfo);
        return false;
    }
}
?>
