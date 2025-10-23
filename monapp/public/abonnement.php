<?php
session_start();
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';

if (isset($_GET['message']) && $_GET['message'] === 'abonnement') {
    $message = "⛔ Cette page est réservée aux abonnés. Veuillez souscrire pour y accéder.";
}

 if (!empty($message)) : ?>
    <div class="alert alert-danger text-center" role="alert">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>
<div class="container mt-5">
    <h2 class="text-center">Abonnement</h2>
    <p class="text-center">Souscrivez à notre service pour 5€/mois</p>

    <form action="../src/controllers/AbonnementController.php" method="POST" class="mt-4 text-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="recurrence" id="recurrence" checked>
            <label class="form-check-label" for="recurrence">
                Paiement récurrent chaque mois
            </label>
        </div>
        <button type="submit" name="subscribe" class="btn btn-primary mt-3">S'abonner</button>
    </form>
    <form class="mt-4 text-center" action="unsubscribe.php" method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler votre abonnement ?');">
        <button type="submit" class="btn btn-danger">Se désabonner</button>
    </form>
</div>
<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>