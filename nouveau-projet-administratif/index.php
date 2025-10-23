<?php
$pageTitle = "Accueil";
include './includes/header.php';
?>

<div class="text-center">
    <h1 class="display-4">Bienvenue sur MonApp</h1>
    <p class="lead">Gérez facilement vos revenus, factures et abonnements.</p>
    <hr class="my-4">
    <?php if (empty($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn btn-primary btn-lg me-2">Créer un compte</a>
        <a href="login.php" class="btn btn-outline-secondary btn-lg">Se connecter</a>
    <?php else: ?>
        <a href="dashboard.php" class="btn btn-success btn-lg">Accéder au tableau de bord</a>
    <?php endif; ?>
</div>

<?php include './includes/footer.php'; ?>
