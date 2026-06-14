<?php
$pageTitle = "Restaurant — Accueil";
$metaDescription = "";
include __DIR__ . "/../includes/header.php";
?>


<header id="top" class="hero d-flex align-items-end">
  <div class="container pb-5">

    <!-- Alert success/error (optionnel) -->
    <?php if (isset($_GET['reserved'])): ?>
      <div class="alert alert-success rounded-4 mb-4">
        Demande de réservation envoyée ✅
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger rounded-4 mb-4">
        Erreur : <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <div class="row g-4 align-items-end">
      <div class="col-lg-8 text-white">
        <p class="mb-2 text-white-50">
          <!-- TODO: accroche courte -->
          Nouveau restaurant • Ville • Quartier
        </p>

        <h1 class="display-4 fw-semibold lh-1 mb-3">
          <!-- TODO: H1 -->
          Nom du restaurant<br>
          &amp; spécialités
        </h1>

        <p class="lead text-white-75 mb-4" style="max-width: 52ch;">
          <!-- TODO: sous-titre -->
          Texte d’intro (2–3 lignes) : ambiance, cuisine, localisation, promesse.
        </p>

        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-outline-light btn-lg" href="#menu">Découvrir le menu</a>
          <a class="btn btn-outline-light btn-lg" href="vins.php">Voir les vins</a>

          <!-- Réservez
            => modal (dans footer.php) -->
          <button class="btn btn-primary btn-lg"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#reservationModal"
                  aria-label="Ouvrir la réservation">
            Réservation
          </button>
        </div>
      </div>

      <div class="col-lg-4">
        <!-- Petit bloc “infos rapides” -->
        <div class="card border-0 text-white hero-glass">
          <div class="card-body">
            <div class="d-flex gap-2 align-items-start">
              <i class="bi bi-geo-alt"></i>
              <div>
                <div class="fw-semibold">Adresse</div>
                <div class="text-white-75 small">Rue • Code postal • Ville</div>
              </div>
            </div>

            <hr class="border-white border-opacity-25">

            <div class="d-flex gap-2 align-items-start">
              <i class="bi bi-clock"></i>
              <div>
                <div class="fw-semibold">Horaires</div>
                <div class="text-white-75 small">Jours • Midi/Soir</div>
              </div>
            </div>

            <hr class="border-white border-opacity-25">

            <div class="d-flex gap-2 align-items-start">
              <i class="bi bi-telephone"></i>
              <div>
                <div class="fw-semibold">Téléphone</div>
                <div class="text-white-75 small">00 00 00 00 00</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</header>

<!-- INTRO / RESTAURANT -->
<section id="restaurant" class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <h2 class="display-6 fw-semibold mb-3">
          <!-- TODO -->
          Une expérience culinaire
        </h2>

        <p class="text-muted mb-3">
          <!-- TODO -->
          Texte de présentation (1).
        </p>

        <p class="text-muted mb-4">
          <!-- TODO -->
          Texte de présentation (2).
        </p>

        <div class="d-flex flex-wrap gap-2">
          <!-- Réservez
            => modal -->
          <button class="btn btn-dark"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#reservationModal"
                  aria-label="Ouvrir la réservation">
            Réservez
             une table
          </button>

          <a class="btn btn-outline-dark" href="#galerie">Voir la galerie</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="ratio ratio-4x3 ratio-hero bg-light">
          <!-- TODO: image -->
          <img src="assets/images/photo-culinaire.jpg" alt="" class="w-100 h-100 object-fit-cover">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SPECIALITES / PITCH -->
<section class="section-pad pt-0">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <div class="p-4 p-md-5 bg-light rounded-4 h-100">
          <p class="text-uppercase small text-muted mb-2">
            <!-- TODO -->
            À la découverte
          </p>

          <h3 class="fw-semibold mb-3">
            <!-- TODO -->
            Des spécialités de notre région
          </h3>

          <p class="text-muted mb-0">
            <!-- TODO -->
            Explication courte sur produits locaux, saison, chef, etc.
          </p>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="p-4 p-md-5 bg-dark text-white rounded-4 h-100">
          <h4 class="fw-semibold mb-3">
            <!-- TODO -->
            Notre signature
          </h4>

          <ul class="mb-0">
            <li><!-- TODO: item --></li>
            <li><!-- TODO: item --></li>
            <li><!-- TODO: item --></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MENU -->
<section id="menu" class="section-pad pt-0">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 rounded-4">
          <div class="card-body p-4">
            <h5 class="fw-semibold">Menu</h5>
            <p class="text-muted"><!-- TODO --></p>
            <a class="btn btn-outline-dark" href="menu.php" aria-label="Aller à la section menu">Ouvrir le menu</a>
          </div>
        </div>
      </div>

      <!-- VINS -->
      <div class="col-md-4">
        <div id="vins" class="card h-100 rounded-4">
          <div class="card-body p-4">
            <h5 class="fw-semibold">Vins</h5>
            <p class="text-muted"><!-- TODO --></p>
            <a class="btn btn-outline-dark" href="vins.php" aria-label="Aller à la section vins">Voir les vins</a>
          </div>
        </div>
      </div>

      <!-- RESERVATION -->
      <div class="col-md-4">
        <div class="card h-100 rounded-4 border-dark">
          <div class="card-body p-4">
            <h5 class="fw-semibold">Réservation</h5>
            <p class="text-muted"><!-- TODO --></p>
            <button class="btn btn-dark"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#reservationModal"
                    aria-label="Ouvrir la réservation">
              Réservez
              
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GALERIE -->
<section id="galerie" class="section-pad pt-0">
  <div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
      <div>
        <h2 class="display-6 fw-semibold mb-1">En images</h2>
        <p class="text-muted mb-0"><!-- TODO --></p>
      </div>
      <a class="btn btn-outline-dark" href="#galerie" aria-label="Aller à la galerie">Voir la galerie</a>
    </div>

    <div class="row g-3">
      <div class="col-6 col-lg-3">
        <div class="ratio ratio-1x1 rounded-4 overflow-hidden bg-light">
          <img src="assets/images/photo-1.jpg" alt="" class="w-100 h-100 object-fit-cover">
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="ratio ratio-1x1 rounded-4 overflow-hidden bg-light">
          <img src="assets/images/photo-2.jpg" alt="" class="w-100 h-100 object-fit-cover">
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="ratio ratio-1x1 rounded-4 overflow-hidden bg-light">
          <img src="assets/images/photo-3.jpg" alt="" class="w-100 h-100 object-fit-cover">
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="ratio ratio-1x1 rounded-4 overflow-hidden bg-light">
          <img src="assets/images/photo-4.jpg" alt="" class="w-100 h-100 object-fit-cover">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT / INFOS -->
<section id="contact" class="section-pad bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="p-4 rounded-4 bg-dark text-white h-100">
          <h3 class="h5 fw-semibold">Restaurant</h3>
          <p class="mb-0 text-muted"><!-- TODO --></p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="p-4 rounded-4 bg-dark text-white h-100">
          <h3 class="h5 fw-semibold">Contact</h3>
          <div class="text-muted">
            <div class="mb-2">
              <div class="small text-uppercase text-white">Téléphone</div>
              <div><!-- TODO --></div>
            </div>
            <div class="mb-0">
              <div class="small text-uppercase text-white">E-mail</div>
              <div><!-- TODO --></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="p-4 rounded-4 bg-dark text-white h-100">
          <h3 class="h5 fw-semibold">Réservation</h3>
          <p class="text-white-75"><!-- TODO --></p>

          <button class="btn btn-light"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#reservationModal"
                  aria-label="Ouvrir la réservation">
            Réservez
            
          </button>
        </div>
      </div>
    </div>
    <div class="ratio ratio-21x9 rounded-4 overflow-hidden bg-white mt-5">
      <iframe
        src="https://www.google.com/maps?q=Cagnes-sur-Mer,+France&output=embed"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Carte - Cagnes-sur-Mer">
      </iframe>
    </div>
  </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
