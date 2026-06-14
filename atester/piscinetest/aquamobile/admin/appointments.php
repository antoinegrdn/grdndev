<?php
/**
 * Liste de tous les rendez-vous avec filtres par statut et fréquence.
 */
$currentPage = 'appointments';
require_once 'auth_check.php';
require_once '../config/database.php';

$db = getDB();

// ---- Filtres GET ----
$filterStatus    = $_GET['status']    ?? '';
$filterFrequency = $_GET['frequency'] ?? '';
$search          = trim($_GET['search'] ?? '');

// ---- Construction de la requête avec filtres dynamiques ----
$where  = ['1=1'];
$params = [];

if ($filterStatus && in_array($filterStatus, ['new','contacted','confirmed','cancelled','done'], true)) {
    $where[]  = 'a.status = ?';
    $params[] = $filterStatus;
}
if ($filterFrequency) {
    $where[]  = 'a.frequency = ?';
    $params[] = $filterFrequency;
}
if ($search !== '') {
    $where[]  = '(c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ?)';
    $like     = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$whereClause = implode(' AND ', $where);

// Récupérer les RDV avec les infos client
$stmt = $db->prepare("
    SELECT a.id, a.service, a.frequency, a.status, a.desired_date, a.created_at,
           c.id AS client_id, c.first_name, c.last_name, c.email, c.phone
    FROM appointments a
    JOIN clients c ON a.client_id = c.id
    WHERE {$whereClause}
    ORDER BY
        FIELD(a.status, 'new', 'contacted', 'confirmed', 'done', 'cancelled'),
        a.created_at DESC
");
$stmt->execute($params);
$appointments = $stmt->fetchAll();

// Récupérer les fréquences distinctes pour le filtre
$frequencies = $db->query(
    "SELECT DISTINCT frequency FROM appointments WHERE frequency IS NOT NULL AND frequency != '' ORDER BY frequency"
)->fetchAll(PDO::FETCH_COLUMN);

// Compteurs par statut (pour les badges du filtre)
$counts = [];
$rows = $db->query("SELECT status, COUNT(*) AS n FROM appointments GROUP BY status")->fetchAll();
foreach ($rows as $r) {
    $counts[$r['status']] = $r['n'];
}

// Configuration des statuts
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
    <title>AquaMobile — Rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include '_nav.php'; ?>

<main class="admin-main">
    <div class="container-fluid py-4 px-4">

        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Rendez-vous</h1>
                <p class="text-muted mb-0"><?= count($appointments) ?> résultat(s)</p>
            </div>
        </div>

        <!-- ---- Filtres ---- -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="" class="row g-2 align-items-end">

                    <!-- Recherche client -->
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold mb-1">Recherche</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search"
                                   placeholder="Nom, prénom, email..."
                                   value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>

                    <!-- Filtre statut -->
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold mb-1">Statut</label>
                        <select class="form-select" name="status">
                            <option value="">Tous les statuts</option>
                            <?php foreach ($statusConfig as $key => $cfg): ?>
                                <option value="<?= $key ?>" <?= $filterStatus === $key ? 'selected' : '' ?>>
                                    <?= $cfg['label'] ?>
                                    <?= isset($counts[$key]) ? '(' . $counts[$key] . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Filtre fréquence -->
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold mb-1">Fréquence</label>
                        <select class="form-select" name="frequency">
                            <option value="">Toutes les fréquences</option>
                            <?php foreach ($frequencies as $freq): ?>
                                <option value="<?= htmlspecialchars($freq) ?>"
                                        <?= $filterFrequency === $freq ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($freq) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Boutons -->
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-3 flex-grow-1">
                            <i class="bi bi-funnel me-1"></i>Filtrer
                        </button>
                        <a href="appointments.php" class="btn btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- ---- Tableau des RDV ---- -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <?php if (empty($appointments)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
                        <p class="mb-0">Aucun rendez-vous trouvé.</p>
                        <?php if ($filterStatus || $filterFrequency || $search): ?>
                            <a href="appointments.php" class="btn btn-sm btn-outline-primary mt-3 rounded-pill">
                                Effacer les filtres
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Client</th>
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
                                        <td>
                                            <a href="client_show.php?id=<?= $a['client_id'] ?>"
                                               class="fw-semibold text-decoration-none text-dark">
                                                <?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?>
                                            </a>
                                            <div class="text-muted small"><?= htmlspecialchars($a['phone'] ?? '') ?></div>
                                        </td>
                                        <td class="small"><?= htmlspecialchars($a['service']) ?></td>
                                        <td class="small text-muted"><?= htmlspecialchars($a['frequency'] ?? '—') ?></td>
                                        <td class="small">
                                            <?= $a['desired_date']
                                                ? date('d/m/Y', strtotime($a['desired_date']))
                                                : '<span class="text-muted">—</span>' ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= date('d/m/Y', strtotime($a['created_at'])) ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $s['badge'] ?> rounded-pill px-3">
                                                <?= $s['label'] ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="appointment_show.php?id=<?= $a['id'] ?>"
                                               class="btn btn-sm btn-outline-secondary rounded-pill">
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
