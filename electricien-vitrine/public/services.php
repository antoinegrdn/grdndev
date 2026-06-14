<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/functions.php';

$title = "Pannes & services — " . $config['site']['name'];
$meta_description = "Pannes électriques : disjonction, court-circuit, prise qui chauffe, tableau, éclairage. Intervention " . $config['site']['hours'] . ".";
$current = 'services';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="section">
  <div class="container">
    <h1>Pannes & services</h1>
    <p class="lead">Une approche simple : mise en sécurité → diagnostic → réparation → tests.</p>

    <div class="grid3" style="margin-top:14px">
      <div class="tile"><h3>Disjonction</h3><p>On isole la cause, on sécurise, on rétablit.</p></div>
      <div class="tile"><h3>Court-circuit</h3><p>Diagnostic ciblé, correction, vérification.</p></div>
      <div class="tile"><h3>Prise / câble chaud</h3><p>Contrôle serrage/section, protections, remplacement.</p></div>
      <div class="tile"><h3>Tableau électrique</h3><p>Protections adaptées, repérage, mise à niveau.</p></div>
      <div class="tile"><h3>Éclairage</h3><p>Va-et-vient, LED, pannes intermittentes.</p></div>
      <div class="tile"><h3>Mise en sécurité</h3><p>Suppression du risque immédiat en priorité.</p></div>
    </div>

    <div class="cta">
      <div>
        <div style="font-weight:950; font-size:1.15rem">Urgence maintenant ?</div>
        <div class="muted">Appel direct : <?= e($config['site']['phone_display']) ?></div>
      </div>
      <a class="btn btn--hot" href="tel:<?= e($config['site']['phone_tel']) ?>">Appeler</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
