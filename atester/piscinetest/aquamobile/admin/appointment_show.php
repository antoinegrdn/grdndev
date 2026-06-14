<?php
/**
 * Détail d'un rendez-vous.
 * Affiche toutes les informations du RDV et le formulaire de modification du statut.
 */
$currentPage = 'appointments';
require_once 'auth_check.php';
require_once '../config/database.php';

$db = getDB();

// Récupérer l'ID depuis l'URL (ex: ?id=5)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: appointments.php');
    exit;
}

// Récupérer le RDV avec les infos du client
$stmt = $db->prepare("
    SELECT a.*, c.id AS client_id, c.first_name, c.last_name, c.email, c.phone, c.address
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    WHERE a.id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$appt = $stmt->fetch();

// Si le RDV n'existe pas → retour à la liste
if (!$appt) {
    header('Location: appointments.php');
    exit;
}

// Message de confirmation après mise à jour
$successMsg = '';
if (isset($_GET['updated'])) {
    $successMsg = 'Le rendez-vous a été mis à jour avec succès.';
}

$statusConfig = [
    'new'       => ['label' => 'Nouveau',    'badge' => 'bg-primary',   'icon' => 'bi-bell-fill'],
    'contacted' => ['label' => 'Contacté',   'badge' => 'bg-warning text-dark', 'icon' => 'bi-telephone-fill'],
    'confirmed' => ['label' => 'Confirmé',   'badge' => 'bg-success',   'icon' => 'bi-check-circle-fill'],
    'cancelled' => ['label' => 'Annulé',     'badge' => 'bg-danger',    'icon' => 'bi-x-circle-fill'],
    'done'      => ['label' => 'Terminé',    'badge' => 'bg-secondary', 'icon' => 'bi-trophy-fill'],
];

$currentStatus = $statusConfig[$appt['status']] ?? ['label' => $appt['status'], 'badge' => 'bg-secondary', 'icon' => 'bi-circle'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMobile — RDV #<?= $appt['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include '_nav.php'; ?>

<main class="admin-main">
    <div class="container-fluid py-4 px-4">

        <!-- Fil d'Ariane + retour -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="appointments.php">Rendez-vous</a></li>
                <li class="breadcrumb-item active">RDV #<?= $appt['id'] ?></li>
            </ol>
        </nav>

        <!-- Message de succès -->
        <?php if ($successMsg): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <?= htmlspecialchars($successMsg) ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            <!-- ---- Colonne gauche : infos du RDV ---- -->
            <div class="col-lg-8">

                <!-- En-tête RDV -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h1 class="h4 fw-bold mb-1">Demande #<?= $appt['id'] ?></h1>
                                <p class="text-muted small mb-0">
                                    Reçue le <?= date('d/m/Y à H:i', strtotime($appt['created_at'])) ?>
                                </p>
                            </div>
                            <span class="badge <?= $currentStatus['badge'] ?> rounded-pill px-3 py-2 fs-6">
                                <i class="bi <?= $currentStatus['icon'] ?> me-1"></i>
                                <?= $currentStatus['label'] ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Infos piscine & service -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-droplet me-2 text-primary"></i>Détails de la demande
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Service demandé</p>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($appt['service']) ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Fréquence souhaitée</p>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($appt['frequency'] ?: '—') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Type de piscine</p>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($appt['pool_type'] ?: '—') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Taille de la piscine</p>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($appt['pool_size'] ?: '—') ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Date souhaitée</p>
                                <p class="fw-semibold mb-0">
                                    <?= $appt['desired_date']
                                        ? date('d/m/Y', strtotime($appt['desired_date']))
                                        : '—' ?>
                                </p>
                            </div>
                            <?php if ($appt['message']): ?>
                                <div class="col-12">
                                    <p class="text-muted small mb-1">Message du client</p>
                                    <div class="bg-light rounded-3 p-3">
                                        <?= nl2br(htmlspecialchars($appt['message'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Infos client -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person me-2 text-primary"></i>Client
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Nom complet</p>
                                <p class="fw-semibold mb-0">
                                    <?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?>
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Email</p>
                                <a href="mailto:<?= htmlspecialchars($appt['email']) ?>" class="fw-semibold">
                                    <?= htmlspecialchars($appt['email']) ?>
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Téléphone</p>
                                <a href="tel:<?= htmlspecialchars($appt['phone'] ?? '') ?>" class="fw-semibold">
                                    <?= htmlspecialchars($appt['phone'] ?: '—') ?>
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Adresse</p>
                                <p class="fw-semibold mb-0"><?= htmlspecialchars($appt['address'] ?: '—') ?></p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            <a href="client_show.php?id=<?= $appt['client_id'] ?>"
                               class="btn btn-outline-primary btn-sm rounded-pill">
                                <i class="bi bi-person-lines-fill me-1"></i>Fiche client complète
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ---- Colonne droite : mise à jour statut ---- -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 1rem;">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-pencil-square me-2 text-primary"></i>Mise à jour
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="appointment_update.php">
                            <!-- Token CSRF caché -->
                            <input type="hidden" name="id" value="<?= $appt['id'] ?>">

                            <!-- Sélecteur de statut -->
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Statut</label>
                                <select class="form-select" name="status" id="status">
                                    <?php foreach ($statusConfig as $key => $cfg): ?>
                                        <option value="<?= $key ?>" <?= $appt['status'] === $key ? 'selected' : '' ?>>
                                            <?= $cfg['label'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Note admin -->
                            <div class="mb-4">
                                <label for="admin_note" class="form-label fw-semibold">Note interne</label>
                                <textarea
                                    class="form-control"
                                    id="admin_note"
                                    name="admin_note"
                                    rows="5"
                                    placeholder="Visible uniquement dans le back-office..."
                                ><?= htmlspecialchars($appt['admin_note'] ?? '') ?></textarea>
                                <div class="form-text">Visible uniquement par les administrateurs.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">
                                <i class="bi bi-save2 me-2"></i>Enregistrer
                            </button>
                        </form>

                        <!-- Actions rapides -->
                        <div class="mt-3 pt-3 border-top">
                            <a href="mailto:<?= htmlspecialchars($appt['email']) ?>"
                               class="btn btn-outline-secondary w-100 rounded-pill mb-2">
                                <i class="bi bi-envelope me-2"></i>Envoyer un email
                            </a>
                            <?php if ($appt['phone']): ?>
                                <a href="tel:<?= htmlspecialchars($appt['phone']) ?>"
                                   class="btn btn-outline-success w-100 rounded-pill">
                                    <i class="bi bi-telephone me-2"></i>Appeler
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /row -->
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('sidebar-open');
    document.getElementById('sidebarOverlay').classList.toggle('d-none');
}
</script>
</body>
</html>
