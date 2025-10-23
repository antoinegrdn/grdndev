<?php
include 'includes/header.php';
require_once 'includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $role = 'user'; // Rôle par défaut

    if (empty($name) || empty($email) || empty($password) || empty($password_confirm)) {
        $message = '<div class="alert alert-danger">Tous les champs sont obligatoires.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert alert-danger">Email invalide.</div>';
    } elseif ($password !== $password_confirm) {
        $message = '<div class="alert alert-danger">Les mots de passe ne correspondent pas.</div>';
    } else {
        // Vérifie si l’email est déjà utilisé
        $stmt = $pdo->prepare("SELECT id FROM users_reservation WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $message = '<div class="alert alert-danger">Cette adresse email est déjà utilisée.</div>';
        } else {
            // Génère le token de vérification
            $token = bin2hex(random_bytes(32));
            $password_hash = password_hash($password, PASSWORD_DEFAULT);



            // Insertion dans la base de données avec token et is_verified = 0
            $stmt = $pdo->prepare("INSERT INTO users_reservation (name, email, password, role, is_verified, verification_token) 
                                   VALUES (?, ?, ?, ?, 0, ?)");
            $stmt->execute([$name, $email, $password_hash, $role, $token]);

            // Lien de confirmation
            $verificationLink = "https://grdndev.fr/dossier_reservation/verify.php?token=" . $token; // Remplace localhost si besoin

            // Envoi d'email simple
            $to = $email;
            $subject = "Confirmez votre inscription";
            $messageMail = "Bonjour $name,\n\nCliquez sur ce lien pour confirmer votre compte :\n$verificationLink\n\nMerci !";
            $headers = "From: contact@tonsite.com"; // À adapter

            mail($to, $subject, $messageMail, $headers);

            $message = '<div class="alert alert-success">Inscription réussie ! Un email de confirmation vous a été envoyé.</div>';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 450px;">
    <h2 class="mb-4 text-center">Créer un compte</h2>

    <?= $message ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="name" class="form-label">Nom complet</label>
            <input type="text" name="name" id="name" class="form-control" required autofocus value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" />
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" name="email" id="email" class="form-control" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" id="password" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="password_confirm" id="password_confirm" class="form-control" required />
        </div>

        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
    </form>

    <p class="mt-3 text-center">Déjà un compte ? <a href="login.php">Se connecter</a></p>
</div>

</body>
</html>
