<?php
require_once __DIR__ . '/../../src/bootstrap.php';

// MODE DEMO PUBLIC : pas d'authentification (lecture seule)

require_once __DIR__ . '/../../src/layout/admin_header.php';
require_once __DIR__ . '/../../src/layout/admin_sidebar.php';

// ----------------------
// Helpers locaux page
// ----------------------
function intervention_status_label(string $status): array {
  $s = strtolower(trim($status));
  return match ($s) {
    'a_faire', 'todo'     => ['À faire', 'badge bg-primary-subtle text-primary'],
    'en_cours', 'in_progress' => ['En cours', 'badge bg-warning-subtle text-warning'],
    'terminee', 'termine', 'done', 'closed' => ['Terminée', 'badge bg-success-subtle text-success'],
    'annulee', 'annule', 'canceled' => ['Annulée', 'badge bg-danger-subtle text-danger'],
    default => [($status !== '' ? $status : '—'), 'badge bg-secondary-subtle text-secondary'],
  };
}

function qs(array $overrides = []): string {
  $q = $_GET;
  foreach ($overrides as $k => $v) {
    if ($v === null) unset($q[$k]);
    else $q[$k] = $v;
  }
  $s = http_build_query($q);
  return $s ? ('?' . $s) : '';
}

// ----------------------
// Inputs (filters)
// ----------------------
$search  = trim((string)($_GET['q'] ?? ''));         // client, adresse, type
$status  = trim((string)($_GET['status'] ?? ''));    // a_faire, en_cours, terminee, annulee...
$dateFrom= trim((string)($_GET['from'] ?? ''));      // YYYY-MM-DD
$dateTo  = trim((string)($_GET['to'] ?? ''));        // YYYY-MM-DD
$upcomingOnly = (string)($_GET['upcoming'] ?? '1');  // 1 par défaut (prochaines interventions)

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// ----------------------
// KPI
// ----------------------
$kpi_total = (int)db()->query("SELECT COUNT(*) c FROM interventions")->fetch()['c'];

$kpi_upcoming = (int)db()->query("
  SELECT COUNT(*) c
  FROM interventions
  WHERE scheduled_at >= NOW()
    AND status IN ('a_faire','en_cours')
")->fetch()['c'];

$kpi_in_progress = (int)db()->query("
  SELECT COUNT(*) c
  FROM interventions
  WHERE status IN ('en_cours','in_progress')
")->fetch()['c'];

$kpi_done = (int)db()->query("
  SELECT COUNT(*) c
  FROM interventions
  WHERE status IN ('terminee','termine','done','closed')
")->fetch()['c'];

// ----------------------
// Query builder (prepared)
// ----------------------
$where = [];
$params = [];

// Search (client/adresse/type)
if ($search !== '') {
  $where[] = "(
    COALESCE(c.firstname,'') LIKE :q
    OR COALESCE(c.lastname,'') LIKE :q
    OR CONCAT(COALESCE(c.firstname,''),' ',COALESCE(c.lastname,'')) LIKE :q
    OR COALESCE(i.address,'') LIKE :q
    OR COALESCE(i.type,'') LIKE :q
    OR COALESCE(c.email,'') LIKE :q
    OR COALESCE(c.phone,'') LIKE :q
  )";
  $params[':q'] = '%' . $search . '%';
}

// Status
if ($status !== '') {
  $where[] = "i.status = :status";
  $params[':status'] = $status;
}

// Upcoming only (default on)
if ($upcomingOnly === '1') {
  $where[] = "i.scheduled_at >= NOW()";
}

// Date range on scheduled_at
if ($dateFrom !== '') {
  $where[] = "i.scheduled_at >= :from";
  $params[':from'] = $dateFrom . " 00:00:00";
}
if ($dateTo !== '') {
  $where[] = "i.scheduled_at <= :to";
  $params[':to'] = $dateTo . " 23:59:59";
}

$whereSql = $where ? ("WHERE " . implode(" AND ", $where)) : "";

// Total filtré
$stmtCount = db()->prepare("
  SELECT COUNT(*) c
  FROM interventions i
  LEFT JOIN clients c ON c.id = i.client_id
  $whereSql
");
$stmtCount->execute($params);
$totalFiltered = (int)($stmtCount->fetch()['c'] ?? 0);

$totalPages = max(1, (int)ceil($totalFiltered / $perPage));

// Tri : si upcomingOnly=1 -> ASC (prochaines d’abord), sinon DESC (historique)
$order = ($upcomingOnly === '1') ? "i.scheduled_at ASC" : "i.scheduled_at DESC";

// Liste
$sql = "
  SELECT
    i.id,
    i.client_id,
    i.address,
    i.type,
    i.status,
    i.scheduled_at,
    i.created_at,
    c.firstname,
    c.lastname,
    c.email,
    c.phone
  FROM interventions i
  LEFT JOIN clients c ON c.id = i.client_id
  $whereSql
  ORDER BY $order
  LIMIT $perPage OFFSET $offset
";

$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Statuts existants (pour le select)
$statuses = db()->query("SELECT DISTINCT status FROM interventions ORDER BY status ASC")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1">Interventions</h1>
    <div class="text-muted small">Planning et historique (lecture seule — démo).</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('admin/interventions/index.php')) ?>">Réinitialiser</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-3">
    <div class="card card-soft p-3">
      <div class="text-muted small">Total</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_total) ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-soft p-3">
      <div class="text-muted small">À venir</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_upcoming) ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-soft p-3">
      <div class="text-muted small">En cours</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_in_progress) ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-soft p-3">
      <div class="text-muted small">Terminées</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_done) ?></div>
    </div>
  </div>
</div>

<div class="card card-soft p-4 mb-3">
  <form class="row g-2 align-items-end" method="get">
    <div class="col-md-4">
      <label class="form-label small text-muted">Recherche</label>
      <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Client, téléphone, email, adresse, type…">
    </div>

    <div class="col-md-2">
      <label class="form-label small text-muted">Statut</label>
      <select class="form-select" name="status">
        <option value="">Tous</option>
        <?php foreach ($statuses as $stRow): ?>
          <?php $st = (string)($stRow['status'] ?? ''); ?>
          <?php if ($st === '') continue; ?>
          <option value="<?= e($st) ?>" <?= $st === $status ? 'selected' : '' ?>>
            <?= e($st) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-2">
      <label class="form-label small text-muted">Du</label>
      <input type="date" class="form-control" name="from" value="<?= e($dateFrom) ?>">
    </div>

    <div class="col-md-2">
      <label class="form-label small text-muted">Au</label>
      <input type="date" class="form-control" name="to" value="<?= e($dateTo) ?>">
    </div>

    <div class="col-md-2">
      <label class="form-label small text-muted">Vue</label>
      <select class="form-select" name="upcoming">
        <option value="1" <?= $upcomingOnly === '1' ? 'selected' : '' ?>>À venir</option>
        <option value="0" <?= $upcomingOnly === '0' ? 'selected' : '' ?>>Historique</option>
      </select>
    </div>

    <div class="col-12 d-flex gap-2 mt-2">
      <button class="btn btn-primary">Filtrer</button>
      <a class="btn btn-outline-secondary" href="<?= e(base_url('admin/interventions/index.php')) ?>">Reset</a>
      <div class="ms-auto text-muted small align-self-center">
        Actions désactivées (démo).
      </div>
    </div>
  </form>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
  <div class="text-muted small">
    Résultats : <strong><?= e((string)$totalFiltered) ?></strong>
    <?php if ($totalFiltered > 0): ?>
      — Page <?= e((string)$page) ?> / <?= e((string)$totalPages) ?>
    <?php endif; ?>
  </div>
</div>

<div class="card card-soft p-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:90px;">#</th>
          <th style="width:200px;">Date</th>
          <th>Client</th>
          <th>Adresse</th>
          <th style="width:180px;">Type</th>
          <th style="width:160px;">Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <?php
            $id = (int)($r['id'] ?? 0);
            $scheduled = (string)($r['scheduled_at'] ?? '');
            $addr = (string)($r['address'] ?? '');
            $type = (string)($r['type'] ?? '');
            $st = (string)($r['status'] ?? '');

            $client = trim((string)($r['firstname'] ?? '') . ' ' . (string)($r['lastname'] ?? ''));
            $email = (string)($r['email'] ?? '');
            $phone = (string)($r['phone'] ?? '');

            [$stLabel, $stClass] = intervention_status_label($st);
          ?>
          <tr>
            <td class="text-muted">#<?= e((string)$id) ?></td>
            <td>
              <div class="fw-semibold"><?= e($scheduled !== '' ? $scheduled : '—') ?></div>
              <div class="text-muted small">
                <?= $upcomingOnly === '1' ? 'Prochaine' : 'Historique' ?>
              </div>
            </td>
            <td>
              <div class="fw-semibold"><?= e($client !== '' ? $client : '—') ?></div>
              <div class="text-muted small">
                <?php if ($email !== ''): ?>
                  <span><?= e($email) ?></span>
                <?php endif; ?>
                <?php if ($email !== '' && $phone !== ''): ?>
                  <span class="mx-1">•</span>
                <?php endif; ?>
                <?php if ($phone !== ''): ?>
                  <span><?= e($phone) ?></span>
                <?php endif; ?>
              </div>
            </td>
            <td class="text-muted small" style="max-width:420px;">
              <?= e($addr !== '' ? $addr : '—') ?>
            </td>
            <td class="text-muted small"><?= e($type !== '' ? $type : '—') ?></td>
            <td><span class="<?= e($stClass) ?>"><?= e($stLabel) ?></span></td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$rows): ?>
          <tr>
            <td colspan="6" class="text-muted p-4">Aucune intervention ne correspond aux filtres.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalFiltered > $perPage): ?>
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
      <div class="text-muted small">
        Affichage <?= e((string)($offset + 1)) ?>–<?= e((string)min($offset + $perPage, $totalFiltered)) ?> sur <?= e((string)$totalFiltered) ?>
      </div>

      <nav aria-label="Pagination interventions">
        <ul class="pagination pagination-sm mb-0">
          <?php
            $prev = max(1, $page - 1);
            $next = min($totalPages, $page + 1);
            $disabledPrev = ($page <= 1) ? ' disabled' : '';
            $disabledNext = ($page >= $totalPages) ? ' disabled' : '';
          ?>
          <li class="page-item<?= e($disabledPrev) ?>">
            <a class="page-link" href="<?= e(qs(['page' => $prev])) ?>">Précédent</a>
          </li>

          <?php
            $start = max(1, $page - 2);
            $end = min($totalPages, $page + 2);
            for ($p = $start; $p <= $end; $p++):
              $active = ($p === $page) ? ' active' : '';
          ?>
            <li class="page-item<?= e($active) ?>">
              <a class="page-link" href="<?= e(qs(['page' => $p])) ?>"><?= e((string)$p) ?></a>
            </li>
          <?php endfor; ?>

          <li class="page-item<?= e($disabledNext) ?>">
            <a class="page-link" href="<?= e(qs(['page' => $next])) ?>">Suivant</a>
          </li>
        </ul>
      </nav>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../src/layout/admin_footer.php'; ?>
