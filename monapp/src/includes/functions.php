<?php
// Affiche toutes les erreurs (utile en dev)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Vérifie si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

// Protège une page en redirigeant vers login.php si non connecté
function protectPage() {
    if (!isLoggedIn()) {
        header('Location: ../public/login.php');
        exit();
    }
}

// Vérifie si un utilisateur est abonné (exemple avec statut 'actif' dans la table abonnements)
function isSubscribed($user_id, $pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM abonnements WHERE id_user = ? AND statut = 'actif'");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn() > 0;
}

// Génère un token aléatoire (ex : pour réinitialisation mot de passe)
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Nettoie une chaîne pour éviter les injections XSS
function cleanInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Exemple : formatte un montant en euros
function formatPrice($amount) {
    return number_format($amount, 2, ',', ' ') . ' €';
}


/**
 * Récupère le total des revenus pour un utilisateur donné
 */
function getTotalCA(PDO $pdo, int $userId): float
{
    $sql = "SELECT SUM(montant) FROM factures WHERE id_user = ? AND payee = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $total = $stmt->fetchColumn();

    return $total ? (float)$total : 0.0;
}


/*function getTotalRevenus(PDO $pdo, int $userId): float {
    $stmt = $pdo->prepare("SELECT SUM(montant) FROM factures WHERE id_user = ?");
    $stmt->execute([$userId]);
    return (float) $stmt->fetchColumn() ?: 0;
}*/

function getTotalCATab(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("SELECT SUM(montant) AS total FROM factures WHERE id_user = ? AND payee = 1");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/*function getTotalRevenusTab(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("SELECT SUM(montant) FROM factures WHERE id_user = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}*/

/**
 * Récupère les revenus du mois en cours pour un utilisateur
 */
function getCAMois(PDO $pdo, int $userId): float {
    $stmt = $pdo->prepare("
        SELECT SUM(montant) AS total
        FROM factures
        WHERE id_user = :user_id
          AND payee = 1
          AND date_facture BETWEEN :debut AND :fin
    ");

    $stmt->execute([
        'user_id' => $userId,
        'debut' => date('Y-m-01'),
        'fin' => date('Y-m-t')
    ]);

    return (float) $stmt->fetchColumn() ?: 0;
}

function getCAParMois($pdo, $userId) {
    $sql = "SELECT 
                DATE_FORMAT(date_facture, '%Y-%m') AS mois,
                SUM(montant) AS total
            FROM factures
            WHERE id_user = :user_id
            GROUP BY mois
            ORDER BY mois DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Calcul URSSAF (en fonction du taux stocké en base)
function calculUrssaf($montant, $id_user, $pdo) {
    $stmt = $pdo->prepare('SELECT taux_urssaf FROM users WHERE id = ?');
    $stmt->execute([$id_user]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $taux = $result['taux_urssaf'];
        return $montant * $taux;
    } else {
        return 0; // ou autre gestion d'erreur
    }
}

// Calcul du net sans impôt (CA moins URSSAF)
function calculNetSansImpot($total, $id_user, $pdo) {
    // Récupérer le montant des cotisations URSSAF
    $urssaf = calculUrssaf($total, $id_user, $pdo);

    // Calculer le net avant impôt
    $net = $total - $urssaf;

    // Pour éviter un net négatif si taux URSSAF trop élevé (optionnel)
    if ($net < 0) {
        $net = 0;
    }

    return $net;
}





/*function getRevenusMois(PDO $pdo, int $userId): float {
    $debutMois = date('Y-m-01');
    $finMois = date('Y-m-t');

    $stmt = $pdo->prepare("
        SELECT montant, date_facture
        FROM revenus
        WHERE id_user = :user_id
        AND date_facture BETWEEN :debut AND :fin
    ");
    $stmt->execute([
        'user_id' => $userId,
        'debut' => $debutMois,
        'fin' => $finMois
    ]);
    $revenus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    foreach ($revenus as $r) {
        // On nettoie montant au cas où (ex: "1 230,00 €" -> "1230.00")
        $montant = str_replace([' ', '€'], ['', ''], $r['montant']);
        $montant = str_replace(',', '.', $montant);
        $total += floatval($montant);
    }

    return $total;
}*/



/**
 * Récupère les 5 derniers revenus pour un utilisateur
 */
function getCARecents(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("SELECT * FROM factures WHERE id_user = ? ORDER BY date_facture DESC LIMIT 5");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCA(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("SELECT * FROM revenus WHERE id_user = ? ORDER BY date_facture DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // Toujours un tableau, même vide
}

/**
 * Récupère le statut d'abonnement de l'utilisateur
 */
function getStatutAbonnement(PDO $pdo, int $userId): string {
    $stmt = $pdo->prepare("SELECT statut FROM abonnements WHERE id_user = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$userId]);
    $abo = $stmt->fetch();
    return $abo['statut'] ?? 'non_abonné';
}

/**
 * Génère le message d'abonnement en fonction du statut
 */
function renderMessageAbonnement(string $statut): string {
    switch ($statut) {
        case 'active':
            return '<div class="alert alert-success">Abonnement actif ✅</div>';
        case 'en_cours_vers_annulation':
            return '<div class="alert alert-warning">Abonnement actif, résiliation prévue à la fin du mois.</div>';
        default:
            return '<div class="alert alert-danger">Aucun abonnement actif ❌</div>';
    }
}


function formatDateFr(?string $date): string {
    if (!$date) return 'Date inconnue';
    $timestamp = strtotime($date);
    if (!$timestamp) return 'Date invalide';
    return date('d/m/Y', $timestamp);
}

function getFacturesByUser(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("SELECT * FROM factures WHERE id_user = ? ORDER BY date_facture DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTauxUrssaf($pdo, $userId) {
    $sql = "SELECT taux_urssaf FROM users WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $userId]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? floatval($result['taux_urssaf']) : 0.22; // Valeur par défaut : 22%
}

function calculImpotTotalAvecLibera(float $net, string $typeActivite, bool $avecPrelevementLibera): float {
    if ($net <= 0) {
        return 0;
    }

    switch ($typeActivite) {
        case 'Autres prestations de services et activités libérales (BNC)':
            $abattement = 0.34;
            break;
        case 'Prestations de services commerciales ou artisanales (BIC)':
            $abattement = 0.50;
            break;
        case 'Activités libérales réglementées à la CIPAV (BNC)':
            $abattement = 0.34;
            break;
        default:
            $abattement = 0.50;
            break;
    }

    $revenuImposable = $net * (1 - $abattement);

    $impot = 0;
    if ($revenuImposable <= 11497) {
        $impot = 0;
    } elseif ($revenuImposable <= 29315) {
        $impot = ($revenuImposable - 11497) * 0.11;
    } elseif ($revenuImposable <= 83823) {
        $impot = (29315 - 11497) * 0.11
               + ($revenuImposable - 29315) * 0.30;
    } elseif ($revenuImposable <= 180294) {
        $impot = (29315 - 11497) * 0.11
               + (83823 - 29315) * 0.30
               + ($revenuImposable - 83823) * 0.41;
    } else {
        $impot = (29315 - 11497) * 0.11
               + (83823 - 29315) * 0.30
               + (180294 - 83823) * 0.41
               + ($revenuImposable - 180294) * 0.45;
    }

    return max(0, $impot);
}




?>