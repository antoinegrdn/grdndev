<?php
require_once __DIR__ . '/../../src/bootstrap.php';

// MODE DEMO PUBLIC : pas d'authentification (lecture seule)
require_once __DIR__ . '/../../src/layout/admin_header.php';
require_once __DIR__ . '/../../src/layout/admin_sidebar.php';

function quote_status_label(string $status): array {
  $s = strtolower(trim($status));
  return match ($s) {
    'brouillon' => ['Brouillon', 'badge bg-secondary-subtle text-secondary'],
    'envoye'    => ['Envoyé', 'badge bg-primary-subtle text-primary'],
    'accepte'   => ['Accepté', 'badge bg-success-subtle text-success'],
    'refuse'    => ['Refusé', 'badge bg-danger-subtle text-danger'],
    default     => [($status !== '' ? $status : '—'), 'badge bg-secondary-subtle text-secondary'],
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

function money_eur($v): string {
  if ($v === null || $v === '') return '—';
  if (is_numeric($v)) return number_format((float)$v, 2, ',', ' ') . ' €';
  return (string)$v;
}

// Inputs
$search   = trim((string)($_GET['q'] ?? ''));        // client, quote_number, email, phone
$status   = trim((string)($_GET['status'] ?? ''));   // brouillon/envoye/accepte/refuse
$dateFrom = trim((string)($_GET['from'] ?? ''));     // YYYY-MM-DD
$dateTo   = trim((string)($_GET['to'] ?? ''));       // YYYY-MM-DD

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// KPI (enums chez toi)
$kpi_total    = (int)db()->query("SELECT COUNT(*) c FROM quotes")->fetch()['c'];
$kpi_sent     = (int)db()->query("SELECT COUNT(*) c FROM quotes WHERE status='envoye'")->fetch()['c'];
$kpi_accepted = (int)db()->query("SELECT COUNT(*) c FROM quotes WHERE status='accepte'")->fetch()['c'];
$kpi_refused  = (int)db()->query("SELECT COUNT(*) c FROM quotes WHERE status='refuse'")->fetch()['c'];

// WHERE (prepared)
$where = [];
$params = [];

if ($search !== '') {
  $where[] = "(
    q.quote_number LIKE :q
    OR COALESCE(c.firstname,'') LIKE :q
    OR COALESCE(c.lastname,'') LIKE :q
    OR CONCAT(COALESCE(c.firstname,''),' ',COALESCE(c.lastname,'')) LIKE :q
    OR COALESCE(c.email,'') LIKE :q
    OR COALESCE(c.phone,'') LIKE :q
  )";
  $params[':q'] = '%' . $search . '%';
}

if ($status !== '') {
  $where[] = "q.status = :status";
  $params[':status'] = $status;
}

if ($dateFrom !== '') {
  $where[] = "q.created_at >= :from";
  $params[':from'] = $dateFrom . " 00:00:00";
}

if ($dateTo !== '') {
  $where[] = "q.created_at <= :to";
  $params[':to'] = $dateTo . " 23:59:59";
}

$whereSql = $where ? ("WHERE " . implode(" AND ", $where)) : "";

// Count filtered
$stmtCount = db()->prepare("
  SELECT COUNT(*) c
  FROM quotes q
  LEFT JOIN clients c ON c.id = q.client_id
  $whereSql
");
$stmtCount->execute($params);
$totalFiltered = (int)($stmtCount->fetch()['c'] ?? 0);

$totalPages = max(1, (int)ceil($totalFiltered / $perPage));

// List (colonnes réelles)
$sql = "
  SELECT
    q.id,
    q.client_id,
    q.lead_id,
    q.quote_number,
    q.status,
    q.total_ht,
    q.created_at,
    c.firstname,
    c.lastname,
    c.email,
    c.phone
  FROM quotes q
  LEFT JOIN clients c ON c.id = q.client_id
  $whereSql
  ORDER BY q.created_at DESC
  LIMIT $perPage OFFSET $offset
";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Status list
$statuses = db()->query("SELECT DISTINCT status FROM quotes ORDER BY status ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1">Devis</h1>
    <div class="text-muted small">Liste des devis (lecture seule — démo).</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('admin/devis/index.php')) ?>">Réinitialiser</a>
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
      <div class="text-muted small">Envoyés</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_sent) ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-soft p-3">
      <div class="text-muted small">Acceptés</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_accepted) ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card card-soft p-3">
      <div class="text-muted small">Refusés</div>
      <div class="h3 fw-bold mb-0"><?= e((string)$kpi_refused) ?></div>
    </div>
  </div>
</div>

<div class="card card-soft p-4 mb-3">
  <form class="row g-2 align-items-end" method="get">
    <div class="col-md-4">
      <label class="form-label small text-muted">Recherche</label>
      <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Client, numéro de devis, email, téléphone…">
    </div>

    <div class="col-md-2">
      <label class="form-label small text-muted">Statut</label>
      <select class="form-select" name="status">
        <option value="">Tous</option>
        <?php foreach ($statuses as $stRow): ?>
          <?php $st = (string)($stRow['status'] ?? ''); if ($st === '') continue; ?>
          <option value="<?= e($st) ?>" <?= $st === $status ? 'selected' : '' ?>><?= e($st) ?></option>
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

    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-primary w-100">Filtrer</button>
      <a class="btn btn-outline-secondary w-100" href="<?= e(base_url('admin/devis/index.php')) ?>">Reset</a>
    </div>
  </form>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
  <div class="text-muted small">
    Résultats : <strong><?= e((string)$totalFiltered) ?></strong>
    <?php if ($totalFiltered > 0): ?> — Page <?= e((string)$page) ?> / <?= e((string)$totalPages) ?><?php endif; ?>
  </div>
  <div class="text-muted small">Actions désactivées (démo).</div>
</div>

<div class="card card-soft p-0">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:90px;">#</th>
          <th style="width:190px;">Numéro</th>
          <th>Client</th>
          <th style="width:160px;">Statut</th>
          <th style="width:160px;">Total HT</th>
          <th style="width:200px;">Créé le</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <?php
            $id = (int)($r['id'] ?? 0);
            $num = (string)($r['quote_number'] ?? '');
            $st  = (string)($r['status'] ?? '');
            $total = $r['total_ht'] ?? null;
            $created = (string)($r['created_at'] ?? '');

            $client = trim((string)($r['firstname'] ?? '') . ' ' . (string)($r['lastname'] ?? ''));
            $email = (string)($r['email'] ?? '');
            $phone = (string)($r['phone'] ?? '');

            [$stLabel, $stClass] = quote_status_label($st);
          ?>
          <tr>
            <td class="text-muted">#<?= e((string)$id) ?></td>
            <td class="fw-semibold"><?= e($num !== '' ? $num : '—') ?></td>
            <td>
              <div class="fw-semibold"><?= e($client !== '' ? $client : '—') ?></div>
              <div class="text-muted small">
                <?php if ($email !== ''): ?><span><?= e($email) ?></span><?php endif; ?>
                <?php if ($email !== '' && $phone !== ''): ?><span class="mx-1">•</span><?php endif; ?>
                <?php if ($phone !== ''): ?><span><?= e($phone) ?></span><?php endif; ?>
              </div>
            </td>
            <td><span class="<?= e($stClass) ?>"><?= e($stLabel) ?></span></td>
            <td class="text-muted"><?= e(money_eur($total)) ?></td>
            <td class="text-muted small"><?= e($created !== '' ? $created : '—') ?></td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$rows): ?>
          <tr><td colspan="6" class="text-muted p-4">Aucun devis ne correspond aux filtres.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalFiltered > $perPage): ?>
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
      <div class="text-muted small">
        Affichage <?= e((string)($offset + 1)) ?>–<?= e((string)min($offset + $perPage, $totalFiltered)) ?>
        sur <?= e((string)$totalFiltered) ?>
      </div>
      <nav aria-label="Pagination devis">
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
