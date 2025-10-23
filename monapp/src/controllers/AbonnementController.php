<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../vendor/autoload.php'; // Stripe autoload

\Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY'));

if (!isset($_SESSION['user'])) {
    header('Location: ../../public/login.php');
    exit;
}

$id_user = $_SESSION['user']['id'];

if (isset($_POST['subscribe'])) {
    $isRecurring = isset($_POST['recurrence']) ? true : false;

    try {
        // Création d'un client Stripe (ou récupération via email si déjà existant)
        $customer = \Stripe\Customer::create([
            'email' => $_SESSION['user']['email']
        ]);

       if ($isRecurring) {
    // Paiement récurrent (abonnement mensuel)
    $subscription = \Stripe\Subscription::create([
        'customer' => $customer->id,
        'items' => [[
            'price' => getenv('STRIPE_MONTHLY_PRICE_ID'), // ID du prix récurrent défini dans Stripe
        ]],
        'payment_behavior' => 'default_incomplete',
        'expand' => ['latest_invoice.payment_intent'],
    ]);

    // Insertion en base de données pour enregistrer l'abonnement
    $montant = 5; // Exemple montant, adapte si tu peux récupérer le vrai montant
    $stmt = $pdo->prepare("INSERT INTO abonnements (id_user, email_client, date_debut, montant, statut, stripe_subscription_id, frequence, created_at) VALUES (?, ?, NOW(), ?, 'actif', ?, 'mensuel', NOW())");
    $stmt->execute([
        $id_user,
        $_SESSION['user']['email'],
        $montant,
        $subscription->id
    ]);

    header("Location: https://billing.stripe.com/p/session/" . $subscription->latest_invoice->payment_intent->client_secret);
    exit;

} else {
    // Paiement unique (non récurrent)
    $checkout_session = \Stripe\Checkout\Session::create([
        'customer_email' => $_SESSION['user']['email'],
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price' => getenv('STRIPE_ONE_TIME_PRICE_ID'),
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => 'http://localhost:8000/public/dashboard.php?payment=success',
        'cancel_url' => 'http://localhost:8000/public/abonnement.php?payment=cancel',
    ]);

    header("Location: " . $checkout_session->url);
    exit;
}


    } catch (Exception $e) {
        echo "Erreur lors du paiement : " . $e->getMessage();
    }
}
?>
