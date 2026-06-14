<?php
/**
 * admin/appointment_update.php — Mise à jour statut + note admin
 * Accepte uniquement les requêtes POST.
 */

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

// Bloque tout accès non-POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: appointments.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['admin_error'] = 'Identifiant de rendez-vous invalide.';
    header('Location: appointments.php');
    exit;
}

// Whitelist stricte des statuts autorisés
$allowed_statuses = ['new', 'contacted', 'confirmed', 'cancelled', 'done'];
$new_status = trim($_POST['status'] ?? '');

if (!in_array($new_status, $allowed_statuses, true)) {
    $_SESSION['admin_error'] = 'Statut invalide.';
    header('Location: appointment_show.php?id=' . $id);
    exit;
}

// Note admin : nettoyage sans échappement HTML (stockage brut, affichage échappé)
$admin_note = trim($_POST['admin_note'] ?? '');
$admin_note = mb_substr($admin_note, 0, 2000); // Limite à 2000 caractères

try {
    $pdo = getPDO();

    // Vérifie que le rendez-vous existe
    $check = $pdo->prepare('SELECT id FROM appointments WHERE id = :id LIMIT 1');
    $check->execute([':id' => $id]);

    if (!$check->fetch()) {
        $_SESSION['admin_error'] = 'Rendez-vous introuvable.';
        header('Location: appointments.php');
        exit;
    }

    // Mise à jour (updated_at géré automatiquement par MySQL)
    $stmt = $pdo->prepare(
        'UPDATE appointments
         SET status = :status, admin_note = :note
         WHERE id = :id'
    );
    $stmt->execute([
        ':status' => $new_status,
        ':note'   => $admin_note !== '' ? $admin_note : null,
        ':id'     => $id,
    ]);

    $_SESSION['admin_success'] = 'Dossier mis à jour avec succès. Statut : ' . statusLabel($new_status) . '.';

} catch (PDOException $e) {
    error_log('[MecaMobile] appointment_update error: ' . $e->getMessage());
    $_SESSION['admin_error'] = 'Erreur lors de la mise à jour. Veuillez réessayer.';
}

header('Location: appointment_show.php?id=' . $id);
exit;
