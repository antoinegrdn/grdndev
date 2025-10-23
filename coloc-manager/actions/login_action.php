<?php
session_start();
require_once '../includes/db.php'; // Assure-toi que tu as bien ta connexion ici

// Vérifie que l'email et le mot de passe sont envoyés
if (isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // Prépare et exécute la requête pour vérifier l'email
        $stmt = $pdo->prepare("SELECT id, password, coloc_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // L'email et le mot de passe sont corrects
            $_SESSION['user_id'] = $user['id']; // Enregistrer l'ID de l'utilisateur dans la session
            $_SESSION['coloc_id'] = $user['coloc_id']; // Enregistrer l'ID de la colocation dans la session
            header("Location: ../pages/dashboard.php"); // Rediriger vers le tableau de bord
            exit;
        } else {
            // Email ou mot de passe incorrect
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
            header("Location: ../pages/login.php"); // Rediriger vers la page de connexion
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur serveur : " . $e->getMessage();
        header("Location: ../pages/login.php"); // Rediriger en cas d'erreur de la base de données
        exit;
    }
} else {
    $_SESSION['error'] = "Tous les champs sont obligatoires."; // Si les champs sont vides
    header("Location: ../pages/login.php"); // Rediriger vers la page de connexion
    exit;
}
?>
