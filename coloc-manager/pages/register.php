<?php
require_once '../includes/db.php';

$token = $_GET['token'] ?? null;
$invite_email = '';
$colocation_id = null;

if ($token) {
    $stmt = $conn->prepare("SELECT email, colocation_id FROM invitations WHERE token = ? AND used = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($invite_email, $colocation_id);
        $stmt->fetch();
    } else {
        die("Lien d'invitation invalide ou déjà utilisé.");
    }
}

include '../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<main class="container mt-5">
    <h2 class="text-center">Créer un compte</h2>
    <form action="../actions/register_action.php" method="POST" class="w-50 mx-auto">
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($invite_email); ?>" <?php echo $invite_email ? 'readonly' : ''; ?>>

      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        <?php if ($token): ?>
          <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
        <?php endif; ?>

      </div>
      <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>
  </main></body>
</html>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const pwd = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    if (pwd !== confirm) {
        e.preventDefault();
        alert("Les mots de passe ne correspondent pas.");
    }
});
</script>


<?php include '../includes/footer.php'; ?>
