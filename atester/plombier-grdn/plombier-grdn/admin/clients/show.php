<?php
require_once __DIR__ . '/../../src/bootstrap.php';

// MODE DEMO PUBLIC (pas d'auth)

require_once __DIR__ . '/../../src/layout/admin_header.php';
require_once __DIR__ . '/../../src/layout/admin_sidebar.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  echo "<div class='container mt-4 alert alert-danger'>Client introuvable.</div>";
  require_once __DIR__ . '/../../src/layout/admin_footer.php';
  exit;
}

// Client
$stmt = db()->prepare("SELECT * FROM clients WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$client = $stmt->fetch();

if (!$client) {
  echo "<div class='container mt-4 alert alert-danger'>Client introuvable.</div>";
  require_once __DIR__ . '/../../src/layout/admin_footer.php';
  exit;
}

// Interventions
$stmt = db()->prepare("SELECT * FROM interventions WHERE client_id = :id ORDER BY scheduled_at DESC");
$stmt->execute([':id' => $id]);
$interventions = $stmt->fetchAll();

// Devis
$stmt = db()->prepare("SELECT * FROM quotes WHERE client_id = :id ORDER BY created_at DESC");
$stmt->execute([':id' => $id]);
$quotes = $stmt->fetchAll();

function badge_status_intervention(string $s): string {
  return match($s) {
    'a_faire' => 'badge bg-primary-subtle text-primary',
    'en_cours' => 'badge bg-warning-subtle text-warning',
    'terminee' => 'badge bg-success-subtle text-success',
    'annulee' => 'badge bg-danger-subtle text-danger',
    default => 'badge bg-secondary-subtle text-secondary'
  };
}

function badge_status_quote(string $s): string {
  return match($s) {
    'brouillon' => 'badge bg-secondary-subtle text-secondary',
    'envoye' => 'badge bg-primary-subtle text-primary',
    'accepte' => 'badge bg-success-subtle text-success',
    'refuse' => 'badge bg-danger-subtle text-danger',
    default => 'badge bg-secondary-subtle text-secondary'
  };
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1">
      <?= e($client['firstname'].' '.$client['lastname']) ?>
    </h1>
    <div class="text-muted small">Fiche client (démo)</div>
  </div>
  <div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('admin/clients/index.php')) ?>">← Retour</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card card-soft p-4 h-100">
      <h6 class="fw-semibold mb-2">Informations</h6>
      <div><strong>Téléphone :</strong> <?= e($client['phone']) ?></div>
      <div><strong>Email :</strong> <?= e($client['email'] ?: '—') ?></div>
      <div><strong>Adresse :</strong> <?= e($client['address']) ?></div>
      <div><strong>Ville :</strong> <?= e($client['city']) ?></div>
      <div><strong>Créé le :</strong> <?= e($client['created_at']) ?></div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card card-soft p-4 h-100">
      <h6 class="fw-semibold mb-2">Notes</h6>
      <div class="text-muted small">
        <?= nl2br(e($client['notes'] ?: 'Aucune note')) ?>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card card-soft p-4 h-100">
      <h6 class="fw-semibold mb-2">Statut</h6>
      <?php if ($client['is_archived']): ?>
        <span class="badge bg-danger-subtle text-danger">Archivé</span>
      <?php else: ?>
        <span class="badge bg-success-subtle text-success">Actif</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- INTERVENTIONS -->
<div class="card card-soft p-4 mb-4">
  <h5 class="fw-semibold mb-3">Interventions</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Date</th>
          <th>Type</th>
          <th>Adresse</th>
          <th>Statut</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($interventions as $i): ?>
          <tr>
            <td><?= e($i['scheduled_at']) ?></td>
            <td><?= e($i['type']) ?></td>
            <td><?= e($i['address']) ?></td>
            <td>
              <span class="<?= badge_status_intervention($i['status']) ?>">
                <?= e($i['status']) ?>
              </span>
            </td>
            <td class="text-muted small"><?= e($i['notes'] ?: '—') ?></td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$interventions): ?>
          <tr><td colspan="5" class="text-muted">Aucune intervention.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- DEVIS -->
<div class="card card-soft p-4 mb-4">
  <h5 class="fw-semibold mb-3">Devis</h5>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Numéro</th>
          <th>Statut</th>
          <th>Total HT</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($quotes as $q): ?>
          <tr>
            <td><?= e($q['quote_number']) ?></td>
            <td>
              <span class="<?= badge_status_quote($q['status']) ?>">
                <?= e($q['status']) ?>
              </span>
            </td>
            <td><?= number_format((float)$q['total_ht'], 2, ',', ' ') ?> €</td>
            <td><?= e($q['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$quotes): ?>
          <tr><td colspan="4" class="text-muted">Aucun devis.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../../src/layout/admin_footer.php'; ?>
