<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="<?= e(base_url('admin/index.php')) ?>">Admin</a>
    <div class="ms-auto d-flex gap-2 align-items-center">
      <span class="text-muted small">Connecté : <?= e($_SESSION['admin_name'] ?? '') ?></span>
      <a class="btn btn-outline-primary btn-sm" href="<?= e(base_url('public/index.php')) ?>">Déconnexion</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row g-3">
    <div class="col-lg-3">
      <div class="card card-soft p-3">
        <div class="list-group list-group-flush">
          <a class="list-group-item list-group-item-action" href="<?= e(base_url('admin/index.php')) ?>">Dashboard</a>
          <a class="list-group-item list-group-item-action" href="<?= e(base_url('admin/leads/index.php')) ?>">Demandes</a>
          <a class="list-group-item list-group-item-action" href="<?= e(base_url('admin/clients/index.php')) ?>">Clients</a>
          <a class="list-group-item list-group-item-action" href="<?= e(base_url('admin/interventions/index.php')) ?>">Interventions</a>
          <a class="list-group-item list-group-item-action" href="<?= e(base_url('admin/devis/index.php')) ?>">Devis</a>
        </div>
      </div>
    </div>
    <div class="col-lg-9">

      <?php $f = flash_get(); if ($f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endif; ?>
