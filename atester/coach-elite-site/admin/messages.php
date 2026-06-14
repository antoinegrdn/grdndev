<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Message.php';
require_admin();

$rows = Message::all(200);

?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Messages • <?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<?php require_once __DIR__ . '/_nav.php'; ?>

<div class="container py-4">
  <h1 class="h3 fw-bold mb-4">Messages</h1>

  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Sujet</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $m): ?>
          <tr>
            <td><?php echo (int)$m['id']; ?></td>
            <td><?php echo e($m['name']); ?></td>
            <td><?php echo e($m['email']); ?></td>
            <td><?php echo e($m['subject']); ?></td>
            <td style="max-width: 420px;"><?php echo e($m['message']); ?></td>
            <td class="text-secondary"><?php echo e($m['created_at']); ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Aucun message.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
