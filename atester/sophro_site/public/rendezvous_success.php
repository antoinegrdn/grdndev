<?php
require_once __DIR__ . "/../lib/helpers.php";

$title = "Rendez-vous confirmé — " . config()['site_name'];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5" style="max-width: 820px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h3 fw-bold">Merci !</h1>
      <p class="text-muted mb-4">Votre demande de rendez-vous a bien été enregistrée.</p>
      <a class="btn btn-primary" href="/">Retour à l’accueil</a>
      <a class="btn btn-outline-secondary" href="/services.php">Voir les services</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
