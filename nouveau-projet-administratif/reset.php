<?php
include './bdd.php';
include './includes/header.php';



$token = $_GET['token'] ?? '';
$message = '';

if ($token) {
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_pass = $_POST['mot_de_passe'];
        $hash = password_hash($new_pass, PASSWORD_DEFAULT);

        $update = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        $update->execute([$hash, $user['id']]);

        $message = "Mot de passe mis à jour. <a href='login.php'>Se connecter</a>";
    }
} else {
    $message = "Lien invalide ou expiré.";
}
?>

<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="mb-4 text-center">🔑 Nouveau mot de passe</h3>

          <?php if ($message && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
            <div class="alert alert-danger"><?= $message ?></div>
          <?php endif; ?>

          <?php if ($token && $user): ?>
            <form method="POST">
              <div class="mb-3">
                <label>Nouveau mot de passe</label>
                <input type="password" name="mot_de_passe" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-success w-100">Réinitialiser</button>
            </form>
          <?php elseif ($message): ?>
            <div class="alert alert-info"><?= $message ?></div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
