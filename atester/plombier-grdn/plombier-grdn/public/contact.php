<?php
$page_title = "Contact";
require_once __DIR__ . '/../src/layout/public_header.php';

$errors = [];
$old = ['name'=>'','phone'=>'','email'=>'','city'=>'','message'=>''];

if (is_post()) {
  csrf_verify();

  $old['name'] = trim((string)($_POST['name'] ?? ''));
  $old['phone'] = trim((string)($_POST['phone'] ?? ''));
  $old['email'] = trim((string)($_POST['email'] ?? ''));
  $old['city'] = trim((string)($_POST['city'] ?? ''));
  $old['message'] = trim((string)($_POST['message'] ?? ''));

  if ($old['name'] === '') $errors[] = "Nom requis.";
  if ($old['phone'] === '') $errors[] = "Téléphone requis.";
  if ($old['message'] === '') $errors[] = "Message requis.";

  if (!$errors) {
    $stmt = db()->prepare("INSERT INTO leads (name, phone, email, city, message) VALUES (:n,:p,:e,:c,:m)");
    $stmt->execute([
      ':n'=>$old['name'],
      ':p'=>$old['phone'],
      ':e'=>$old['email'] ?: null,
      ':c'=>$old['city'] ?: null,
      ':m'=>$old['message'],
    ]);
    redirect(base_url('plombier-grdn/plombier-grdn/public/merci.php'));
  }
}
?>

<section class="py-5">
  <div class="container">
    <h1 class="h3 fw-bold section-title">Demande de devis / rappel</h1>
    <p class="text-muted">Réponse rapide. Décris ton besoin, on te rappelle.</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card card-soft p-4">
          <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nom</label>
                <input class="form-control" name="name" value="<?= e($old['name']) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Téléphone</label>
                <input class="form-control" name="phone" value="<?= e($old['phone']) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email (optionnel)</label>
                <input class="form-control" name="email" value="<?= e($old['email']) ?>" type="email">
              </div>
              <div class="col-md-6">
                <label class="form-label">Ville</label>
                <input class="form-control" name="city" value="<?= e($old['city']) ?>">
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea class="form-control" name="message" rows="6" required><?= e($old['message']) ?></textarea>
              </div>
              <div class="col-12 d-flex gap-2 flex-wrap">
                <button class="btn btn-primary">Envoyer</button>
                <a class="btn btn-outline-primary" href="tel:<?= e(app('APP_PHONE','')) ?>">Appeler</a>
              </div>
              <div class="col-12 text-muted small">
                Données utilisées uniquement pour traiter la demande.
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card card-soft p-4">
          <div class="fw-semibold mb-2">Coordonnées</div>
          <div class="text-muted small">
            Téléphone : <a href="tel:<?= e(app('APP_PHONE','')) ?>"><?= e(app('APP_PHONE','')) ?></a><br>
            Email : <a href="mailto:<?= e(app('APP_EMAIL','')) ?>"><?= e(app('APP_EMAIL','')) ?></a><br>
            Zone : <?= e(app('APP_CITY','')) ?> + alentours
          </div>
          <hr class="hr-soft">
          <div class="fw-semibold mb-2">Horaires</div>
          <div class="text-muted small">Lun–Sam : 8h–19h (urgence selon dispo)</div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../src/layout/public_footer.php'; ?>
