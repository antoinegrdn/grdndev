<?php
declare(strict_types=1);

require __DIR__ . '/../src/functions.php';
$config = require __DIR__ . '/../src/config.php';

$title = 'Devis — ' . $config['site']['name'];
$meta_description = 'Demande de devis jardinage : décris la surface, la ville, tes besoins.';
$current = 'contact';

$success = false;
$errors = [];
$values = [
  'name' => '',
  'email' => '',
  'phone' => '',
  'city' => '',
  'message' => '',
  'website' => '', // honeypot anti-spam (doit rester vide)
];

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (is_post()) {
  foreach ($values as $k => $_) {
    $values[$k] = trim((string)($_POST[$k] ?? ''));
  }

  // 1) CSRF
  if (!csrf_validate($_POST['csrf'] ?? null)) {
    $errors[] = "Token de sécurité invalide. Recharge la page et réessaie.";
  }

  // 2) Consentement RGPD (serveur)
  if (empty($_POST['consent'])) {
    $errors[] = "Merci de confirmer l’acceptation de la politique de confidentialité.";
  }

  // 3) Honeypot
  if ($values['website'] !== '') {
    $errors[] = "Soumission détectée comme spam.";
  }

  // 4) Validation des champs
  if ($values['name'] === '' || mb_strlen($values['name']) < 2) {
    $errors[] = "Nom : minimum 2 caractères.";
  }
  if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email invalide.";
  }
  if ($values['message'] === '' || mb_strlen($values['message']) < 10) {
    $errors[] = "Message : minimum 10 caractères.";
  }

  // 5) Enregistrement
  if (!$errors) {
    $payload = [
      'name' => $values['name'],
      'email' => $values['email'],
      'phone' => $values['phone'],
      'city' => $values['city'],
      'message' => $values['message'],

      // Recommandé : ne pas stocker IP/UA si tu n’en as pas besoin (RGPD minimal)
      // 'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
      // 'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
    ];

    $ok = save_message($config['contact']['storage_dir'], $payload);
    $success = $ok;

    if ($ok) {
      // reset champs
      foreach ($values as $k => $_) {
        $values[$k] = '';
      }

      // régénère CSRF pour éviter resoumission
      $_SESSION['csrf'] = bin2hex(random_bytes(32));
    } else {
      $errors[] = "Impossible d’enregistrer le message. Vérifie les permissions serveur.";
    }
  }
}

require __DIR__ . '/../src/partials/header.php';
?>

<section class="page-head">
  <div class="container">
    <h1>Demande de devis</h1>
    <p class="muted">Réponse rapide (projet fictif). Donne un maximum de détails.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <?php if ($success): ?>
      <div class="alert success">
        Message envoyé. Merci, nous revenons vers vous rapidement.
      </div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="alert error">
        <strong>Erreur(s) :</strong>
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="grid-2">
      <form class="card" method="post" action="">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label>
          Nom *
          <input type="text" name="name" value="<?= e($values['name']) ?>" required minlength="2" autocomplete="name">
        </label>

        <label>
          Email *
          <input type="email" name="email" value="<?= e($values['email']) ?>" required autocomplete="email">
        </label>

        <label>
          Téléphone
          <input type="text" name="phone" value="<?= e($values['phone']) ?>" autocomplete="tel">
        </label>

        <label>
          Ville
          <input type="text" name="city" value="<?= e($values['city']) ?>" autocomplete="address-level2">
        </label>

        <label>
          Message *
          <textarea name="message" rows="6" required minlength="10"><?= e($values['message']) ?></textarea>
        </label>

        <!-- Honeypot anti-spam : champ caché -->
        <div class="hp">
          <label>Website
            <input type="text" name="website" value="<?= e($values['website']) ?>" tabindex="-1" autocomplete="off">
          </label>
        </div>

        <label class="consent">
          <input type="checkbox" name="consent" required>
          <span>
            J’accepte que mes données soient utilisées pour me recontacter conformément à la
            <a href="<?= base_url('politique-confidentialite.php') ?>" target="_blank" rel="noopener">
              politique de confidentialité
            </a>.
          </span>
        </label>

        <button class="btn" type="submit">Envoyer</button>
        <p class="muted small">* Champs obligatoires</p>
      </form>

      <aside class="card">
        <h2>Infos</h2>
        <p class="muted">
          <?= e($config['site']['tagline']) ?><br>
          <?= e($config['site']['city']) ?>
        </p>

        <div class="info-list">
          <div><strong>Téléphone :</strong> <?= e($config['site']['phone']) ?></div>
          <div><strong>Email :</strong> <?= e($config['site']['email']) ?></div>
        </div>

        <hr class="sep">

        <h3>Pour un devis précis</h3>
        <ul class="list">
          <li>Surface approximative (m²)</li>
          <li>État actuel (photos si possible)</li>
          <li>Accès (parking, escaliers…)</li>
          <li>Fréquence souhaitée</li>
        </ul>
      </aside>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
