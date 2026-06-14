<?php
/**
 * Configuration de la base de données et des constantes globales.
 * Ce fichier est inclus dans tous les fichiers PHP qui ont besoin de la BDD.
 */

// --- Connexion MySQL ---
define('DB_HOST',    'localhost');
define('DB_NAME',    'aquamobile');
define('DB_USER',    'root');       // Modifiez selon votre config
define('DB_PASS',    '');           // Modifiez selon votre config
define('DB_CHARSET', 'utf8mb4');

// --- Email administrateur (destinataire des notifications) ---
define('ADMIN_EMAIL',    'admin@aquamobile.fr');
define('ADMIN_NAME',     'AquaMobile Admin');

// --- Configuration SMTP pour PHPMailer ---
// Pour Gmail : activez "Mots de passe d'application" dans votre compte Google
define('SMTP_HOST',      'smtp.gmail.com');
define('SMTP_PORT',      587);                      // 587 = TLS, 465 = SSL
define('SMTP_USER',      'votre@gmail.com');        // Votre adresse Gmail
define('SMTP_PASS',      'votre_mot_de_passe_app'); // Mot de passe d'application Google
define('SMTP_FROM',      'contact@aquamobile.fr');
define('SMTP_FROM_NAME', 'AquaMobile');

/**
 * Retourne une connexion PDO unique (pattern Singleton).
 * PDO = PHP Data Objects : interface sécurisée pour MySQL.
 * Les requêtes préparées protègent contre les injections SQL.
 */
function getDB(): PDO
{
    // static = la variable est conservée entre les appels (connexion réutilisée)
    static $pdo = null;

    if ($pdo === null) {
        try {
            // DSN = Data Source Name : indique à PDO comment se connecter
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Exceptions sur erreur SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Résultats en tableau associatif
                PDO::ATTR_EMULATE_PREPARES   => false,                   // Vraies requêtes préparées (+ sûr)
            ];

            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        } catch (PDOException $e) {
            // On log l'erreur dans les fichiers serveur SANS l'afficher à l'utilisateur
            error_log('[AquaMobile DB] ' . $e->getMessage());
            die('Erreur de connexion à la base de données. Veuillez réessayer plus tard.');
        }
    }

    return $pdo;
}
