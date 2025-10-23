<?php
include 'db.php'; // Connexion à la base de données

// Vérifier si l'utilisateur est connecté
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $coloc_id = $_SESSION['coloc_id']; // Récupérer l'ID de la colocation de l'utilisateur connecté
    $title = $_POST['title'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Insérer l'événement dans la base de données
    $query = "INSERT INTO events (coloc_id, title, description, start_date, end_date) 
              VALUES (:coloc_id, :title, :description, :start_date, :end_date)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'coloc_id' => $coloc_id,
        'title' => $title,
        'description' => $description,
        'start_date' => $start_date,
        'end_date' => $end_date
    ]);

    // Rediriger vers le calendrier ou afficher un message de succès
    header("Location: calendar.php");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un événement</title>
</head>
<body>
    <h1>Ajouter un événement</h1>
    <form action="add_event.php" method="POST">
        <label for="title">Titre</label>
        <input type="text" name="title" required><br>

        <label for="description">Description</label>
        <textarea name="description" required></textarea><br>

        <label for="start_date">Date de début</label>
        <input type="datetime-local" name="start_date" required><br>

        <label for="end_date">Date de fin</label>
        <input type="datetime-local" name="end_date" required><br>

        <button type="submit">Ajouter l'événement</button>
    </form>
</body>
</html>
