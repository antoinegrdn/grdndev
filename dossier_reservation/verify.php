<?php
require_once 'includes/db.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $pdo->prepare("SELECT * FROM users_reservation WHERE verification_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("UPDATE users_reservation SET is_verified = 1, verification_token = NULL WHERE id = ?");
        $stmt->execute([$user['id']]);

        echo "<h2>Votre compte a été confirmé avec succès ! <a href='login.php'>Se connecter</a></h2>";
    } else {
        echo "<h2>Token invalide.</h2>";
    }
} else {
    echo "<h2>Paramètre manquant.</h2>";
}
?>
