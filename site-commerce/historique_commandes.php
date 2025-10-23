<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p>Veuillez vous connecter pour voir votre historique.</p>";
    include 'includes/footer.php';
    exit;
}

$id_user = $_SESSION['user_id'];

// Récupère les commandes
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$id_user]);
$orders = $stmt->fetchAll();

echo '<div class="container py-5"><h1>Mes Commandes</h1>';

if (empty($orders)) {
    echo "<p>Vous n'avez pas encore passé de commande.</p>";
} else {
    foreach ($orders as $order) {
        echo "<div class='mb-4 p-3 border rounded'>";
        echo "<h5>Commande n°{$order['id']} - " . date("d/m/Y H:i", strtotime($order['created_at'])) . "</h5>";
        echo "<p>Total : " . number_format($order['total'], 2) . " €</p>";

        // Récupère les articles
        $stmt_items = $pdo->prepare("
            SELECT oi.quantity, oi.price, p.name 
            FROM order_items oi 
            JOIN products p ON p.id = oi.product_id 
            WHERE oi.order_id = ?
        ");
        $stmt_items->execute([$order['id']]);
        $items = $stmt_items->fetchAll();

        echo "<ul>";
        foreach ($items as $item) {
            echo "<li>" . htmlspecialchars($item['name']) . " x " . $item['quantity'] . " - " . number_format($item['price'], 2) . " €</li>";
        }
        echo "</ul></div>";
    }
}

echo '</div>';
include 'includes/footer.php';
?>
