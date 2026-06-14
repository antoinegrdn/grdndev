<?php
require_once __DIR__ . "/../lib/helpers.php";

$title = "Message envoyé — " . config()['site_name'];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5" style="max-width: 820px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h3 fw-bold">Merci !</h1>
      <p class="text-muted mb-4">Votre message a bien été envoyé.</p>
      <a class="btn btn-primary" href="/">Retour à l’accueil</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
