<?php $page_title = "Zones d'intervention"; require_once __DIR__ . '/../src/layout/public_header.php'; ?>
<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold section-title">Zones d’intervention</h1>
    <p class="text-muted">Interventions autour de <?= e(app('APP_CITY','')) ?> (rayon 20–30 km selon disponibilité).</p>

    <div class="row g-3 mt-2">
      <div class="col-lg-7">
        <div class="card card-soft p-4">
          <div class="fw-semibold">Villes couvertes (exemples)</div>
          <div class="text-muted small mt-2">
            Antibes • Juan-les-Pins • Vallauris • Biot • Valbonne • Sophia-Antipolis • Cannes • Le Cannet • Mougins • Cagnes-sur-Mer
          </div>
          <hr class="hr-soft">
          <div class="small text-muted">
            Tu n’es pas sûr ? Fais une demande, on te confirme la disponibilité.
          </div>
          <div class="mt-3 d-flex gap-2 flex-wrap">
            <a class="btn btn-primary" href="<?= e(base_url('plombier-grdn/plombier-grdn/public/contact.php')) ?>">Demande de rappel</a>
            <a class="btn btn-outline-primary" href="tel:<?= e(app('APP_PHONE','')) ?>">Appeler</a>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card card-soft p-4">
          <div class="fw-semibold">Délais</div>
          <div class="text-muted small mt-2">
            Urgence : selon planning • Travaux : sur RDV.
          </div>
          <hr class="hr-soft">
          <div class="fw-semibold">Transparence</div>
          <div class="text-muted small mt-2">
            Diagnostic, explication, devis clair avant action.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
