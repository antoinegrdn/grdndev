<?php
session_start();

// Vérifier que les données sont présentes
if (!isset($_POST['id_product']) || !isset($_POST['quantite'])) {
    header('Location: index.php');
    exit;
}

$id_product = intval($_POST['id_product']);
$quantite = intval($_POST['quantite']);

// Initialiser le panier si vide
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Ajouter ou mettre à jour le produit
if (isset($_SESSION['panier'][$id_product])) {
    $_SESSION['panier'][$id_product] += $quantite;
} else {
    $_SESSION['panier'][$id_product] = $quantite;
}

// Redirection vers la page du panier
header('Location: cart.php');
exit;
