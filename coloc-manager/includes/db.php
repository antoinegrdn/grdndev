<?php
// Fichier de connexion à la base de données avec PDO

$servername = "localhost";
$username = "root";   // Ton utilisateur MySQL
$password = "";       // Ton mot de passe MySQL
$dbname = "coloc_manager"; // Le nom de la base de données

try {
    // Crée la connexion PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    // Définir le mode d'erreur de PDO pour obtenir des exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
