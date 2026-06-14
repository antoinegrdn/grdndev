<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/csrf.php';

admin_require_login();
csrf_init();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->execute([$id]);
$rdv = $stmt->fetch();

if (!$rdv) {
  http_response_code(404);
  exit("RDV introuvable.");
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — RDV #<?= (int)$rdv['id'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 920px;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">RDV #<?= (int)$rdv['id'] ?></h1>
    <a class="btn btn-outline-secondary btn-sm" href="/admin/dashboard.php">← Retour</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="text-muted small">Client</div>
          <div class="fw-semibold"><?= e($rdv['first_name'].' '.$rdv['last_name']) ?></div>
        </div>
        <div class="col-md-6">
          <div class="text-muted small">Téléphone</div>
          <div class="fw-semibold"><?= e($rdv['phone']) ?></div>
        </div>
        <div class="col-md-6">
          <div class="text-muted small">Email</div>
          <div class="fw-semibold"><?= e($rdv['email'] ?? '-') ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Date</div>
          <div class="fw-semibold"><?= e($rdv['date']) ?></div>
        </div>
        <div class="col-md-3">
          <div class="text-muted small">Heure</div>
          <div class="fw-semibold"><?= e(substr($rdv['time'],0,5)) ?></div>
        </div>
        <div class="col-12">
          <div class="text-muted small">Note</div>
          <div><?= nl2br(e($rdv['note'] ?? '')) ?></div>
        </div>
      </div>

      <hr>

      <form method="post" action="/admin/rdv_update_status.php" class="d-flex flex-wrap gap-2">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$rdv['id'] ?>">

        <button class="btn btn-success" name="status" value="confirmed" type="submit">Confirmer</button>
        <button class="btn btn-secondary" name="status" value="cancelled" type="submit">Annuler</button>
        <button class="btn btn-warning" name="status" value="pending" type="submit">Remettre en attente</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
