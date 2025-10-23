<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/header.php';
require_once 'includes/db.php';

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Traitement du formulaire
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $service = htmlspecialchars($_POST['service']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $msg = htmlspecialchars($_POST['message']);

    // Vérifier s'il y a déjà une réservation pour ce service à cette date et heure
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE service = ? AND date = ? AND time = ?");
    $stmt->execute([$service, $date, $time]);
    if ($stmt->rowCount() > 0) {
        $message = '<div class="alert alert-danger">Ce créneau est déjà réservé.</div>';
    } else {
        $stmt = $pdo->prepare("INSERT INTO reservations (user_id, name, email, phone, service, date, time, message) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $email, $phone, $service, $date, $time, $msg]);
        $message = '<div class="alert alert-success">Réservation enregistrée avec succès !</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Faire une réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Faire une réservation</h2>
    <?= $message ?>
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Nom complet</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Téléphone</label>
            <input type="text" name="phone" id="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label for="service" class="form-label">Type de service</label>
            <select name="service" id="service" class="form-select" required>
                <option value="">-- Choisir un service --</option>
                <option value="restaurant">Restaurant</option>
                <option value="hôtel">Hôtel</option>
                <option value="location voiture">Location de voiture</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="text" name="date" id="date" class="form-control" required>

        </div>
        <div class="mb-3">
            <label for="time" class="form-label">Heure</label>
            <select name="time" id="time" class="form-select" required>
                <option value="">-- Choisir un horaire --</option>
                <?php
                $start = new DateTime('09:00');
                $end = new DateTime('20:00');
                while ($start <= $end) {
                    $timeValue = $start->format('H:i');
                    echo "<option value=\"$timeValue\">$timeValue</option>";
                    $start->modify('+15 minutes');
                }
                ?>
            </select>

        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message (optionnel)</label>
            <textarea name="message" id="message" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Réserver</button>
    </form>
</div>

<?php include 'includes/footer.php'?>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#date", {
        minDate: "today", // empêche les dates passées
        dateFormat: "Y-m-d", // format adapté pour MySQL
        locale: "fr" // version française (optionnel, voir plus bas)
    });
</script>

</body>
</html>
