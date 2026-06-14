<?php
declare(strict_types=1);

require __DIR__ . '/../src/functions.php';
$config = require __DIR__ . '/../src/config.php';

$title = 'À propos — ' . $config['site']['name'];
$meta_description = 'Présentation du jardinier, valeurs, zone d’intervention, méthode.';
$current = 'apropos';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="page-head">
  <div class="container">
    <h1>À propos</h1>
    <p class="muted">Une approche simple : du soin, du bon sens, et des résultats.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="card">
        <h2>Qui suis-je ?</h2>
        <p>
          Jardinier paysagiste (profil fictif) spécialisé dans l’entretien et la remise au propre.
          Objectif : un jardin agréable et facile à maintenir.
        </p>
        <p class="muted">
          Zone : <?= e($config['site']['city']) ?>.
        </p>
      </div>

      <div class="card">
        <h2>Mes engagements</h2>
        <ul class="list">
          <li>Travail propre et finitions</li>
          <li>Respect des saisons (taille raisonnée)</li>
          <li>Conseils pratiques (arrosage, paillage, fréquence)</li>
          <li>Devis clair, sans surprise</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta">
      <div>
        <h2>Parlons de ton jardin</h2>
        <p class="muted">Décris tes besoins, on te propose une solution.</p>
      </div>
      <a class="btn" href="<?= e(base_url('contact.php')) ?>">Contact / Devis</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
