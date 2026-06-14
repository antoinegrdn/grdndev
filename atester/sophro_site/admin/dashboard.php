<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../lib/db.php';

admin_require_login();

$pdo = db();

// Simple filters
$filter = $_GET['filter'] ?? 'upcoming';
$where = "1=1";
$params = [];

if ($filter === 'today') {
  $where = "date = CURDATE()";
} elseif ($filter === 'week') {
  $where = "date >= CURDATE() AND date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
} elseif ($filter === 'all') {
  $where = "1=1";
} else {
  // upcoming (default)
  $where = "date >= CURDATE()";
}

$sql = "SELECT id, date, time, first_name, last_name, phone, email, status, created_at
        FROM appointments
        WHERE {$where}
        ORDER BY date ASC, time ASC";

$rows = $pdo->query($sql)->fetchAll();

function badge_class(string $status): string {
  return match($status) {
    'confirmed' => 'bg-success',
    'cancelled' => 'bg-secondary',
    default => 'bg-warning text-dark',
  };
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — RDV</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Rendez-vous</h1>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary btn-sm" href="/admin/dashboard.php?filter=today">Aujourd’hui</a>
      <a class="btn btn-outline-secondary btn-sm" href="/admin/dashboard.php?filter=week">7 jours</a>
      <a class="btn btn-outline-secondary btn-sm" href="/admin/dashboard.php?filter=all">Tous</a>
      <a class="btn btn-outline-danger btn-sm" href="/admin/logout.php">Déconnexion</a>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Client</th>
            <th>Téléphone</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="6" class="text-muted">Aucun rendez-vous.</td></tr>
        <?php endif; ?>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= e($r['date']) ?></td>
            <td><?= e(substr($r['time'],0,5)) ?></td>
            <td><?= e($r['first_name'].' '.$r['last_name']) ?></td>
            <td><?= e($r['phone']) ?></td>
            <td><span class="badge <?= e(badge_class($r['status'])) ?>"><?= e($r['status']) ?></span></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="/admin/rdv_show.php?id=<?= (int)$r['id'] ?>">Voir</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <p class="text-muted small mt-3 mb-0">Astuce : config planning dans <code>config.php</code>.</p>
</div>
</body>
</html>
