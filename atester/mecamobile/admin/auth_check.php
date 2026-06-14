<?php
/**
 * admin/auth_check.php
 * À inclure en PREMIÈRE LIGNE de chaque page admin (après session_start si déjà fait).
 * Vérifie la session et redirige vers login.php si l'admin n'est pas connecté.
 * Fournit aussi les fonctions utilitaires partagées par toutes les pages admin.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// ================================================================
// FONCTIONS UTILITAIRES ADMIN
// ================================================================

/**
 * Échappe une valeur pour l'affichage HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Retourne un badge Bootstrap coloré selon le statut du RDV.
 */
function statusBadge(string $status): string
{
    $map = [
        'new'       => ['warning',   'Nouveau'],
        'contacted' => ['info',      'Contacté'],
        'confirmed' => ['success',   'Confirmé'],
        'cancelled' => ['danger',    'Annulé'],
        'done'      => ['secondary', 'Terminé'],
    ];
    [$color, $label] = $map[$status] ?? ['dark', ucfirst($status)];
    return '<span class="badge bg-' . $color . ' admin-badge">' . e($label) . '</span>';
}

/**
 * Retourne le libellé français d'un statut.
 */
function statusLabel(string $status): string
{
    $labels = [
        'new'       => 'Nouveau',
        'contacted' => 'Contacté',
        'confirmed' => 'Confirmé',
        'cancelled' => 'Annulé',
        'done'      => 'Terminé',
    ];
    return $labels[$status] ?? $status;
}

/**
 * Formate une date YYYY-MM-DD en "lundi 5 mai 2025".
 */
function formatDateFr(string $dateStr): string
{
    if (!$dateStr || $dateStr === '0000-00-00') return '–';
    $d    = new DateTime($dateStr);
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
              'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    return $jours[(int)$d->format('w')] . ' '
         . (int)$d->format('j') . ' '
         . $mois[(int)$d->format('n')] . ' '
         . $d->format('Y');
}

/**
 * Récupère et supprime un message flash de session.
 */
function flash(string $key): ?string
{
    if (!empty($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}
