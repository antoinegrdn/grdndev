<?php
/**
 * config/database.php — Connexion PDO MySQL
 * Modifiez les constantes ci-dessous selon votre hébergeur.
 */

define('DB_HOST',    'localhost');
define('DB_NAME',    'mecamobile');
define('DB_USER',    'root');      // À modifier
define('DB_PASS',    '');          // À modifier
define('DB_CHARSET', 'utf8mb4');

/**
 * Retourne une instance PDO unique (singleton).
 * Lance une erreur 503 propre si la connexion échoue.
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('[MecaMobile] Connexion DB échouée : ' . $e->getMessage());
            http_response_code(503);
            die('Service temporairement indisponible. Veuillez réessayer plus tard.');
        }
    }

    return $pdo;
}
