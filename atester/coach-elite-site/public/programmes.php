<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../models/Program.php';

seo_meta('Programmes', 'Découvre les programmes et packs de coaching.', 'programmes.php');

$programs = Program::all();
?>

<section class="section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <h1 class="section-title display-6 mb-2">Programmes</h1>
        <p class="text-muted mb-0">Choisis une offre et réserve ta première séance.</p>
      </div>
      <a class="btn btn-accent" href="<?php echo e(base_url('reserver.php')); ?>">Réserver</a>
    </div>

    <?php if (empty($programs)): ?>
      <div class="alert alert-warning">
        Aucun programme en base pour l’instant. Va dans l’admin &rarr; Programmes pour en créer.
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($programs as $p): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card-dark p-4 h-100 d-flex flex-column">
              <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                  <h2 class="h5 fw-black mb-1"><?php echo e($p['title']); ?></h2>
                  <div class="text-muted small"><?php echo e($p['subtitle']); ?></div>
                </div>

                <?php if ((int)$p['is_featured'] === 1): ?>
                  <span class="badge badge-accent">Populaire</span>
                <?php endif; ?>
              </div>

              <div class="mt-3">
                <span class="h2 fw-black text-accent mb-0"><?php echo e((string)$p['price_eur']); ?>€</span>
                <span class="text-muted"> • <?php echo e((string)$p['duration_weeks']); ?> semaines</span>
              </div>

              <p class="text-muted mt-3 mb-4"><?php echo nl2br(e($p['description'])); ?></p>

              <a class="btn btn-outline-light w-100 mt-auto"
                 href="<?php echo e(base_url('reserver.php?program_id='.(int)$p['id'])); ?>">
                Choisir & réserver
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
