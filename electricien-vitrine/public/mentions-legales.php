<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/functions.php';

$title = "Mentions légales — " . $config['site']['name'];
$meta_description = "Mentions légales du site " . $config['site']['name'] . ".";
$current = '';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="section">
  <div class="container narrow">
    <div class="section__head">
      <h1>Mentions légales</h1>
      <p class="muted">Informations réglementaires du site.</p>
    </div>

    <div class="card">
      <h3>Éditeur</h3>
      <p class="muted">
        <?= e($config['site']['name']) ?><br>
        Adresse : <?= e($config['site']['address']) ?><br>
        SIRET : <?= e($config['site']['siret']) ?><br>
        Contact : <?= e($config['site']['email_to']) ?> — <?= e($config['site']['phone']) ?>
      </p>

      <h3>Hébergement</h3>
      <p class="muted">
        À compléter : nom de l’hébergeur, adresse, téléphone.
      </p>

      <h3>Responsabilité</h3>
      <p class="muted">
        Les informations de ce site sont fournies à titre indicatif et peuvent évoluer.
      </p>
    </div>

    <div class="banner" style="margin-top:16px">
      <div>
        <div class="banner__title">Besoin d’un dépannage ?</div>
        <div class="muted">Appelle ou fais une demande de devis.</div>
      </div>
      <div class="banner__actions">
        <a class="btn btn--primary" href="tel:<?= e($config['site']['phone']) ?>">Appeler</a>
        <a class="btn btn--ghost" href="<?= e(url($config,'devis.php')) ?>">Devis</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
