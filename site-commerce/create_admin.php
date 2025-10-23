<?php
require_once 'includes/db.php';

$email = 'antoinegrdnpro@gmail.com';
$password = 'test123';

// Hachage sécurisé
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Vérifie si l'admin existe déjà
$stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "❌ Cet admin existe déjà.";
    exit;
}

// Insertion
$stmt = $pdo->prepare("INSERT INTO admins (email, password) VALUES (?, ?)");
$stmt->execute([$email, $hashedPassword]);

echo "✅ Admin créé avec succès.";
