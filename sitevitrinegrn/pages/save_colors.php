<?php
include './includes/header.php';



// Récupération des couleurs et du nom du projet
$primary = $_POST['primary'] ?? '';
$secondary = $_POST['secondary'] ?? '';
$text = $_POST['text'] ?? '';
$bouton = $_POST['bouton'] ?? '';
$nom_projet = $_POST['nom_projet'] ?? '';


    // Insertion d'une nouvelle ligne si le projet n'existe pas
    $stmt = $pdo->prepare("INSERT INTO couleurs_site (nom_projet, primary_color, secondary_color, text_color, bouton_color) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom_projet, $primary, $secondary, $text, $bouton]);


// Redirection (optionnelle)
header("Location: palette.php?nom_projet=" . urlencode($nom_projet));
exit;
