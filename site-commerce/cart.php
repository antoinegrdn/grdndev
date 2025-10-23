<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


// Initialise panier s'il n'existe pas
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Action ajout au panier
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header('Location: cart.php');
    exit;
}

// Action supprimer produit du panier
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

// Action modifier quantité (via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $qty = intval($qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header('Location: cart.php');
    exit;
}

// Récupérer détails produits du panier
$cartProducts = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $cartProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php include 'includes/header.php'; ?>
<div class="container py-5">
    <h2 class="mb-4">Votre panier</h2>

    <?php if (empty($cartProducts)): ?>
        <p>Votre panier est vide.</p>
        <a href="products.php" class="btn btn-success">Voir les produits</a>
    <?php else: ?>
        <form method="POST" action="valider_commande.php">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($cartProducts as $prod):
                        $qty = $_SESSION['cart'][$prod['id']];
                        $subtotal = $prod['price'] * $qty;
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($prod['name']) ?></td>
                        <td><?= number_format($prod['price'], 2) ?> €</td>
                        <td>
                            <input type="number" name="quantities[<?= $prod['id'] ?>]" value="<?= $qty ?>" min="0" class="form-control" style="width:80px;">
                        </td>
                        <td><?= number_format($subtotal, 2) ?> €</td>
                        <td><a href="cart.php?action=remove&id=<?= $prod['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total :</td>
                        <td colspan="2" class="fw-bold"><?= number_format($total, 2) ?> €</td>
                    </tr>
                </tbody>
            </table>
            <div class="d-flex justify-content-between">
                <a href="products.php" class="btn btn-secondary">Continuer mes achats</a>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="checkout.php" class="btn btn-success">Passer la commande</a>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
