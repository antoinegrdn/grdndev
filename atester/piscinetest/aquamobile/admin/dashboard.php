<?php
/**
 * Tableau de bord du back-office AquaMobile.
 * Affiche les statistiques clés et les dernières demandes de rendez-vous.
 */
$currentPage = 'dashboard';
require_once 'auth_check.php';
require_once '../config/database.php';

$db = getDB();

// ---- Statistiques globales ----
$totalClients        = (int) $db->query('SELECT COUNT(*) FROM clients')->fetchColumn();
$newAppointments     = (int) $db->query("SELECT COUNT(*) FROM appointments WHERE status = 'new'")->fetchColumn();
$confirmedAppointments = (int) $db->query("SELECT COUNT(*) FROM appointments WHERE status = 'confirmed'")->fetchColumn();
$doneAppointments    = (int) $db->query("SELECT COUNT(*) FROM appointments WHERE status = 'done'")->fetchColumn();
$totalAppointments   = (int) $db->query('SELECT COUNT(*) FROM appointments')->fetchColumn();

// ---- 5 dernières demandes de rendez-vous ----
$recentAppointments = $db->query("
    SELECT a.id, a.service, a.status, a.desired_date, a.created_at,
           c.first_name, c.last_name, c.email
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    ORDER BY a.created_at DESC
    LIMIT 5
")->fetchAll();

// Labels et couleurs Bootstrap pour chaque statut
$statusConfig = [
    'new'       => ['label' => 'Nouveau',    'badge' => 'bg-primary'],
    'contacted' => ['label' => 'Contacté',   'badge' => 'bg-warning text-dark'],
    'confirmed' => ['label' => 'Confirmé',   'badge' => 'bg-success'],
    'cancelled' => ['label' => 'Annulé',     'badge' => 'bg-danger'],
    'done'      => ['label' => 'Terminé',    'badge' => 'bg-secondary'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMobile — Tableau de bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navigation latérale -->
<?php include '_nav.php'; ?>

<!-- Contenu principal (décalé à droite pour laisser place à la sidebar) -->
<main class="admin-main">
    <div class="container-fluid py-4 px-4">

        <!-- En-tête de page -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Tableau de bord</h1>
                <p class="text-muted mb-0">
                    Bonjour, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong> —
                    <?= date('l d F Y') ?>
                </p>
            </div>
            <a href="appointments.php" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-plus-lg me-2"></i>Voir tous les RDV
            </a>
        </div>

        <!-- ---- Cartes statistiques ---- -->
        <div class="row g-4 mb-5">

            <!-- Total clients -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="bi bi-people-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="fs-1 fw-bold lh-1"><?= $totalClients ?></div>
                            <div class="text-muted small mt-1">Clients</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nouveaux RDV -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="bi bi-bell-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="fs-1 fw-bold lh-1"><?= $newAppointments ?></div>
                            <div class="text-muted small mt-1">Nouveaux RDV</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Confirmés -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-check-circle-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="fs-1 fw-bold lh-1"><?= $confirmedAppointments ?></div>
                            <div class="text-muted small mt-1">Confirmés</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Terminés -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <div class="stat-icon bg-secondary bg-opacity-10 text-secondary rounded-3 p-3">
                            <i class="bi bi-trophy-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="fs-1 fw-bold lh-1"><?= $doneAppointments ?></div>
                            <div class="text-muted small mt-1">Terminés</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ---- Dernières demandes ---- -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Dernières demandes
                </h5>
                <a href="appointments.php" class="btn btn-sm btn-outline-primary rounded-pill">
                    Voir tout <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="card-body p-0">
                <?php if (empty($recentAppointments)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                        <p class="mb-0">Aucune demande reçue pour l'instant.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 fw-semibold">ID</th>
                                    <th class="fw-semibold">Client</th>
                                    <th class="fw-semibold">Service</th>
                                    <th class="fw-semibold">Date souhaitée</th>
                                    <th class="fw-semibold">Reçu le</th>
                                    <th class="fw-semibold">Statut</th>
                                    <th class="text-end pe-4 fw-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAppointments as $a): ?>
                                    <?php $s = $statusConfig[$a['status']] ?? ['label' => $a['status'], 'badge' => 'bg-secondary']; ?>
                                    <tr>
                                        <td class="ps-4 text-muted small">#<?= $a['id'] ?></td>
                                        <td>
                                            <div class="fw-semibold">
                                                <?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?>
                                            </div>
                                            <div class="text-muted small"><?= htmlspecialchars($a['email']) ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($a['service']) ?></td>
                                        <td>
                                            <?= $a['desired_date']
                                                ? date('d/m/Y', strtotime($a['desired_date']))
                                                : '<span class="text-muted">—</span>' ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= date('d/m/Y à H:i', strtotime($a['created_at'])) ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $s['badge'] ?> rounded-pill px-3">
                                                <?= $s['label'] ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="appointment_show.php?id=<?= $a['id'] ?>"
                                               class="btn btn-sm btn-outline-secondary rounded-pill">
                                                <i class="bi bi-eye me-1"></i>Détail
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

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle sidebar sur mobile
function toggleSidebar() {
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('sidebar-open');
    overlay.classList.toggle('d-none');
}
</script>
</body>
</html>
