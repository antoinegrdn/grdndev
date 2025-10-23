<?php
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold">Bienvenue sur MonAutoSuivi</h1>
                <p class="lead mt-3">Un outil simple pour suivre vos revenus, calculer automatiquement vos cotisations URSSAF et gérer votre activité d'auto-entrepreneur.</p>
            </div>
                <?php
                $dayOfMonth = (int) date('d'); // Jour du mois actuel en entier
                ?>

                <?php if ($dayOfMonth >= 25): ?>
                    <div class="alert alert-warning text-center" role="alert">
                        <strong>⚠️ Attention :</strong> N'oubliez pas de déclarer vos revenus avant la fin du mois !
                    </div>
                <?php endif; ?>



            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="h5 mb-4 text-primary">Fonctionnalités principales :</h3>
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item">📊 Suivi mensuel de vos revenus</li>
                        <li class="list-group-item">📈 Calcul automatique du montant URSSAF à payer</li>
                        <li class="list-group-item">📁 Gestion des informations personnelles et professionnelles</li>
                        <li class="list-group-item">🔐 Accès sécurisé par compte utilisateur</li>
                    </ul>

                    <div class="text-center">
                        <?php if (isset($_SESSION['user'])): ?>
                            <a class="btn btn-primary me-2" href="dashboard.php">Dashboard</a></li>
                            <a class="btn btn-outline-primary" href="profile.php">Profil</a></li>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary me-2">Se connecter</a>
                            <a href="register.php" class="btn btn-outline-primary">Créer un compte</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <p class="text-center mt-5 text-muted">
                Un outil personnel, privé et sécurisé pour vous simplifier la vie.
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
