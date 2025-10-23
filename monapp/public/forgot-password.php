<?php
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';
?>
<div class="container mt-5">
    <h2 class="text-center">Mot de passe oublié</h2>
    <form action="../src/controllers/AuthController.php" method="POST" class="mt-4 mx-auto" style="max-width: 400px;">
        <div class="mb-3">
            <label for="email" class="form-label">Votre email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" name="forgot" class="btn btn-warning w-100">Envoyer un lien de réinitialisation</button>
    </form>
</div>
<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>