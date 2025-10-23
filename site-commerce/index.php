<?php
session_start();
require_once 'includes/db.php';
include 'includes/header.php';

// Récupérer les produits "phare"
$stmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC");
$featuredProducts = $stmt->fetchAll();
?>
<body>

<main>
  <div class="container py-5">
    <div class="text-center mb-5">
      <h1 class="display-5 fw-bold">Nouveaux produits</h1>
      <p class="lead text-muted">Découvrez une sélection de nos meilleurs produits.</p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        <?php foreach ($featuredProducts as $product): ?>
        <div class="col">
          <div class="card shadow-sm h-100">
            <?php if ($product['image']): ?>
                 <img src="uploads/<?= htmlspecialchars($product['image']) ?>" class="card-img-top product-image" alt="<?= htmlspecialchars($product['name']) ?>">
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
              <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary">Voir</a>
                <strong class="text-success"><?= number_format($product['price'], 2, ',', ' ') ?> €</strong>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'?>

