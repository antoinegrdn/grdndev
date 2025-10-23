<?php include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouvelle inscription - Création de coloc</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <main class="container mt-5">
    <h2 class="text-center">Créer une colocation</h2>
    <form action="../actions/newregister_action.php" method="POST" class="w-50 mx-auto">
      <div class="mb-3">
        <label for="coloc_name" class="form-label">Nom de la colocation</label>
        <input type="text" class="form-control" id="coloc_name" name="coloc_name" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Adresse email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
      </div>
      <button type="submit" class="btn btn-success">Créer la colocation</button>
    </form>
  </main>
</body>
</html>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const pwd = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    if (pwd !== confirm) {
        e.preventDefault();
        alert("Les mots de passe ne correspondent pas.");
    }
});
</script>

<?php include '../includes/footer.php'; ?>
