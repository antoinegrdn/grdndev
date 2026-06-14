<?php require_once __DIR__ . '/../bootstrap.php'; auth_require(); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - <?= e(base_url('admin/index.php')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e($basePath . '/public/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
