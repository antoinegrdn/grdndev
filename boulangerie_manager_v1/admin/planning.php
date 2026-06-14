<?php
require_once __DIR__ . '/_layout.php';
admin_header('Planning');

$data = read_json('planning.json', ['weeks' => []]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $week = trim($_POST['week'] ?? '');
    $employee = trim($_POST['employee'] ?? '');
    $shift = trim($_POST['shift'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if ($week && $employee && $shift) {
        if (!isset($data['weeks'][$week])) $data['weeks'][$week] = [];
        $data['weeks'][$week][] = [
            'employee' => $employee,
            'shift' => $shift,
            'role' => $role,
        ];
        write_json('planning.json', $data);
        header('Location: /admin/planning.php');
        exit;
    }
}
?>
<form method="post" class="row g-3 mb-4">
  <div class="col-md-3">
    <label class="form-label">Semaine (ISO)</label>
    <input class="form-control" name="week" placeholder="2026-W05" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Employé</label>
    <input class="form-control" name="employee" placeholder="Prénom Nom" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Shift</label>
    <input class="form-control" name="shift" placeholder="03:00-11:00" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Poste</label>
    <input class="form-control" name="role" placeholder="Four / Vente / Pâtisserie">
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Ajouter au planning</button>
  </div>
</form>

<?php if (empty($data['weeks'])): ?>
  <div class="alert alert-info">Aucune semaine planifiée pour le moment.</div>
<?php else: ?>
  <?php foreach ($data['weeks'] as $week => $rows): ?>
    <div class="card mb-3">
      <div class="card-header fw-semibold"><?= e($week) ?></div>
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead><tr><th>Employé</th><th>Shift</th><th>Poste</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= e($r['employee'] ?? '') ?></td>
                <td><?= e($r['shift'] ?? '') ?></td>
                <td><?= e($r['role'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php admin_footer(); ?>
