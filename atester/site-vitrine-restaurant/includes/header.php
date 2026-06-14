<?php
// includes/header.php
$pageTitle = $pageTitle ?? "Restaurant — Accueil";
$metaDescription = $metaDescription ?? "";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- TON CSS -->
  <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom position-absolute top-0 start-0 end-0 py-3">
  <div class="container">

    <a class="navbar-brand fw-semibold" href="index.php#top">
      <!-- TODO logo -->
      Restaurant
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#navOffcanvas" aria-controls="navOffcanvas">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="d-none d-lg-flex align-items-center gap-2 ms-auto">
      <a class="btn btn-outline-light btn-lg" href="menu.php">Menus</a>
      <a class="btn btn-outline-light btn-lg" href="vins.php">Vins</a>

      <!-- bouton modal -->
      <button class="btn btn-primary btn-lg"
              type="button"
              data-bs-toggle="modal"
              data-bs-target="#reservationModal">
        Réservez
      </button>
    </div>
  </div>
</nav>

<!-- OFFCANVAS -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="navOffcanvas">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Navigation</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div class="d-grid gap-2">
      <a class="btn btn-outline-dark" href="index.php#restaurant">Le restaurant</a>
      <a class="btn btn-outline-dark" href="index.php#menu">Menu</a>
      <a class="btn btn-outline-dark" href="index.php#vins">Vins</a>
      <a class="btn btn-outline-dark" href="index.php#galerie">Galerie</a>

      <button class="btn btn-dark"
              type="button"
              data-bs-toggle="modal"
              data-bs-target="#reservationModal">
        Réservez
      </button>

      <hr>
      <a class="btn btn-link text-start" href="index.php#contact">Contact</a>
    </div>
  </div>
</div>
