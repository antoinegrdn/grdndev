<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

// Vérifie si un ID est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: edit_product.php');
    exit;
}

$id = intval($_GET['id']);

// Récupère les infos du produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Produit introuvable.";
    exit;
}

$success = '';
$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $image_name = $product['image']; // Valeur par défaut

    if ($name && $description && $price > 0) {
        // Si une nouvelle image est uploadée
        if (!empty($_FILES['image']['name'])) {
            $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
            $target_path = '../uploads/' . $image_name;
            move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
        }

        // Mise à jour en base
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $image_name, $id])) {
            $success = "Produit mis à jour avec succès.";
            // Recharger les données
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
        } else {
            $error = "Erreur lors de la mise à jour.";
        }
    } else {
        $error = "Tous les champs sont obligatoires.";
    }
}
?>

<?php include '../admin/header_admin.php'; ?>
<div class="container py-5">
    <h2 class="text-center mb-4">Modifier le Produit</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width: 600px;">
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Prix (€)</label>
            <input type="number" step="0.01" class="form-control" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Image actuelle</label><br>
            <?php if ($product['image']): ?>
                <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" width="150"><br><br>
            <?php else: ?>
                <em>Pas d’image enregistrée</em><br><br>
            <?php endif; ?>
            <label class="form-label">Remplacer l’image (facultatif)</label>
            <input type="file" class="form-control" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
