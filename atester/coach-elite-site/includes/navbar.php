<?php
declare(strict_types=1);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo e(base_url('index.php')); ?>">
      Coach<span class="text-accent">Elite</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"
            aria-controls="navMain" aria-expanded="false" aria-label="Ouvrir le menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('programmes.php')); ?>">Programmes</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('planning.php')); ?>">Planning</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('avant-apres.php')); ?>">Avant/Après</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('inscription.php')); ?>">Inscription</a></li>
        <li class="nav-item"><a class="btn btn-accent btn-sm ms-lg-2" href="<?php echo e(base_url('reserver.php')); ?>">Réserver</a></li>
      </ul>
    </div>
  </div>
</nav>
