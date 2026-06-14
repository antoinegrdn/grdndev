<?php
require_once __DIR__ . '/_layout.php';
admin_header('Recettes / Chiffre d’affaires');

$data = read_json('sales.json', ['days' => []]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = trim($_POST['date'] ?? '');
    $amount = (float)($_POST['amount'] ?? 0);

    if ($date) {
        if (!isset($data['days'])) $data['days'] = [];
        $data['days'][$date] = $amount;
        ksort($data['days']);
        write_json('sales.json', $data);
        header('Location: /admin/receipts.php');
        exit;
    }
}

$days = $data['days'] ?? [];

function sum_between(array $days, string $start, string $endExclusive): float {
    $sum = 0.0;
    foreach ($days as $d => $amt) {
        if ($d >= $start && $d < $endExclusive) $sum += (float)$amt;
    }
    return $sum;
}

$today = date('Y-m-d');
$sumToday = (float)($days[$today] ?? 0);

$start7 = date('Y-m-d', strtotime('-6 days'));
$endTomorrow = date('Y-m-d', strtotime('+1 day'));
$sum7 = sum_between($days, $start7, $endTomorrow);

$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-01', strtotime('+1 month'));
$sumMonth = sum_between($days, $monthStart, $monthEnd);

$yearStart = date('Y-01-01');
$yearEnd = date('Y-01-01', strtotime('+1 year'));
$sumYear = sum_between($days, $yearStart, $yearEnd);
?>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="p-3 border rounded bg-white"><div class="text-muted small">Aujourd’hui</div><div class="h4 mb-0"><?= number_format($sumToday, 2, ',', ' ') ?> €</div></div></div>
  <div class="col-md-3"><div class="p-3 border rounded bg-white"><div class="text-muted small">7 jours</div><div class="h4 mb-0"><?= number_format($sum7, 2, ',', ' ') ?> €</div></div></div>
  <div class="col-md-3"><div class="p-3 border rounded bg-white"><div class="text-muted small">Mois</div><div class="h4 mb-0"><?= number_format($sumMonth, 2, ',', ' ') ?> €</div></div></div>
  <div class="col-md-3"><div class="p-3 border rounded bg-white"><div class="text-muted small">Année</div><div class="h4 mb-0"><?= number_format($sumYear, 2, ',', ' ') ?> €</div></div></div>
</div>

<form method="post" class="row g-3 mb-4">
  <div class="col-md-3">
    <label class="form-label">Date</label>
    <input class="form-control" type="date" name="date" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Montant (€)</label>
    <input class="form-control" type="number" step="0.01" name="amount" required>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Enregistrer</button>
  </div>
</form>

<?php if (empty($days)): ?>
  <div class="alert alert-info">Aucune vente saisie pour le moment.</div>
<?php else: ?>
  <div class="card">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead><tr><th>Date</th><th>Montant</th></tr></thead>
        <tbody>
          <?php foreach (array_reverse($days, true) as $d => $amt): ?>
            <tr>
              <td><?= e($d) ?></td>
              <td><?= number_format((float)$amt, 2, ',', ' ') ?> €</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php admin_footer(); ?>
