<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/check_abonnement.php';

// Protéger la page
protectPage();

$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
    header("Location: login.php");
    exit();
}

// Appels aux fonctions
$total = getTotalCA($pdo, $userId);
$moisTotal = getCAMois($pdo, $userId);
$revenusRecents = getCARecents($pdo, $userId);
$aboStatut = getStatutAbonnement($pdo, $userId);
$message = renderMessageAbonnement($aboStatut);
$net = calculNetSansImpot($total, $userId, $pdo);
$urssafMois = calculUrssaf($moisTotal, $userId, $pdo);
$urssafAnnee = calculUrssaf($total, $userId, $pdo);

// Récupération des données utilisateur
$stmt = $pdo->prepare('SELECT avec_impot, type_activite FROM users WHERE id = ?');
$stmt->execute([$userId]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

$impotAnnuel = 0;

if ($userData) {
    // On utilise ta fonction personnalisée
    $impotAnnuel = calculImpotTotalAvecLibera(
        $total,
        $userData['type_activite'], // Exemple: 'prestation artisanale'
        (bool)$userData['avec_impot']
    );
}

// Calcul revenu net estimé après URSSAF + impôt
$netAnnuel = $total - $urssafAnnee - $impotAnnuel;



require_once __DIR__ . '/../src/includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center">Tableau de bord</h2>
    <p class="text-center">
        Bienvenue, <?= htmlspecialchars($_SESSION['user']['nom']) . ' ' . htmlspecialchars($_SESSION['user']['prenom']) ?>.
    </p>
</div>

<?php
$dayOfMonth = (int) date('d'); // Jour du mois actuel en entier
?>

<?php if ($dayOfMonth >= 25): ?>
    <div class="alert alert-warning text-center" role="alert">
        <strong>⚠️ Attention :</strong> N'oubliez pas de déclarer vos revenus avant la fin du mois !
    </div>
<?php endif; ?>

<body class="bg-light">
<div class="container py-5">
  <h1 class="mb-4">📊 Dashboard financier</h1>

  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Chiffre d'affaires du mois HT</h5>
          <p class="fs-3 text-success"><?= number_format($moisTotal, 2, ',', ' ') ?> €</p>  
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Chiffre d'affaires de l'année HT</h5>
          <p class="fs-3 text-primary"><?= number_format($total, 2, ',', ' ') ?> €</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">URSSAF à prévoir ce mois</h5>
          <p class="fs-3 text-danger"><?= number_format($urssafMois, 2, ',', ' ') ?> €</p>  
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">URSSAF sur l'année</h5>
          <p class="fs-3 text-danger"><?= number_format($urssafAnnee, 2, ',', ' ') ?> €</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Impôt estimé (annuel)</h5>
          <p class="fs-3 text-danger"><?= number_format($impotAnnuel, 2, ',', ' ') ?> €</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3">📅 Derniere revenus</h5>
      <ul class="list-group list-group-flush">
        <?php if (!empty($revenusRecents)): ?>
            <?php foreach ($revenusRecents as $revenu): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <span><?= date("d/m/Y", strtotime($revenu['date_facture'])) ?></span>
                  <strong><?= number_format($revenu['montant'], 2, ',', ' ') ?> €</strong>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="list-group-item text-muted">Aucun revenu enregistré</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-12">
      <div class="card shadow-sm border-0">
        <div class="card-body text-center">
          <h5 class="card-title">Revenu net estimé (après URSSAF et impôt)</h5>
          <p class="fs-2 text-success"><?= number_format($netAnnuel, 2, ',', ' ') ?> €</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row text-center mb-4">
    <div class="col-md-4 mb-3">
      <a href="ajouter_facture.php" class="btn btn-outline-primary w-100">Éditer une facture</a>
    </div>
    <div class="col-md-4 mb-3">
      <a href="factures.php" class="btn btn-outline-primary w-100">Voir toutes mes factures</a>
    </div>
    <div class="col-md-4 mb-3">
      <a href="revenus.php" class="btn btn-outline-primary w-100">Voir tous les revenus</a>
    </div>
  </div>

  <div class="mt-5">
    <?php if (isSubscribed($userId, $pdo)) : ?>
        <div class="alert alert-success text-center">
            Votre abonnement est actif. Merci pour votre confiance !
        </div>
        <div class="text-center mt-4">
            <a href="abonnement.php" class="btn btn-success">Gérer mon abonnement</a>
        </div>
    <?php else : ?>
        <div class="alert alert-warning text-center">
            Vous n'avez pas d'abonnement actif. Abonnez-vous pour profiter de tous les services.
        </div>
        <div class="text-center mt-4">
            <a href="abonnement.php" class="btn btn-primary">S'abonner</a>
        </div>
    <?php endif; ?>
  </div>

</div>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
