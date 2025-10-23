<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['coloc_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inviter un utilisateur</title>
</head>
<body>
    <h2>Inviter un colocataire</h2>
    <form action="../actions/invite_action.php" method="POST">
        <label>Email du futur colocataire :</label>
        <input type="email" name="email" required>
        <button type="submit">Envoyer une invitation</button>
    </form>
</body>
</html>
