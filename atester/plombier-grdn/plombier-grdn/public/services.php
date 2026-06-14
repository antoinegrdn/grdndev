<?php $page_title = "Services"; require_once __DIR__ . '/../src/layout/public_header.php'; ?>
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold section-title">Services</h1>
    <p class="text-muted">Dépannage, installation et rénovation. Devis clair avant intervention.</p>

    <?php
    $rows = [
      ['Dépannage fuite', 'Robinet, siphon, tuyauterie, WC.'],
      ['Débouchage', 'Évier, douche, baignoire, WC.'],
      ['Chauffe-eau', 'Diagnostic, remplacement, groupe de sécurité.'],
      ['Installation sanitaire', 'WC, lavabo, douche, robinetterie.'],
      ['Rénovation salle de bain', 'Dépose/pose, raccordements, finitions propres.'],
      ['Recherche de fuite', 'Repérage et recommandations de réparation.'],
    ];
    ?>
    <div class="row g-3 mt-2">
      <?php foreach($rows as [$t,$d]): ?>
        <div class="col-md-6">
          <div class="card card-soft p-4 h-100">
            <div class="fw-semibold"><?= e($t) ?></div>
            <div class="text-muted small mt-1"><?= e($d) ?></div>
            <hr class="hr-soft">
            <div class="small text-muted">Conseil : décris le problème via le formulaire pour un rappel rapide.</div>
            <div class="mt-2">
              <a class="btn btn-sm btn-primary" href="<?= e(base_url('public/contact.php')) ?>">Demander un devis</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
