<?php
require_once __DIR__ . '/../lib/helpers.php';
$cfg  = config();
$base = rtrim($cfg['base_url'] ?? '', '/');

// Helper URL (si pas déjà défini)
if (!function_exists('url')) {
  function url(string $path = ''): string {
    $cfg  = config();
    $base = rtrim($cfg['base_url'] ?? '', '/');
    $path = '/' . ltrim($path, '/');
    return $base . $path;
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? $cfg['site_name']) ?></title>
  <meta name="description" content="<?= e($description ?? $cfg['site_tagline']) ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?= e(url('index.php')) ?>"><?= e($cfg['site_name']) ?></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= e(url('services.php')) ?>">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('a-propos.php')) ?>">À propos</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('rendezvous.php')) ?>">Prendre RDV</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('contact.php')) ?>">Contact</a></li>
      </ul>

      <a class="btn btn-primary ms-lg-3" href="<?= e(url('rendezvous.php')) ?>">Réserver</a>
    </div>
  </div>
</nav>

<main>
