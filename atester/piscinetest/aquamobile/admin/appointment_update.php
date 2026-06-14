<?php
/**
 * Traitement de la mise à jour d'un rendez-vous (statut + note admin).
 * Ce fichier ne renvoie pas de HTML : il traite le formulaire et redirige.
 */
require_once 'auth_check.php';
require_once '../config/database.php';

// Accepter uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: appointments.php');
    exit;
}

$db = getDB();

// Récupérer et valider les données du formulaire
$id         = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status     = trim($_POST['status'] ?? '');
$adminNote  = trim($_POST['admin_note'] ?? '');

// Valider l'ID
if (!$id) {
    header('Location: appointments.php');
    exit;
}

// Valider que le statut est autorisé (whitelist)
$allowedStatuses = ['new', 'contacted', 'confirmed', 'cancelled', 'done'];
if (!in_array($status, $allowedStatuses, true)) {
    header('Location: appointment_show.php?id=' . $id . '&error=invalid_status');
    exit;
}

// Vérifier que le RDV existe
$check = $db->prepare('SELECT id FROM appointments WHERE id = ? LIMIT 1');
$check->execute([$id]);
if (!$check->fetch()) {
    header('Location: appointments.php');
    exit;
}

// Mettre à jour le statut et la note admin (requête préparée)
$stmt = $db->prepare('UPDATE appointments SET status = ?, admin_note = ? WHERE id = ?');
$stmt->execute([$status, $adminNote ?: null, $id]);

// Rediriger vers la page de détail avec un message de succès
header('Location: appointment_show.php?id=' . $id . '&updated=1');
exit;
