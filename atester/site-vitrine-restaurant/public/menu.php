<?php
$pageTitle = "Restaurant — La carte";
$metaDescription = "Découvrez notre carte : entrées, plats, desserts, menus, suggestions.";
include __DIR__ . "/../includes/header.php";
?>

<main class="section-pad" style="padding-top: 7rem;">
  <div class="container">

    <!-- Header carte -->
    <div class="row align-items-end g-4 mb-5">
      <div class="col-lg-8">
        <p class="text-uppercase small text-muted mb-2" style="letter-spacing:.14em;">
          <!-- TODO -->
          La carte
        </p>
        <h1 class="display-5 fw-semibold mb-3">
          <!-- TODO -->
          Nos menus &amp; spécialités
        </h1>
        <p class="text-muted mb-0" style="max-width: 70ch;">
          <!-- TODO -->
          Phrase courte : produits de saison, cuisine maison, terroir, etc.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <!-- TODO: liens utiles -->
        <a class="btn btn-outline-dark me-2" data-bs-toggle="modal" data-bs-target="#reservationModal">Réservez</a>
      </div>
    </div>

    <!-- Nav catégories (sticky léger) -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <a class="btn btn-outline-dark btn-sm" href="#entrees">Entrées</a>
      <a class="btn btn-outline-dark btn-sm" href="#plats">Plats</a>
      <a class="btn btn-outline-dark btn-sm" href="#desserts">Desserts</a>
      <a class="btn btn-outline-dark btn-sm" href="#menus">Menus</a>
      <a class="btn btn-outline-dark btn-sm" href="#suggestions">Suggestions</a>
      <a class="btn btn-outline-dark btn-sm" href="#allergenes">Allergènes</a>
    </div>

    <!-- Bloc info (optionnel) -->
    <div class="card rounded-4 mb-5">
      <div class="card-body p-4 p-md-5">
        <div class="row g-3 align-items-center">
          <div class="col-lg-8">
            <h2 class="h5 fw-semibold mb-2">Informations</h2>
            <p class="text-muted mb-0">
              <!-- TODO -->
              Ex: “Tous nos plats sont faits maison. Une option végétarienne est disponible sur demande.”
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <span class="badge text-bg-light border" style="border-color: rgba(27,26,23,.12)!important;">
              <!-- TODO -->
              Cuisine maison
            </span>
            <span class="badge text-bg-light border ms-2" style="border-color: rgba(27,26,23,.12)!important;">
              <!-- TODO -->
              Produits de saison
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Section template: Entrées -->
    <section id="entrees" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Entrées</h2>
          <p class="text-muted mb-0"><!-- TODO: sous-texte --></p>
        </div>
        <div class="text-muted small"><!-- TODO: ex: “Servies midi & soir” --></div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">

          <!-- Item -->
          <div class="d-flex gap-3">
            <div class="flex-grow-1">
              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <h3 class="h5 fw-semibold mb-1">
                  <!-- TODO: nom plat -->
                  Nom de l’entrée 1
                </h3>
                <div class="fw-semibold">
                  <!-- TODO: prix -->
                  00 €
                </div>
              </div>
              <p class="text-muted mb-0">
                <!-- TODO: description courte -->
                Description (ingrédients, origine, note du chef).
              </p>
            </div>
          </div>

          <hr class="my-4">

          <!-- Item -->
          <div class="d-flex gap-3">
            <div class="flex-grow-1">
              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <h3 class="h5 fw-semibold mb-1">Nom de l’entrée 2</h3>
                <div class="fw-semibold">00 €</div>
              </div>
              <p class="text-muted mb-0">Description.</p>
            </div>
          </div>

          <hr class="my-4">

          <!-- Item -->
          <div class="d-flex gap-3">
            <div class="flex-grow-1">
              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <h3 class="h5 fw-semibold mb-1">Nom de l’entrée 3</h3>
                <div class="fw-semibold">00 €</div>
              </div>
              <p class="text-muted mb-0">Description.</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Plats -->
    <section id="plats" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Plats</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="row g-4">
        <!-- Col 1 -->
        <div class="col-lg-6">
          <div class="card rounded-4 h-100">
            <div class="card-body p-4 p-md-5">
              <h3 class="h5 fw-semibold mb-3">Viandes</h3>

              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <div class="fw-semibold">Nom du plat viande</div>
                <div class="fw-semibold">00 €</div>
              </div>
              <p class="text-muted mb-0">Description courte.</p>

              <hr class="my-4">

              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <div class="fw-semibold">Nom du plat viande</div>
                <div class="fw-semibold">00 €</div>
              </div>
              <p class="text-muted mb-0">Description courte.</p>

            </div>
          </div>
        </div>

        <!-- Col 2 -->
        <div class="col-lg-6">
          <div class="card rounded-4 h-100">
            <div class="card-body p-4 p-md-5">
              <h3 class="h5 fw-semibold mb-3">Poissons &amp; Végétarien</h3>

              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <div class="fw-semibold">Nom du plat poisson</div>
                <div class="fw-semibold">00 €</div>
              </div>
              <p class="text-muted mb-0">Description courte.</p>

              <hr class="my-4">

              <div class="d-flex align-items-baseline justify-content-between gap-3">
                <div class="fw-semibold">Nom du plat végétarien</div>
                <div class="fw-semibold">00 €</div>
              </div>
              <p class="text-muted mb-0">Description courte.</p>

            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Desserts -->
    <section id="desserts" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Desserts</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">

          <div class="d-flex align-items-baseline justify-content-between gap-3">
            <h3 class="h5 fw-semibold mb-1">Nom du dessert 1</h3>
            <div class="fw-semibold">00 €</div>
          </div>
          <p class="text-muted mb-0">Description.</p>

          <hr class="my-4">

          <div class="d-flex align-items-baseline justify-content-between gap-3">
            <h3 class="h5 fw-semibold mb-1">Nom du dessert 2</h3>
            <div class="fw-semibold">00 €</div>
          </div>
          <p class="text-muted mb-0">Description.</p>

        </div>
      </div>
    </section>

    <!-- Menus -->
    <section id="menus" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Menus</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card rounded-4 h-100">
            <div class="card-body p-4 p-md-5">
              <p class="text-uppercase small text-muted mb-2" style="letter-spacing:.14em;">Menu</p>
              <h3 class="h5 fw-semibold mb-2">Découverte</h3>
              <div class="display-6 fw-semibold mb-3">00 €</div>

              <ul class="text-muted mb-0">
                <li><!-- TODO: entrée --></li>
                <li><!-- TODO: plat --></li>
                <li><!-- TODO: dessert --></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card rounded-4 h-100 border border-dark">
            <div class="card-body p-4 p-md-5">
              <p class="text-uppercase small text-muted mb-2" style="letter-spacing:.14em;">Menu</p>
              <h3 class="h5 fw-semibold mb-2">Signature</h3>
              <div class="display-6 fw-semibold mb-3">00 €</div>

              <ul class="text-muted mb-0">
                <li><!-- TODO --></li>
                <li><!-- TODO --></li>
                <li><!-- TODO --></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card rounded-4 h-100">
            <div class="card-body p-4 p-md-5">
              <p class="text-uppercase small text-muted mb-2" style="letter-spacing:.14em;">Menu</p>
              <h3 class="h5 fw-semibold mb-2">Gourmand</h3>
              <div class="display-6 fw-semibold mb-3">00 €</div>

              <ul class="text-muted mb-0">
                <li><!-- TODO --></li>
                <li><!-- TODO --></li>
                <li><!-- TODO --></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Suggestions -->
    <section id="suggestions" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Suggestions du moment</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <div class="d-flex align-items-baseline justify-content-between gap-3">
            <div class="fw-semibold">Suggestion 1</div>
            <div class="fw-semibold">00 €</div>
          </div>
          <p class="text-muted mb-0">Description.</p>

          <hr class="my-4">

          <div class="d-flex align-items-baseline justify-content-between gap-3">
            <div class="fw-semibold">Suggestion 2</div>
            <div class="fw-semibold">00 €</div>
          </div>
          <p class="text-muted mb-0">Description.</p>
        </div>
      </div>
    </section>

    <!-- Allergènes -->
    <section id="allergenes" class="mb-5">
      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <h2 class="h5 fw-semibold mb-2">Allergènes</h2>
          <p class="text-muted mb-0">
            <!-- TODO -->
            Mention légale / phrase : “Merci de nous signaler toute allergie…”
          </p>
        </div>
      </div>
    </section>

    <div class="text-center">
      <a class="btn btn-dark btn-lg" data-bs-toggle="modal" data-bs-target="#reservationModal">Réservez une table</a>
    </div>

  </div>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
