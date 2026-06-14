<?php
require_once __DIR__ . '/../includes/header.php';
seo_meta('Coach sportif', 'Coaching premium : transforme ton corps, ton mental et tes habitudes.', 'index.php');
?>

<header class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="d-inline-flex align-items-center gap-2 badge-soft rounded-pill px-3 py-2 mb-3">
          <span class="text-accent fw-bold">Disponible</span>
          <span class="text-muted">• Coaching 1:1 & programmes</span>
        </div>

        <h1 class="display-4 fw-black mb-3">
          Transforme ton <span class="text-accent">mind</span> & tes <span class="text-accent">muscles</span>.
        </h1>

        <p class="lead text-muted mb-4">
          Coaching structuré, suivi clair, résultats mesurables. On construit ton plan d’entraînement et ton hygiène de vie.
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-accent btn-lg" href="<?php echo e(base_url('reserver.php')); ?>">Réserver une séance</a>
          <a class="btn btn-outline-light btn-lg" href="<?php echo e(base_url('programmes.php')); ?>">Voir les programmes</a>
        </div>

        <div class="d-flex flex-wrap gap-3 mt-4 text-muted">
          <div>✅ Perte de gras</div>
          <div>✅ Prise de muscle</div>
          <div>✅ Performance</div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card card-dark p-4">
          <h2 class="h5 fw-bold mb-3">Plan rapide</h2>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <div class="card card-dark p-3 h-100">
                <div class="text-accent fw-bold">1.</div>
                <div class="fw-semibold">Diagnostic</div>
                <div class="text-muted small">Objectif, contraintes, niveau</div>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="card card-dark p-3 h-100">
                <div class="text-accent fw-bold">2.</div>
                <div class="fw-semibold">Programme</div>
                <div class="text-muted small">Entraînement + progression</div>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="card card-dark p-3 h-100">
                <div class="text-accent fw-bold">3.</div>
                <div class="fw-semibold">Suivi</div>
                <div class="text-muted small">Ajustements hebdo</div>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="card card-dark p-3 h-100">
                <div class="text-accent fw-bold">4.</div>
                <div class="fw-semibold">Résultats</div>
                <div class="text-muted small">Mesures & photos</div>
              </div>
            </div>
          </div>

          <hr class="border-dark my-4">

          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="fw-bold">Première séance</div>
              <div class="text-muted small">Choisis une date/heure</div>
            </div>
            <a class="btn btn-accent" href="<?php echo e(base_url('reserver.php')); ?>">Let’s go</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title display-6">Choisis ton programme</h2>
      <p class="text-muted mx-auto" style="max-width: 720px;">
        Des offres simples : une direction claire, un suivi, et une exécution sérieuse.
      </p>
    </div>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card card-dark p-4 h-100 price-card">
          <div class="text-muted">Starter</div>
          <div class="price text-accent mt-2">29€</div>
          <div class="text-muted">/ séance</div>
          <ul class="mt-3 text-muted">
            <li>Diagnostic + plan d’action</li>
            <li>Corrections techniques</li>
            <li>Conseils nutrition</li>
          </ul>
          <a class="btn btn-outline-light w-100 mt-3" href="<?php echo e(base_url('reserver.php')); ?>">Réserver</a>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-dark p-4 h-100 price-card border border-2" style="border-color: rgba(255,213,74,.35) !important;">
          <div class="d-flex align-items-center justify-content-between">
            <div class="text-muted">Pro</div>
            <span class="badge text-bg-warning">Recommandé</span>
          </div>
          <div class="price text-accent mt-2">53€</div>
          <div class="text-muted">/ semaine</div>
          <ul class="mt-3 text-muted">
            <li>Programme personnalisé</li>
            <li>Suivi + ajustements</li>
            <li>Objectifs chiffrés</li>
          </ul>
          <a class="btn btn-accent w-100 mt-3" href="<?php echo e(base_url('inscription.php')); ?>">S’inscrire</a>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-dark p-4 h-100 price-card">
          <div class="text-muted">Elite</div>
          <div class="price text-accent mt-2">99€</div>
          <div class="text-muted">/ semaine</div>
          <ul class="mt-3 text-muted">
            <li>Suivi quotidien</li>
            <li>Plan nutrition complet</li>
            <li>Priorité WhatsApp</li>
          </ul>
          <a class="btn btn-outline-light w-100 mt-3" href="<?php echo e(base_url('contact.php')); ?>">Discuter</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section pt-0">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="card card-dark p-4">
          <h3 class="h4 fw-bold mb-2">Avant / Après</h3>
          <p class="text-muted mb-3">Résultats de clients (exemples). Ajoute tes vraies photos plus tard.</p>
          <a class="btn btn-outline-light" href="<?php echo e(base_url('avant-apres.php')); ?>">Voir la galerie</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card card-dark p-4">
          <h3 class="h4 fw-bold mb-2">Planning</h3>
          <p class="text-muted mb-3">Créneaux affichés + réservation en ligne.</p>
          <a class="btn btn-accent" href="<?php echo e(base_url('planning.php')); ?>">Voir le planning</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
