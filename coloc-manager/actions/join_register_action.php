<?php
session_start();
require_once '../includes/db.php';

if (
    isset($_POST['token'], $_POST['email'], $_POST['password'], $_POST['confirm_password']) &&
    $_POST['password'] === $_POST['confirm_password']
) {



    // Crée l'utilisateur
    $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password, coloc_id) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['email'], $hashedPassword, $invitation['coloc_id']]);


    $_SESSION['success'] = "Compte créé ! Vous pouvez vous connecter.";
    header("Location: ../pages/login.php");
    exit;

} else {
    $_SESSION['error'] = "Erreur de saisie ou mot de passe différent.";
    header("Location: ../pages/join_register.php?token=" . $_POST['token']);
    exit;
}
