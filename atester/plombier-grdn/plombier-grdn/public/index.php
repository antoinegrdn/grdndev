<?php
$page_title = "Plombier - Dépannage & travaux";
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/layout/public_header.php';
?>

<section class="hero py-5">
  <div class="container py-2">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge badge-soft rounded-pill px-3 py-2">
          Dépannage rapide • Devis clair • Travail soigné
        </span>

        <h1 class="display-5 fw-bold mt-3 section-title">
          Plombier à <?= e(app('APP_CITY','votre ville')) ?> : fuite, débouchage, chauffe-eau, rénovation
        </h1>

        <p class="lead text-muted mt-3">
          Intervention 7j/7 selon disponibilité. Conseils honnêtes, tarifs transparents, finitions propres.
        </p>

        <div class="d-flex gap-2 flex-wrap mt-3">
          <a class="btn btn-primary btn-lg" href="<?= e(base_url('public/contact.php')) ?>">
            Demander un devis
          </a>
          <a class="btn btn-outline-primary btn-lg" href="tel:<?= e(app('APP_PHONE','')) ?>">
            Appeler maintenant
          </a>
          <a class="btn btn-outline-dark btn-lg" href="<?= e(base_url('admin/login.php?demo=1')) ?>">
            Découvrir l’espace de gestion (démo)
          </a>
        </div>

        <div class="text-muted small mt-3">
          Zone : <?= e(app('APP_CITY','')) ?> + alentours • Réponse rapide
        </div>
        <div class="text-muted small mt-1">
          Démo admin : consultation uniquement (lecture seule).
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card card-soft p-4">
          <div class="fw-semibold mb-2">Intervention d’urgence ?</div>
          <div class="text-muted small mb-3">Décris ton problème, on te rappelle au plus vite.</div>

          <a class="btn btn-primary w-100 mb-2" href="<?= e(base_url('public/contact.php')) ?>">
            Faire une demande
          </a>

          <a class="btn btn-outline-primary w-100" href="tel:<?= e(app('APP_PHONE','')) ?>">
            Téléphone : <?= e(app('APP_PHONE','')) ?>
          </a>

          <hr class="hr-soft my-3">

          <div class="text-muted small">
            Horaires : <?= e(app('APP_HOURS','Lun–Sam 8h–18h')) ?><br>
            Dépannage possible le week-end selon disponibilité.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="h3 fw-bold section-title">Services</h2>
    <p class="text-muted">Des prestations utiles, clairement expliquées.</p>

    <div class="row g-3 mt-2">
      <?php
      $services = [
        ['Fuite & dépannage', 'Recherche, réparation, remplacement joints/robinets.'],
        ['Débouchage', 'Évier, WC, douche. Solutions adaptées, propres.'],
        ['Chauffe-eau', 'Dépannage, remplacement, entretien.'],
        ['Salle de bain', 'Rénovation, équipements, finitions soignées.'],
        ['Installation', 'Sanitaires, robinetterie, évacuation.'],
        ['Conseil', 'Diagnostic simple, priorisation, devis transparent.'],
      ];
      foreach ($services as [$t,$d]): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card card-soft p-4 h-100">
            <div class="fw-semibold"><?= e($t) ?></div>
            <div class="text-muted small mt-1"><?= e($d) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">
      <a class="btn btn-primary btn-lg" href="<?= e(base_url('public/contact.php')) ?>">
        Demander un devis
      </a>
      <a class="btn btn-outline-primary btn-lg" href="tel:<?= e(app('APP_PHONE','')) ?>">
        Appeler maintenant
      </a>
      <a class="btn btn-outline-dark btn-lg" href="<?= e(base_url('admin/login.php?demo=1')) ?>">
        Voir la démo admin
      </a>
    </div>

    <div class="text-muted small mt-2">
      Démo : exemple d’outil de suivi des demandes, devis et interventions (lecture seule).
    </div>
  </div>
</section>

<section class="py-5 bg-white border-top border-bottom">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card card-soft p-4 h-100">
          <div class="fw-semibold">Devis clair</div>
          <div class="text-muted small mt-1">On explique, on chiffre, tu décides.</div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card card-soft p-4 h-100">
          <div class="fw-semibold">Travail propre</div>
          <div class="text-muted small mt-1">Protection des zones, finitions, nettoyage.</div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card card-soft p-4 h-100">
          <div class="fw-semibold">Ponctualité</div>
          <div class="text-muted small mt-1">Créneaux annoncés, suivi, communication.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="h3 fw-bold section-title">Avis</h2>
    <p class="text-muted">Exemples d’avis (remplaçables par Google Reviews en V2).</p>

    <div class="row g-3">
      <?php
      $avis = [
        ['Sophie', 'Intervention rapide, fuite réparée proprement. Tarif annoncé respecté.'],
        ['Marc', 'Débouchage WC en urgence, très pro et efficace.'],
        ['Nadia', 'Rénovation SDB : finitions impeccables, bon conseil.'],
      ];
      foreach ($avis as [$n,$m]): ?>
        <div class="col-md-4">
          <div class="card card-soft p-4 h-100">
            <div class="fw-semibold"><?= e($n) ?></div>
            <div class="text-muted small mt-2"><?= e($m) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4">
      <a class="btn btn-primary btn-lg" href="<?= e(base_url('public/contact.php')) ?>">
        Obtenir un devis
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
