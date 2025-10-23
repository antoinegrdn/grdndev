<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer les infos de l'utilisateur si besoin
$stmtUser = $pdo->prepare("SELECT * FROM users_reservation WHERE id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

// Récupérer les réservations
$stmtRes = $pdo->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY date DESC, time DESC");
$stmtRes->execute([$user_id]);
$reservations = $stmtRes->fetchAll();
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Bienvenue, <?= htmlspecialchars($user['name']) ?> 👋</h2>

    <div class="row">
        <!-- Carte Infos Utilisateur -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">Mes informations</div>
                <div class="card-body">
                    <p><strong>Nom :</strong> <?= htmlspecialchars($user['name']) ?></p>
                    <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
                </div>
            </div>
        </div>

        <!-- Réservations -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">Mes Réservations</div>
                <div class="card-body">
                    <?php if (empty($reservations)): ?>
                        <div class="alert alert-info">Aucune réservation pour le moment.</div>
                    <?php else: ?>
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Service</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($reservations as $r): ?>
                                <tr>
                                    <td><?= htmlspecialchars($r['date']) ?></td>
                                    <td><?= htmlspecialchars($r['time']) ?></td>
                                    <td><?= htmlspecialchars($r['service']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($r['message']) ?><br>
                                        <a href="delete_reservation.php?id=<?= $r['id'] ?>" 
                                        class="btn btn-sm btn-outline-danger mt-2" 
                                        onclick="return confirm('Annuler cette réservation ?')">
                                        Annuler
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Liens rapides -->
    <div class="mt-4">
        <a href="reservation.php" class="btn btn-primary">📅 Faire une nouvelle réservation</a>
        <a href="logout.php" class="btn btn-outline-danger">Déconnexion</a>
    </div>
</div>
</body>
</html>
