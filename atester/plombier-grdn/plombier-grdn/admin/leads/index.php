<?php
require_once __DIR__ . '/../../src/bootstrap.php';

// MODE DEMO PUBLIC: pas d'authentification (lecture seule)
require_once __DIR__ . '/../../src/layout/admin_header.php';
require_once __DIR__ . '/../../src/layout/admin_sidebar.php';

function lead_status_label(string $status): array {
  $s = strtolower(trim($status));
  return match ($s) {
    'nouveau'      => ['Nouveau', 'badge bg-primary-subtle text-primary'],
    'rappele'      => ['Rappelé', 'badge bg-warning-subtle text-warning'],
    'devis_envoye' => ['Devis envoyé', 'badge bg-info-subtle text-info'],
    'gagne'        => ['Converti', 'badge bg-success-subtle text-success'],
    'perdu'        => ['Sans suite', 'badge bg-secondary-subtle text-secondary'],
    default        => [($status !== '' ? $status : '—'), 'badge bg-secondary-subtle text-secondary'],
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

// Filters
$search   = trim((string)($_GET['q'] ?? ''));
$status   = trim((string)($_GET['status'] ?? ''));
$dateFrom = trim((string)($_GET['from'] ?? '')); // YYYY-MM-DD
$dateTo   = trim((string)($_GET['to'] ?? ''));   // YYYY-MM-DD

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// KPI (enums exacts)
$kpi_total       = (int)db()->query("SELECT COUNT(*) c FROM leads")->fetch()['c'];
$kpi_nouveau     = (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='nouveau'")->fetch()['c'];
$kpi_rappele     = (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='rappele'")->fetch()['c'];
$kpi_devis_envoye= (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='devis_envoye'")->fetch()['c'];
$kpi_gagne       = (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='gagne'")->fetch()['c'];
$kpi_perdu       = (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='perdu'")->fetch()['c'];

// WHERE
$where = [];
$params = [];

if ($search !== '') {
  $where[] = "(
    name LIKE :q
    OR COALESCE(email,'') LIKE :q
    OR phone LIKE :q
    OR COALESCE(city,'') LIKE :q
    OR message LIKE :q
  )";
  $params[':q'] = '%' . $search . '%';
}

if ($status !== '') {
  $where[] = "status = :status";
  $params[':status'] = $status;
}

if ($dateFrom !== '') {
  $where[] = "created_at >= :from";
  $params[':from'] = $dateFrom . " 00:00:00";
}
if ($dateTo !== '') {
  $where[] = "created_at <= :to";
  $params[':to'] = $dateTo . " 23:59:59";
}

$whereSql = $where ? ("WHERE " . implode(" AND ", $where)) : "";

// Count filtered
$stmtCount = db()->prepare("SELECT COUNT(*) c FROM leads $whereSql");
$stmtCount->execute($params);
$totalFiltered = (int)($stmtCount->fetch()['c'] ?? 0);
$totalPages = max(1, (int)ceil($totalFiltered / $perPage));

// List
$sql = "
  SELECT
    id, name, phone, email, city, message, status, created_at
  FROM leads
  $whereSql
  ORDER BY created_at DESC
  LIMIT $perPage OFFSET $offset
";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Status list
$statuses = db()->query("SELECT DISTINCT status FROM leads ORDER BY status ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h4 fw-bold mb-1">Leads</h1>
    <div class="text-muted small">Demandes entrantes (lecture seule — démo).</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('admin/leads/index.php')) ?>">Réinitialiser</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-2"><div class="card card-soft p-3"><div class="text-muted small">Total</div><div class="h3 fw-bold mb-0"><?= e((string)$kpi_total) ?></div></div></div>
  <div class="col-md-2"><div class="card card-soft p-3"><div class="text-muted small">Nouveau</div><div class="h3 fw-bold mb-0"><?= e((string)$kpi_nouveau) ?></div></div></div>
  <div class="col-md-2"><div class="card card-soft p-3"><div class="text-muted small">Rappelé</div><div class="h3 fw-bold mb-0"><?= e((string)$kpi_rappele) ?></div></div></div>
  <div class="col-md-2"><div class="card card-soft p-3"><div class="text-muted small">Devis envoyé</div><div class="h3 fw-bold mb-0"><?= e((string)$kpi_devis_envoye) ?></div></div></div>
  <div class="col-md-2"><div class="card card-soft p-3"><div class="text-muted small">Converti</div><div class="h3 fw-bold mb-0"><?= e((string)$kpi_gagne) ?></div></div></div>
  <div class="col-md-2"><div class="card card-soft p-3"><div class="text-muted small">Sans suite</div><div class="h3 fw-bold mb-0"><?= e((string)$kpi_perdu) ?></div></div></div>
</div>

<div class="card card-soft p-4 mb-3">
  <form class="row g-2 align-items-end" method="get">
    <div class="col-md-4">
      <label class="form-label small text-muted">Recherche</label>
      <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Nom, email, téléphone, ville, message…">
    </div>

    <div class="col-md-3">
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

    <div class="col-md-1 d-flex gap-2">
      <button class="btn btn-primary w-100">OK</button>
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
          <th>Contact</th>
          <th style="width:160px;">Statut</th>
          <th style="width:180px;">Date</th>
          <th>Message</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <?php
            $id = (int)($r['id'] ?? 0);
            $name = trim((string)($r['name'] ?? ''));
            $email = (string)($r['email'] ?? '');
            $phone = (string)($r['phone'] ?? '');
            $city  = (string)($r['city'] ?? '');
            $st = (string)($r['status'] ?? '');
            $created = (string)($r['created_at'] ?? '');
            $msg = trim((string)($r['message'] ?? ''));

            [$stLabel, $stClass] = lead_status_label($st);
          ?>
          <tr>
            <td class="text-muted">#<?= e((string)$id) ?></td>
            <td>
              <div class="fw-semibold"><?= e($name !== '' ? $name : '—') ?></div>
              <div class="text-muted small">
                <?php if ($email !== ''): ?><span><?= e($email) ?></span><?php endif; ?>
                <?php if ($email !== '' && $phone !== ''): ?><span class="mx-1">•</span><?php endif; ?>
                <?php if ($phone !== ''): ?><span><?= e($phone) ?></span><?php endif; ?>
                <?php if (($email !== '' || $phone !== '') && $city !== ''): ?><span class="mx-1">•</span><?php endif; ?>
                <?php if ($city !== ''): ?><span><?= e($city) ?></span><?php endif; ?>
              </div>
            </td>
            <td><span class="<?= e($stClass) ?>"><?= e($stLabel) ?></span></td>
            <td class="text-muted small"><?= e($created !== '' ? $created : '—') ?></td>
            <td><div class="text-muted small" style="max-width:520px;"><?= e($msg !== '' ? $msg : '—') ?></div></td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$rows): ?>
          <tr><td colspan="5" class="text-muted p-4">Aucun lead ne correspond aux filtres.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalFiltered > $perPage): ?>
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
      <div class="text-muted small">
        Affichage <?= e((string)($offset + 1)) ?>–<?= e((string)min($offset + $perPage, $totalFiltered)) ?> sur <?= e((string)$totalFiltered) ?>
      </div>

      <nav aria-label="Pagination leads">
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
