<?php
require 'vendor/autoload.php';
require 'config.php';

\Stripe\Stripe::setApiKey('sk_test_TA_CLE_SECRETE');

// Stripe envoie le contenu brut (JSON)
$payload = @file_get_contents("php://input");
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
$endpoint_secret = 'whsec_XXX'; // ⚠️ À récupérer dans ton dashboard Stripe

try {
    $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
} catch (\Exception $e) {
    http_response_code(400);
    exit();
}

// Si l'abonnement est annulé (volontaire ou échec paiement)
if ($event->type === 'customer.subscription.deleted') {
    $subscription = $event->data->object;
    $stmt = $pdo->prepare("UPDATE abonnements SET statut = ? WHERE stripe_subscription_id = ?");
    $stmt->execute(['annulé', $subscription->id]);
}

http_response_code(200);
echo 'Webhook reçu.';
