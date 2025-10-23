<?php
session_start();
include 'includes/bd.php';

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    echo "Votre panier est vide.";
    exit;
}

$id_user = $_SESSION['user_id'];
$panier = $_SESSION['panier'];

// Récupère les produits
$ids = array_keys($panier);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();

// Calcul du total
$total = 0;
foreach ($products as $product) {
    $total += $product['price'] * $panier[$product['id']];
}

// 1. Créer la commande
$stmt = $pdo->prepare("INSERT INTO orders (id_user, total) VALUES (?, ?)");
$stmt->execute([$id_user, $total]);
$order_id = $pdo->lastInsertId();

// 2. Ajouter les articles
$stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
foreach ($products as $product) {
    $id = $product['id'];
    $quantite = $panier[$id];
    $stmt->execute([$order_id, $id, $quantite, $product['price']]);
}

// 3. Vider le panier
unset($_SESSION['panier']);

// 4. Redirection vers historique
header("Location: historique_commandes.php");
exit;
