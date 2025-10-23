<?php
include './includes/header.php';

$nom_projet = $_GET['projet'] ?? null;

if ($nom_projet) {
    // Vérifie si le projet existe déjà
    $stmt = $pdo->prepare("SELECT id FROM couleurs_site WHERE nom_projet = ?");
    $stmt->execute([$nom_projet]);
    if (!$stmt->fetch()) {
        // Insert un projet vierge avec des couleurs par défaut
        $stmt = $pdo->prepare("INSERT INTO couleurs_site (nom_projet, primary_color, secondary_color, background_color, text_color) VALUES (?, '#0d6efd', '#6c757d', '#ffffff', '#000000')");
        $stmt->execute([$nom_projet]);
    }
    header("Location: palette.php?projet=" . urlencode($nom_projet));
    exit;
} else {
    echo "Aucun nom de projet fourni.";
}
