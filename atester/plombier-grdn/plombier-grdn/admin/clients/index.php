<?php require_once __DIR__ . '/../../src/layout/admin_header.php'; ?>
<?php require_once __DIR__ . '/../../src/layout/admin_sidebar.php'; ?>
<?php
$q = trim((string)($_GET['q'] ?? ''));
$sql = "SELECT * FROM clients WHERE is_archived=0";
$params = [];
if ($q !== '') {
  $sql .= " AND (firstname LIKE :q OR lastname LIKE :q OR phone LIKE :q OR email LIKE :q)";
  $params[':q'] = "%{$q}%";
}
$sql .= " ORDER BY id DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 fw-bold mb-0">Clients</h1>
  <a class="btn btn-primary" href="create.php">Nouveau client</a>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-md-8"><input class="form-control" name="q" placeholder="Rechercher" value="<?= e($q) ?>"></div>
  <div class="col-md-4 d-flex gap-2">
    <button class="btn btn-outline-primary w-100">Rechercher</button>
    <a class="btn btn-outline-secondary w-100" href="index.php">Reset</a>
  </div>
</form>

<div class="card card-soft p-3">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Nom</th><th>Téléphone</th><th>Email</th><th>Ville</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="fw-semibold"><?= e($r['firstname'].' '.$r['lastname']) ?></td>
            <td><?= e($r['phone']) ?></td>
            <td><?= e($r['email'] ?? '') ?></td>
            <td><?= e($r['city'] ?? '') ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="show.php?id=<?= (int)$r['id'] ?>">Voir</a>
              <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$r['id'] ?>">Modifier</a>
              <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?= (int)$r['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Archiver ce client ?');">Archiver</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="text-muted">Aucun client.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../../src/layout/admin_footer.php'; ?>
