<?php include '../includes/header.php'; ?>

<main class="container mt-5">
    <h2>Ajouter une dépense</h2>
    <form action="../actions/add_expense_action.php" method="POST">
        <div class="mb-3">
            <label for="title" class="form-label">Titre de la dépense</label>
            <input type="text" class="form-control" name="title" required>
        </div>
        <div class="mb-3">
            <label for="amount" class="form-label">Montant (€)</label>
            <input type="number" step="0.01" class="form-control" name="amount" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Choisir les colocataires impliqués :</label><br>
            <?php
            require '../includes/db.php';
            $colocation_id = $_SESSION['colocation_id'];
            $result = $conn->query("SELECT id, email FROM users WHERE colocation_id = $colocation_id");
            while($row = $result->fetch_assoc()): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="users[]" value="<?= $row['id'] ?>" id="user<?= $row['id'] ?>">
                    <label class="form-check-label" for="user<?= $row['id'] ?>">
                        <?= $row['email'] ?>
                    </label>
                </div>
            <?php endwhile; ?>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</main>

<?php include '../includes/footer.php'; ?>