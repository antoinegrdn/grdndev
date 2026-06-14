<?php
declare(strict_types=1);
/** @var array $config */
/** @var string $title */
/** @var string $meta_description */
/** @var string $current */
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($meta_description) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($meta_description) ?>">

  <link rel="stylesheet" href="<?= e(url($config,'assets/css/style.css')) ?>">
  <script defer src="<?= e(url($config,'assets/js/main.js')) ?>"></script>
</head>
<body>
<header class="topbar">
  <div class="container topbar__inner">
    <a class="brand" href="<?= e(url($config,'index.php')) ?>">
      <span class="brand__mark" aria-hidden="true"></span>
      <span class="brand__name"><?= e($config['site']['name']) ?></span>
    </a>

    <nav class="nav" aria-label="Navigation principale">
      <a class="<?= $current==='home'?'is-active':'' ?>" href="<?= e(url($config,'index.php')) ?>">Urgence</a>
      <a class="<?= $current==='services'?'is-active':'' ?>" href="<?= e(url($config,'services.php')) ?>">Pannes</a>
      <a class="<?= $current==='realisations'?'is-active':'' ?>" href="<?= e(url($config,'realisations.php')) ?>">Réalisations</a>
      <a class="<?= $current==='devis'?'is-active':'' ?>" href="<?= e(url($config,'devis.php')) ?>">Devis</a>
    </nav>

    <div class="topbar__cta">
      <a class="btn btn--ghost" href="tel:<?= e($config['site']['phone_tel']) ?>">Appel gratuit</a>
      <a class="btn btn--hot" href="tel:<?= e($config['site']['phone_tel']) ?>"><?= e($config['site']['phone_display']) ?></a>
    </div>
  </div>
</header>

<div class="sticky-call" role="region" aria-label="Appel rapide">
  <div class="container sticky-call__inner">
    <div class="sticky-call__left">
      <span class="pulse" aria-hidden="true"></span>
      <div>
        <div class="sc-title">Électricien urgence — <?= e($config['site']['hours']) ?></div>
        <div class="sc-sub">Zone : <?= e($config['site']['service_area']) ?></div>
      </div>
    </div>
    <a class="btn btn--hot btn--lg" href="tel:<?= e($config['site']['phone_tel']) ?>">Appeler <?= e($config['site']['phone_display']) ?></a>
  </div>
</div>

<main>
