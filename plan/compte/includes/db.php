<?php
// Informations de connexion à la base de données
$servername = "grdndeegourdinan.mysql.db";
$username = "grdndeegourdinan";
$password = "Dfz5VidGX5KJ846";
$dbname = "grdndeegourdinan";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Définition de variables globales
$title = "GRDN Développement web";
?>