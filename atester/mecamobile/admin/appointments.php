<?php
/**
 * admin/appointments.php — Liste de tous les rendez-vous
 * Filtres : statut, service, recherche (nom / téléphone / plaque)
 */

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

// ---- Constantes ----
$per_page = 20;
$allowed_statuses = ['', 'new', 'contacted', 'confirmed', 'cancelled', 'done'];
$allowed_services = [
    '', 'Vidange + filtre huile', 'Vidange + filtre huile + filtre habitacle',
    'Entretien complet', 'Plaquettes de frein', 'Plaquettes + disques',
    'Batterie', 'Petite intervention', 'Autre demande',
];

// ---- Filtres GET (sécurisés) ----
$filter_status  = in_array($_GET['status']  ?? '', $allowed_statuses, true)  ? ($_GET['status'] ?? '')  : '';
$filter_service = in_array($_GET['service'] ?? '', $allowed_services, true)   ? ($_GET['service'] ?? '') : '';
$filter_search  = trim(strip_tags($_GET['search'] ?? ''));
$filter_search  = mb_substr($filter_search, 0, 100);
$page           = max(1, (int)($_GET['page'] ?? 1));

// ---- Construction de la requête dynamique ----
$conditions = ['1=1'];
$params     = [];

if ($filter_status !== '') {
    $conditions[] = 'status = :status';
    $params[':status'] = $filter_status;
}

if ($filter_service !== '') {
    $conditions[] = 'service = :service';
    $params[':service'] = $filter_service;
}

if ($filter_search !== '') {
    $s = '%' . $filter_search . '%';
    $conditions[] = '(lastname LIKE :s1 OR firstname LIKE :s2 OR phone LIKE :s3
                       OR license_plate LIKE :s4 OR vehicle LIKE :s5 OR email LIKE :s6)';
    $params += [':s1' => $s, ':s2' => $s, ':s3' => $s, ':s4' => $s, ':s5' => $s, ':s6' => $s];
}

$where = implode(' AND ', $conditions);

// Comptage total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE $where");
$countStmt->execute($params);
$total_count = (int)$countStmt->fetchColumn();
$total_pages = max(1, (int)ceil($total_count / $per_page));
$page        = min($page, $total_pages);
$offset      = ($page - 1) * $per_page;

// Données paginées
$dataStmt = $pdo->prepare(
    "SELECT id, lastname, firstname, phone, email, vehicle, license_plate,
            service, desired_date, desired_time_slot, status, created_at
     FROM appointments
     WHERE $where
     ORDER BY created_at DESC
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $k => $v) {
    $dataStmt->bindValue($k, $v);
}
$dataStmt->bindValue(':limit',  $per_page, PDO::PARAM_INT);
$dataStmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
$dataStmt->execute();
$appointments = $dataStmt->fetchAll();

// Messages flash
$flash_success = flash('admin_success');
$flash_error   = flash('admin_error');

// ---- Helpers pour l'URL des filtres ----
function buildUrl(array $overrides = []): string
{
    $params = array_merge([
        'status'  => $_GET['status']  ?? '',
        'service' => $_GET['service'] ?? '',
        'search'  => $_GET['search']  ?? '',
        'page'    => 1,
    ], $overrides);
    // Retire les clés vides
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return 'appointments.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rendez-vous — MecaMobile Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body class="admin-body">

<!-- ========== NAVBAR ========== -->
<nav class="admin-navbar navbar navbar-dark navbar-expand-lg">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
      <i class="bi bi-wrench-adjustable-circle-fill text-danger"></i>
      <span>Meca<span class="text-danger">Mobile</span></span>
      <span class="badge bg-danger ms-1" style="font-size:.65rem">Admin</span>
    </a>
    <div class="d-flex align-items-center gap-2 gap-md-3">
      <span class="text-white-50 small d-none d-md-inline">
        <i class="bi bi-person-circle me-1"></i><?= e($_SESSION['admin_name']) ?>
      </span>
      <a href="dashboard.php" class="btn btn-sm btn-outline-light">
        <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Tableau de bord</span>
      </a>
      <a href="../index.php" class="btn btn-sm btn-outline-secondary" target="_blank">
        <i class="bi bi-eye me-1"></i><span class="d-none d-sm-inline">Site</span>
      </a>
      <a href="logout.php" class="btn btn-sm btn-danger admin-logout-link">
        <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline">Déconnexion</span>
      </a>
    </div>
  </div>
</nav>

<main class="admin-main">
  <div class="container-fluid px-4">

    <!-- En-tête -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
      <div>
        <h2 class="fw-bold mb-0 fs-4">Rendez-vous</h2>
        <p class="text-muted small mb-0">
          <?= $total_count ?> demande<?= $total_count > 1 ? 's' : '' ?>
          <?= $filter_status || $filter_service || $filter_search ? ' (filtrées)' : 'au total' ?>
        </p>
      </div>
    </div>

    <!-- Alertes flash -->
    <?php if ($flash_success): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i><?= e($flash_success) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if ($flash_error): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($flash_error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- ---- Barre de filtres ---- -->
    <div class="filter-bar mb-4">
      <form id="filterForm" method="GET" action="appointments.php" class="row g-3 align-items-end">

        <!-- Recherche -->
        <div class="col-md-4">
          <label class="form-label small fw-semibold text-muted">
            <i class="bi bi-search me-1"></i>Recherche
          </label>
          <div class="input-group">
            <input
              type="text"
              name="search"
              class="form-control form-control-sm"
              placeholder="Nom, téléphone, plaque, véhicule…"
              value="<?= e($filter_search) ?>"
            />
            <?php if ($filter_search): ?>
            <a href="<?= buildUrl(['search' => '', 'page' => 1]) ?>" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-x"></i>
            </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Filtre statut -->
        <div class="col-md-3 col-sm-6">
          <label class="form-label small fw-semibold text-muted">
            <i class="bi bi-funnel me-1"></i>Statut
          </label>
          <select name="status" class="form-select form-select-sm admin-filter-select" id="filterStatus">
            <option value="" <?= $filter_status === '' ? 'selected' : '' ?>>Tous les statuts</option>
            <option value="new"       <?= $filter_status === 'new'       ? 'selected' : '' ?>>Nouveau</option>
            <option value="contacted" <?= $filter_status === 'contacted' ? 'selected' : '' ?>>Contacté</option>
            <option value="confirmed" <?= $filter_status === 'confirmed' ? 'selected' : '' ?>>Confirmé</option>
            <option value="cancelled" <?= $filter_status === 'cancelled' ? 'selected' : '' ?>>Annulé</option>
            <option value="done"      <?= $filter_status === 'done'      ? 'selected' : '' ?>>Terminé</option>
          </select>
        </div>

        <!-- Filtre service -->
        <div class="col-md-3 col-sm-6">
          <label class="form-label small fw-semibold text-muted">
            <i class="bi bi-tools me-1"></i>Service
          </label>
          <select name="service" class="form-select form-select-sm admin-filter-select" id="filterService">
            <option value="" <?= $filter_service === '' ? 'selected' : '' ?>>Tous les services</option>
            <option value="Vidange + filtre huile"                   <?= $filter_service === 'Vidange + filtre huile' ? 'selected' : '' ?>>Vidange + filtre huile</option>
            <option value="Vidange + filtre huile + filtre habitacle"<?= $filter_service === 'Vidange + filtre huile + filtre habitacle' ? 'selected' : '' ?>>Vidange + filtre habitacle</option>
            <option value="Entretien complet"                        <?= $filter_service === 'Entretien complet' ? 'selected' : '' ?>>Entretien complet</option>
            <option value="Plaquettes de frein"                      <?= $filter_service === 'Plaquettes de frein' ? 'selected' : '' ?>>Plaquettes de frein</option>
            <option value="Plaquettes + disques"                     <?= $filter_service === 'Plaquettes + disques' ? 'selected' : '' ?>>Plaquettes + disques</option>
            <option value="Batterie"                                 <?= $filter_service === 'Batterie' ? 'selected' : '' ?>>Batterie</option>
            <option value="Petite intervention"                      <?= $filter_service === 'Petite intervention' ? 'selected' : '' ?>>Petite intervention</option>
            <option value="Autre demande"                            <?= $filter_service === 'Autre demande' ? 'selected' : '' ?>>Autre demande</option>
          </select>
        </div>

        <!-- Boutons -->
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-danger btn-sm btn-rounded px-3 flex-fill">
            <i class="bi bi-search me-1"></i>Filtrer
          </button>
          <?php if ($filter_status || $filter_service || $filter_search): ?>
          <a href="appointments.php" class="btn btn-outline-secondary btn-sm btn-rounded">
            <i class="bi bi-x-lg"></i>
          </a>
          <?php endif; ?>
        </div>

      </form>
    </div>

    <!-- ---- Tableau des rendez-vous ---- -->
    <div class="admin-table-wrapper mb-4">

      <?php if (empty($appointments)): ?>
      <!-- État vide -->
      <div class="text-center py-5 text-muted">
        <i class="bi bi-calendar-x fs-1 d-block mb-3 text-danger opacity-50"></i>
        <p class="fw-semibold mb-1">Aucun rendez-vous trouvé</p>
        <?php if ($filter_status || $filter_service || $filter_search): ?>
        <p class="small">Essayez de modifier vos filtres.</p>
        <a href="appointments.php" class="btn btn-outline-danger btn-sm btn-rounded">Réinitialiser les filtres</a>
        <?php else: ?>
        <p class="small">Les demandes envoyées via le formulaire apparaîtront ici.</p>
        <?php endif; ?>
      </div>

      <?php else: ?>
      <div class="table-responsive">
        <table class="table admin-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Client</th>
              <th class="d-none d-md-table-cell">Téléphone</th>
              <th class="d-none d-lg-table-cell">Véhicule</th>
              <th>Service</th>
              <th>Date souhaitée</th>
              <th>Statut</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($appointments as $row): ?>
            <tr class="<?= $row['status'] === 'new' ? 'table-warning-soft' : '' ?>">

              <td class="text-muted small fw-semibold">#<?= (int)$row['id'] ?></td>

              <td>
                <div class="fw-semibold">
                  <?= e($row['firstname']) ?> <?= e($row['lastname']) ?>
                  <?php if ($row['status'] === 'new'): ?>
                    <span class="badge bg-warning text-dark ms-1" style="font-size:.65rem">Nouveau</span>
                  <?php endif; ?>
                </div>
                <div class="text-muted small"><?= e($row['email']) ?></div>
              </td>

              <td class="d-none d-md-table-cell small"><?= e($row['phone']) ?></td>

              <td class="d-none d-lg-table-cell small text-muted">
                <?= e($row['vehicle']) ?>
                <div class="badge bg-light text-dark border"><?= e($row['license_plate']) ?></div>
              </td>

              <td>
                <span class="small"><?= e(mb_strimwidth($row['service'], 0, 28, '…')) ?></span>
              </td>

              <td class="small">
                <div><?= e(date('d/m/Y', strtotime($row['desired_date']))) ?></div>
                <div class="text-muted" style="font-size:.78rem"><?= e($row['desired_time_slot']) ?></div>
              </td>

              <td><?= statusBadge($row['status']) ?></td>

              <td class="text-end">
                <a href="appointment_show.php?id=<?= (int)$row['id'] ?>"
                   class="btn btn-sm btn-outline-dark btn-rounded">
                  <i class="bi bi-eye me-1"></i>Voir
                </a>
              </td>

            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>

    </div>

    <!-- ---- Pagination ---- -->
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Pagination" class="mb-4">
      <ul class="pagination admin-pagination justify-content-center flex-wrap">

        <!-- Précédent -->
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= buildUrl(['page' => $page - 1]) ?>">
            <i class="bi bi-chevron-left"></i>
          </a>
        </li>

        <!-- Pages -->
        <?php
        $range = 2;
        for ($p = 1; $p <= $total_pages; $p++):
          if ($p === 1 || $p === $total_pages || abs($p - $page) <= $range):
        ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= buildUrl(['page' => $p]) ?>"><?= $p ?></a>
        </li>
        <?php
          elseif (abs($p - $page) === $range + 1):
        ?>
        <li class="page-item disabled"><span class="page-link">…</span></li>
        <?php
          endif;
        endfor;
        ?>

        <!-- Suivant -->
        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= buildUrl(['page' => $page + 1]) ?>">
            <i class="bi bi-chevron-right"></i>
          </a>
        </li>

      </ul>
      <p class="text-center text-muted small">
        Page <?= $page ?> / <?= $total_pages ?> — <?= $total_count ?> résultat<?= $total_count > 1 ? 's' : '' ?>
      </p>
    </nav>
    <?php endif; ?>

  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
