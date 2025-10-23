<?php
require 'auth.php';
require 'vendor/autoload.php';
require 'config.php';

\Stripe\Stripe::setApiKey('sk_test_TA_CLE_SECRETE');

$stmt = $pdo->prepare("SELECT * FROM abonnements WHERE id_user = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$abo = $stmt->fetch();

$info = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($abo['stripe_subscription_id'])) {
    \Stripe\Subscription::update($abo['stripe_subscription_id'], [
        'cancel_at_period_end' => true,
    ]);

    $pdo->prepare("UPDATE abonnements SET statut = ? WHERE id = ?")->execute(['en_cours_vers_annulation', $abo['id']]);

    $info = "Votre abonnement sera annulé à la fin de la période en cours.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon abonnement</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Mon abonnement</h2>

    <?php if ($abo): ?>
        <p><strong>Statut :</strong> <?= htmlspecialchars($abo['statut']) ?></p>
        <p><strong>Date de début :</strong> <?= htmlspecialchars($abo['start_date']) ?></p>

        <?php if ($abo['statut'] === 'active'): ?>
            <form method="post">
                <button type="submit" class="btn btn-danger">Se désabonner</button>
            </form>
        <?php elseif ($abo['statut'] === 'en_cours_vers_annulation'): ?>
            <div class="alert alert-info mt-3">Désabonnement en cours.</div>
        <?php else: ?>
            <div class="alert alert-warning mt-3">Abonnement inactif.</div>
        <?php endif; ?>

        <?php if ($info): ?>
            <div class="alert alert-success mt-3"><?= $info ?></div>
        <?php endif; ?>
    <?php else: ?>
        <p>Aucun abonnement actif.</p>
    <?php endif; ?>
</body>
</html>
