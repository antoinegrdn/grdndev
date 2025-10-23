<?php
session_start();

require_once '../src/auth.php';


// Redirection si l'utilisateur n'est pas connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Bienvenue <?= htmlspecialchars($_SESSION['user_prenom']) ?> !</h1>
        <a href="logout.php" class="btn btn-outline-danger">Se déconnecter</a>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <a href="clients.php" class="btn btn-primary w-100">📁 Gérer mes clients</a>
        </div>
        <div class="col-md-4">
            <a href="factures.php" class="btn btn-secondary w-100">🧾 Mes factures</a>
        </div>
        <div class="col-md-4">
            <a href="urssaf.php" class="btn btn-success w-100">📊 Suivi URSSAF</a>
        </div>
    </div>

</body>
</html>
