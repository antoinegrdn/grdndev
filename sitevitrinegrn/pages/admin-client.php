<?php
// Connexion à la base de données
include '../bdd.php';


// Récupération des données
$sql = "SELECT * FROM clients ORDER BY date_envoi DESC";
$stmt = $pdo->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin - Liste des clients</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <style>

  </style>
</head>
<body class="container py-5">

  <h1 class="mb-4">Liste des demandes client</h1>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Entreprise</th>
          <th>Présentation</th>
          <th>Couleurs</th>
          <th>SIRET</th>
          <th>Téléphone</th>
          <th>Images</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clients as $client): ?>
          <tr>
            <td><?= $client['id'] ?></td>
            <td><?= htmlspecialchars($client['prenom']) ?> <?= htmlspecialchars($client['nom']) ?></td>
            <td><?= htmlspecialchars($client['email']) ?></td>
            <td><?= htmlspecialchars($client['entreprise']) ?></td>
            <td><?= nl2br(htmlspecialchars($client['presentation'])) ?></td>
            <td><?= htmlspecialchars($client['couleurs']) ?></td>
            <td><?= htmlspecialchars($client['siret']) ?></td>
            <td><?= htmlspecialchars($client['telephone']) ?></td>
            <td>
              <?php
              if (!empty($client['images'])) {
                  $imgs = explode(',', $client['images']);
                  foreach ($imgs as $img) {
                      echo "<a href='$img' target='_blank'>Voir</a><br>";
                  }
              } else {
                  echo 'Aucune';
              }
              ?>
            </td>
            <td><?= $client['date_envoi'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
