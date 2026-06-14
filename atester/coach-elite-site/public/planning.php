<?php
require_once __DIR__ . '/../includes/header.php';
seo_meta('Planning', 'Planning des séances et réservation en ligne.', 'planning.php');

// Planning demo (tu peux passer ça en DB plus tard)
$slots = [
  'Lundi' => ['16:30','17:30','18:30'],
  'Mardi' => ['16:30','17:30','18:30'],
  'Mercredi' => ['16:30','17:30'],
  'Jeudi' => ['16:30','17:30','18:30'],
  'Vendredi' => ['16:30','17:30'],
  'Samedi' => ['10:00','11:00'],
  'Dimanche' => [],
];
?>

<section class="section">
  <div class="container">

    <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
      <div>
        <h1 class="section-title display-6 mb-2">Planning</h1>
        <p class="text-muted mb-0">Choisis un créneau puis confirme ta réservation.</p>
      </div>

      <a class="btn btn-accent" href="<?php echo e(base_url('reserver.php')); ?>">
        Réserver maintenant
      </a>
    </div>

    <div class="row g-4">
      <?php foreach ($slots as $day => $times): ?>
        <div class="col-md-6 col-lg-4">
          <div class="slot-card h-100">

            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
              <div>
                <div class="slot-day"><?php echo e($day); ?></div>
                <div class="slot-meta">
                  Séance 60 min • Présentiel / Visio
                </div>
              </div>

              <?php if (!empty($times)): ?>
                <span class="badge badge-soft">
                  <?php echo e((string)count($times)); ?> créneau(x)
                </span>
              <?php else: ?>
                <span class="badge badge-soft">Fermé</span>
              <?php endif; ?>
            </div>

            <?php if (empty($times)): ?>
              <div class="text-muted">Repos / indisponible</div>
            <?php else: ?>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach ($times as $t): ?>
                  <a class="btn slot-btn"
                     href="<?php echo e(base_url('reserver.php?pref_day=' . urlencode($day) . '&pref_time=' . urlencode($t))); ?>"
                     aria-label="<?php echo e($day . ' à ' . $t); ?>">
                    <?php echo e($t); ?>
                  </a>
                <?php endforeach; ?>
              </div>

              <div class="mt-3 text-muted small">
                Clique sur un créneau pour pré-remplir la réservation.
              </div>
            <?php endif; ?>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card-dark p-4 mt-4">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
          <div class="fw-black">Réservation</div>
          <div class="text-muted">
            Tu choisis la date + l’heure, puis tu reçois une confirmation par email.
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-soft" href="<?php echo e(base_url('programmes.php')); ?>">Voir les programmes</a>
          <a class="btn btn-accent" href="<?php echo e(base_url('reserver.php')); ?>">Réserver</a>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
