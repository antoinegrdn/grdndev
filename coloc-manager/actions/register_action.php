<?php
require_once '../includes/db.php'; // Connexion à la BDD

// Sécuriser les données
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$token = $_POST['token'] ?? null;

if ($password !== $confirm_password) {
    die("Les mots de passe ne correspondent pas.");
}

// Vérifie si l'utilisateur existe déjà
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Un utilisateur avec cet email existe déjà.");
}
$stmt->close();

// Hash du mot de passe
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Vérifie le token d'invitation
$colocation_id = null;
if ($token) {
    $stmt = $conn->prepare("SELECT colocation_id FROM invitations WHERE token = ? AND used = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->bind_result($colocation_id);
    if (!$stmt->fetch()) {
        die("Lien d'invitation invalide ou déjà utilisé.");
    }
    $stmt->close();
}

// Insertion utilisateur
$stmt = $conn->prepare("INSERT INTO users (email, password, colocation_id) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $email, $hashed_password, $colocation_id);
if ($stmt->execute()) {
    $user_id = $stmt->insert_id;

    // Marquer l'invitation comme utilisée
    if ($token && $colocation_id) {
        $update = $conn->prepare("UPDATE invitations SET used = 1 WHERE token = ?");
        $update->bind_param("s", $token);
        $update->execute();
        $update->close();
    }

    header("Location: ../pages/login.php?success=1");
    exit;
} else {
    die("Erreur lors de la création du compte.");
}
