<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

protectPage();
$factureId = $_SESSION ['factures']['id'];
$userId = $_SESSION['user']['id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_facture'])) {
    // Récupération et nettoyage des données POST
    $client_nom = trim($_POST['client_nom'] ?? '');
    $client_prenom = trim($_POST['client_prenom'] ?? '');
    $email_client = trim($_POST['email_client'] ?? '');
    $date_facture = $_POST['date_facture'] ?? '';
    $date_echeance = $_POST['date_echeance'] ?? '';
    $payee = isset($_POST['payee']) && $_POST['payee'] == '1' ? 1 : 0;

    // Conversion des dates au format jour-mois-année
    $date_facture_formatee = date('d-m-Y', strtotime($date_facture));
    $date_echeance_formatee = date('d-m-Y', strtotime($date_echeance));

    $items = $_POST['items'] ?? [];
    $taux_tva = floatval($_POST['taux_tva'] ?? 0);


    // Vérifie qu'au moins une description est présente
    $auMoinsUneDescription = false;
    foreach ($items as $item) {
        if (!empty(trim($item['description'] ?? ''))) {
            $auMoinsUneDescription = true;
            break;
        }
    }

    if (!$auMoinsUneDescription) {
        $errors[] = "Au moins une description de travail est obligatoire.";
    }

    // Calcul du montant HT
    $montantHT = 0;
    foreach ($items as $item) {
        $quantite = floatval($item['quantite'] ?? 0);
        $prix = floatval($item['prix'] ?? 0);
        if ($quantite > 0 && $prix >= 0) {
            $montantHT += $quantite * $prix;
        }
    }

    // Calcul TVA et montant TTC
    $montantTVA = $montantHT * ($taux_tva / 100);
    $montant = round($montantHT + $montantTVA, 2);

// Fusion des descriptions avec quantités et prix
$descriptions = [];
foreach ($items as $item) {
    $desc = trim($item['description'] ?? '');
    $quantite = floatval($item['quantite'] ?? 0);
    $prix = floatval($item['prix'] ?? 0);

    if (!empty($desc)) {
        $descriptions[] = "$desc ({$quantite} x {$prix}€)";
    }
}

$description = implode(' | ', $descriptions);
if (empty($description)) {
    $description = "Description non renseignée";
}


    // Validation simple
    if (empty($client_nom)) {
        $errors[] = "Le nom du client est obligatoire.";
    }
    if (empty($client_prenom)) {
        $errors[] = "Le prénom du client est obligatoire.";
    }
    if (!filter_var($email_client, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email du client est invalide.";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_facture)) {
        $errors[] = "Date de facture invalide (format attendu : YYYY-MM-DD).";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_echeance)) {
        $errors[] = "Date d'échéance invalide (format attendu : YYYY-MM-DD).";
    }
    if ($montant <= 0) {
        $errors[] = "Le montant doit être supérieur à zéro.";
    }

    // Insertion si pas d'erreur
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO factures 
                (id, id_user, client_nom, client_prenom, email_client, description, montant, date_facture, date_echeance, taux_tva, created_at, payee)
                VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");
            $stmt->execute([
                $factureId,
                $userId,
                $client_nom,
                $client_prenom,
                $email_client,
                $description,
                $montant,
                $date_facture,
                $date_echeance,
                $taux_tva,
                $payee
            ]);

            // Récupération email utilisateur connecté
$stmtUser = $pdo->prepare("SELECT adresse, ville, postal, siret, email, telephone, nom, prenom FROM users WHERE id = ?");
$stmtUser->execute([$userId]);
$userData = $stmtUser->fetch(PDO::FETCH_ASSOC);
$email = $userData['email'] ?? '';
$telephone = $userData['telephone'] ?? '';
$nom = $userData['nom'] ?? '';
$prenom = $userData['prenom'] ?? '';
$adresse = $userData['adresse'] ?? '';
$siret = $userData['siret'] ?? '';
$postal = $userData['postal'] ?? '';
$ville = $userData['ville'] ?? '';


// Si jamais pas trouvé, fallback sur email du SMTP
if (!$userEmail) {
    $userEmail = $_ENV['SMTP_USER'];
}



$mail = new PHPMailer(true);
$mail->CharSet = 'UTF-8';

echo 'PHPMailer fonctionne !';


try {
    $mail->isSMTP();
    $mail->Host       = $_ENV['SMTP_HOST'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['SMTP_USER'];
    $mail->Password   = $_ENV['SMTP_PASS'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $_ENV['SMTP_PORT'];

    $mail->setFrom($_ENV['SMTP_USER'], 'MonAutoEntreprise');
    $mail->addAddress($email_client, $client_prenom . ' ' . $client_nom);

    $mail->isHTML(true);
$mail->Subject = "Votre facture de $nom $prenom";

/*$mail->Body = "
<html>
<head>
  <style>
    body {
      font-family: Arial, sans-serif;
      color: #333;
      line-height: 1.6;
    }
    .container {
      max-width: 600px;
      margin: auto;
      border: 1px solid #ddd;
      padding: 20px;
      background-color: #f9f9f9;
    }
    h2 {
      color: #00539C;
      border-bottom: 2px solid #00539C;
      padding-bottom: 10px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      margin-bottom: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: left;
    }
    th {
      background-color: #e2e6ea;
    }
    .total-row td {
      font-weight: bold;
      background-color: #e8f0fe;
    }
    .footer {
      font-size: 0.9em;
      color: #666;
      border-top: 1px solid #ddd;
      padding-top: 10px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class='container'>
    <h2>Facture du $date_facture</h2>
    <p><strong>Client :</strong> $client_prenom $client_nom</p>
    <p><strong>Email :</strong> $email_client</p>
    <p><strong>Date d'échéance :</strong> $date_echeance</p>
    
    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th>Quantité</th>
          <th>Prix unitaire (€)</th>
          <th>Total (€)</th>
        </tr>
      </thead>
      <tbody>";
      
// Génération dynamique des lignes items
foreach ($items as $item) {
    $desc = htmlspecialchars(trim($item['description'] ?? ''));
    $qty = floatval($item['quantite'] ?? 0);
    $prix = floatval($item['prix'] ?? 0);
    $totalLigne = $qty * $prix;
    if (!empty($desc) && $qty > 0 && $prix >= 0) {
        $mail->Body .= "
        <tr>
          <td>$desc</td>
          <td>$qty</td>
          <td>" . number_format($prix, 2, ',', ' ') . "</td>
          <td>" . number_format($totalLigne, 2, ',', ' ') . "</td>
        </tr>";
    }
}

$mail->Body .= "
        <tr class='total-row'>
          <td colspan='3'>Montant HT</td>
          <td>" . number_format($montantHT, 2, ',', ' ') . "</td>
        </tr>
        <tr class='total-row'>
          <td colspan='3'>TVA ($taux_tva%)</td>
          <td>" . number_format($montantTVA, 2, ',', ' ') . "</td>
        </tr>
        <tr class='total-row'>
          <td colspan='3'>Total TTC</td>
          <td>" . number_format($montant, 2, ',', ' ') . "</td>
        </tr>
      </tbody>
    </table>
    
    <p><strong>Status :</strong> " . ($payee ? "Payée" : "Non payée") . "</p>
    
<div class='footer'>
  <p>Merci pour votre confiance !</p>
  <p>Contact : $email $telephone </p>
</div>


  </div>
</body>
</html>";*/

 $mail->Body = <<<EOD
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Facture</title>
<style>
  body {
    font-family: Arial, sans-serif;
    font-size: 14px;
    color: #333;
  }
  .container {
    width: 100%;
    background: #fff;
    padding: 20px;
    box-sizing: border-box;
  }
  header {
    border-bottom: 2px solid #00539C;
    padding-bottom: 10px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
  }
  .company-info h1 {
    margin: 0;
    color: #00539C;
    font-size: 24px;
  }
  section {
    margin-bottom: 20px;
  }
  h2 {
    color: #00539C;
    font-size: 18px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }
  th, td {
    border: 1px solid #ddd;
    padding: 8px 10px;
    text-align: left;
  }
  th {
    background-color: #f1f5fb;
  }
  .text-right {
    text-align: right;
  }
  .total-row {
    font-weight: bold;
    background-color: #e8f0fe;
  }
  footer {
    margin-top: 50px;
    font-size: 12px;
    color: #666;
    text-align: center;
    border-top: 1px solid #ddd;
    padding-top: 10px;
  }
</style>
</head>
<body>
  <div class="container">
    <header>
      <div class="company-info">
        <h1>Mon Auto-Entreprise</h1>
        <p> {$adresse}</p>
        <p>{$postal} ,{$ville}</p>
        <p>Téléphone : {$telephone}</p>
        <p>Email : {$email}</p>
        <p>SIRET : {$siret}</p>
      </div>
    </header>

    <section>
      <h2>Client</h2>
      <p><strong>Nom :</strong> {$client_prenom} {$client_nom}</p>
      <p><strong>Email :</strong> {$email_client}</p>
    </section>

    <section>
      <h2>Facture N° : {$factureId}</h2>
      <p><strong>Date de facturation :</strong> {$date_facture_formatee}</p>
      <p><strong>Date d’échéance :</strong> {$date_echeance_formatee}</p>
    </section>

    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th>Quantité</th>
          <th>Prix Unitaire (€)</th>
          <th>Total (€)</th>
        </tr>
      </thead>
      <tbody>
EOD;

// Boucle des items dans le HTML
foreach ($items as $item) {
    $desc = htmlspecialchars(trim($item['description'] ?? ''));
    $qty = floatval($item['quantite'] ?? 0);
    $prix = floatval($item['prix'] ?? 0);
    $total = $qty * $prix;

    if (!empty($desc) && $qty > 0) {
        $mail->Body .= <<<EOD
        <tr>
          <td>{$desc}</td>
          <td>{$qty}</td>
          <td class="text-right">{$prix}</td>
          <td class="text-right">{$total}</td>
        </tr>
EOD;
    }
}

// Montants totaux
$mail->Body .= <<<EOD
        <tr class="total-row">
          <td colspan="3" class="text-right">Montant HT</td>
          <td class="text-right">{$montantHT}</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">TVA ({$taux_tva}%)</td>
          <td class="text-right">{$montantTVA}</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">Total TTC</td>
          <td class="text-right">{$montant}</td>
        </tr>
      </tbody>
    </table>


    <footer>
      <p>Merci pour votre confiance !</p>
      <p>Conditions de paiement : Paiement sous 15 jours</p>
      <p>{$nom} {$prenom} - {$adresse} - {$postal} {$ville} - SIRET {$siret}</p>
    </footer>
  </div>
</body>
</html>
EOD;

    $mail->AltBody = "Votre facture du $date_facture : $description - Total TTC : $montant €";
    
    $mail->send();
    $_SESSION['success'] .= "<br>Email envoyé au client.";
} catch (Exception $e) {
    $_SESSION['error'] = "Facture enregistrée, mais l'e-mail n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}";
}

header('Location: ajouter_facture.php');
exit;

        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur base de données : " . $e->getMessage();
            header('Location: ajouter_facture.php');
            exit;
        }
    } else {
        $_SESSION['error'] = implode('<br>', $errors);
        header('Location: ajouter_facture.php');
        exit;
    }
} else {
    // Accès non POST => redirection
    header('Location: ajouter_facture.php');
    exit;
}
?>