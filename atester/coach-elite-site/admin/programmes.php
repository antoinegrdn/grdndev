<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Program.php';
require_admin();

$mode = (string)($_GET['mode'] ?? 'list');
$id = (int)($_GET['id'] ?? 0);

if (is_post()) {
  csrf_verify();

  $action = (string)($_POST['action'] ?? '');
  if ($action === 'create' || $action === 'update') {
    $data = [
      'title' => trim((string)($_POST['title'] ?? '')),
      'subtitle' => trim((string)($_POST['subtitle'] ?? '')),
      'price_eur' => (int)($_POST['price_eur'] ?? 0),
      'duration_weeks' => (int)($_POST['duration_weeks'] ?? 0),
      'description' => trim((string)($_POST['description'] ?? '')),
      'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
      'sort_order' => (int)($_POST['sort_order'] ?? 0),
    ];

    if ($data['title'] === '' || $data['price_eur'] <= 0 || $data['duration_weeks'] <= 0) {
      flash_set('error', 'Titre / prix / durée obligatoires.');
      redirect(base_url('../admin/programmes.php?mode=' . ($action==='create'?'create':'edit&id='.$_POST['id'])));
    }

    if ($action === 'create') Program::create($data);
    if ($action === 'update') Program::update((int)$_POST['id'], $data);

    redirect(base_url('../admin/programmes.php'));
  }

  if ($action === 'delete') {
    Program::delete((int)$_POST['id']);
    redirect(base_url('../admin/programmes.php'));
  }
}

$error = flash_get('error');

?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Programmes • <?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<?php require_once __DIR__ . '/_nav.php'; ?>

<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 fw-bold mb-0">Programmes</h1>
    <a class="btn btn-warning" href="<?php echo e(base_url('../admin/programmes.php?mode=create')); ?>">+ Ajouter</a>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
  <?php endif; ?>

  <?php if ($mode === 'create' || ($mode === 'edit' && $id > 0)): ?>
    <?php
      $p = ['id'=>0,'title'=>'','subtitle'=>'','price_eur'=>0,'duration_weeks'=>4,'description'=>'','is_featured'=>0,'sort_order'=>0];
      if ($mode === 'edit') {
        $found = Program::find($id);
        if ($found) $p = $found;
      }
    ?>
    <div class="card bg-black border-secondary p-4">
      <h2 class="h5 fw-bold mb-3"><?php echo $mode==='create' ? 'Créer un programme' : 'Modifier le programme'; ?></h2>

      <form method="post">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="<?php echo $mode==='create' ? 'create' : 'update'; ?>">
        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Titre</label>
            <input class="form-control" name="title" required value="<?php echo e($p['title']); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Sous-titre</label>
            <input class="form-control" name="subtitle" value="<?php echo e($p['subtitle']); ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Prix (€)</label>
            <input class="form-control" name="price_eur" type="number" min="1" required value="<?php echo (int)$p['price_eur']; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Durée (semaines)</label>
            <input class="form-control" name="duration_weeks" type="number" min="1" required value="<?php echo (int)$p['duration_weeks']; ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Ordre</label>
            <input class="form-control" name="sort_order" type="number" value="<?php echo (int)$p['sort_order']; ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="5"><?php echo e($p['description']); ?></textarea>
          </div>
          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_featured" id="feat" <?php echo ((int)$p['is_featured']===1)?'checked':''; ?>>
              <label class="form-check-label" for="feat">Mettre en avant</label>
            </div>
          </div>
        </div>

        <div class="d-flex gap-2 mt-4">
          <button class="btn btn-warning" type="submit">Enregistrer</button>
          <a class="btn btn-outline-light" href="<?php echo e(base_url('../admin/programmes.php')); ?>">Annuler</a>
        </div>
      </form>
    </div>

  <?php else: ?>
    <?php $rows = Program::all(); ?>
    <div class="table-responsive">
      <table class="table table-dark table-striped align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Prix</th>
            <th>Durée</th>
            <th>Featured</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo (int)$r['id']; ?></td>
              <td>
                <div class="fw-bold"><?php echo e($r['title']); ?></div>
                <div class="text-secondary small"><?php echo e($r['subtitle']); ?></div>
              </td>
              <td><?php echo (int)$r['price_eur']; ?>€</td>
              <td><?php echo (int)$r['duration_weeks']; ?> sem.</td>
              <td><?php echo (int)$r['is_featured'] === 1 ? '✅' : '—'; ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-light" href="<?php echo e(base_url('../admin/programmes.php?mode=edit&id='.(int)$r['id'])); ?>">Modifier</a>

                <form method="post" class="d-inline ms-2" onsubmit="return confirm('Supprimer ?');">
                  <?php echo csrf_field(); ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($rows)): ?>
            <tr><td colspan="6" class="text-center text-secondary py-4">Aucun programme.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
