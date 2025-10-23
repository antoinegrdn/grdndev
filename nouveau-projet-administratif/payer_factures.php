<?php
$pdo = new PDO("mysql:host=localhost;dbname=ta_bdd", "user", "password");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_facture'])) {
    $id_facture = (int) $_POST['id_facture'];

    // Récupérer la facture
    $stmt = $pdo->prepare("SELECT * FROM factures WHERE id = ?");
    $stmt->execute([$id_facture]);
    $facture = $stmt->fetch();

    if ($facture && $facture['statut'] !== 'payée') {
        // Vérifier si un revenu existe déjà
        $check = $pdo->prepare("SELECT id FROM revenus WHERE id_facture = ?");
        $check->execute([$id_facture]);

        if ($check->rowCount() === 0) {
            // Créer le revenu
            $insert = $pdo->prepare("INSERT INTO revenus (id_user, id_facture, montant, date_revenu) VALUES (?, ?, ?, NOW())");
            $insert->execute([
                $facture['id_user'],
                $facture['id'],
                $facture['montant']
            ]);
        }

        // Mettre à jour la facture
        $update = $pdo->prepare("UPDATE factures SET statut = 'payée' WHERE id = ?");
        $update->execute([$id_facture]);
    }
}

// Retour à la liste
header("Location: factures.php");
exit;
