<?php
// Connexion BDD
include './bdd.php';
include './includes/header.php';

// Récupération des revenus groupés par mois
$revenus = $pdo->query("
  SELECT 
    DATE_FORMAT(date_revenu, '%Y-%m') AS mois,
    SUM(montant) AS total
  FROM revenus
  WHERE id_user = $id_user
  GROUP BY mois
  ORDER BY mois DESC
")->fetchAll();
?>


<body class="bg-light p-4">

  <div class="container">
    <h1 class="mb-4">📊 Revenus mensuels</h1>

    <table class="table table-bordered table-hover bg-white">
      <thead class="table-light">
        <tr>
          <th>Mois</th>
          <th>Total des revenus</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($revenus as $ligne): ?>
          <tr>
            <td><?= date("F Y", strtotime($ligne['mois'] . "-01")) ?></td>
            <td><?= number_format($ligne['total'], 2, ',', ' ') ?> €</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (count($revenus) === 0): ?>
      <div class="alert alert-info">Aucun revenu enregistré pour l’instant.</div>
    <?php endif; ?>
  </div>

</body>
</html>
