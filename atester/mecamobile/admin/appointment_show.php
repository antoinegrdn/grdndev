<?php
/**
 * admin/appointment_show.php — Détail d'un rendez-vous
 * URL : appointment_show.php?id=42
 */

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['admin_error'] = 'Identifiant de rendez-vous invalide.';
    header('Location: appointments.php');
    exit;
}

$pdo  = getPDO();
$stmt = $pdo->prepare('SELECT * FROM appointments WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$appt = $stmt->fetch();

if (!$appt) {
    $_SESSION['admin_error'] = 'Rendez-vous introuvable.';
    header('Location: appointments.php');
    exit;
}

// Messages flash
$flash_success = flash('admin_success');
$flash_error   = flash('admin_error');

// Libellés des statuts pour le select
$statuses = [
    'new'       => 'Nouveau',
    'contacted' => 'Contacté',
    'confirmed' => 'Confirmé',
    'cancelled' => 'Annulé',
    'done'      => 'Terminé',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RDV #<?= $id ?> — MecaMobile Admin</title>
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
        <i class="bi bi-calendar-check me-1"></i><span class="d-none d-sm-inline">Rendez-vous</span>
      </a>
      <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Dashboard</span>
      </a>
      <a href="logout.php" class="btn btn-sm btn-danger admin-logout-link">
        <i class="bi bi-box-arrow-right me-1"></i><span class="d-none d-sm-inline">Déconnexion</span>
      </a>
    </div>
  </div>
</nav>

<main class="admin-main">
  <div class="container-fluid px-4">

    <!-- Fil d'Ariane & retour -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
      <div>
        <a href="appointments.php" class="text-muted text-decoration-none small">
          <i class="bi bi-arrow-left me-1"></i>Retour à la liste
        </a>
        <h2 class="fw-bold mb-0 fs-4 mt-1">
          Rendez-vous <span class="text-danger">#<?= $id ?></span>
        </h2>
        <p class="text-muted small mb-0">
          Reçu le <?= e(date('d/m/Y à H:i', strtotime($appt['created_at']))) ?>
          — Mis à jour le <?= e(date('d/m/Y à H:i', strtotime($appt['updated_at']))) ?>
        </p>
      </div>
      <div><?= statusBadge($appt['status']) ?></div>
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

    <div class="row g-4">

      <!-- ====================================================
           COLONNE GAUCHE : informations client + véhicule
      ==================================================== -->
      <div class="col-lg-7">

        <!-- Coordonnées client -->
        <div class="detail-card mb-4">
          <div class="detail-card-title">
            <i class="bi bi-person-fill me-2"></i>Coordonnées client
          </div>

          <div class="detail-row">
            <div class="detail-label">Nom complet</div>
            <div class="detail-value"><?= e($appt['firstname']) ?> <?= e($appt['lastname']) ?></div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Téléphone</div>
            <div class="detail-value">
              <a href="tel:<?= e(preg_replace('/\D/', '', $appt['phone'])) ?>" class="text-dark text-decoration-none">
                <i class="bi bi-telephone-fill text-danger me-1"></i><?= e($appt['phone']) ?>
              </a>
            </div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Email</div>
            <div class="detail-value">
              <a href="mailto:<?= e($appt['email']) ?>" class="text-dark text-decoration-none">
                <i class="bi bi-envelope-fill text-danger me-1"></i><?= e($appt['email']) ?>
              </a>
            </div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Adresse intervention</div>
            <div class="detail-value">
              <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($appt['address']) ?>
            </div>
          </div>
        </div>

        <!-- Véhicule -->
        <div class="detail-card mb-4">
          <div class="detail-card-title">
            <i class="bi bi-car-front-fill me-2"></i>Véhicule
          </div>

          <div class="detail-row">
            <div class="detail-label">Marque / Modèle</div>
            <div class="detail-value"><?= e($appt['vehicle']) ?></div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Immatriculation</div>
            <div class="detail-value">
              <span class="badge bg-dark text-white px-3 py-2" style="font-size:.95rem;letter-spacing:2px">
                <?= e(strtoupper($appt['license_plate'])) ?>
              </span>
            </div>
          </div>
        </div>

        <!-- Prestation -->
        <div class="detail-card">
          <div class="detail-card-title">
            <i class="bi bi-tools me-2"></i>Prestation demandée
          </div>

          <div class="detail-row">
            <div class="detail-label">Service</div>
            <div class="detail-value fw-bold text-danger"><?= e($appt['service']) ?></div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Date souhaitée</div>
            <div class="detail-value">
              <i class="bi bi-calendar3 text-danger me-1"></i>
              <?= e(formatDateFr($appt['desired_date'])) ?>
            </div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Créneau horaire</div>
            <div class="detail-value">
              <i class="bi bi-clock text-danger me-1"></i><?= e($appt['desired_time_slot']) ?>
            </div>
          </div>

          <?php if (!empty($appt['message'])): ?>
          <div class="mt-3 pt-3" style="border-top:1px solid #f0f0f0">
            <div class="detail-label mb-2">
              <i class="bi bi-chat-left-text text-danger me-1"></i>Message complémentaire
            </div>
            <div class="detail-message-box">
              <?= nl2br(e($appt['message'])) ?>
            </div>
          </div>
          <?php endif; ?>

        </div>

      </div>

      <!-- ====================================================
           COLONNE DROITE : gestion admin
      ==================================================== -->
      <div class="col-lg-5">

        <!-- Formulaire de mise à jour -->
        <div class="detail-card mb-4">
          <div class="detail-card-title">
            <i class="bi bi-pencil-square me-2"></i>Gestion du dossier
          </div>

          <form method="POST" action="appointment_update.php" id="updateForm">
            <input type="hidden" name="id" value="<?= $id ?>" />

            <!-- Statut actuel -->
            <div class="mb-3">
              <label class="form-label fw-semibold small text-muted">Statut actuel</label>
              <div class="mb-2"><?= statusBadge($appt['status']) ?></div>
              <label for="admin_status" class="form-label fw-semibold small text-muted">
                Changer le statut
              </label>
              <select id="admin_status" name="status" class="form-select form-select-sm">
                <?php foreach ($statuses as $val => $label): ?>
                <option value="<?= e($val) ?>" <?= $appt['status'] === $val ? 'selected' : '' ?>>
                  <?= e($label) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Note admin -->
            <div class="mb-4">
              <label for="admin_note" class="form-label fw-semibold small text-muted">
                Note interne <span class="fw-normal">(visible uniquement par l'admin)</span>
              </label>
              <textarea
                id="admin_note"
                name="admin_note"
                class="form-control form-control-sm"
                rows="5"
                maxlength="2000"
                placeholder="Ajouter une note : rappel effectué, créneau confirmé, pièces commandées…"
              ><?= e($appt['admin_note'] ?? '') ?></textarea>
              <div class="text-end text-muted" style="font-size:.75rem">
                <span id="noteCount"><?= mb_strlen($appt['admin_note'] ?? '') ?></span>/2000
              </div>
            </div>

            <button type="submit" class="btn btn-danger btn-rounded w-100 fw-bold">
              <i class="bi bi-save-fill me-2"></i>Enregistrer les modifications
            </button>

          </form>
        </div>

        <!-- Actions rapides -->
        <div class="detail-card">
          <div class="detail-card-title">
            <i class="bi bi-lightning-fill me-2"></i>Actions rapides
          </div>

          <div class="d-grid gap-2">
            <a href="tel:<?= e(preg_replace('/\D/', '', $appt['phone'])) ?>"
               class="btn btn-outline-success btn-sm btn-rounded">
              <i class="bi bi-telephone-fill me-2"></i>Appeler <?= e($appt['firstname']) ?>
            </a>
            <a href="mailto:<?= e($appt['email']) ?>?subject=Votre rendez-vous MecaMobile&body=Bonjour <?= rawurlencode($appt['firstname']) ?>,"
               class="btn btn-outline-primary btn-sm btn-rounded">
              <i class="bi bi-envelope-fill me-2"></i>Envoyer un email
            </a>
            <a href="https://wa.me/<?= e(preg_replace('/\D/', '', $appt['phone'])) ?>?text=Bonjour+<?= rawurlencode($appt['firstname']) ?>%2C+concernant+votre+demande+de+rendez-vous+MecaMobile..."
               class="btn btn-whatsapp btn-sm btn-rounded"
               target="_blank" rel="noopener noreferrer">
              <i class="bi bi-whatsapp me-2"></i>Contacter sur WhatsApp
            </a>
          </div>

        </div>

      </div>
    </div>

    <!-- Navigation entre RDV -->
    <div class="d-flex justify-content-between mt-4 mb-2">
      <a href="appointments.php" class="btn btn-outline-secondary btn-sm btn-rounded">
        <i class="bi bi-arrow-left me-1"></i>Retour à la liste
      </a>
    </div>

  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
<script>
// Compteur de caractères pour la note admin
(function () {
  var noteArea  = document.getElementById('admin_note');
  var noteCount = document.getElementById('noteCount');
  if (!noteArea || !noteCount) return;
  noteArea.addEventListener('input', function () {
    noteCount.textContent = noteArea.value.length;
  });
})();
</script>
</body>
</html>
