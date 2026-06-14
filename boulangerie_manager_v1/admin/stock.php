<?php
require_once __DIR__ . '/_layout.php';
admin_header('Stocks');

$data = read_json('stocks.json', ['items' => []]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $unit = trim($_POST['unit'] ?? 'unité');
    $qty  = (float)($_POST['qty'] ?? 0);
    $threshold = (float)($_POST['threshold'] ?? 0);

    if ($name) {
        $data['items'][] = [
            'name' => $name,
            'unit' => $unit,
            'qty' => $qty,
            'threshold' => $threshold,
        ];
        write_json('stocks.json', $data);
        header('Location: /admin/stock.php');
        exit;
    }
}
?>
<form method="post" class="row g-3 mb-4">
  <div class="col-md-4">
    <label class="form-label">Article</label>
    <input class="form-control" name="name" placeholder="Farine T55" required>
  </div>
  <div class="col-md-2">
    <label class="form-label">Unité</label>
    <input class="form-control" name="unit" placeholder="kg / L / unité">
  </div>
  <div class="col-md-3">
    <label class="form-label">Quantité</label>
    <input class="form-control" type="number" step="0.01" name="qty" value="0">
  </div>
  <div class="col-md-3">
    <label class="form-label">Seuil alerte</label>
    <input class="form-control" type="number" step="0.01" name="threshold" value="0">
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Ajouter l’article</button>
  </div>
</form>

<?php if (empty($data['items'])): ?>
  <div class="alert alert-info">Aucun article en stock.</div>
<?php else: ?>
  <div class="card">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead><tr><th>Article</th><th>Quantité</th><th>Unité</th><th>Seuil</th><th>Statut</th></tr></thead>
        <tbody>
          <?php foreach ($data['items'] as $it): ?>
            <?php $low = ((float)$it['threshold'] > 0 && (float)$it['qty'] <= (float)$it['threshold']); ?>
            <tr>
              <td><?= e($it['name']) ?></td>
              <td><?= e((string)$it['qty']) ?></td>
              <td><?= e($it['unit']) ?></td>
              <td><?= e((string)$it['threshold']) ?></td>
              <td><?= $low ? '<span class="badge text-bg-danger">Bas</span>' : '<span class="badge text-bg-success">OK</span>' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php admin_footer(); ?>
