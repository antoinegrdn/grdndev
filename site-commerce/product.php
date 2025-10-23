
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db.php';
include 'includes/header.php';


// Vérifier si un ID est passé
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "produit non trouvé.";
    exit;
}

$id = intval($_GET['id']);

// Préparer et exécuter la requête
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "product non trouvé.";
    exit;
}
?>

<div class="content container py-5">
  <div class="row">
    <div class="col-md-6">
      <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid rounded">
    </div>
    <div class="col-md-6">
      <h1><?php echo htmlspecialchars($product['name']); ?></h1>
      <p class="text-muted"><?php echo htmlspecialchars($product['description']); ?></p>
      <h4 class="text-primary"><?php echo number_format($product['price'], 2); ?> €</h4>

      <form method="post" action="add_cart.php">
        <input type="hidden" name="id_product" value="<?php echo $product['id']; ?>">
        <div class="mb-3">
          <label for="quantite" class="form-label">Quantité :</label>
          <input type="number" class="form-control" name="quantite" id="quantite" value="1" min="1">
        </div>
          <a href="cart.php?action=add&id=<?= $product['id'] ?>" class="btn btn-success mt-2">Ajouter au panier</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'?>
