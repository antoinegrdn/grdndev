<?php
require_once __DIR__ . '/../lib/helpers.php';
?>
</main>

<footer class="border-top bg-white">
  <div class="container py-4 d-flex flex-column flex-md-row justify-content-between gap-2">
    <div class="text-muted small">© <?= date('Y') ?> — <?= e(config()['site_name']) ?></div>

    <div class="d-flex gap-3 small">
      <a class="text-decoration-none" href="<?= e(url('mentions-legales.php')) ?>">Mentions légales</a>
      <a class="text-decoration-none" href="<?= e(url('confidentialite.php')) ?>">Confidentialité</a>
      <a class="text-decoration-none" href="<?= e(url('admin/login.php')) ?>">Admin</a>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
