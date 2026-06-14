<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/functions.php';

$title = "Devis urgence — " . $config['site']['name'];
$meta_description = "Demande de devis : ville, téléphone, symptôme. Rappel rapide.";
$current = 'devis';

$success = false;
$errors = [];

$values = [
  'name' => '',
  'email' => '',
  'phone' => '',
  'city' => '',
  'service' => 'Dépannage urgent',
  'urgency' => 'Urgent',
  'message' => '',
  'website' => '',
];

if (is_post() && empty($_POST['csrf'])) {
  foreach (['city','phone','message'] as $k) {
    if (isset($_POST[$k])) $values[$k] = trim((string)$_POST[$k]);
  }
}

if (is_post() && !empty($_POST['csrf'])) {
  foreach ($values as $k => $_) $values[$k] = trim((string)($_POST[$k] ?? ''));

  if (!csrf_validate($config, $_POST['csrf'] ?? null)) $errors[] = "Token de sécurité invalide. Recharge la page et réessaie.";
  if ($values['website'] !== '') $errors[] = "Spam détecté.";

  if ($values['name'] === '' || mb_strlen($values['name']) < 2) $errors[] = "Nom : minimum 2 caractères.";
  if (!valid_email($values['email'])) $errors[] = "Email : format invalide.";
  if ($values['phone'] === '' || !valid_phone($values['phone'])) $errors[] = "Téléphone : requis.";
  if ($values['city'] === '' || mb_strlen($values['city']) < 2) $errors[] = "Ville : requise.";
  if ($values['message'] === '' || mb_strlen($values['message']) < 10) $errors[] = "Symptôme : minimum 10 caractères.";

  $allowedServices = ['Dépannage urgent','Mise en sécurité','Tableau électrique','Prise / câblage','Éclairage','Autre'];
  if (!in_array($values['service'], $allowedServices, true)) $errors[] = "Type invalide.";

  $allowedUrgency = ['Urgent','Très urgent (aujourd’hui)','Normal'];
  if (!in_array($values['urgency'], $allowedUrgency, true)) $errors[] = "Urgence invalide.";

  if (!$errors) {
    $ok = send_contact_mail($config, $values);
    if ($ok) {
      $success = true;
      $values = ['name'=>'','email'=>'','phone'=>'','city'=>'','service'=>'Dépannage urgent','urgency'=>'Urgent','message'=>'','website'=>''];
    } else {
      $errors[] = "Impossible d'envoyer pour le moment. Appelle directement.";
    }
  }
}

require __DIR__ . '/../src/partials/header.php';
?>

<section class="section">
  <div class="container" style="max-width:860px">
    <h1>Devis / rappel urgence</h1>
    <p class="lead">Tu décris la panne. On te rappelle pour confirmer le diagnostic et le créneau.</p>

    <?php if ($success): ?>
      <div class="alert alert--success" style="margin-top:14px">
        <strong>Demande envoyée.</strong> On te recontacte au plus vite.
      </div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="alert alert--danger" style="margin-top:14px">
        <strong>À corriger :</strong>
        <ul>
          <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="card" style="margin-top:14px">
      <form class="form" method="post" action="<?= e(url($config,'devis.php')) ?>" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token($config)) ?>">
        <input class="hp" type="text" name="website" value="<?= e($values['website']) ?>" autocomplete="off" tabindex="-1" aria-hidden="true">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px">
          <div class="field">
            <label for="name">Nom *</label>
            <input id="name" name="name" type="text" required value="<?= e($values['name']) ?>" placeholder="Jean Dupont">
          </div>
          <div class="field">
            <label for="city">Ville *</label>
            <input id="city" name="city" type="text" required value="<?= e($values['city']) ?>" placeholder="<?= e($config['site']['city']) ?>">
          </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px">
          <div class="field">
            <label for="email">Email *</label>
            <input id="email" name="email" type="email" required value="<?= e($values['email']) ?>" placeholder="email@exemple.fr">
          </div>
          <div class="field">
            <label for="phone">Téléphone *</label>
            <input id="phone" name="phone" type="tel" required value="<?= e($values['phone']) ?>" placeholder="06 00 00 00 00">
          </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px">
          <div class="field">
            <label for="service">Type</label>
            <select id="service" name="service">
              <?php foreach (['Dépannage urgent','Mise en sécurité','Tableau électrique','Prise / câblage','Éclairage','Autre'] as $opt): ?>
                <option <?= $values['service']===$opt?'selected':'' ?>><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="urgency">Urgence</label>
            <select id="urgency" name="urgency">
              <?php foreach (['Urgent','Très urgent (aujourd’hui)','Normal'] as $opt): ?>
                <option <?= $values['urgency']===$opt?'selected':'' ?>><?= e($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="message">Symptôme *</label>
          <textarea id="message" name="message" rows="6" required placeholder="Ex : ça disjoncte quand j’allume la cuisine…"><?= e($values['message']) ?></textarea>
        </div>

        <button class="btn btn--blue w-100" type="submit">Envoyer</button>
        <p class="muted micro" style="margin:10px 0 0">Urgence : <a href="tel:<?= e($config['site']['phone_tel']) ?>"><?= e($config['site']['phone_display']) ?></a></p>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
