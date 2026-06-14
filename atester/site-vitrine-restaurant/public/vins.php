<?php
$pageTitle = "Restaurant — Carte des vins";
$metaDescription = "Carte des vins : rouges, blancs, rosés, bulles et digestifs.";
include __DIR__ . "/../includes/header.php";
?>

<main class="section-pad" style="padding-top: 7rem;">
  <div class="container">

    <!-- Header vins -->
    <div class="row align-items-end g-4 mb-5">
      <div class="col-lg-8">
        <p class="text-uppercase small text-muted mb-2" style="letter-spacing:.14em;">
          <!-- TODO -->
          Carte des vins
        </p>
        <h1 class="display-5 fw-semibold mb-3">
          <!-- TODO -->
          Vins &amp; accords
        </h1>
        <p class="text-muted mb-0" style="max-width: 70ch;">
          <!-- TODO -->
          Phrase courte : sélection, domaines, conseils d’accords…
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a class="btn btn-outline-dark me-2" data-bs-toggle="modal" data-bs-target="#reservationModal">RéserveZ</a>
      </div>
    </div>

    <!-- Catégories -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <a class="btn btn-outline-dark btn-sm" href="#bulles">Bulles</a>
      <a class="btn btn-outline-dark btn-sm" href="#blancs">Blancs</a>
      <a class="btn btn-outline-dark btn-sm" href="#roses">Rosés</a>
      <a class="btn btn-outline-dark btn-sm" href="#rouges">Rouges</a>
      <a class="btn btn-outline-dark btn-sm" href="#digestifs">Digestifs</a>
    </div>

    <!-- Astuce prix -->
    <div class="card rounded-4 mb-5">
      <div class="card-body p-4 p-md-5">
        <div class="row g-3">
          <div class="col-lg-8">
            <h2 class="h5 fw-semibold mb-2">Informations</h2>
            <p class="text-muted mb-0">
              <!-- TODO -->
              Ex : “Prix au verre (12 cl) / bouteille (75 cl). Notre équipe vous conseille.”
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <span class="badge text-bg-light border" style="border-color: rgba(27,26,23,.12)!important;">
              <!-- TODO -->
              Verre • 12 cl
            </span>
            <span class="badge text-bg-light border ms-2" style="border-color: rgba(27,26,23,.12)!important;">
              <!-- TODO -->
              Bouteille • 75 cl
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Template section vin -->
    <?php
    // helper visuel (tu peux supprimer)
    function wine_row($name="Nom du vin", $region="Région / Appellation", $year="YYYY", $glass="00€", $bottle="00€") {
      ?>
      <div class="d-flex align-items-start justify-content-between gap-3">
        <div class="me-auto" style="min-width: 0;">
          <div class="fw-semibold"><?= htmlspecialchars($name) ?></div>
          <div class="text-muted small"><?= htmlspecialchars($region) ?> • <?= htmlspecialchars($year) ?></div>
        </div>
        <div class="text-end" style="white-space: nowrap;">
          <div class="fw-semibold"><?= htmlspecialchars($glass) ?> <span class="text-muted small">verre</span></div>
          <div class="fw-semibold"><?= htmlspecialchars($bottle) ?> <span class="text-muted small">btl</span></div>
        </div>
      </div>
      <?php
    }
    ?>

    <!-- Bulles -->
    <section id="bulles" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Bulles</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
          <hr class="my-4">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
          <hr class="my-4">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
        </div>
      </div>
    </section>

    <!-- Blancs -->
    <section id="blancs" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Blancs</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
          <hr class="my-4">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
        </div>
      </div>
    </section>

    <!-- Rosés -->
    <section id="roses" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Rosés</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
          <hr class="my-4">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
        </div>
      </div>
    </section>

    <!-- Rouges -->
    <section id="rouges" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Rouges</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
          <hr class="my-4">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
          <hr class="my-4">
          <?php wine_row("Nom du vin", "Appellation / Région", "YYYY", "00€", "00€"); ?>
        </div>
      </div>
    </section>

    <!-- Digestifs -->
    <section id="digestifs" class="mb-5">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="display-6 fw-semibold mb-1">Digestifs</h2>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>

      <div class="card rounded-4">
        <div class="card-body p-4 p-md-5">
          <div class="d-flex align-items-baseline justify-content-between gap-3">
            <div class="fw-semibold">Nom du digestif</div>
            <div class="fw-semibold">00 €</div>
          </div>
          <p class="text-muted mb-0"><!-- TODO: dose / origine --></p>

          <hr class="my-4">

          <div class="d-flex align-items-baseline justify-content-between gap-3">
            <div class="fw-semibold">Nom du digestif</div>
            <div class="fw-semibold">00 €</div>
          </div>
          <p class="text-muted mb-0"><!-- TODO --></p>
        </div>
      </div>
    </section>

    <div class="text-center">
      <a class="btn btn-dark btn-lg" data-bs-toggle="modal" data-bs-target="#reservationModal">Réservez une table</a>
    </div>

  </div>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
