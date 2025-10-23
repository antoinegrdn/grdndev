<?php
session_start();
require_once 'includes/db.php';

// Vérifie si l'utilisateur est connecté et s'il est admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Récupère toutes les réservations
$stmt = $pdo->prepare("SELECT r.*, u.name AS user_name FROM reservations r
                       JOIN users_reservation u ON r.user_id = u.id
                       ORDER BY r.date ASC, r.time ASC");
$stmt->execute();
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Dashboard Admin - Toutes les Réservations</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nom utilisateur</th>
                <th>Nom réservation</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Service</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($reservations) === 0): ?>
                <tr><td colspan="9" class="text-center">Aucune réservation</td></tr>
            <?php else: ?>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['user_name']) ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['phone']) ?></td>
                        <td><?= htmlspecialchars($r['service']) ?></td>
                        <td><?= htmlspecialchars($r['date']) ?></td>
                        <td><?= htmlspecialchars($r['time']) ?></td>
                        <td><?= htmlspecialchars($r['message']) ?></td>
                        <td>
                            <a href="delete_reservation_admin.php?id=<?= $r['id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer cette réservation ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
