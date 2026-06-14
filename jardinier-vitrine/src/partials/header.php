<?php
declare(strict_types=1);

$config = $config ?? require __DIR__ . '/../config.php';
$current = $current ?? 'index';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= e($title ?? $config['site']['name']) ?></title>
  <meta name="description" content="<?= e($meta_description ?? 'Jardinier paysagiste : entretien, taille, création de jardins, pelouse, haies, débroussaillage. Devis gratuit.') ?>">

  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(base_url('index.php')) ?>">
      <span class="brand-mark">🌿</span>
      <span class="brand-name"><?= e($config['site']['name']) ?></span>
    </a>

    <nav class="nav">
      <a class="nav-link <?= e(active($current,'index')) ?>" href="<?= e(base_url('index.php')) ?>">Accueil</a>
      <a class="nav-link <?= e(active($current,'services')) ?>" href="<?= e(base_url('services.php')) ?>">Services</a>
      <a class="nav-link <?= e(active($current,'realisations')) ?>" href="<?= e(base_url('realisations.php')) ?>">Réalisations</a>
      <a class="nav-link <?= e(active($current,'apropos')) ?>" href="<?= e(base_url('a-propos.php')) ?>">À propos</a>
      <a class="nav-link nav-cta <?= e(active($current,'contact')) ?>" href="<?= e(base_url('contact.php')) ?>">Devis</a>
    </nav>
  </div>
</header>

<main class="site-main">
