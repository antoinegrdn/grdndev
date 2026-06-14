<?php
require_once __DIR__ . '/../includes/header.php';
seo_meta('Avant / Après', 'Galerie de transformations avant/après.', 'avant-apres.php');
?>
<section class="section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
      <div>
        <h1 class="section-title display-6 mb-2">Avant / Après</h1>
        <p class="text-muted mb-0">Démo : remplace par tes vrais visuels.</p>
      </div>
      <a class="btn btn-accent" href="<?php echo e(base_url('inscription.php')); ?>">S’inscrire</a>
    </div>

    <div class="row g-4">
      <?php for ($i=1;$i<=6;$i++): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card card-dark p-3">
            <div class="ratio ratio-4x3 bg-black rounded-3">
              <div class="d-flex align-items-center justify-content-center text-muted">Photo <?php echo $i; ?></div>
            </div>
            <div class="mt-3">
              <div class="fw-bold">Transformation #<?php echo $i; ?></div>
              <div class="text-muted small">-X kg • +Y force • 8 semaines</div>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
