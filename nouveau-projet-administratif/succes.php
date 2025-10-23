<?php
require 'auth.php';
require 'vendor/autoload.php';
require 'config.php'; // ta connexion PDO

\Stripe\Stripe::setApiKey('sk_test_TA_CLE_SECRETE');

if (!isset($_GET['session_id'])) {
    die('Session Stripe manquante.');
}

$session_id = $_GET['session_id'];
$session = \Stripe\Checkout\Session::retrieve($session_id);

// Vérifie si le paiement est déjà enregistré
$stmt = $pdo->prepare("SELECT COUNT(*) FROM abonnements WHERE stripe_subscription_id = ?");
$stmt->execute([$session->subscription]);
if ($stmt->fetchColumn() > 0) {
    header("Location: dashboard.php");
    exit;
}

$subscription = \Stripe\Subscription::retrieve($session->subscription);

// Enregistre dans la base
$stmt = $pdo->prepare("INSERT INTO abonnements (id_user, stripe_subscription_id, statut, auto_renew, start_date) VALUES (?, ?, ?, ?, NOW())");
$stmt->execute([
    $_SESSION['user_id'],
    $subscription->id,
    $subscription->status,
    $session->metadata->auto_renew ?? '1'
]);

header("Location: dashboard.php");
exit;
