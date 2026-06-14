<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../controllers/ContactController.php';

seo_meta('Contact', 'Contacte le coach pour une question ou une demande.', 'contact.php');

ContactController::handle();

$success = flash_get('success');
$error = flash_get('error');
?>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6">
        <h1 class="section-title display-6 mb-2">Contact</h1>
        <p class="text-muted">Écris-moi, je réponds rapidement.</p>

        <?php if ($success): ?><div class="alert alert-success"><?php echo e($success); ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>

        <form method="post" class="card card-dark p-4">
          <?php echo csrf_field(); ?>
          <div class="mb-3">
            <label class="form-label">Nom</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Sujet</label>
            <input class="form-control" name="subject" required>
          </div>
          <div class="mb-4">
            <label class="form-label">Message</label>
            <textarea class="form-control" name="message" rows="5" required></textarea>
          </div>
          <button class="btn btn-accent w-100" type="submit">Envoyer</button>
        </form>
      </div>

      <div class="col-lg-6">
        <div class="card card-dark p-4">
          <h2 class="h5 fw-bold mb-2">Où me trouver</h2>
          <p class="text-muted mb-3">Cagnes-sur-Mer (modifiable).</p>
          <div class="ratio ratio-16x9">
            <iframe src="https://www.google.com/maps?q=Cagnes-sur-Mer&output=embed" loading="lazy"></iframe>
          </div>
        </div>

        <div class="card card-dark p-4 mt-4">
          <h2 class="h5 fw-bold mb-2">WhatsApp</h2>
          <p class="text-muted mb-3">Pour une réponse rapide.</p>
          <a class="btn btn-outline-light" href="https://wa.me/33600000000" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
