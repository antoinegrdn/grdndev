<?php
require_once __DIR__ . '/../src/helpers.php';
env_load();
require_admin();

$bakeryName = envv('BAKERY_NAME', 'Ma Boulangerie');

function admin_header(string $title): void {
    global $bakeryName;
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= e($title) ?> — <?= e($bakeryName) ?></title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
      <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container">
          <a class="navbar-brand" href="/admin/dashboard.php"><?= e($bakeryName) ?> — Admin</a>
          <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary btn-sm" href="/">Voir le site</a>
            <a class="btn btn-outline-danger btn-sm" href="/admin/logout.php">Déconnexion</a>
          </div>
        </div>
      </nav>
      <main class="container py-4">
        <h1 class="h3 mb-4"><?= e($title) ?></h1>
    <?php
}

function admin_footer(): void {
    ?>
      </main>
    </body>
    </html>
    <?php
}
