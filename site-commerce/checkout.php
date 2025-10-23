<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Ici tu pourrais insérer la commande en BDD (table commandes, etc.)
// Pour l’instant, on simule la validation

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Suppression du panier
    unset($_SESSION['cart']);
    $success = "Commande validée, merci pour votre achat !";
}
?>

<?php include 'includes/header.php'; ?>
<div class="container py-5">
    <h2 class="mb-4">Passer la commande</h2>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <a href="products.php" class="btn btn-primary">Retour aux produits</a>
    <?php else: ?>
        <p>Confirmez votre commande.</p>
        <form method="POST">
            <button type="submit" class="btn btn-success">Valider la commande</button>
            <a href="cart.php" class="btn btn-secondary">Retour au panier</a>
        </form>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
