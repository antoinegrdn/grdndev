<?php
    include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CoLoc'Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

  <!-- Accueil -->
  <main class="container text-center mt-5">
    <h2>Bienvenue sur <strong>CoLoc'Manager</strong> 🏡</h2>
    <p>Gérez votre colocation avec des outils pratiques :</p>
    <ul class="list-group list-group-flush w-50 mx-auto text-start">
      <li class="list-group-item">✅ Suivi des dépenses</li>
      <li class="list-group-item">📅 Calendrier partagé</li>
      <li class="list-group-item">✉️ Invitations des colocs par mail</li>
    </ul>
    <a href="/coloc-manager/pages/newregister.php" class="btn btn-success mt-4">Créer un compte</a>
    <p class="mt-2">Déjà un compte ? <a href="/coloc-manager/pages/login.php">Connexion</a></p>
  </main>

<?php
    include 'includes/footer.php';
?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>