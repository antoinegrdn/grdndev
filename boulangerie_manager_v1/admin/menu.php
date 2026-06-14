<?php
require_once __DIR__ . '/_layout.php';
admin_header('Menu (jour / semaine)');

$data = read_json('menu.json', [
  'today' => ['items' => []],
  'week' => ['items' => []],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $scope = $_POST['scope'] ?? 'today';
    $itemsRaw = trim($_POST['items'] ?? '');
    $items = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $itemsRaw)));

    if (!isset($data[$scope])) $data[$scope] = ['items' => []];
    $data[$scope]['items'] = array_values($items);

    write_json('menu.json', $data);
    header('Location: /admin/menu.php');
    exit;
}

$todayText = implode("\n", $data['today']['items'] ?? []);
$weekText  = implode("\n", $data['week']['items'] ?? []);
?>
<div class="row g-4">
  <div class="col-lg-6">
    <form method="post" class="card">
      <div class="card-body">
        <h2 class="h5">Aujourd’hui</h2>
        <input type="hidden" name="scope" value="today">
        <textarea class="form-control" name="items" rows="10" placeholder="Une ligne = un produit"><?= e($todayText) ?></textarea>
        <button class="btn btn-primary mt-3">Enregistrer</button>
      </div>
    </form>
  </div>

  <div class="col-lg-6">
    <form method="post" class="card">
      <div class="card-body">
        <h2 class="h5">Semaine</h2>
        <input type="hidden" name="scope" value="week">
        <textarea class="form-control" name="items" rows="10" placeholder="Une ligne = un produit"><?= e($weekText) ?></textarea>
        <button class="btn btn-primary mt-3">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<p class="text-muted mt-3 mb-0">Le menu s’affiche automatiquement sur la page publique.</p>

<?php admin_footer(); ?>
