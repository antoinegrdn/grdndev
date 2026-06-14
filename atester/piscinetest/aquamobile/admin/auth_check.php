<?php
/**
 * Vérification d'authentification administrateur.
 *
 * Ce fichier doit être inclus AU DÉBUT de chaque page protégée du back-office.
 * S'il n'y a pas de session admin active, l'utilisateur est redirigé vers login.php.
 */

// Démarrer la session uniquement si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    // Options de sécurité pour la session
    session_set_cookie_params([
        'lifetime' => 0,           // Cookie de session (expire à la fermeture du navigateur)
        'path'     => '/',
        'secure'   => false,       // Mettre true si vous utilisez HTTPS
        'httponly' => true,        // Empêche JavaScript d'accéder au cookie (protection XSS)
        'samesite' => 'Strict',    // Protection CSRF
    ]);
    session_start();
}

// Vérifier que la variable de session admin_id est définie et non vide
if (empty($_SESSION['admin_id'])) {
    // Rediriger vers la page de connexion
    header('Location: login.php');
    exit; // Toujours appeler exit() après un header Location
}
