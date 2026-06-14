<?php
declare(strict_types=1);

$config = $config ?? require __DIR__ . '/../config.php';
?>
</main>

<footer class="site-footer">
  <div class="container footer-inner">
    <div>
      <div class="footer-title"><?= e($config['site']['name']) ?></div>
      <div class="muted"><?= e($config['site']['tagline']) ?> — <?= e($config['site']['city']) ?></div>
    </div>

    <div class="footer-contact">
      <div><strong>Téléphone :</strong> <?= e($config['site']['phone']) ?></div>
      <div><strong>Email :</strong> <?= e($config['site']['email']) ?></div>
    </div>
  </div>

  <div class="container footer-bottom">

    <div class="legal-links">
      <a href="<?= base_url('mentions-legales.php') ?>">Mentions légales</a>
      <a href="<?= base_url('politique-confidentialite.php') ?>">Confidentialité</a>
      <a href="<?= base_url('cookies.php') ?>">Cookies</a>
    </div>

    <span class="muted">
      © <?= date('Y') ?> <?= e($config['site']['name']) ?> — Site fictif (projet portfolio)
    </span>

  </div>

</footer>
</body>
</html>
