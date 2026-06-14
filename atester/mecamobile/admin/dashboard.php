<?php
/**
 * admin/dashboard.php — Tableau de bord administrateur
 */

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

// ---- Statistiques globales ----
$statsStmt = $pdo->query(
    "SELECT
        COUNT(*)                          AS total,
        SUM(status = 'new')               AS cnt_new,
        SUM(status = 'contacted')         AS cnt_contacted,
        SUM(status = 'confirmed')         AS cnt_confirmed,
        SUM(status = 'cancelled')         AS cnt_cancelled,
        SUM(status = 'done')              AS cnt_done,
        SUM(DATE(created_at) = CURDATE()) AS today
     FROM appointments"
);
$stats = $statsStmt->fetch();

// ---- 10 derniers rendez-vous ----
$recentStmt = $pdo->query(
    "SELECT id, lastname, firstname, phone, vehicle, service, desired_date, status, created_at
     FROM appointments
     ORDER BY created_at DESC
     LIMIT 10"
);
$recent = $recentStmt->fetchAll();

// Messages flash
$flash_success = flash('admin_success');
$flash_error   = flash('admin_error');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tableau de bord — MecaMobile Admin</title>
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
      <a href="appointments.php" class="btn btn-sm btn-outline-light">
        <i class="bi bi-calendar-check me-1"></i>
        <span class="d-none d-sm-inline">Rendez-vous</span>
        <?php if ($stats['cnt_new'] > 0): ?>
          <span class="badge bg-warning text-dark ms-1"><?= (int)$stats['cnt_new'] ?></span>
        <?php endif; ?>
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

<!-- ========== CONTENU PRINCIPAL ========== -->
<main class="admin-main">
  <div class="container-fluid px-4">

    <!-- En-tête -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
      <div>
        <h2 class="fw-bold mb-0 fs-4">Tableau de bord</h2>
        <p class="text-muted small mb-0">
          <i class="bi bi-calendar3 me-1"></i>
          <?= strftime('%A %d %B %Y') ?: date('d/m/Y') ?>
        </p>
      </div>
      <a href="appointments.php" class="btn btn-danger btn-rounded btn-sm px-4">
        <i class="bi bi-plus-lg me-1"></i>Voir tous les RDV
      </a>
    </div>

    <!-- Alertes flash -->
    <?php if ($flash_success): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i><?= e($flash_success) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if ($flash_error): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($flash_error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- ---- Cartes statistiques ---- -->
    <div class="row g-4 mb-4">

      <!-- Total -->
      <div class="col-6 col-xl-3">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-value text-dark"><?= (int)$stats['total'] ?></div>
              <div class="stat-label">Total demandes</div>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10">
              <i class="bi bi-calendar-check text-primary"></i>
            </div>
          </div>
          <?php if ($stats['today'] > 0): ?>
          <div class="mt-2 small text-muted">
            <i class="bi bi-arrow-up-short text-success"></i>
            <?= (int)$stats['today'] ?> aujourd'hui
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Nouveaux -->
      <div class="col-6 col-xl-3">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-value text-warning"><?= (int)$stats['cnt_new'] ?></div>
              <div class="stat-label">Nouveaux</div>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10">
              <i class="bi bi-bell-fill text-warning"></i>
            </div>
          </div>
          <?php if ($stats['cnt_new'] > 0): ?>
          <div class="mt-2">
            <a href="appointments.php?status=new" class="small text-warning text-decoration-none">
              Voir les nouveaux →
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Confirmés -->
      <div class="col-6 col-xl-3">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-value text-success"><?= (int)$stats['cnt_confirmed'] ?></div>
              <div class="stat-label">Confirmés</div>
            </div>
            <div class="stat-icon bg-success bg-opacity-10">
              <i class="bi bi-check-circle-fill text-success"></i>
            </div>
          </div>
          <div class="mt-2">
            <a href="appointments.php?status=confirmed" class="small text-success text-decoration-none">
              Voir →
            </a>
          </div>
        </div>
      </div>

      <!-- Terminés -->
      <div class="col-6 col-xl-3">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-value text-secondary"><?= (int)$stats['cnt_done'] ?></div>
              <div class="stat-label">Terminés</div>
            </div>
            <div class="stat-icon bg-secondary bg-opacity-10">
              <i class="bi bi-flag-fill text-secondary"></i>
            </div>
          </div>
          <div class="mt-2">
            <a href="appointments.php?status=done" class="small text-secondary text-decoration-none">
              Voir →
            </a>
          </div>
        </div>
      </div>

    </div>

    <!-- ---- Barre secondaire : Contacté / Annulé ---- -->
    <div class="row g-3 mb-5">
      <div class="col-auto">
        <a href="appointments.php?status=contacted" class="admin-mini-stat text-info">
          <i class="bi bi-chat-dots me-1"></i>
          <strong><?= (int)$stats['cnt_contacted'] ?></strong> contacté<?= $stats['cnt_contacted'] > 1 ? 's' : '' ?>
        </a>
      </div>
      <div class="col-auto">
        <a href="appointments.php?status=cancelled" class="admin-mini-stat text-danger">
          <i class="bi bi-x-circle me-1"></i>
          <strong><?= (int)$stats['cnt_cancelled'] ?></strong> annulé<?= $stats['cnt_cancelled'] > 1 ? 's' : '' ?>
        </a>
      </div>
    </div>

    <!-- ---- Derniers rendez-vous ---- -->
    <div class="admin-table-wrapper mb-4">
      <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom">
        <h5 class="fw-bold mb-0">
          <i class="bi bi-clock-history me-2 text-danger"></i>Dernières demandes
        </h5>
        <a href="appointments.php" class="btn btn-sm btn-outline-danger btn-rounded">
          Voir tout
        </a>
      </div>

      <?php if (empty($recent)): ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        Aucune demande reçue pour l'instant.
      </div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table admin-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Client</th>
              <th class="d-none d-md-table-cell">Véhicule</th>
              <th class="d-none d-lg-table-cell">Service</th>
              <th>Date souhaitée</th>
              <th>Statut</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $row): ?>
            <tr class="<?= $row['status'] === 'new' ? 'table-warning-soft' : '' ?>">
              <td class="text-muted small">#<?= (int)$row['id'] ?></td>
              <td>
                <div class="fw-semibold"><?= e($row['firstname']) ?> <?= e($row['lastname']) ?></div>
                <div class="text-muted small"><?= e($row['phone']) ?></div>
              </td>
              <td class="d-none d-md-table-cell text-muted small"><?= e($row['vehicle']) ?></td>
              <td class="d-none d-lg-table-cell small"><?= e($row['service']) ?></td>
              <td class="small"><?= e(date('d/m/Y', strtotime($row['desired_date']))) ?></td>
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

  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
