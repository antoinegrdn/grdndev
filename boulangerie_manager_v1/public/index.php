<?php
require_once __DIR__ . '/../src/helpers.php';
env_load();

$bakeryName = envv('BAKERY_NAME', 'Ma Boulangerie');
$tagline    = envv('BAKERY_TAGLINE', 'Pain, viennoiseries et pâtisseries artisanales.');
$address    = envv('BAKERY_ADDRESS', 'Adresse à renseigner');
$phone      = envv('BAKERY_PHONE', '00 00 00 00 00');
$hours      = envv('BAKERY_HOURS', "Lun–Sam : 6h30–19h30\nDim : 7h00–13h00");
$mapsLink   = envv('BAKERY_MAPS_LINK', '');

$menu = read_json('menu.json', [
  'today' => ['items' => ['Baguette tradition', 'Croissant pur beurre', 'Flan pâtissier']],
  'week'  => ['items' => ['Pain de campagne (mercredi)', 'Brioche (samedi)']],
]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($bakeryName) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <header class="py-5 border-bottom">
    <div class="container">
      <h1 class="display-5 fw-bold mb-2"><?= e($bakeryName) ?></h1>
      <p class="lead mb-0"><?= e($tagline) ?></p>
      <div class="mt-3 d-flex gap-2 flex-wrap">
        <a class="btn btn-primary" href="tel:<?= e($phone) ?>">Appeler</a>
        <?php if ($mapsLink): ?>
          <a class="btn btn-outline-primary" href="<?= e($mapsLink) ?>" target="_blank" rel="noopener">Itinéraire</a>
        <?php endif; ?>
        <a class="btn btn-outline-secondary" href="/admin/login.php">Espace admin</a>
      </div>
    </div>
  </header>

  <main>
    <section class="py-5">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-6">
            <h2 class="h4">Horaires</h2>
            <pre class="bg-light p-3 rounded border mb-0" style="white-space: pre-wrap;"><?= e($hours) ?></pre>
          </div>
          <div class="col-lg-6">
            <h2 class="h4">Contact</h2>
            <div class="p-3 rounded border bg-light">
              <div class="mb-2"><strong>Adresse :</strong><br><?= nl2br(e($address)) ?></div>
              <div class="mb-0"><strong>Téléphone :</strong> <a href="tel:<?= e($phone) ?>"><?= e($phone) ?></a></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="py-5 bg-body-tertiary">
      <div class="container">
        <h2 class="h4 mb-3">Produits phares</h2>
        <div class="row g-3">
          <div class="col-md-4"><div class="p-3 border rounded bg-white">Pains</div></div>
          <div class="col-md-4"><div class="p-3 border rounded bg-white">Viennoiseries</div></div>
          <div class="col-md-4"><div class="p-3 border rounded bg-white">Pâtisseries</div></div>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <h2 class="h4 mb-3">Menu</h2>
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="p-4 border rounded">
              <h3 class="h5">Aujourd’hui</h3>
              <ul class="mb-0">
                <?php foreach (($menu['today']['items'] ?? []) as $it): ?>
                  <li><?= e($it) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="p-4 border rounded">
              <h3 class="h5">Semaine</h3>
              <ul class="mb-0">
                <?php foreach (($menu['week']['items'] ?? []) as $it): ?>
                  <li><?= e($it) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
        <p class="text-muted mt-3 mb-0">Le menu est mis à jour depuis l’espace admin.</p>
      </div>
    </section>
  </main>

  <footer class="py-4 border-top">
    <div class="container small text-muted">
      © <?= date('Y') ?> <?= e($bakeryName) ?> — <a class="text-muted" href="/admin/login.php">Admin</a>
    </div>
  </footer>
</body>
</html>
