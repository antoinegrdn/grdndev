<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/csrf.php';

admin_session_start();
csrf_init();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_validate();

  $email = trim((string)($_POST['email'] ?? ''));
  $pass  = (string)($_POST['password'] ?? '');

  if ($email === '' || $pass === '') {
    $err = "Identifiants invalides.";
  } else {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT id, password_hash FROM admin_users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['admin_id'] = (int)$u['id'];
      redirect('/admin/dashboard.php');
    } else {
      $err = "Email ou mot de passe incorrect.";
    }
  }
}

$cfg = config();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 520px;">
  <h1 class="h4 mb-3">Connexion admin</h1>
  <div class="card shadow-sm">
    <div class="card-body">
      <?php if ($err): ?>
        <div class="alert alert-danger"><?= e($err) ?></div>
      <?php endif; ?>

      <form method="post" class="vstack gap-3">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div>
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required>
        </div>

        <div>
          <label class="form-label">Mot de passe</label>
          <input class="form-control" type="password" name="password" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Se connecter</button>
      </form>

      <hr>
      <a class="small text-decoration-none" href="/">← Retour au site</a>
    </div>
  </div>
</div>
</body>
</html>
