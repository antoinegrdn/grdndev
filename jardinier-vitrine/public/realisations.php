<?php
declare(strict_types=1);

require __DIR__ . '/../src/functions.php';
$config = require __DIR__ . '/../src/config.php';

$title = 'Réalisations — ' . $config['site']['name'];
$meta_description = 'Avant/après et exemples : taille, remise au propre, tonte, création de massifs.';
$current = 'realisations';

$items = [
  [
    'title' => 'Taille de haies + finitions',
    'desc'  => 'Réduction, mise d’équerre, nettoyage complet.',
    'img'   => 'assets/img/real-1.jpg',
  ],
  [
    'title' => 'Remise au propre terrain',
    'desc'  => 'Débroussaillage + évacuation déchets verts.',
    'img'   => 'assets/img/real-2.jpg',
  ],
  [
    'title' => 'Création massif méditerranéen',
    'desc'  => 'Plantations + paillage + harmonisation.',
    'img'   => 'assets/img/real-3.jpg',
  ],
];

require __DIR__ . '/../src/partials/header.php';
?>

<section class="page-head">
  <div class="container">
    <h1>Réalisations</h1>
    <p class="muted">Quelques exemples de chantiers (images placeholder).</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <?php foreach ($items as $it): ?>
        <article class="work">
          <div class="work-media">
            <img src="<?= e(base_url($it['img'])) ?>" alt="<?= e($it['title']) ?>" loading="lazy">
          </div>
          <h2 class="work-title"><?= e($it['title']) ?></h2>
          <p class="muted"><?= e($it['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
