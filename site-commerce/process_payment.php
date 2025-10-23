<?php
include 'includes/bd.php';
include 'includes/header.php';

require __DIR__ . '/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$paymentMethodId = $data['payment_method_id'] ?? null;

if (!$paymentMethodId) {
    echo json_encode(['error' => 'Méthode de paiement manquante']);
    exit;
}

try {
    // Montant exemple : 2000 = 20.00 EUR (en centimes)
    $amount = 2000;

    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $amount,
        'currency' => 'eur',
        'payment_method' => $paymentMethodId,
        'confirmation_method' => 'manual',
        'confirm' => true,
    ]);

    if ($paymentIntent->status == 'requires_action') {
        // 3D Secure requise
        echo json_encode(['requires_action' => true, 'payment_intent_client_secret' => $paymentIntent->client_secret]);
        exit;
    } else if ($paymentIntent->status == 'succeeded') {
        // Paiement réussi

        // Envoi email de confirmation (exemple simple)
        $mail = new PHPMailer(true);
        try {
            // Configuration SMTP
            $mail->isSMTP();
            $mail->Host       = $_ENV['MAIL_HOST'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['MAIL_USERNAME'];
            $mail->Password   = $_ENV['MAIL_PASSWORD'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $_ENV['MAIL_PORT'];

            $mail->setFrom($_ENV['MAIL_USERNAME'], $_ENV['MAIL_FROM_NAME']);
            $mail->addAddress('SMTP_FROM_EMAI'); // Remplace par l'email réel du client

            $mail->isHTML(true);
            $mail->Subject = 'Confirmation de votre paiement';
            $mail->Body    = '<h1>Merci pour votre paiement</h1><p>Votre commande a bien été prise en compte.</p>';

            $mail->send();
        } catch (Exception $e) {
            // Log erreur ou ignore pour l'exemple
        }

        echo json_encode(['success' => true]);
        exit;
    } else {
        echo json_encode(['error' => 'Paiement non réussi.']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
