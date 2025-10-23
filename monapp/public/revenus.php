<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/check_abonnement.php';

protectPage();

$userId = $_SESSION['user']['id'];
$CAParMois = getCAParMois($pdo, $userId);
$tauxUrssaf = getTauxUrssaf($pdo, $userId);
require_once __DIR__ . '/../src/includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">CA mensuels</h2>

    <?php if (!empty($CAParMois)): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Mois</th>
                                <th>CA totaux (€)</th>
                                <th>Montant URSSAF (<?php echo ($tauxUrssaf * 100) . ' %'; ?>)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($CAParMois as $mois): 
                                $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::LONG, \IntlDateFormatter::NONE);
                                $formatter->setPattern('LLLL yyyy');


                                $total = floatval($mois['total']);
                                $urssaf = $total * $tauxUrssaf;
                            ?>
                                <tr>
                                    <td><?= ucfirst($formatter->format(strtotime($mois['mois'] . '-01'))) ?></td>
                                    <td><?= number_format($total, 2, ',', ' ') ?> €</td>
                                    <td><?= number_format($urssaf, 2, ',', ' ') ?> €</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <p class="text-center text-muted">Aucun revenu enregistré.</p>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">← Retour au tableau de bord</a>
    </div>
</div>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
