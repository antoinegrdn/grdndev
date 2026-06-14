<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/functions.php';

$title = "Réalisations — " . $config['site']['name'];
$meta_description = "Exemples d'interventions d'urgence : disjonction, tableau, prise, éclairage.";
$current = 'realisations';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h1>Réalisations</h1>
    <p class="lead">Remplace ces exemples par tes photos + une description courte (avant/après).</p>

    <div class="grid3" style="margin-top:14px">
      <div class="tile"><h3>Disjonction répétée</h3><p>Isolement du circuit + réparation + tests.</p></div>
      <div class="tile"><h3>Prise qui chauffe</h3><p>Remplacement + contrôle protections.</p></div>
      <div class="tile"><h3>Tableau ancien</h3><p>Mise à niveau + repérage + finitions.</p></div>
    </div>

    <div class="cta">
      <div>
        <div style="font-weight:950; font-size:1.15rem">Tu as le même problème ?</div>
        <div class="muted">Appelle ou demande un devis rapide.</div>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap">
        <a class="btn btn--hot" href="tel:<?= e($config['site']['phone_tel']) ?>">Appeler</a>
        <a class="btn btn--blue" href="<?= e(url($config,'devis.php')) ?>">Devis</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
