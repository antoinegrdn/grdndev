<?php
declare(strict_types=1);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo e(base_url('../admin/dashboard.php')); ?>">Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('../admin/dashboard.php')); ?>">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('../admin/reservations.php')); ?>">Réservations</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('../admin/programmes.php')); ?>">Programmes</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(base_url('../admin/messages.php')); ?>">Messages</a></li>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-lg-2" href="<?php echo e(base_url('../admin/logout.php')); ?>">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
