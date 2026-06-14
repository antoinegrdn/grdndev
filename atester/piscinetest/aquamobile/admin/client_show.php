<?php
/**
 * Fiche client détaillée avec l'historique de tous ses rendez-vous.
 */
$currentPage = 'clients';
require_once 'auth_check.php';
require_once '../config/database.php';

$db = getDB();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: clients.php');
    exit;
}

// Récupérer le client
$stmt = $db->prepare('SELECT * FROM clients WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    header('Location: clients.php');
    exit;
}

// Récupérer tous ses rendez-vous, du plus récent au plus ancien
$stmtAppts = $db->prepare("
    SELECT id, service, frequency, pool_type, pool_size, desired_date, status, admin_note, created_at
    FROM appointments
    WHERE client_id = ?
    ORDER BY created_at DESC
");
$stmtAppts->execute([$id]);
$appointments = $stmtAppts->fetchAll();

$statusConfig = [
    'new'       => ['label' => 'Nouveau',    'badge' => 'bg-primary'],
    'contacted' => ['label' => 'Contacté',   'badge' => 'bg-warning text-dark'],
    'confirmed' => ['label' => 'Confirmé',   'badge' => 'bg-success'],
    'cancelled' => ['label' => 'Annulé',     'badge' => 'bg-danger'],
    'done'      => ['label' => 'Terminé',    'badge' => 'bg-secondary'],
];

// Statistiques rapides
$totalAppts = count($appointments);
$doneAppts  = count(array_filter($appointments, fn($a) => $a['status'] === 'done'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMobile — <?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include '_nav.php'; ?>

<main class="admin-main">
    <div class="container-fluid py-4 px-4">

        <!-- Fil d'Ariane -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="clients.php">Clients</a></li>
                <li class="breadcrumb-item active">
                    <?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?>
                </li>
            </ol>
        </nav>

        <div class="row g-4">

            <!-- ---- Colonne gauche : profil client ---- -->
            <div class="col-lg-4">

                <!-- Carte profil -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4 text-center">
                        <!-- Avatar initiales -->
                        <div class="avatar-xl bg-primary bg-opacity-10 text-primary rounded-circle
                                    d-flex align-items-center justify-content-center fw-bold fs-1
                                    mx-auto mb-3"
                             style="width:80px;height:80px;">
                            <?= mb_strtoupper(
                                mb_substr($client['first_name'], 0, 1) .
                                mb_substr($client['last_name'], 0, 1)
                            ) ?>
                        </div>

                        <h2 class="h4 fw-bold mb-1">
                            <?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?>
                        </h2>
                        <p class="text-muted small mb-3">
                            Client depuis le <?= date('d/m/Y', strtotime($client['created_at'])) ?>
                        </p>

                        <!-- Actions rapides -->
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="mailto:<?= htmlspecialchars($client['email']) ?>"
                               class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                <i class="bi bi-envelope me-1"></i>Email
                            </a>
                            <?php if ($client['phone']): ?>
                                <a href="tel:<?= htmlspecialchars($client['phone']) ?>"
                                   class="btn btn-outline-success btn-sm rounded-pill px-3">
                                    <i class="bi bi-telephone me-1"></i>Appeler
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Infos de contact -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-vcard me-2 text-primary"></i>Coordonnées
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <p class="text-muted small mb-1">Email</p>
                            <a href="mailto:<?= htmlspecialchars($client['email']) ?>" class="fw-semibold">
                                <?= htmlspecialchars($client['email']) ?>
                            </a>
                        </div>
                        <div class="mb-3">
                            <p class="text-muted small mb-1">Téléphone</p>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars($client['phone'] ?: '—') ?></p>
                        </div>
                        <div>
                            <p class="text-muted small mb-1">Adresse</p>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars($client['address'] ?: '—') ?></p>
                        </div>
                    </div>
                </div>

                <!-- Statistiques client -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-bar-chart me-2 text-primary"></i>Statistiques
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 text-center">
                            <div class="col-6">
                                <div class="fs-2 fw-bold text-primary"><?= $totalAppts ?></div>
                                <div class="text-muted small">RDV total</div>
                            </div>
                            <div class="col-6">
                                <div class="fs-2 fw-bold text-success"><?= $doneAppts ?></div>
                                <div class="text-muted small">Terminés</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ---- Colonne droite : historique des RDV ---- -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-calendar-check me-2 text-primary"></i>
                            Historique des rendez-vous (<?= $totalAppts ?>)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($appointments)): ?>
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
                                <p class="mb-0">Aucun rendez-vous pour ce client.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">ID</th>
                                            <th>Service</th>
                                            <th>Fréquence</th>
                                            <th>Date souhaitée</th>
                                            <th>Reçu le</th>
                                            <th>Statut</th>
                                            <th class="text-end pe-4">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($appointments as $a):
                                            $s = $statusConfig[$a['status']] ?? ['label' => $a['status'], 'badge' => 'bg-secondary'];
                                        ?>
                                            <tr>
                                                <td class="ps-4 text-muted small">#<?= $a['id'] ?></td>
                                                <td class="small"><?= htmlspecialchars($a['service']) ?></td>
                                                <td class="small text-muted"><?= htmlspecialchars($a['frequency'] ?: '—') ?></td>
                                                <td class="small">
                                                    <?= $a['desired_date']
                                                        ? date('d/m/Y', strtotime($a['desired_date']))
                                                        : '—' ?>
                                                </td>
                                                <td class="text-muted small">
                                                    <?= date('d/m/Y', strtotime($a['created_at'])) ?>
                                                </td>
                                                <td>
                                                    <span class="badge <?= $s['badge'] ?> rounded-pill px-2 small">
                                                        <?= $s['label'] ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <a href="appointment_show.php?id=<?= $a['id'] ?>"
                                                       class="btn btn-sm btn-outline-secondary rounded-pill">
                                                        <i class="bi bi-eye"></i>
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
