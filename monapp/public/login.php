<?php
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';
?>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?>
<div class="container mt-5">
    <h2 class="text-center">Connexion</h2>
    <form action="../src/controllers/AuthController.php" method="POST" class="mt-4 mx-auto" style="max-width: 400px;">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Se connecter</button>
        <div class="text-center mt-3">
            <a href="forgot-password.php">Mot de passe oublié ?</a>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>