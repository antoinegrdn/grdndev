<?php
declare(strict_types=1);

require __DIR__ . '/../src/functions.php';
$config = require __DIR__ . '/../src/config.php';

$title = 'Services — ' . $config['site']['name'];
$meta_description = 'Services de jardinage : entretien, tonte, taille, débroussaillage, création, plantations.';
$current = 'services';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="page-head">
  <div class="container">
    <h1>Services</h1>
    <p class="muted">Prestations claires, résultat net, conseils inclus.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="card">
        <h2>Entretien & tonte</h2>
        <ul class="list">
          <li>Tonte, bordures, ramassage</li>
          <li>Scarification (selon saison)</li>
          <li>Désherbage manuel / raisonné</li>
        </ul>
      </div>

      <div class="card">
        <h2>Taille & mise en forme</h2>
        <ul class="list">
          <li>Taille de haies (laurier, cyprès…)</li>
          <li>Taille d’arbustes / rosiers</li>
          <li>Élagage léger (hors gros sujets)</li>
        </ul>
      </div>

      <div class="card">
        <h2>Débroussaillage</h2>
        <ul class="list">
          <li>Remise au propre terrains et talus</li>
          <li>Évacuation des déchets verts</li>
          <li>Prévention avant saison sèche</li>
        </ul>
      </div>

      <div class="card">
        <h2>Création & plantations</h2>
        <ul class="list">
          <li>Massifs, paillage, plantations</li>
          <li>Arrosage simple / conseils</li>
          <li>Harmonisation esthétique</li>
        </ul>
      </div>
    </div>

    <div class="notice">
      <strong>Note portfolio :</strong> ce site est une démonstration. Les contenus et l’entreprise sont fictifs.
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta">
      <div>
        <h2>Tu veux une estimation rapide ?</h2>
        <p class="muted">Décris la surface et l’état du jardin, on te répond avec un ordre d’idée.</p>
      </div>
      <a class="btn" href="<?= e(base_url('contact.php')) ?>">Demander un devis</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
