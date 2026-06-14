<?php
require_once __DIR__ . '/_layout.php';
admin_header('Calendrier');

$data = read_json('calendar.json', ['events' => []]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = trim($_POST['date'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $note = trim($_POST['note'] ?? '');

    if ($date && $title) {
        $data['events'][] = ['date' => $date, 'title' => $title, 'note' => $note];
        usort($data['events'], fn($a,$b)=> strcmp($a['date'],$b['date']));
        write_json('calendar.json', $data);
        header('Location: /admin/calendar.php');
        exit;
    }
}
?>
<form method="post" class="row g-3 mb-4">
  <div class="col-md-3">
    <label class="form-label">Date</label>
    <input class="form-control" type="date" name="date" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Événement</label>
    <input class="form-control" name="title" placeholder="Livraison farine / Commande gâteau" required>
  </div>
  <div class="col-md-5">
    <label class="form-label">Note</label>
    <input class="form-control" name="note" placeholder="Détails (optionnel)">
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Ajouter</button>
  </div>
</form>

<?php if (empty($data['events'])): ?>
  <div class="alert alert-info">Aucun événement.</div>
<?php else: ?>
  <div class="card">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead><tr><th>Date</th><th>Événement</th><th>Note</th></tr></thead>
        <tbody>
          <?php foreach ($data['events'] as $ev): ?>
            <tr>
              <td><?= e($ev['date']) ?></td>
              <td><?= e($ev['title']) ?></td>
              <td><?= e($ev['note'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php admin_footer(); ?>
