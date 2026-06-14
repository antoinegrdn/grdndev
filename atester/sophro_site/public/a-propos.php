<?php
require_once __DIR__ . "/../lib/helpers.php";

$title = "À propos — " . config()['site_name'];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5" style="max-width: 980px;">
  <h1 class="mb-3">À propos</h1>
  <p class="text-muted">
    Ici tu mets le parcours de ta cliente : formation, certifications, approche, valeurs, etc.
  </p>

  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h5 fw-semibold">Mon approche</h2>
      <p class="mb-0 text-muted">
        Une méthode douce, structurée et progressive. On fixe un objectif clair, puis on utilise des exercices simples
        (respiration, détente, visualisation) pour développer tes ressources.
      </p>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
