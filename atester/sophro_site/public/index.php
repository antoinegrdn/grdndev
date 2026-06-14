<?php
require_once __DIR__ . '/../lib/helpers.php';
$title = "Accueil — " . config()['site_name'];
$description = config()['site_tagline'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero py-5">
  <div class="container py-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold mb-3">Sophrologie : retrouver calme, confiance et équilibre.</h1>
        <p class="lead text-muted mb-4">
          Séances personnalisées pour gérer le stress, améliorer le sommeil, renforcer la confiance et avancer avec sérénité.
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-primary btn-lg" href="<?= e(url('rendezvous.php')) ?>">Prendre rendez-vous</a>
          <a class="btn btn-outline-secondary btn-lg" href="<?= e(url('services.php')) ?>">Voir les services</a>
        </div>

        <div class="d-flex gap-3 mt-4 text-muted small">
          <div>✅ Approche douce</div>
          <div>✅ Objectifs concrets</div>
          <div>✅ Suivi clair</div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card shadow-sm">
          <div class="card-body">
            <h2 class="h5 fw-semibold">Séance découverte</h2>
            <p class="text-muted mb-3">Choisis une date et un créneau disponible en 30 secondes.</p>
            <a class="btn btn-success w-100" href="<?= e(url('rendezvous.php')) ?>">Voir les créneaux</a>
            <hr>
            <p class="small text-muted mb-0">
              Besoin d’une question ? <a href="<?= e(url('contact.php')) ?>">Contact</a>
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="h3 fw-bold mb-4">Pourquoi la sophrologie ?</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="fw-semibold">Stress & anxiété</div>
            <p class="text-muted mb-0">Outils respiratoires et visualisations pour revenir au calme.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="fw-semibold">Sommeil</div>
            <p class="text-muted mb-0">Rituels simples pour relâcher la pression et mieux récupérer.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="fw-semibold">Confiance</div>
            <p class="text-muted mb-0">Renforcer l’estime de soi et préparer les moments importants.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
