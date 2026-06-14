<?php declare(strict_types=1); ?>
</main>

<footer class="footer">
  <div class="container">
    <div class="footer__grid">
      <div>
        <div class="footer__brand"><?= e($config['site']['name']) ?></div>
        <div class="muted">Intervention : <?= e($config['site']['service_area']) ?></div>
        <div class="muted">Téléphone : <a href="tel:<?= e($config['site']['phone_tel']) ?>"><?= e($config['site']['phone_display']) ?></a></div>
      </div>
      <div>
        <div class="footer__head">Infos</div>
        <div class="muted"><a href="<?= e(url($config,'mentions-legales.php')) ?>">Mentions légales</a></div>
        <div class="muted"><a href="<?= e(url($config,'politique-confidentialite.php')) ?>">Confidentialité</a></div>
      </div>
      <div>
        <div class="footer__head">Devis</div>
        <div class="muted">Décris ta panne, on te rappelle.</div>
        <div style="margin-top:10px">
          <a class="btn btn--ghost" href="<?= e(url($config,'devis.php')) ?>">Demander un devis</a>
        </div>
      </div>
    </div>

    <div class="footer__bottom muted">
      © <?= date('Y') ?> <?= e($config['site']['name']) ?> — Site vitrine.
    </div>
  </div>
</footer>
</body>
</html>
