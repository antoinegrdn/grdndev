<?php
/**
 * admin/login.php — Page de connexion administrateur
 */

session_start();

// Déjà connecté → dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password =       $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez renseigner votre email et votre mot de passe.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } else {
        try {
            $pdo  = getPDO();
            $stmt = $pdo->prepare(
                'SELECT id, name, password FROM admins WHERE email = :email LIMIT 1'
            );
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Connexion réussie
                session_regenerate_id(true);
                $_SESSION['admin_id']   = (int) $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                header('Location: dashboard.php');
                exit;
            } else {
                // Même message pour email inexistant ou mauvais mot de passe (sécurité)
                $error = 'Email ou mot de passe incorrect.';
            }
        } catch (PDOException $e) {
            error_log('[MecaMobile] login error: ' . $e->getMessage());
            $error = 'Erreur serveur. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion — MecaMobile Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body class="admin-login-body">

  <div class="admin-login-card">

    <!-- Logo -->
    <div class="text-center mb-4">
      <i class="bi bi-wrench-adjustable-circle-fill text-danger" style="font-size:2.8rem"></i>
      <h1 class="fs-3 fw-bold text-white mt-2 mb-0">
        Meca<span class="text-danger">Mobile</span>
      </h1>
      <p class="text-white-50 small mb-0">Espace administrateur</p>
    </div>

    <!-- Message d'erreur -->
    <?php if ($error): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3" role="alert">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="POST" action="" autocomplete="on">

      <div class="mb-3">
        <label for="email" class="form-label text-white-50 small fw-semibold">
          <i class="bi bi-envelope me-1"></i>Email
        </label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control form-control-dark"
          placeholder="admin@mecamobile.fr"
          required
          autocomplete="email"
          value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
        />
      </div>

      <div class="mb-4">
        <label for="password" class="form-label text-white-50 small fw-semibold">
          <i class="bi bi-lock me-1"></i>Mot de passe
        </label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control form-control-dark"
          placeholder="••••••••"
          required
          autocomplete="current-password"
        />
      </div>

      <button type="submit" class="btn btn-danger btn-rounded w-100 fw-bold py-2">
        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
      </button>

    </form>

    <!-- Retour site -->
    <div class="text-center mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.08)">
      <a href="../index.php" class="text-white-50 small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Retour au site
      </a>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
