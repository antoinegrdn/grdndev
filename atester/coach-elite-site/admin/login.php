<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/AdminUser.php';

if (admin_is_logged_in()) {
  redirect(base_url('../admin/dashboard.php'));
}

$error = flash_get('error');

if (is_post()) {
  csrf_verify();

  $email = trim((string)($_POST['email'] ?? ''));
  $password = (string)($_POST['password'] ?? '');

  $admin = AdminUser::findByEmail($email);
  if (!$admin || !AdminUser::verifyPassword($admin, $password)) {
    flash_set('error', 'Identifiants invalides.');
    redirect(base_url('../admin/login.php'));
  }

  $_SESSION['admin_id'] = (int)$admin['id'];
  $_SESSION['admin_email'] = (string)$admin['email'];

  redirect(base_url('../admin/dashboard.php'));
}

?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin • <?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
  <div class="container py-5" style="max-width: 520px;">
    <h1 class="h3 fw-bold mb-3">Connexion admin</h1>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4 bg-black border-secondary">
      <?php echo csrf_field(); ?>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" type="email" required>
      </div>
      <div class="mb-4">
        <label class="form-label">Mot de passe</label>
        <input class="form-control" name="password" type="password" required>
      </div>
      <button class="btn btn-warning w-100" type="submit">Se connecter</button>
      <div class="text-secondary small mt-3">
        Par défaut : crée un admin dans la DB (voir README).
      </div>
    </form>
  </div>
</body>
</html>
