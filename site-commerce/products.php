<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();


require_once __DIR__ . '/includes/db.php';



// Ton code pour afficher les produits ici...

/*try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll();

    echo "<h1>Liste des produits</h1>";
    foreach ($products as $product) {
        echo "<div>";
        echo "<h2>" . htmlspecialchars($product['name']) . "</h2>";
        echo "<p>" . htmlspecialchars($product['description']) . "</p>";
        echo "<p>Prix : " . number_format($product['price'], 2, ',', ' ') . " €</p>";
        echo "</div>";
    }
} catch (PDOException $e) {
    echo "Erreur requête : " . $e->getMessage();
}*/


// Récupération des produits
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="container py-5">
    <h2 class="row">Nos produits</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if ($product['image'] && file_exists('uploads/' . $product['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text text-truncate"><?= htmlspecialchars($product['description']) ?></p>
                        <p class="mt-auto fw-bold"><?= number_format($product['price'], 2) ?> €</p>
                        <a href="cart.php?action=add&id=<?= $product['id'] ?>" class="btn btn-success btn-add-cart mt-2">Ajouter au panier</a>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-add-cart mt-2">Voir</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
