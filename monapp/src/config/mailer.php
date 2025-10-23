<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../'); // chemin vers le dossier contenant .env
$dotenv->load();

// Maintenant tu peux accéder à tes variables d'environnement comme $_ENV['SMTP_HOST'], etc.



$mail = new PHPMailer(true);

try {


    // Expéditeur
    $mail->setFrom($_ENV['SMTP_EMAIL'], 'Mon APP');
    $mail->isHTML(true); // Format HTML
} catch (Exception $e) {
    echo "Erreur configuration mail : {$mail->ErrorInfo}";
}
