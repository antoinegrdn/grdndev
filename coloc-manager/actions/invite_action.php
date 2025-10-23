<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'], $_SESSION['coloc_id'])) {
    header("Location: ../pages/login.php");
    exit;
}

if (isset($_POST['email']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $email = trim($_POST['email']);
    $token = bin2hex(random_bytes(16));
    $coloc_id = $_SESSION['coloc_id'];

    try {

        // Envoyer un lien d'invitation (ici on simule juste le lien)
        $_SESSION['success'] = "Invitation envoyée ! Voici le lien : http://localhost/coloc-manager/pages/join_register.php?token=$token";
        header("Location: ../pages/invite.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de l'envoi : " . $e->getMessage();
        header("Location: ../pages/invite.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Email invalide.";
    header("Location: ../pages/invite.php");
    exit;
}
