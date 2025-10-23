<?php
require 'auth.php';
require 'config.php';

// Vérifie si l'utilisateur est admin
if ($_SESSION['user_role'] !== 'admin') {
    exit("Accès refusé.");
}

$stmt = $pdo->query("
    SELECT u.email, a.statut, a.start_date 
    FROM abonnements a
    JOIN users u ON a.id_user = u.id
    ORDER BY a.start_date DESC
");

$abonnes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des abonnés</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Liste des abonnés</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Email</th>
                <th>Statut</th>
                <th>Date d’abonnement</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($abonnes as $abonne): ?>
                <tr>
                    <td><?= htmlspecialchars($abonne['email']) ?></td>
                    <td><?= htmlspecialchars($abonne['statut']) ?></td>
                    <td><?= htmlspecialchars($abonne['start_date']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
