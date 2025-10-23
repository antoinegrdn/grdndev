<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

include 'header_admin.php';
require_once '../includes/db.php';

if (isset($_POST['update_featured'])) {
    // Tout mettre à zéro d'abord
    $pdo->exec("UPDATE products SET is_featured = 0");

    // Si des cases ont été cochées
    if (!empty($_POST['featured_ids'])) {
        $ids = array_map('intval', $_POST['featured_ids']);
        $in  = implode(',', $ids);
        $pdo->exec("UPDATE products SET is_featured = 1 WHERE id IN ($in)");
    }

    // Redirection pour éviter la resoumission du formulaire
    header("Location: edit_product.php?success=1");
    exit;
}

// Récupération des produits
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="container py-5">
    <h2 class="text-center mb-4">Modifier les Produits</h2>

<form method="post" action="edit_product.php">
  <table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
      <tr>
        <th>Image</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Afficher sur l'accueil</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product): ?>
        <tr>
          <td>
            <?php if ($product['image']): ?>
              <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" width="80">
            <?php else: ?>
              <em>Pas d'image</em>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($product['name']) ?></td>
          <td><?= htmlspecialchars($product['description']) ?></td>
          <td><?= number_format($product['price'], 2) ?> €</td>
          <td>
            <input type="checkbox" name="featured_ids[]" value="<?= $product['id'] ?>" <?= $product['is_featured'] ? 'checked' : '' ?>>
          </td>
          <td>
            <a href="update_product.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            <a href="delete_product.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="text-center mt-3">
    <button type="submit" name="update_featured" class="btn btn-primary">Mettre à jour les produits en vedette</button>
  </div>
</form>

</div>

<?php include '../includes/footer.php'; ?>
