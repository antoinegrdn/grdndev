<?php
require_once __DIR__ . '/_layout.php';
admin_header('Tableau de bord');

$planning = read_json('planning.json', ['weeks' => []]);
$stocks   = read_json('stocks.json', ['items' => []]);
$sales    = read_json('sales.json', ['days' => []]);

$weekCount = count($planning['weeks'] ?? []);
$stockCount = count($stocks['items'] ?? []);
$dayCount = count($sales['days'] ?? []);
?>
<div class="row g-3">
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white">
      <div class="text-muted small">Semaines planifiées</div>
      <div class="h4 mb-0"><?= (int)$weekCount ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white">
      <div class="text-muted small">Articles en stock</div>
      <div class="h4 mb-0"><?= (int)$stockCount ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 border rounded bg-white">
      <div class="text-muted small">Jours de ventes saisis</div>
      <div class="h4 mb-0"><?= (int)$dayCount ?></div>
    </div>
  </div>
</div>

<hr class="my-4">

<div class="list-group">
  <a class="list-group-item list-group-item-action" href="/admin/planning.php">Planning (équipe)</a>
  <a class="list-group-item list-group-item-action" href="/admin/calendar.php">Calendrier (événements)</a>
  <a class="list-group-item list-group-item-action" href="/admin/stock.php">Stocks</a>
  <a class="list-group-item list-group-item-action" href="/admin/menu.php">Menu (jour / semaine)</a>
  <a class="list-group-item list-group-item-action" href="/admin/receipts.php">Recettes / CA</a>
</div>
<?php admin_footer(); ?>
