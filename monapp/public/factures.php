<?php
// Connexion BDD
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/auth.php'; // vérifications de session ici
require_once __DIR__ . '/../src/includes/check_abonnement.php';

$userId = $_SESSION['user']['id']; // L'id utilisateur en session

require_once __DIR__ . '/../src/includes/header.php';



if ($userId) {
    // Exemple de fonction pour récupérer factures (à définir dans functions.php)
    $factures = getFacturesByUser($pdo, $userId);
} else {
    $factures = [];
}
?>

<body class="bg-light p-4">

  <div class="container">
    <h1 class="mb-4">Mes Factures</h1>
    
<table class="table table-bordered table-hover bg-white">
  <thead class="table-light">
    <tr>
      <th>N°</th>
      <th>Client</th>
      <th>Description</th>
      <th>Montant</th>
      <th>Date</th>
      <th>Payée</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($factures as $facture): ?>
      <tr>
        <td><?= htmlspecialchars($facture['id']) ?></td>
        <td><?= htmlspecialchars($facture['client_nom'] ?? 'Client inconnu') ?></td>
        <td><?= htmlspecialchars($facture['description']) ?></td>
        <td><?= number_format((float)$facture['montant'], 2, ',', ' ') ?> €</td>
        <td><?= date("d/m/Y", strtotime($facture['date_facture'])) ?></td>
        <td>
          <form method="post" action="update_payee.php" style="margin: 0;">
            <input type="hidden" name="facture_id" value="<?= $facture['id'] ?>">
            <input type="checkbox" name="payee" value="1" <?= $facture['payee'] ? 'checked' : '' ?> onchange="this.form.submit()">
          </form>
        </td>
        <td>
          <a href="modifier_facture.php?id=<?= $facture['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
          <a href="supprimer_facture.php?id=<?= $facture['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette facture ?')">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>


    <?php if (count($factures) === 0): ?>
      <div class="alert alert-success">Toutes les factures sont payées 👌</div>
    <?php endif; ?>
  </div>

</body>
</html>
