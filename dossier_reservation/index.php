<?php
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    // Redirection selon le rôle
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin_dashboard.php');
        exit;
    } else {
        header('Location: dashboard.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Site de Réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


<div class="container mt-5 text-center">
    <h1>Bienvenue sur le site de réservation</h1>
    <p class="lead">Connectez-vous pour accéder à votre espace personnel et faire vos réservations.</p>
    <a href="reservation.php" class="btn btn-success btn-lg mt-3">Faire une réservation</a>
</div>

</body> 
</html>
