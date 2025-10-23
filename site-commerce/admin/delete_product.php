<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: edit_product.php');
    exit;
}

$id = intval($_GET['id']);

// Récupère le produit pour supprimer l'image si besoin
$stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {
    // Supprime l'image si elle existe
    if (!empty($product['image']) && file_exists('../uploads/' . $product['image'])) {
        unlink('../uploads/' . $product['image']);
    }

    // Supprime le produit
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: edit_product.php');
exit;
