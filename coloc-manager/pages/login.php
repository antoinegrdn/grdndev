<?php 
session_start();
require_once '../includes/db.php';
include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <main class="container mt-5">
    <h2 class="text-center">Se connecter</h2>

    <!-- Affichage de l'erreur s'il y en a -->
    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <form action="../actions/login_action.php" method="POST" class="w-50 mx-auto">
      <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-success">Se connecter</button>
    </form>
  </main>
</body>
</html>

<?php include '../includes/footer.php'; ?>
