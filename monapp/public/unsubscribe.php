<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/auth.php'; // Si tu as une fonction protectPage()
require_once __DIR__ . '/../../vendor/autoload.php'; // Stripe autoload

\Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY'));

// Protéger la page (à adapter selon ta fonction)
if (!isset($_SESSION['user'])) {
    header('Location: ../../public/login.php');
    exit;
}

$id_user = $_SESSION['user']['id'];

try {
    // Récupérer l'abonnement actif de l'utilisateur
    $stmt = $pdo->prepare("SELECT id, stripe_subscription_id FROM abonnements WHERE id_user = ? AND statut = 'actif' LIMIT 1");
    $stmt->execute([$id_user]);
    $abonnement = $stmt->fetch();

    if (!$abonnement) {
        die("Vous n'avez pas d'abonnement actif.");
    }

    $stripeSubscriptionId = $abonnement['stripe_subscription_id'];

    // Annuler l'abonnement Stripe
    $subscription = \Stripe\Subscription::retrieve($stripeSubscriptionId);
    $subscription->cancel();

    // Mettre à jour le statut dans la base de données
    $stmtUpdate = $pdo->prepare("UPDATE abonnements SET statut = 'inactif', date_fin = NOW() WHERE id = ?");
    $stmtUpdate->execute([$abonnement['id']]);

    echo "<div class='alert alert-success'>Votre abonnement a été annulé avec succès.</div>";

} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Erreur lors de l'annulation : " . htmlspecialchars($e->getMessage()) . "</div>";
}
