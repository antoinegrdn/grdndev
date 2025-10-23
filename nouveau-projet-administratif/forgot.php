<?php
include './bdd.php';
include './includes/header.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // valable 1h

        $insert = $pdo->prepare("UPDATE utilisateurs SET reset_token = ?, reset_expires = ? WHERE id = ?");
        $insert->execute([$token, $expires, $user['id']]);

        $lien = "http://localhost/reset.php?token=$token";

        // À remplacer par un envoi réel d'email
        $message = "Lien de réinitialisation : <a href='$lien'>$lien</a>";
    } else {
        $message = "Si l'email est connu, un lien vous sera envoyé.";
    }
}
?>

<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="mb-4 text-center">🔐 Mot de passe oublié</h3>

          <?php if ($message): ?>
            <div class="alert alert-info"><?= $message ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Envoyer un lien</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
