<?php
include './bdd.php';
include './includes/header.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Total revenus tous mois
$total_revenus = $pdo->prepare("SELECT SUM(montant) FROM revenus WHERE id_user = ?");
$total_revenus->execute([$id_user]);
$total = $total_revenus->fetchColumn();

// Revenus du mois en cours
$mois = date('Y-m');
$revenus_mois = $pdo->prepare("SELECT SUM(montant) FROM revenus WHERE id_user = ? AND DATE_FORMAT(date_revenu, '%Y-%m') = ?");
$revenus_mois->execute([$id_user, $mois]);
$mois_total = $revenus_mois->fetchColumn();

// Derniers revenus
$revenus_recents = $pdo->prepare("SELECT * FROM revenus WHERE id_user = ? ORDER BY date_revenu DESC LIMIT 5");
$revenus_recents->execute([$id_user]);
?>

<body class="bg-light">

<div class="container py-5">
  <h1 class="mb-4">📊 Dashboard financier</h1>

  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Revenus du mois</h5>
          <p class="fs-3 text-success"><?= number_format($mois_total ?: 0, 2, ',', ' ') ?> €</p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Revenus totaux</h5>
          <p class="fs-3 text-primary"><?= number_format($total ?: 0, 2, ',', ' ') ?> €</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3">📅 Derniers revenus</h5>
      <ul class="list-group list-group-flush">
        <?php foreach ($revenus_recents as $revenu): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><?= date("d/m/Y", strtotime($revenu['date_revenu'])) ?></span>
            <strong><?= number_format($revenu['montant'], 2, ',', ' ') ?> €</strong>
          </li>
        <?php endforeach; ?>
        <?php if (empty($revenus_recents)): ?>
          <li class="list-group-item text-muted">Aucun revenu enregistré</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="text-end">
    <a href="revenus.php" class="btn btn-outline-primary">Voir tous les revenus</a>
  </div>

  <?php
$stmt = $pdo->prepare("SELECT statut FROM abonnements WHERE id_user = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$abo = $stmt->fetch();

$statut = $abo['statut'] ?? 'non_abonné';

switch ($statut) {
    case 'active':
        $message = '<div class="alert alert-success">Abonnement actif ✅</div>';
        break;
    case 'en_cours_vers_annulation':
        $message = '<div class="alert alert-warning">Abonnement actif, résiliation prévue à la fin du mois.</div>';
        break;
    default:
        $message = '<div class="alert alert-danger">Aucun abonnement actif ❌</div>';
        break;
}

echo $message;
?>


</div>

</body>
</html>
