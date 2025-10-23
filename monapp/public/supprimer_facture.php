<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';

$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: factures.php');
    exit();
}

$factureId = (int)$_GET['id'];

// Vérifier que la facture existe et appartient à l’utilisateur
$stmt = $pdo->prepare("SELECT id FROM factures WHERE id = ? AND id_user = ?");
$stmt->execute([$factureId, $userId]);
if ($stmt->rowCount() === 0) {
    $_SESSION['error'] = "Facture introuvable ou accès refusé.";
    header('Location: factures.php');
    exit();
}

// Supprimer la facture
$stmt = $pdo->prepare("DELETE FROM factures WHERE id = ? AND id_user = ?");
$stmt->execute([$factureId, $userId]);

$_SESSION['success'] = "Facture supprimée avec succès.";
header('Location: factures.php');
exit();
/*
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/auth.php';

protectPage(); // Vérifie que l'utilisateur est connecté

// Vérifie que l'ID de la facture est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID de facture invalide.";
    header('Location: factures.php');
    exit;
}

$factureId = intval($_GET['id']);
$userId = $_SESSION['user']['id'];

try {
    // Vérifie que la facture appartient bien à l'utilisateur connecté
    $stmt = $pdo->prepare("SELECT id FROM factures WHERE id = ? AND id_user = ?");
    $stmt->execute([$factureId, $userId]);
    $facture = $stmt->fetch();

    if (!$facture) {
        $_SESSION['error'] = "Facture introuvable ou non autorisée.";
        header('Location: factures.php');
        exit;
    }

    // Supprimer la facture
    $stmt = $pdo->prepare("DELETE FROM factures WHERE id = ? AND id_user = ?");
    $stmt->execute([$factureId, $userId]);

    $_SESSION['success'] = "Facture supprimée avec succès.";
    header('Location: factures.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur base de données : " . $e->getMessage();
    header('Location: factures.php');
    exit;
}
*/
?>