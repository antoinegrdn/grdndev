<?php
// Connexion BDD
include './bdd.php';
include '/.includes/header.php';


// Récupération des factures non payées
$factures = $pdo->query("SELECT * FROM factures WHERE statut != 'payée' ORDER BY date_creation DESC")->fetchAll();
?>

<body class="bg-light p-4">

  <div class="container">
    <h1 class="mb-4">Mes Factures</h1>

    <table class="table table-bordered table-hover bg-white">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Client</th>
          <th>Description</th>
          <th>Montant</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($factures as $facture): ?>
          <tr>
            <td><?= $facture['id'] ?></td>
            <td><?= htmlspecialchars($facture['client']) ?></td>
            <td><?= htmlspecialchars($facture['description']) ?></td>
            <td><?= number_format($facture['montant'], 2, ',', ' ') ?> €</td>
            <td><?= date("d/m/Y", strtotime($facture['date_creation'])) ?></td>
            <td><span class="badge bg-warning"><?= $facture['statut'] ?></span></td>
            <td>
              <form action="payer_facture.php" method="POST">
                <input type="hidden" name="id_facture" value="<?= $facture['id'] ?>">
                <button type="submit" class="btn btn-success btn-sm">✅ Payée</button>
              </form>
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
