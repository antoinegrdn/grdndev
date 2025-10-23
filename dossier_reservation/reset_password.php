<?php
include 'includes/header.php';
require 'includes/db.php';

$token = $_GET['token'] ?? '';
$message = '';
$showForm = false;

if ($token) {
    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if ($reset) {
        $showForm = true;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

            // Mise à jour du mot de passe
            $stmt = $pdo->prepare("UPDATE users_reservation SET password = ? WHERE email = ?");
            $stmt->execute([$newPassword, $reset['email']]);

            // Supprimer le token
            $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$reset['email']]);

            $message = "<div class='alert alert-success'>Mot de passe mis à jour avec succès !</div>";
            $showForm = false;
        }
    } else {
        $message = "<div class='alert alert-danger'>Lien invalide ou expiré.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser le mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Réinitialiser le mot de passe</h2>
    <?= $message ?>
    <?php if ($showForm): ?>
    <form method="post">
        <div class="mb-3">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Changer le mot de passe</button>
    </form>
    <?php endif; ?>
</body>
</html>
