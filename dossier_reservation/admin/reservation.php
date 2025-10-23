<?php
session_start();
require_once 'includes/db.php';

// 🔐 Vérifie si l'utilisateur est admin
// Ici on suppose un champ 'is_admin' dans la table 'users'
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT is_admin FROM users_reservation WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || !$user['is_admin']) {
    echo "<p>Accès refusé. Réservé aux administrateurs.</p>";
    exit;
}

// ✅ Récupère toutes les réservations
$stmt = $pdo->query("
    SELECT r.*, u.email AS user_email
    FROM reservations r
    JOIN users_reservation u ON r.user_id = u.id
    ORDER BY r.date ASC, r.time ASC
");
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservations - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Liste des réservations</h2>

    <?php if (count($reservations) === 0): ?>
        <div class="alert alert-info">Aucune réservation trouvée.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Nom</th>
                        <th>Email client</th>
                        <th>Téléphone</th>
                        <th>Service</th>
                        <th>Message</th>
                        <th>Créé par</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['date']) ?></td>
                        <td><?= htmlspecialchars($r['time']) ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['phone']) ?></td>
                        <td><?= htmlspecialchars($r['service']) ?></td>
                        <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
                        <td><?= htmlspecialchars($r['user_email']) ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
