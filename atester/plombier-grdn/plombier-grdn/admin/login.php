<?php
require_once __DIR__ . '/../src/bootstrap.php';

// Si déjà connecté -> admin
if (auth_check()) {
  redirect(base_url('admin/index.php'));
}

$errors = [];
$email = '';

// Accès démo sans mot de passe (portfolio)
if (demo_mode() && isset($_GET['demo'])) {
  auth_login(0, 'Visiteur (démo)', true);
  redirect(base_url('admin/index.php'));
}

if (is_post()) {
  // En mode démo on peut garder CSRF (recommandé) : laisse actif.
  // Si tu veux le bypass en démo, remplace par: if (!demo_mode()) csrf_verify();
  csrf_verify();

  $email = trim((string)($_POST['email'] ?? ''));
  $pass  = (string)($_POST['password'] ?? '');

  $stmt = db()->prepare("SELECT id, email, password_hash, name FROM users WHERE email = :e LIMIT 1");
  $stmt->execute([':e' => $email]);
  $u = $stmt->fetch();

  if (!$u || !password_verify($pass, (string)$u['password_hash'])) {
    $errors[] = "Identifiants invalides.";
  } else {
    auth_login((int)$u['id'], (string)$u['name'], false);
    redirect(base_url('admin/index.php'));
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width:520px;">
    <div class="card card-soft p-4">
      <h1 class="h4 fw-bold mb-1">Connexion admin</h1>
      <p class="text-muted small mb-3"><?= e(app('APP_NAME','')) ?></p>

      <?php if ($errors): ?>
        <div class="alert alert-danger"><?= e($errors[0]) ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mot de passe</label>
          <input class="form-control" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary w-100">Se connecter</button>
      </form>

      <?php if (demo_mode()): ?>
        <div class="mt-3">
          <a class="btn btn-outline-secondary w-100" href="<?= e(base_url('admin/login.php?demo=1')) ?>">
            Accéder à la démo (lecture seule)
          </a>
          <p class="text-muted small mt-2 mb-0">
            Mode démo : les actions sensibles (ajout/modif/suppression) sont désactivées.
          </p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
