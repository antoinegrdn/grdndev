<?php
require_once __DIR__ . '/../src/helpers.php';
env_load();
session_start();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    $adminEmail = envv('ADMIN_EMAIL', 'admin@local');
    $adminPasswordHash = envv('ADMIN_PASSWORD_HASH', '');

    if ($email === $adminEmail && $adminPasswordHash && password_verify($password, $adminPasswordHash)) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: /admin/dashboard.php');
        exit;
    }
    $error = "Identifiants invalides.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h1 class="h4 mb-3">Connexion admin</h1>
            <?php if ($error): ?>
              <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input class="form-control" type="password" name="password" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Se connecter</button>
            </form>
            <p class="text-muted small mt-3 mb-0">
              Les identifiants sont définis dans <code>.env</code> (ADMIN_EMAIL / ADMIN_PASSWORD_HASH).
            </p>
          </div>
        </div>
        <div class="text-center mt-3">
          <a href="/" class="text-decoration-none">Retour au site</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
