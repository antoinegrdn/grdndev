<?php
require_once __DIR__ . "/../lib/helpers.php";

$title = "Services — " . config()['site_name'];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h1 class="mb-3">Services</h1>
  <p class="text-muted mb-4">Des séances adaptées à tes objectifs, en cabinet ou à distance.</p>

  <div class="row g-3">
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h2 class="h5 fw-semibold">Gestion du stress</h2>
          <p class="text-muted">Respiration, relâchement musculaire, visualisation.</p>
          <a class="btn btn-outline-primary" href="<?= e(url('rendezvous.php')) ?>">Réserver</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h2 class="h5 fw-semibold">Sommeil</h2>
          <p class="text-muted">Routine d’endormissement, apaisement mental.</p>
          <a class="btn btn-outline-primary" href="<?= e(url('rendezvous.php')) ?>">Réserver</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h2 class="h5 fw-semibold">Confiance & préparation</h2>
          <p class="text-muted">Examens, entretiens, prise de parole, compétition.</p>
          <a class="btn btn-outline-primary" href="<?= e(url('rendezvous.php')) ?>">Réserver</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
