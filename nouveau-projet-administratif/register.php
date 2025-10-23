<?php
include './bdd.php';
include './includes/header.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    // Vérifie si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $existe = $stmt->fetch();

    if ($existe) {
        $message = "Un compte avec cet email existe déjà.";
    } else {
        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO utilisateurs (email, mot_de_passe) VALUES (?, ?)");
        $insert->execute([$email, $hash]);

        $_SESSION['user_id'] = $pdo->lastInsertId();
        header("Location: ./pages/dashboard.php");
        exit;
    }
}
?>


<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="mb-4 text-center">📝 Inscription</h2>

          <?php if (!empty($message)): ?>
            <div class="alert alert-danger"><?= $message ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Adresse email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="mot_de_passe" class="form-label">Mot de passe</label>
              <input type="password" name="mot_de_passe" class="form-control" required minlength="6">
            </div>

            <button type="submit" class="btn btn-success w-100">Créer un compte</button>
          </form>

          <div class="text-center mt-3">
            <a href="login.php">Déjà inscrit ? Se connecter</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
