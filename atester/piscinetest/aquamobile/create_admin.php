<?php
/**
 * Script de création du compte administrateur.
 *
 * Accès : http://localhost/aquamobile/create_admin.php
 *
 * IMPORTANT : Supprimez ou protégez ce fichier après utilisation.
 * Il ne doit pas rester accessible en production.
 */

// Sécurité minimale : accès uniquement depuis localhost
$allowedIps = ['127.0.0.1', '::1', 'localhost'];
$clientIp   = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($clientIp, $allowedIps, true)) {
    http_response_code(403);
    die('Accès refusé. Ce script ne peut être exécuté qu\'en local.');
}

require_once 'config/database.php';

$message = '';
$type    = '';

// ---- Traitement du formulaire ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    // Validations
    if (empty($name) || empty($email) || empty($password)) {
        $message = 'Tous les champs sont obligatoires.';
        $type    = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'L\'adresse email n\'est pas valide.';
        $type    = 'danger';
    } elseif (strlen($password) < 8) {
        $message = 'Le mot de passe doit contenir au moins 8 caractères.';
        $type    = 'danger';
    } elseif ($password !== $confirm) {
        $message = 'Les mots de passe ne correspondent pas.';
        $type    = 'danger';
    } else {
        try {
            $db = getDB();

            // Vérifier si l'email est déjà utilisé
            $check = $db->prepare('SELECT id FROM admins WHERE email = ? LIMIT 1');
            $check->execute([$email]);

            if ($check->fetch()) {
                $message = 'Cet email est déjà utilisé par un administrateur.';
                $type    = 'warning';
            } else {
                // Hasher le mot de passe avec bcrypt (coût 12)
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

                // Insérer l'admin
                $stmt = $db->prepare('INSERT INTO admins (name, email, password) VALUES (?, ?, ?)');
                $stmt->execute([$name, $email, $hash]);

                $message = sprintf(
                    'Compte administrateur créé ! Email : %s — Vous pouvez maintenant vous connecter.',
                    htmlspecialchars($email)
                );
                $type = 'success';
            }

        } catch (Exception $e) {
            error_log('[AquaMobile] create_admin: ' . $e->getMessage());
            $message = 'Erreur lors de la création du compte. Vérifiez les logs.';
            $type    = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMobile — Créer un administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d3a6e, #0d6efd);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card { border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); max-width: 480px; width: 100%; }
    </style>
</head>
<body>
<div class="container px-3">
    <div class="card mx-auto">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 p-3 mb-3"
                     style="width:60px;height:60px;">
                    <i class="bi bi-person-plus-fill fs-3"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Créer un administrateur</h1>
                <p class="text-muted small mb-0">
                    Utilisez ce formulaire une seule fois, puis supprimez ce fichier.
                </p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?= $type ?> d-flex gap-2 rounded-3 mb-4" role="alert">
                    <i class="bi bi-<?= $type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?> flex-shrink-0 mt-1"></i>
                    <span><?= $message ?></span>
                </div>
            <?php endif; ?>

            <?php if ($type !== 'success'): ?>
                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom affiché</label>
                        <input type="text" class="form-control" name="name"
                               placeholder="Admin AquaMobile"
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" name="email"
                               placeholder="admin@aquamobile.fr"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mot de passe <small class="text-muted">(min. 8 caractères)</small></label>
                        <input type="password" class="form-control" name="password"
                               placeholder="••••••••" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                        <input type="password" class="form-control" name="confirm"
                               placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-person-check me-2"></i>Créer le compte
                    </button>

                </form>
            <?php else: ?>
                <div class="text-center mt-2">
                    <a href="admin/login.php" class="btn btn-success rounded-pill px-5 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                    </a>
                    <p class="text-danger small mt-4">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        <strong>Pensez à supprimer ce fichier</strong> (<code>create_admin.php</code>)
                        ou à le renommer pour sécuriser votre installation.
                    </p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>
