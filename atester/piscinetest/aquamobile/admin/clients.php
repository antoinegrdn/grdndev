<?php
/**
 * Liste de tous les clients avec recherche.
 */
$currentPage = 'clients';
require_once 'auth_check.php';
require_once '../config/database.php';

$db = getDB();

// Recherche
$search = trim($_GET['search'] ?? '');

$params = [];
$where  = '1=1';

if ($search !== '') {
    $where    = '(c.first_name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)';
    $like     = '%' . $search . '%';
    $params   = [$like, $like, $like, $like];
}

// Récupérer les clients avec le nombre de RDV associés
$stmt = $db->prepare("
    SELECT c.id, c.first_name, c.last_name, c.email, c.phone, c.address, c.created_at,
           COUNT(a.id) AS total_appointments,
           SUM(CASE WHEN a.status = 'done' THEN 1 ELSE 0 END) AS done_appointments
    FROM clients c
    LEFT JOIN appointments a ON a.client_id = c.id
    WHERE {$where}
    GROUP BY c.id
    ORDER BY c.created_at DESC
");
$stmt->execute($params);
$clients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMobile — Clients</title>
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
                <h1 class="h3 fw-bold mb-1">Clients</h1>
                <p class="text-muted mb-0"><?= count($clients) ?> client(s)</p>
            </div>
        </div>

        <!-- Barre de recherche -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="" class="row g-2 align-items-center">
                    <div class="col-12 col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search"
                                   placeholder="Rechercher par nom, prénom, email ou téléphone..."
                                   value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-search me-1"></i>Rechercher
                        </button>
                        <?php if ($search): ?>
                            <a href="clients.php" class="btn btn-outline-secondary rounded-pill">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau des clients -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <?php if (empty($clients)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
                        <p class="mb-0">Aucun client trouvé.</p>
                        <?php if ($search): ?>
                            <a href="clients.php" class="btn btn-sm btn-outline-primary mt-3 rounded-pill">
                                Afficher tous les clients
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Client</th>
                                    <th>Téléphone</th>
                                    <th>Adresse</th>
                                    <th>RDV total</th>
                                    <th>RDV terminés</th>
                                    <th>Inscrit le</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clients as $c): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <!-- Avatar initiales -->
                                                <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                     style="width:40px;height:40px;flex-shrink:0;font-size:0.85rem;">
                                                    <?= mb_strtoupper(mb_substr($c['first_name'], 0, 1) . mb_substr($c['last_name'], 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">
                                                        <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                                                    </div>
                                                    <div class="text-muted small"><?= htmlspecialchars($c['email']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small"><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
                                        <td class="small text-muted" style="max-width:200px;">
                                            <span class="text-truncate d-block" title="<?= htmlspecialchars($c['address'] ?? '') ?>">
                                                <?= htmlspecialchars($c['address'] ?: '—') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                                <?= (int)$c['total_appointments'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                                <?= (int)$c['done_appointments'] ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= date('d/m/Y', strtotime($c['created_at'])) ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="client_show.php?id=<?= $c['id'] ?>"
                                               class="btn btn-sm btn-outline-secondary rounded-pill">
                                                <i class="bi bi-person-lines-fill me-1"></i>Profil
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
