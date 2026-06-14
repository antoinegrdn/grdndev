<?php
/**
 * Page de connexion administrateur.
 * Vérifie l'email et le mot de passe, puis crée une session sécurisée.
 */

// Démarrer la session avec des options de sécurité
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => false,   // Mettre true en production avec HTTPS
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

// Si déjà connecté → aller directement au dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../config/database.php';

$error = '';

// ---- Traitement du formulaire de connexion ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer et nettoyer les données du formulaire
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation côté serveur
    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } else {

        // Recherche de l'admin par email (requête préparée = protection injection SQL)
        $db   = getDB();
        $stmt = $db->prepare('SELECT id, email, password, name FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        // password_verify() compare le mot de passe saisi avec le hash stocké en BDD
        if ($admin && password_verify($password, $admin['password'])) {

            // Connexion réussie

            // Régénérer l'ID de session pour prévenir la fixation de session (attaque CSRF)
            session_regenerate_id(true);

            // Stocker les infos de l'admin dans la session
            $_SESSION['admin_id']    = $admin['id'];
            $_SESSION['admin_name']  = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            // Rediriger vers le tableau de bord
            header('Location: dashboard.php');
            exit;

        } else {
            // Message volontairement vague pour ne pas indiquer si l'email existe
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMobile — Connexion Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d3a6e 0%, #1565c0 50%, #0d6efd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
            max-width: 440px;
            width: 100%;
        }
        .login-logo-wrap {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>
    <div class="container px-3">
        <div class="login-card card border-0 mx-auto">
            <div class="card-body p-4 p-md-5">

                <!-- Logo et titre -->
                <div class="text-center mb-4">
                    <div class="login-logo-wrap">
                        <i class="bi bi-droplet-fill fs-2 text-white"></i>
                    </div>
                    <h1 class="h3 fw-bold mb-1">AquaMobile</h1>
                    <p class="text-muted mb-0">Espace administrateur</p>
                </div>

                <!-- Message d'erreur -->
                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Formulaire de connexion -->
                <form method="POST" action="" novalidate>

                    <!-- Champ Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-envelope text-muted"></i>
                            </span>
                            <input
                                type="email"
                                class="form-control border-start-0 ps-0"
                                id="email"
                                name="email"
                                placeholder="admin@aquamobile.fr"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <!-- Champ Mot de passe -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input
                                type="password"
                                class="form-control border-start-0 ps-0"
                                id="password"
                                name="password"
                                placeholder="••••••••"
                                required
                            >
                        </div>
                    </div>

                    <!-- Bouton connexion -->
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-semibold fs-6">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                    </button>
                </form>

                <!-- Retour au site -->
                <div class="text-center mt-4">
                    <a href="../index.php" class="text-muted text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i>Retour au site
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
