<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Reservation.php';
require_admin();

if (is_post()) {
  csrf_verify();

  $action = (string)($_POST['action'] ?? '');
  $id = (int)($_POST['id'] ?? 0);

  if ($id > 0 && $action === 'status') {
    $status = (string)($_POST['status'] ?? 'pending');
    Reservation::updateStatus($id, $status);
  }

  if ($id > 0 && $action === 'delete') {
    Reservation::delete($id);
  }

  redirect(base_url('../admin/reservations.php'));
}

$rows = Reservation::all(300);

?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Réservations • <?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<?php require_once __DIR__ . '/_nav.php'; ?>

<div class="container py-4">
  <h1 class="h3 fw-bold mb-4">Réservations</h1>

  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Client</th>
          <th>Date</th>
          <th>Programme</th>
          <th>Statut</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td>
              <div class="fw-bold"><?php echo e($r['name']); ?></div>
              <div class="text-secondary small"><?php echo e($r['email']); ?> • <?php echo e($r['phone']); ?></div>
            </td>
            <td><?php echo e($r['reserved_date']); ?> <span class="text-secondary"><?php echo e($r['reserved_time']); ?></span></td>
            <td><?php echo e($r['program_title'] ?? ''); ?></td>
            <td>
              <span class="badge text-bg-<?php echo $r['status']==='confirmed'?'success':($r['status']==='cancelled'?'danger':'warning'); ?>">
                <?php echo e($r['status']); ?>
              </span>
            </td>
            <td class="text-end">
              <form method="post" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                <select name="status" class="form-select form-select-sm d-inline-block w-auto">
                  <option value="pending" <?php echo $r['status']==='pending'?'selected':''; ?>>pending</option>
                  <option value="confirmed" <?php echo $r['status']==='confirmed'?'selected':''; ?>>confirmed</option>
                  <option value="cancelled" <?php echo $r['status']==='cancelled'?'selected':''; ?>>cancelled</option>
                </select>
                <button class="btn btn-sm btn-outline-light">OK</button>
              </form>

              <form method="post" class="d-inline ms-2" onsubmit="return confirm('Supprimer ?');">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Aucune réservation.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
