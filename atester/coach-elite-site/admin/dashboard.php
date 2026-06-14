<?php
require_once __DIR__ . '/../config/config.php';
require_admin();

$stats = [
  'reservations' => (int)db()->query("SELECT COUNT(*) c FROM reservations")->fetch()['c'],
  'leads' => (int)db()->query("SELECT COUNT(*) c FROM leads")->fetch()['c'],
  'programs' => (int)db()->query("SELECT COUNT(*) c FROM programs")->fetch()['c'],
  'messages' => (int)db()->query("SELECT COUNT(*) c FROM messages")->fetch()['c'],
];

?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard • <?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<?php require_once __DIR__ . '/_nav.php'; ?>

<div class="container py-4">
  <h1 class="h3 fw-bold mb-4">Dashboard</h1>

  <div class="row g-3">
    <div class="col-md-6 col-lg-3">
      <div class="card bg-black border-secondary p-3">
        <div class="text-secondary">Réservations</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['reservations']; ?></div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="card bg-black border-secondary p-3">
        <div class="text-secondary">Leads</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['leads']; ?></div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="card bg-black border-secondary p-3">
        <div class="text-secondary">Programmes</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['programs']; ?></div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="card bg-black border-secondary p-3">
        <div class="text-secondary">Messages</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['messages']; ?></div>
      </div>
    </div>
  </div>

  <div class="mt-4 d-flex gap-2 flex-wrap">
    <a class="btn btn-warning" href="<?php echo e(base_url('../admin/reservations.php')); ?>">Gérer les réservations</a>
    <a class="btn btn-outline-light" href="<?php echo e(base_url('../admin/programmes.php')); ?>">CRUD programmes</a>
    <a class="btn btn-outline-light" href="<?php echo e(base_url('../public/index.php')); ?>">Voir le site</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
