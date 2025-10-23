<?php


session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $image = $_FILES['image'];

    if ($name && $description && $price > 0) {
        // Traitement de l'image (si fournie)
        $image_name = null;
        if ($image['name']) {
            $image_name = uniqid() . '_' . basename($image['name']);
            $target_dir = '../uploads/';
            $target_file = $target_dir . $image_name;
            move_uploaded_file($image['tmp_name'], $target_file);
        }

        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $image_name])) {
            $success = "Produit ajouté avec succès.";
        } else {
            $error = "Erreur lors de l'ajout du produit.";
        }
    } else {
        $error = "Tous les champs sont obligatoires et le prix doit être supérieur à 0.";
    }
}

    include 'header_admin.php'; ?>
<div class="container py-5">
    <h2 class="text-center mb-4">Ajouter un Produit</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width: 600px;">
        <div class="mb-3">
            <label for="name" class="form-label">Nom du produit</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Prix (€)</label>
            <input type="number" step="0.01" class="form-control" name="price" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image (optionnelle)</label>
            <input type="file" class="form-control" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-success w-100">Ajouter le produit</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
