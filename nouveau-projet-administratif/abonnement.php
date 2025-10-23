<?php
// abonnement.php
require 'auth.php'; // Authentifie l'utilisateur
require 'vendor/autoload.php'; // Stripe SDK
include './includes/header.php';

\Stripe\Stripe::setApiKey('sk_test_votre_clé_stripe'); // ⚠️ Remplace par ta clé privée

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_email = $_SESSION['email'];
    $auto_renew = isset($_POST['auto_renew']) ? true : false;

    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'mode' => 'subscription',
        'line_items' => [[
            'price' => 'price_xxx', // ⚠️ Remplace par ton ID de prix
            'quantity' => 1,
        ]],
        'customer_email' => $user_email,
        'metadata' => [
            'user_id' => $_SESSION['user_id'],
            'auto_renew' => $auto_renew ? '1' : '0',
        ],
        'success_url' => 'https://tonsite.com/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'https://tonsite.com/abonnement.php',
    ]);

    header("Location: " . $checkout_session->url);
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Abonnement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Abonnez-vous à notre service</h2>

    <form method="post">
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="auto_renew" name="auto_renew">
            <label class="form-check-label" for="auto_renew">
                Renouvellement automatique tous les mois
            </label>
        </div>
        <button type="submit" class="btn btn-success">Souscrire pour 5€ / mois</button>
    </form>

</body>
</html>
