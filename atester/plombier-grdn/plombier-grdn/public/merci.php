<?php $page_title="Merci"; require_once __DIR__ . '/../src/layout/public_header.php'; ?>
<section class="py-5">
  <div class="container">
    <div class="card card-soft p-4">
      <h1 class="h4 fw-bold">Merci.</h1>
      <p class="text-muted mb-0">Votre demande a bien été envoyée. Nous vous recontactons au plus vite.</p>
      <div class="mt-3 d-flex gap-2 flex-wrap">
        <a class="btn btn-primary" href="<?= e(base_url('plombier-grdn/plombier-grdn/public/index.php')) ?>">Retour accueil</a>
        <a class="btn btn-outline-primary" href="tel:<?= e(app('APP_PHONE','')) ?>">Appeler</a>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
