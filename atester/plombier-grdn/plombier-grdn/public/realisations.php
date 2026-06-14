<?php $page_title = "Réalisations"; require_once __DIR__ . '/../src/layout/public_header.php'; ?>
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold section-title">Réalisations</h1>
    <p class="text-muted">Exemples (tu remplaceras par photos client).</p>

    <div class="row g-3 mt-2">
      <?php
      $cards = [
        ['Remplacement chauffe-eau', 'Dépose, pose, sécurisation et mise en service.'],
        ['Rénovation douche', 'Raccordements, évacuation, finitions propres.'],
        ['Débouchage évier', 'Intervention rapide, test et conseils.'],
        ['Réparation fuite WC', 'Remplacement mécanisme + contrôle.'],
        ['Pose robinetterie', 'Installation + étanchéité + tests.'],
        ['Création arrivée d’eau', 'Tirage et raccordements selon besoin.'],
      ];
      foreach($cards as [$t,$d]): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card card-soft p-4 h-100">
            <div class="fw-semibold"><?= e($t) ?></div>
            <div class="text-muted small mt-1"><?= e($d) ?></div>
            <div class="mt-3">
              <span class="badge badge-soft rounded-pill">Avant / Après</span>
              <span class="badge badge-soft rounded-pill">Propre</span>
              <span class="badge badge-soft rounded-pill">Garantie</span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4">
      <a class="btn btn-primary" href="<?= e(base_url('plombier-grdn/plombier-grdn/public/contact.php')) ?>">Demander un devis</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
