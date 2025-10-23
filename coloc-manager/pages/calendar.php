<?php
session_start();

// Connexion à la base de données
include 'db.php'; // Assume que tu as un fichier db.php pour la connexion à la BDD

// Vérifier si l'utilisateur est connecté et appartient à la colocation
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirige vers la page de login si non connecté
    exit();
}

$user_id = $_SESSION['user_id']; // Récupère l'ID de l'utilisateur connecté
$coloc_id = $_SESSION['coloc_id']; // Assume que tu as un ID de coloc dans la session

// Récupérer les événements de la colocation depuis la base de données
$query = "SELECT * FROM events WHERE coloc_id = :coloc_id";
$stmt = $pdo->prepare($query);
$stmt->execute(['coloc_id' => $coloc_id]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$events_array = [];
foreach ($events as $event) {
    $events_array[] = [
        'title' => $event['title'],
        'start' => $event['start_date'],
        'end' => $event['end_date'],
        'description' => $event['description']
    ];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier - Coloc Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@3.10.0/main.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@3.10.0/main.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@3.10.0/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@3.10.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@3.10.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@3.10.0/main.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>Calendrier de la colocation</h1>
        <div id="calendar"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                plugins: [ 'dayGrid', 'timeGrid' ],
                initialView: 'dayGridMonth',
                events: <?php echo json_encode($events_array); ?>, // Passer les événements PHP au format JSON
                eventClick: function(info) {
                    alert('Événement: ' + info.event.title + '\nDescription: ' + info.event.extendedProps.description);
                }
            });
            calendar.render();
        });

        $query = "SELECT * FROM events WHERE coloc_id = :coloc_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['coloc_id' => $coloc_id]);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $events_array = [];
        foreach ($events as $event) {
            $events_array[] = [
                'title' => $event['title'],
                'start' => $event['start_date'],
                'end' => $event['end_date'],
                'description' => $event['description']
            ];
        }

    </script>
</body>
</html>
