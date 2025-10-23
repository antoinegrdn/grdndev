<?php
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';
$token = $_GET['token'] ?? '';
?>
<div class="container mt-5">
    <h2 class="text-center">Réinitialiser le mot de passe</h2>
    <form action="../src/controllers/AuthController.php" method="POST" class="mt-4 mx-auto" style="max-width: 400px;">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <div class="mb-3">
            <label for="password" class="form-label">Nouveau mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="reset" class="btn btn-success w-100">Réinitialiser</button>
    </form>
</div>
<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>