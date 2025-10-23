<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';
require_once __DIR__ . '/../src/includes/check_abonnement.php';

$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: factures.php');
    exit();
}

$factureId = (int)$_GET['id'];

// Récupérer la facture
$stmt = $pdo->prepare("SELECT * FROM factures WHERE id = ? AND id_user = ?");
$stmt->execute([$factureId, $userId]);
$facture = $stmt->fetch();

if (!$facture) {
    $_SESSION['error'] = "Facture non trouvée.";
    header('Location: factures.php');
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_nom = $_POST['client_nom'] ?? '';
    $client_prenom = $_POST['client_prenom'] ?? '';
    $email_client = $_POST['email_client'] ?? '';
    $description = $_POST['description'] ?? '';
    $montant = (float)$_POST['montant'];
    $date_facture = $_POST['date_facture'] ?? '';

    $stmt = $pdo->prepare("UPDATE factures SET client_nom = ?, client_prenom = ?, email_client = ?, description = ?, montant = ?, date_facture = ? WHERE id = ? AND id_user = ?");
    $stmt->execute([$client_nom, $client_prenom, $email_client, $description, $montant, $date_facture, $factureId, $userId]);

    $_SESSION['success'] = "Facture modifiée avec succès.";
    header('Location: factures.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Facture #<?= $factureId ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="mb-4">Modifier la facture #<?= $factureId ?></h1>

    <form method="post">
        <div class="mb-3">
            <label for="client_nom" class="form-label">Nom du client</label>
            <input type="text" name="client_nom" id="client_nom" class="form-control" value="<?= htmlspecialchars($facture['client_nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="client_prenom" class="form-label">Prénom du client</label>
            <input type="text" name="client_prenom" id="client_prenom" class="form-control" value="<?= htmlspecialchars($facture['client_prenom']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email_client" class="form-label">Email du client</label>
            <input type="email" name="email_client" id="email_client" class="form-control" value="<?= htmlspecialchars($facture['email_client']) ?>">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required><?= htmlspecialchars($facture['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="montant" class="form-label">Montant (€)</label>
            <input type="number" name="montant" id="montant" step="0.01" class="form-control" value="<?= htmlspecialchars($facture['montant']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="date_facture" class="form-label">Date de la facture</label>
            <input type="date" name="date_facture" id="date_facture" class="form-control" value="<?= htmlspecialchars($facture['date_facture']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="factures.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

</body>
</html>
