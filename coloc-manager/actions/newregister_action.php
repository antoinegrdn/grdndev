<?php
session_start();
require_once '../includes/db.php'; // Connexion à la base de données

// Vérification des données envoyées par le formulaire
if (
    isset($_POST['email'], $_POST['password'], $_POST['confirm_password'], $_POST['coloc_name']) &&
    !empty($_POST['email']) &&
    !empty($_POST['password']) &&
    !empty($_POST['confirm_password']) &&
    !empty($_POST['coloc_name'])
) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $colocName = trim($_POST['coloc_name']);

    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Email invalide.";
        header("Location: ../pages/newregister.php");
        exit;
    }

    // Vérification que les mots de passe correspondent
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
        header("Location: ../pages/newregister.php");
        exit;
    }

    try {
        // Vérification si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $_SESSION['error'] = "Un compte existe déjà avec cet email.";
            header("Location: ../pages/newregister.php");
            exit;
        }

        // Créer la colocation
        $stmt = $pdo->prepare("INSERT INTO colocations (name) VALUES (?)");
        $stmt->execute([$colocName]);
        $colocId = $pdo->lastInsertId();  // Récupère l'ID de la colocation

        // Hash du mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insère l'utilisateur avec la colocation
        $stmt = $pdo->prepare("INSERT INTO users (email, password, coloc_id) VALUES (?, ?, ?)");
        $stmt->execute([$email, $hashedPassword, $colocId]);

        $_SESSION['success'] = "Colocation et utilisateur créés avec succès ! Vous pouvez vous connecter.";
        header("Location: ../pages/login.php");  // Redirection vers la page de connexion
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur serveur : " . $e->getMessage();
        header("Location: ../pages/newregister.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header("Location: ../pages/newregister.php");
    exit;
}
