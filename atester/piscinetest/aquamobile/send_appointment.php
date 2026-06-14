<?php
/**
 * Traitement du formulaire de demande de rendez-vous.
 * Reçoit les données en POST (via fetch/AJAX), les valide,
 * les enregistre en base de données, et envoie un email de notification.
 * Retourne une réponse JSON.
 */

// Les use doivent être en dehors de tout bloc conditionnel
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

// Toujours retourner du JSON
header('Content-Type: application/json; charset=utf-8');

// Bloquer les accès directs (hors POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

require_once 'config/database.php';

// ---- Fonction utilitaire : nettoyer une chaîne ----
function clean(string $value): string {
    return trim(strip_tags($value));
}

// ---- Récupération et nettoyage des données ----
$firstName   = clean($_POST['first_name']   ?? '');
$lastName    = clean($_POST['last_name']    ?? '');
$phone       = clean($_POST['phone']        ?? '');
$email       = clean($_POST['email']        ?? '');
$address     = clean($_POST['address']      ?? '');
$poolType    = clean($_POST['pool_type']    ?? '');
$poolSize    = clean($_POST['pool_size']    ?? '');
$service     = clean($_POST['service']      ?? '');
$frequency   = clean($_POST['frequency']   ?? '');
$desiredDate = clean($_POST['desired_date'] ?? '');
$message     = clean($_POST['message']      ?? '');

// ---- Validation côté serveur ----
$errors = [];

if (empty($firstName))  $errors[] = 'Le prénom est requis.';
if (empty($lastName))   $errors[] = 'Le nom est requis.';
if (empty($phone))      $errors[] = 'Le téléphone est requis.';
if (empty($email))      $errors[] = 'L\'email est requis.';
if (empty($address))    $errors[] = 'L\'adresse est requise.';
if (empty($service))    $errors[] = 'Le service est requis.';

// Valider le format de l'email
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'L\'adresse email est invalide.';
}

// Valider la date si fournie
$validDate = null;
if (!empty($desiredDate)) {
    $d = DateTime::createFromFormat('Y-m-d', $desiredDate);
    if ($d && $d->format('Y-m-d') === $desiredDate) {
        $validDate = $desiredDate;
    } else {
        $errors[] = 'La date souhaitée est invalide.';
    }
}

// Retourner les erreurs de validation
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ---- Enregistrement en base de données ----
try {
    $db = getDB();

    // Transaction : garantit que les deux insertions réussissent ou échouent ensemble
    $db->beginTransaction();

    // 1. Chercher si le client existe déjà (par email)
    $stmtFind = $db->prepare('SELECT id FROM clients WHERE email = ? LIMIT 1');
    $stmtFind->execute([$email]);
    $existingClient = $stmtFind->fetch();

    if ($existingClient) {
        // Mettre à jour les infos du client si nécessaire
        $clientId = $existingClient['id'];
        $stmtUpdate = $db->prepare(
            'UPDATE clients SET first_name = ?, last_name = ?, phone = ?, address = ? WHERE id = ?'
        );
        $stmtUpdate->execute([$firstName, $lastName, $phone, $address, $clientId]);
    } else {
        // Créer un nouveau client
        $stmtInsert = $db->prepare(
            'INSERT INTO clients (first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?)'
        );
        $stmtInsert->execute([$firstName, $lastName, $email, $phone, $address]);
        $clientId = (int) $db->lastInsertId();
    }

    // 2. Créer le rendez-vous lié au client
    $stmtAppt = $db->prepare("
        INSERT INTO appointments (client_id, pool_type, pool_size, service, frequency, desired_date, message, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'new')
    ");
    $stmtAppt->execute([
        $clientId,
        $poolType   ?: null,
        $poolSize   ?: null,
        $service,
        $frequency  ?: null,
        $validDate,
        $message    ?: null,
    ]);

    $appointmentId = (int) $db->lastInsertId();

    // Valider la transaction
    $db->commit();

} catch (Exception $e) {
    // Annuler la transaction en cas d'erreur
    $db->rollBack();
    error_log('[AquaMobile] Erreur BDD send_appointment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Une erreur est survenue. Veuillez réessayer.']);
    exit;
}

// ---- Envoi de l'email de notification (PHPMailer) ----
// Si PHPMailer n'est pas installé, on ignore l'email et on continue
$emailSent = false;

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';

    try {
        $mail = new PHPMailer(true);

        // Configuration SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Expéditeur et destinataire
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress(ADMIN_EMAIL, ADMIN_NAME);
        $mail->addReplyTo($email, $firstName . ' ' . $lastName);

        // Contenu de l'email
        $mail->isHTML(true);
        $mail->Subject = sprintf('[AquaMobile] Nouvelle demande de RDV #%d - %s %s', $appointmentId, $firstName, $lastName);

        $dateFormatted = $validDate ? date('d/m/Y', strtotime($validDate)) : 'Non précisée';

        $mail->Body = '
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"><style>
            body { font-family: Arial, sans-serif; color: #333; background:#f8f9fa; margin:0; padding:20px; }
            .email-card { background:#fff; border-radius:12px; padding:30px; max-width:600px; margin:0 auto; box-shadow:0 2px 10px rgba(0,0,0,.1); }
            .header { background: linear-gradient(135deg, #0d3a6e, #0d6efd); color:#fff; padding:20px 30px; border-radius:8px; margin-bottom:24px; }
            .label { font-size:0.8rem; color:#6c757d; text-transform:uppercase; font-weight:bold; margin-bottom:2px; }
            .value { font-size:1rem; color:#212529; margin-bottom:16px; }
            .btn { display:inline-block; background:#0d6efd; color:#fff; padding:10px 24px; border-radius:50px; text-decoration:none; font-weight:bold; }
        </style></head>
        <body>
        <div class="email-card">
            <div class="header">
                <h2 style="margin:0;">💧 Nouvelle demande de RDV</h2>
                <p style="margin:4px 0 0;">Demande #' . $appointmentId . ' — reçue à ' . date('H:i') . '</p>
            </div>

            <p class="label">Client</p>
            <p class="value"><strong>' . htmlspecialchars($firstName . ' ' . $lastName) . '</strong></p>

            <p class="label">Email</p>
            <p class="value"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></p>

            <p class="label">Téléphone</p>
            <p class="value">' . htmlspecialchars($phone) . '</p>

            <p class="label">Adresse</p>
            <p class="value">' . htmlspecialchars($address) . '</p>

            <hr style="border-color:#dee2e6;margin:20px 0;">

            <p class="label">Service demandé</p>
            <p class="value">' . htmlspecialchars($service) . '</p>

            <p class="label">Fréquence souhaitée</p>
            <p class="value">' . htmlspecialchars($frequency ?: '—') . '</p>

            <p class="label">Type de piscine</p>
            <p class="value">' . htmlspecialchars($poolType ?: '—') . ' / ' . htmlspecialchars($poolSize ?: 'taille non précisée') . '</p>

            <p class="label">Date souhaitée</p>
            <p class="value">' . $dateFormatted . '</p>

            ' . ($message ? '<p class="label">Message</p><p class="value" style="background:#f8f9fa;padding:12px;border-radius:8px;">' . nl2br(htmlspecialchars($message)) . '</p>' : '') . '

            <div style="text-align:center;margin-top:24px;">
                <a href="http://localhost/aquamobile/admin/appointment_show.php?id=' . $appointmentId . '" class="btn">
                    Voir la demande dans le back-office →
                </a>
            </div>
        </div>
        </body></html>';

        $mail->AltBody = sprintf(
            "Nouvelle demande RDV #%d\n\nClient: %s %s\nEmail: %s\nTél: %s\nService: %s\nDate: %s",
            $appointmentId, $firstName, $lastName, $email, $phone, $service, $dateFormatted
        );

        $mail->send();
        $emailSent = true;

    } catch (MailException $e) {
        // L'email a échoué mais le RDV est bien enregistré → on log sans bloquer
        error_log('[AquaMobile] Erreur email: ' . $e->getMessage());
    }
}

// ---- Réponse JSON de succès ----
echo json_encode([
    'success'    => true,
    'message'    => 'Votre demande a bien été envoyée ! Nous vous contacterons très prochainement.',
    'email_sent' => $emailSent,
]);
