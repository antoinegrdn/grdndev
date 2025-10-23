<?php
    include 'header.php';
// devis.php - Page de devis dynamique avec envoi par mail via PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);


// Simulation d'une base de données (à remplacer par une vraie connexion SQL)
$services = [
    ["id" => 1, "nom" => "Création de site vitrine", "prix" => 500, "temps" => 12, "description" => "Conception et développement d'un site vitrine moderne et responsive."],
    ["id" => 2, "nom" => "Développement e-commerce", "prix" => 1200, "temps" => 27, "description" => "Création d'une boutique en ligne avec gestion des paiements et des produits."],
    ["id" => 3, "nom" => "SEO et optimisation", "prix" => 300, "temps" => 6, "description" => "Amélioration du référencement naturel pour un meilleur positionnement sur Google."],
    ["id" => 4, "nom" => "Maintenance et support", "prix" => 100, "temps" => 3, "description" => "Assistance et mises à jour régulières pour assurer la sécurité et la performance du site."]
];

// Vérification de l'envoi du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $telephone = $_POST["telephone"];
    $servicesSelectionnes = isset($_POST['services']) ? $_POST['services'] : [];
    
    $prixTotal = 0;
    $tempsTotal = 0;
    $details = "";
    
    foreach ($services as $service) {
        if (in_array($service['id'], $servicesSelectionnes)) {
            $prixTotal += $service['prix'];
            $tempsTotal += $service['temps'];
            $details .= "- " . $service['nom'] . " ({$service['prix']}€, {$service['temps']}h)\n";
        }
    }
    
    // Construction du message pour l'email
    $message = "Vous avez effectué(e) un nouveau devis vous serez recontacté(e) dans les plus bref delais:\n\n";
    $message .= "Email du client: $email\n";
    $message .= "Téléphone du client: $telephone\n";
    $message .= "Services sélectionnés:\n$details\n";
    $message .= "Total: $prixTotal € | Temps estimé: $tempsTotal heures";
    
    // Envoi de l'email avec PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->CharSet = 'UTF-8';

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'antoinegrdnpro@gmail.com'; 
        $mail->Password = 'lxfd kumz ptyp eneb';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->setFrom('antoinegrdnpro@gmail.com', 'Site Vitrine');
        $mail->addAddress($email);
        $mail->addAddress('antoinegrdnpro@gmail.com');
        $mail->Subject = 'Nouveau devis';
        $mail->Body = $message;
        
        $mail->send();
        echo "<script>alert('Devis envoyé avec succès !');</script>";
    } catch (Exception $e) {
        echo "<script>alert('Erreur lors de l'envoi du devis : {$mail->ErrorInfo}');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devis - Mon Site Vitrine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .description {
            display: none;
            margin-top: 10px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center">Générateur de Devis</h1>
        <form method="POST">
            <?php foreach ($services as $service): ?>
                <div class="form-check">
                    <input class="form-check-input service-checkbox" type="checkbox" name="services[]" value="<?php echo $service['id']; ?>" 
                           data-prix="<?php echo $service['prix']; ?>" 
                           data-temps="<?php echo $service['temps']; ?>"
                           data-description="<?php echo htmlspecialchars($service['description']); ?>">
                    <label class="form-check-label"> <?php echo $service['nom']; ?> (<?php echo $service['prix']; ?>€, <?php echo $service['temps']; ?>h)</label>
                    <p class="description"></p>
                </div>
            <?php endforeach; ?>
            <h3>Total: <span id="total-prix">0</span> € | Temps estimé: <span id="total-temps">0</span> h</h3>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Téléphone</label>
                <input type="text" name="telephone" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Confirmer</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const checkboxes = document.querySelectorAll(".service-checkbox");
            const totalPrix = document.getElementById("total-prix");
            const totalTemps = document.getElementById("total-temps");

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener("change", () => {
                    let prixTotal = 0;
                    let tempsTotal = 0;
                    checkboxes.forEach(cb => {
                        const descriptionElement = cb.parentElement.querySelector(".description");
                        if (cb.checked) {
                            prixTotal += parseFloat(cb.dataset.prix);
                            tempsTotal += parseFloat(cb.dataset.temps);
                            descriptionElement.textContent = cb.dataset.description;
                            descriptionElement.style.display = "block";
                        } else {
                            descriptionElement.style.display = "none";
                        }
                    });
                    totalPrix.textContent = prixTotal;
                    totalTemps.textContent = tempsTotal;
                });
            });
        });
        
    </script>
</body>
</html>