<?php
/**
 * install_admin.php — Script d'installation unique
 *
 * Crée le compte administrateur par défaut dans la base.
 * Lancez ce script UNE SEULE FOIS, puis SUPPRIMEZ-LE immédiatement.
 *
 * URL : http://localhost/mecamobile/install_admin.php
 */

// Sécurité minimale : accès local uniquement en dev
// En production, protégez ce fichier par IP ou supprimez-le.

require_once __DIR__ . '/config/database.php';

$admin_name  = 'Administrateur';
$admin_email = 'admin@mecamobile.fr';
$admin_pass  = 'admin123';

$hash = password_hash($admin_pass, PASSWORD_BCRYPT, ['cost' => 12]);

?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Installation — MecaMobile</title>
  <style>
    body { font-family: monospace; background: #111; color: #eee; padding: 2rem; }
    .box { max-width: 560px; margin: auto; background: #1e1e1e; border-radius: 10px; padding: 2rem; border: 1px solid #333; }
    h1   { color: #e63946; }
    .ok  { color: #4CAF50; }
    .err { color: #e63946; }
    .warn{ color: #FFC107; font-weight: bold; margin-top: 1.5rem; padding: 1rem; background: rgba(255,193,7,.1); border-radius: 6px; }
    a    { color: #e63946; }
    hr   { border-color: #333; margin: 1.5rem 0; }
  </style>
</head>
<body>
<div class="box">
  <h1>🔧 MecaMobile — Installation admin</h1>
  <hr>

<?php
try {
    $pdo = getPDO();

    // Vérifie si un admin existe déjà
    $check = $pdo->prepare('SELECT id FROM admins WHERE email = :email LIMIT 1');
    $check->execute([':email' => $admin_email]);

    if ($check->fetch()) {
        echo '<p class="err">⚠️ Un administrateur avec cet email existe déjà.<br>';
        echo 'Pas de modification effectuée.</p>';
    } else {
        $insert = $pdo->prepare(
            'INSERT INTO admins (name, email, password) VALUES (:name, :email, :password)'
        );
        $insert->execute([
            ':name'     => $admin_name,
            ':email'    => $admin_email,
            ':password' => $hash,
        ]);

        echo '<p class="ok">✅ Compte administrateur créé avec succès !</p>';
        echo '<table style="width:100%;border-collapse:collapse">';
        echo '<tr><td style="color:#888;padding:4px 0">Nom</td><td>' . htmlspecialchars($admin_name) . '</td></tr>';
        echo '<tr><td style="color:#888;padding:4px 0">Email</td><td>' . htmlspecialchars($admin_email) . '</td></tr>';
        echo '<tr><td style="color:#888;padding:4px 0">Mot de passe</td><td>' . htmlspecialchars($admin_pass) . '</td></tr>';
        echo '</table>';
        echo '<hr>';
        echo '<p><a href="admin/login.php">→ Accéder au back-office</a></p>';
    }

} catch (PDOException $e) {
    error_log('[MecaMobile] install_admin error: ' . $e->getMessage());
    echo '<p class="err">❌ Erreur base de données. Vérifiez config/database.php et que le schéma SQL a été importé.</p>';
}
?>

  <div class="warn">
    ⚠️ SUPPRIMEZ CE FICHIER MAINTENANT !<br>
    <small>rm install_admin.php — ou via votre gestionnaire de fichiers FTP.</small>
  </div>
</div>
</body>
</html>
