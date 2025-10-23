<?php
// Connexion à la base de données
require_once 'db.php';
session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$colocation_id = $_SESSION['colocation_id']; // L'ID de la colocation de l'utilisateur connecté
$user_id = $_SESSION['user_id']; // ID de l'utilisateur connecté

// Récupérer les utilisateurs de la colocation
$sql = "SELECT id, name FROM users WHERE colocation_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $colocation_id);
$stmt->execute();
$users = $stmt->get_result();



// Ajouter une dépense
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['description'], $_POST['amount'])) {
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $paid_by = $user_id; // L'utilisateur qui a payé

    // Ajouter la dépense dans la base de données
    $sql = "INSERT INTO expenses (description, amount, paid_by, colocation_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sdii', $description, $amount, $paid_by, $colocation_id);
    $stmt->execute();

    // Répartition des dépenses : on récupère les utilisateurs sélectionnés
    $expense_id = $stmt->insert_id; // Récupérer l'ID de la dépense ajoutée

    // Répartir la dépense en fonction des utilisateurs sélectionnés
    foreach ($users as $user) {
        if (isset($_POST['user_' . $user['id']])) { // Vérifier si la case est cochée pour cet utilisateur
            $share = $amount / count($_POST['user']); // Calcul de la part par utilisateur
            $sql = "INSERT INTO expense_shares (expense_id, user_id, amount) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('iii', $expense_id, $user['id'], $share);
            $stmt->execute();
        }
    }

    // Rediriger après l'ajout d'une dépense
    header('Location: tricount.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tricount - Colocation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Tricount - Colocation</h1>

        <!-- Formulaire pour ajouter une dépense -->
        <form method="POST" class="mb-4">
            <div class="mb-3">
                <label for="description" class="form-label">Description de la dépense</label>
                <input type="text" name="description" class="form-control" id="description" required>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Montant</label>
                <input type="number" name="amount" class="form-control" id="amount" step="0.01" required>
            </div>

            <h5>Qui a payé ?</h5>
            <?php while ($user = $users->fetch_assoc()): ?>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="user_<?php echo $user['id']; ?>" id="user_<?php echo $user['id']; ?>">
                    <label class="form-check-label" for="user_<?php echo $user['id']; ?>">
                        <?php echo htmlspecialchars($user['name']); ?>
                    </label>
                </div>
            <?php endwhile; ?>

            <button type="submit" class="btn btn-primary mt-3">Ajouter une dépense</button>
        </form>

        <!-- Liste des dépenses -->
        <h3>Dépenses de la colocation</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Payé par</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Récupérer les dépenses et afficher dans le tableau
                $sql = "SELECT * FROM expenses WHERE colocation_id = ? ORDER BY created_at DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $colocation_id);
                $stmt->execute();
                $expenses = $stmt->get_result();

                while ($expense = $expenses->fetch_assoc()):
                    // Afficher les informations de chaque dépense
                    $paid_by_id = $expense['paid_by'];
                    $sql = "SELECT name FROM users WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param('i', $paid_by_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $payer = $result->fetch_assoc();
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($expense['description']); ?></td>
                        <td><?php echo number_format($expense['amount'], 2, ',', ' '); ?> €</td>
                        <td><?php echo htmlspecialchars($payer['name']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($expense['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Répartition des dépenses -->
        <h3>Répartition des dépenses</h3>
        <ul>
            <?php
            // Calculer la répartition des dépenses pour chaque utilisateur
            foreach ($users as $user) {
                $sql = "SELECT SUM(amount) AS total_spent FROM expense_shares WHERE user_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $user['id']);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                echo "<li>" . htmlspecialchars($user['name']) . " : " . number_format($row['total_spent'], 2, ',', ' ') . " €</li>";
            }
            ?>
        </ul>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
