<?php
require_once __DIR__ . "/../lib/helpers.php";

require_once __DIR__ . '/../lib/csrf.php';
$title = "Contact — " . config()['site_name'];
require_once __DIR__ . '/../includes/header.php';
csrf_init();
?>
<div class="container py-5" style="max-width: 920px;">
  <h1 class="mb-2">Contact</h1>
  <p class="text-muted mb-4">Envoie un message. Réponse sous 24/48h.</p>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="post" action="/contact_send.php" class="row g-3">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="col-md-6">
          <label class="form-label">Nom</label>
          <input class="form-control" name="name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" required>
        </div>
        <div class="col-12">
          <label class="form-label">Message</label>
          <textarea class="form-control" name="message" rows="5" required></textarea>
        </div>
        <!-- Honeypot anti-spam -->
        <div style="position:absolute;left:-9999px;">
          <label>Website</label>
          <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary" type="submit">Envoyer</button>
          <a class="btn btn-outline-secondary" href="/">Retour</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
