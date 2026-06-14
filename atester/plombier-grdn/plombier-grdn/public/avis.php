<?php $page_title = "Avis clients"; require_once __DIR__ . '/../src/layout/public_header.php'; ?>
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold section-title">Avis clients</h1>
    <p class="text-muted">Exemples (V2 : connexion Google Reviews).</p>

    <div class="row g-3 mt-2">
      <?php
      $avis = [
        ['Sophie', 'Rapide, efficace, propre. Je recommande.', 5],
        ['Marc', 'Très pro, explique avant d’intervenir.', 5],
        ['Nadia', 'Devis respecté, finitions nickel.', 5],
        ['Julien', 'Dépannage un samedi, sauvé la journée.', 5],
      ];
      foreach($avis as [$n,$m,$s]): ?>
      <div class="col-md-6">
        <div class="card card-soft p-4 h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold"><?= e($n) ?></div>
            <div class="text-primary small"><?= str_repeat('★', (int)$s) ?></div>
          </div>
          <div class="text-muted small mt-2"><?= e($m) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">
      <a class="btn btn-primary" href="<?= e(base_url('plombier-grdn/plombier-grdn/public/contact.php')) ?>">Devis / rappel</a>
      <a class="btn btn-outline-primary" href="tel:<?= e(app('APP_PHONE','')) ?>">Appeler</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
