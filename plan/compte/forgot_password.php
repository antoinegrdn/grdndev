<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/header.php';
require 'includes/db.php';
require 'send_mail.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Vérifie si l'email existe
    $stmt = $pdo->prepare("SELECT * FROM users_reservation WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Supprimer les anciennes demandes
        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

        // Enregistrer le token
        $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$email, $token, $expires_at]);

        // Créer le lien
        $resetLink = "https://grdndev.fr/dossier_reservation/reset_password.php?token=$token";

        if (sendPasswordResetEmail($email, $resetLink)) {
            $message = "<div class='alert alert-success'>Un email de réinitialisation a été envoyé !</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur lors de l'envoi de l'email.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Aucun compte n'est lié à cet email.</div>";
    }
}
?>


<div class="container mt-5">
    <h2>Mot de passe oublié</h2>
    <?= $message ?>
    <form method="post">
        <div class="mb-3">
            <label for="email">Adresse email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer le lien</button>
    </form>
</div>
 <?php include 'includes/footer.php'?>
