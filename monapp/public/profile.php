<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/header.php';
require_once __DIR__ . '/../src/includes/check_abonnement.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];
$editMode = isset($_GET['edit']) && $_GET['edit'] == 1;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? $user['nom'];
    $prenom = $_POST['prenom'] ?? $user['prenom'];
    $telephone = $_POST['telephone'] ?? $user['telephone'];
    $adresse = $_POST['adresse'] ?? $user['adresse'];
    $siret = $_POST['siret'] ?? $user['siret'];
    $ville = $_POST['ville'] ?? $user['ville'];
    $postal = $_POST['postal'] ?? $user['postal'];
    $activite = $_POST['type_activite'] ?? $user['type_activite'];
    $avec_impot = isset($_POST['avec_impot']) && $_POST['avec_impot'] == '1' ? 1 : 0;

    $urssafTaux = [
    'Autres prestations de services et activités libérales (BNC)' => 0.246,
    'Prestations de services commerciales ou artisanales (BIC)' => 0.212,
    'Vente de marchandises (BIC)' => 0.123,
    'Activités libérales réglementées à la CIPAV (BNC)' => 0.232,
    ];

    $impotTaux = [
    'Autres prestations de services et activités libérales (BNC)' => 0,
    'Prestations de services commerciales ou artisanales (BIC)' => 0,
    'Vente de marchandises (BIC)' => 0,
    'Activités libérales réglementées à la CIPAV (BNC)' => 0,
    ];

    $taux_urssaf = $urssafTaux[$activite] ?? NULL;

    if ($avec_impot && isset($impotTaux[$activite])) {
       
    }

    $stmt = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, telephone = ?, adresse = ?, siret = ?, ville = ?, postal = ?, type_activite = ?, taux_urssaf = ?, avec_impot = ? WHERE id = ?");
    try {
        $stmt->execute([$nom, $prenom, $telephone, $adresse, $siret, $ville, $postal, $activite, $taux_urssaf, $avec_impot, $user['id']]);

        // Mise à jour de la session
        $_SESSION['user'] = array_merge($_SESSION['user'], [
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'adresse' => $adresse,
            'ville' => $ville,
            'siret' => $siret,
            'postal' => $postal,
            'type_activite' => $activite,
            'taux_urssaf' => $taux_urssaf,
            'avec_impot' => $avec_impot,
        ]);

        $_SESSION['success'] = "Profil mis à jour avec succès.";
        header('Location: profile.php');
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="text-center mb-4">Mon profil</h2>

                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <?php if ($editMode): ?>
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" id="nom" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>" required />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" id="prenom" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']) ?>" required />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telephone" class="form-label">Téléphone</label>
                                    <input type="text" id="telephone" name="telephone" class="form-control" value="<?= htmlspecialchars($user['telephone']) ?>" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="adresse" class="form-label">Adresse</label>
                                    <input type="text" id="adresse" name="adresse" class="form-control" value="<?= htmlspecialchars($user['adresse']) ?>" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ville" class="form-label">Ville</label>
                                    <input type="text" id="ville" name="ville" class="form-control" value="<?= htmlspecialchars($user['ville']) ?>" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="postal" class="form-label">Code Postal</label>
                                    <input type="text" id="postal" name="postal" class="form-control" value="<?= htmlspecialchars($user['postal']) ?>" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="siret" class="form-label">Siret</label>
                                    <input type="text" id="siret" name="siret" class="form-control" value="<?= htmlspecialchars($user['siret']) ?>" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="type_activite" class="form-label">Type d'activité</label>
                                    <select name="type_activite" id="type_activite" class="form-select" required>
                                        <option value="">-- Sélectionnez --</option>

                                        <option value="Autres prestations de services et activités libérales (BNC)" <?= ($user['type_activite'] ==  'Autres prestations de services et activités libérales (BNC)') ? 'selected' : '' ?>>Autres prestations de services et activités libérales (BNC)</option>
                                        <option value="Prestations de services commerciales ou artisanales (BIC)" <?= ($user['type_activite'] == 'Prestations de services commerciales ou artisanales (BIC)') ? 'selected' : '' ?>>Prestations de services commerciales ou artisanales (BIC)</option>
                                        <option value="Vente de marchandises (BIC)" <?= ($user['type_activite'] == 'Vente de marchandises (BIC)') ? 'selected' : '' ?>>Vente de marchandises (BIC)</option>
                                        <option value="Activités libérales réglementées à la CIPAV (BNC)" <?= ($user['type_activite'] == 'Activités libérales réglementées à la CIPAV (BNC)') ? 'selected' : '' ?>>Activités libérales réglementées à la CIPAV (BNC)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3 d-flex align-items-center">
                                    <input type="checkbox" id="avec_impot" name="avec_impot" value="1" <?= ($user['avec_impot'] ?? 0) == 1 ? 'checked' : '' ?>>
                                    <label for="avec_impot" class="ms-2 mb-0">Avec prélèvement libératoire de l'impôt sur le revenu</label>
                                </div><!-- mettre une case à cocher pour le prelevement de l'impot -->
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                <a href="profile.php" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="mb-3"><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></div>
                        <div class="mb-3"><strong>Prénom :</strong> <?= htmlspecialchars($user['prenom']) ?></div>
                        <div class="mb-3"><strong>Téléphone :</strong> <?= htmlspecialchars($user['telephone']) ?></div>
                        <div class="mb-3"><strong>Adresse :</strong> <?= htmlspecialchars($user['adresse']) ?></div>
                        <div class="mb-3"><strong>Ville :</strong> <?= htmlspecialchars($user['ville']) ?></div>
                        <div class="mb-3"><strong>Code Postal :</strong> <?= htmlspecialchars($user['postal']) ?></div>
                        <div class="mb-3"><strong>Siret :</strong> <?= htmlspecialchars($user['siret']) ?></div>
                        <div class="mb-3"><strong>Type activité :</strong> <?= htmlspecialchars($user['type_activite']) ?></div>
                        <div class="mb-3"><strong>Taux URSSAF :</strong> <?= isset($user['taux_urssaf']) ? (floatval($user['taux_urssaf']) * 100) . ' %' : 'Non défini' ?></div>

                        <div class="text-end">
                            <a href="profile.php?edit=1" class="btn btn-primary">Modifier</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
