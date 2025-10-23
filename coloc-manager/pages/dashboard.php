<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <main class="container mt-5">
    <h2 class="text-center">Tableau de bord</h2>
    <p class="text-center">Bienvenue dans votre espace colocataire. Ici vous pourrez gérer les dépenses, voir le calendrier, inviter vos colocs et bien plus !</p>
    <div class="d-flex justify-content-center gap-3">
      <a href="depense.php" class="btn btn-outline-success">Voir les dépenses</a>
      <a href="calendar.php" class="btn btn-outline-primary">Accéder au calendrier</a>
      <a href="invite.php" class="btn btn-outline-secondary">Inviter un coloc</a>
    </div>
  </main>

</body>
</html>


<?php include '../includes/footer.php'; ?>
