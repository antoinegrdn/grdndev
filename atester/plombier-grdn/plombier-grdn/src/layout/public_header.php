<?php require_once __DIR__ . '/../bootstrap.php'; ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(app('APP_NAME', 'Plombier')) ?><?= !empty($page_title) ? ' - ' . e((string)$page_title) : '' ?></title>
  <meta name="description" content="Plombier : dépannage, fuite, débouchage, chauffe-eau, rénovation. Devis clair et intervention rapide.">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <?php
    // Base path du projet (ex: /plombier-grdn)
    $basePath = rtrim(app('BASE_PATH', '/plombier-grdn'), '/');
  ?>

  <!-- Assets dans /public/assets -->
  <link href="<?= e($basePath . '/public/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="<?= e($basePath . '/public/index.php') ?>">
      <?= e(app('APP_NAME','Plomberie')) ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navPublic">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= e($basePath . '/public/services.php') ?>">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($basePath . '/public/zones.php') ?>">Zones</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($basePath . '/public/realisations.php') ?>">Réalisations</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e($basePath . '/public/avis.php') ?>">Avis</a></li>
        <li class="nav-item"><a class="btn btn-outline-danger ms-lg-2" href="<?= e($basePath . '/admin/login.php?demo=1') ?>">Voir la démo admin</a></li>
        <li class="nav-item"><a class="btn btn-primary ms-lg-2" href="<?= e($basePath . '/public/contact.php') ?>">Demander un devis</a></li>
        <li class="nav-item"><a class="btn btn-outline-primary ms-lg-2" href="tel:<?= e(app('APP_PHONE','')) ?>">Appeler</a></li>
      </ul>
    </div>
  </div>
</nav>
<main>
