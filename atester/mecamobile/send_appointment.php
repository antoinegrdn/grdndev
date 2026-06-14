<?php
/**
 * send_appointment.php
 * Traitement du formulaire de prise de rendez-vous.
 * 1. Valide les données
 * 2. Sauvegarde en base MySQL
 * 3. Envoie un email de notification à l'admin via PHPMailer
 * 4. Redirige avec message flash
 */

session_start();

// Bloque l'accès direct sans POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ----------------------------------------------------------------
// 1. CHARGEMENT DES DÉPENDANCES
// ----------------------------------------------------------------
$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
    $_SESSION['error'] = 'Erreur serveur : PHPMailer non installé. Contactez l\'administrateur.';
    header('Location: index.php#rdv');
    exit;
}
require $autoload;
require_once __DIR__ . '/config/database.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

// ----------------------------------------------------------------
// 2. NETTOYAGE DES DONNÉES POST
// ----------------------------------------------------------------
function clean(string $key): string
{
    if (!isset($_POST[$key])) return '';
    return htmlspecialchars(trim(strip_tags($_POST[$key])), ENT_QUOTES, 'UTF-8');
}

$nom             = clean('nom');
$prenom          = clean('prenom');
$telephone       = clean('telephone');
$email_client    = clean('email');
$adresse         = clean('adresse');
$vehicule        = clean('vehicule');
$immatriculation = clean('immatriculation');
$service         = clean('service');
$date_souhaitee  = clean('date_souhaitee');
$creneau         = clean('creneau');
$message         = clean('message');

// ----------------------------------------------------------------
// 3. VALIDATION SERVEUR
// ----------------------------------------------------------------
$errors = [];

if (empty($nom))             $errors[] = 'Le nom est obligatoire.';
if (empty($prenom))          $errors[] = 'Le prénom est obligatoire.';
if (empty($telephone))       $errors[] = 'Le téléphone est obligatoire.';
if (empty($email_client))    $errors[] = 'L\'email est obligatoire.';
if (empty($adresse))         $errors[] = 'L\'adresse d\'intervention est obligatoire.';
if (empty($vehicule))        $errors[] = 'La marque et le modèle du véhicule sont obligatoires.';
if (empty($immatriculation)) $errors[] = 'La plaque d\'immatriculation est obligatoire.';
if (empty($service))         $errors[] = 'Veuillez sélectionner un service.';
if (empty($date_souhaitee))  $errors[] = 'La date souhaitée est obligatoire.';
if (empty($creneau))         $errors[] = 'Veuillez sélectionner un créneau.';

if (!empty($email_client) && !filter_var($email_client, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'L\'adresse email n\'est pas valide.';
}

// Validation date (doit être dans le futur)
if (!empty($date_souhaitee)) {
    $date_obj = DateTime::createFromFormat('Y-m-d', $date_souhaitee);
    if (!$date_obj || $date_obj <= new DateTime('today')) {
        $errors[] = 'La date doit être au moins demain.';
    }
}

// Whitelist des services autorisés
$services_autorises = [
    'Vidange + filtre huile',
    'Vidange + filtre huile + filtre habitacle',
    'Entretien complet',
    'Plaquettes de frein',
    'Plaquettes + disques',
    'Batterie',
    'Petite intervention',
    'Autre demande',
];
if (!empty($service) && !in_array($service, $services_autorises, true)) {
    $errors[] = 'Service sélectionné invalide.';
}

if (!empty($errors)) {
    $_SESSION['error'] = implode(' ', $errors);
    header('Location: index.php#rdv');
    exit;
}

// ----------------------------------------------------------------
// 4. SAUVEGARDE EN BASE DE DONNÉES
// ----------------------------------------------------------------
$appointment_id = null;

try {
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        "INSERT INTO appointments
            (lastname, firstname, phone, email, address, vehicle, license_plate,
             service, desired_date, desired_time_slot, message, status)
         VALUES
            (:lastname, :firstname, :phone, :email, :address, :vehicle, :license_plate,
             :service, :desired_date, :desired_time_slot, :message, 'new')"
    );
    $stmt->execute([
        ':lastname'          => $nom,
        ':firstname'         => $prenom,
        ':phone'             => $telephone,
        ':email'             => $email_client,
        ':address'           => $adresse,
        ':vehicle'           => $vehicule,
        ':license_plate'     => $immatriculation,
        ':service'           => $service,
        ':desired_date'      => $date_souhaitee,
        ':desired_time_slot' => $creneau,
        ':message'           => $message ?: null,
    ]);
    $appointment_id = (int)$pdo->lastInsertId();

} catch (PDOException $e) {
    error_log('[MecaMobile] DB insert error: ' . $e->getMessage());
    $_SESSION['error'] = 'Une erreur est survenue lors de l\'enregistrement de votre demande. '
                       . 'Veuillez nous contacter directement par téléphone ou WhatsApp.';
    header('Location: index.php#rdv');
    exit;
}

// ----------------------------------------------------------------
// 5. FORMATAGE DE LA DATE EN FRANÇAIS
// ----------------------------------------------------------------
$date_formatee = '';
if (!empty($date_souhaitee)) {
    $d     = DateTime::createFromFormat('Y-m-d', $date_souhaitee);
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
              'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $date_formatee = $jours[(int)$d->format('w')] . ' ' . $d->format('j') . ' '
                   . $mois[(int)$d->format('n')] . ' ' . $d->format('Y');
}

// ----------------------------------------------------------------
// 6. CORPS DE L'EMAIL HTML
// ----------------------------------------------------------------
$ref = $appointment_id ? ' — Réf. #' . $appointment_id : '';

$email_html = '<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nouveau rendez-vous MecaMobile</title>
<style>
  body{font-family:Arial,sans-serif;background:#f5f5f5;margin:0;padding:20px;color:#333}
  .w{max-width:620px;margin:0 auto}
  .hd{background:#1a1a1a;padding:24px 30px;border-radius:8px 8px 0 0;text-align:center}
  .hd h1{color:#fff;margin:0;font-size:20px}
  .hd span{color:#e63946}
  .bd{background:#fff;padding:30px;border:1px solid #e0e0e0}
  .st{color:#e63946;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;
      margin:22px 0 8px;padding-bottom:4px;border-bottom:2px solid #e63946}
  table{width:100%;border-collapse:collapse}
  td{padding:7px 0;vertical-align:top}
  td:first-child{color:#777;font-size:13px;width:42%}
  td:last-child{font-weight:600;font-size:13px}
  .msg{background:#f9f9f9;border-left:3px solid #e63946;padding:12px 16px;
       border-radius:4px;font-size:13px;line-height:1.6;white-space:pre-wrap}
  .ft{background:#f5f5f5;padding:16px 30px;border-radius:0 0 8px 8px;text-align:center;
      font-size:11px;color:#aaa;border:1px solid #e0e0e0;border-top:0}
</style>
</head>
<body>
<div class="w">
  <div class="hd"><h1><span>Meca</span>Mobile — Nouvelle demande de rendez-vous' . $ref . '</h1></div>
  <div class="bd">
    <p style="margin-top:0">Nouvelle demande reçue via le site <strong>mecamobile.fr</strong>.</p>

    <div class="st">Coordonnées client</div>
    <table>
      <tr><td>Nom &amp; Prénom</td><td>' . $prenom . ' ' . $nom . '</td></tr>
      <tr><td>Téléphone</td><td>' . $telephone . '</td></tr>
      <tr><td>Email</td><td>' . $email_client . '</td></tr>
      <tr><td>Adresse d\'intervention</td><td>' . $adresse . '</td></tr>
    </table>

    <div class="st">Véhicule</div>
    <table>
      <tr><td>Marque / Modèle</td><td>' . $vehicule . '</td></tr>
      <tr><td>Immatriculation</td><td><strong>' . strtoupper($immatriculation) . '</strong></td></tr>
    </table>

    <div class="st">Prestation demandée</div>
    <table>
      <tr><td>Service</td><td>' . $service . '</td></tr>
      <tr><td>Date souhaitée</td><td>' . ucfirst($date_formatee) . '</td></tr>
      <tr><td>Créneau</td><td>' . $creneau . '</td></tr>
    </table>

    ' . (!empty($message) ? '
    <div class="st">Message complémentaire</div>
    <div class="msg">' . nl2br($message) . '</div>' : '') . '

  </div>
  <div class="ft">
    Message automatique — MecaMobile<br>
    Répondez directement à cet email pour contacter le client.
  </div>
</div>
</body>
</html>';

// ----------------------------------------------------------------
// 7. ENVOI EMAIL VIA PHPMAILER
// ----------------------------------------------------------------
$mail = new PHPMailer(true);
$mail_sent = false;

try {
    // ---- Configuration SMTP — À modifier ----
    $mail->isSMTP();
    $mail->Host       = 'smtp.example.com';        // Votre serveur SMTP
    $mail->SMTPAuth   = true;
    $mail->Username   = 'contact@mecamobile.fr';   // Votre adresse email
    $mail->Password   = 'MOT_DE_PASSE_SMTP';        // Votre mot de passe SMTP
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    // ---- Expéditeur / Destinataire ----
    $mail->setFrom('contact@mecamobile.fr', 'MecaMobile — Site web');
    $mail->addAddress('contact@mecamobile.fr', 'MecaMobile');
    $mail->addReplyTo($email_client, $prenom . ' ' . $nom);

    // ---- Contenu ----
    $mail->isHTML(true);
    $mail->Subject = '=?UTF-8?B?' . base64_encode('Nouveau RDV MecaMobile' . $ref) . '?=';
    $mail->Body    = $email_html;
    $mail->AltBody = "Nouveau RDV$ref\n\n"
                   . "Client : $prenom $nom\n"
                   . "Tél : $telephone\nEmail : $email_client\n"
                   . "Adresse : $adresse\n"
                   . "Véhicule : $vehicule ($immatriculation)\n"
                   . "Service : $service\n"
                   . "Date : $date_formatee — $creneau\n"
                   . ($message ? "\nMessage : $message" : '');

    $mail->send();
    $mail_sent = true;

} catch (MailerException $e) {
    // L'email a échoué mais le RDV est bien sauvegardé en base
    error_log('[MecaMobile] Erreur email : ' . $mail->ErrorInfo);
}

// ----------------------------------------------------------------
// 8. REDIRECTION AVEC MESSAGE FLASH
// ----------------------------------------------------------------
$_SESSION['success'] = 'Votre demande de rendez-vous a bien été enregistrée'
                      . ($appointment_id ? ' (réf. #' . $appointment_id . ')' : '') . '. '
                      . 'Je vous contacte très prochainement pour confirmer le créneau.';

header('Location: index.php#rdv');
exit;
