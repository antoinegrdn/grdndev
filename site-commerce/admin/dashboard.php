<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();

// Vérifie que l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

include 'header_admin.php';
?>

<div class="container py-5">
  <h1 class="text-center mb-4">Tableau de bord Admin</h1>

  <div class="alert alert-success text-center">
    Bonjour <strong><?= htmlspecialchars($_SESSION['admin_email']) ?></strong>, vous êtes connecté en tant qu'administrateur.
  </div>

  <div class="row g-4 text-center">
    <div class="col-md-4">
      <div class="card border-dark shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Ajouter un produit</h5>
          <p class="card-text">Ajoutez un nouveau produit à votre boutique.</p>
          <a href="add_product.php" class="btn btn-success">Ajouter</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-dark shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Modifier un produit</h5>
          <p class="card-text">Gérez les produits existants.</p>
          <a href="edit_product.php" class="btn btn-warning">Modifier</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-dark shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Supprimer un produit</h5>
          <p class="card-text">Supprimez les produits que vous ne vendez plus.</p>
          <a href="delete_product.php" class="btn btn-danger">Supprimer</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <a href="logout.php" class="btn btn-outline-dark">Se déconnecter</a>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
