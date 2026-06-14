<?php
declare(strict_types=1);
?>
<footer class="py-5 border-top border-dark bg-black">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
    <p class="mb-0 text-muted">© <span id="year"></span> CoachElite — Tous droits réservés.</p>
    <div class="d-flex align-items-center gap-3">
      <a class="link-light link-underline-opacity-0" href="<?php echo e(base_url('mentions-legales.php')); ?>">Mentions légales</a>
      <a class="link-light link-underline-opacity-0" href="<?php echo e(base_url('politique-confidentialite.php')); ?>">Confidentialité</a>
      <a class="link-light link-underline-opacity-0" href="<?php echo e(base_url('contact.php')); ?>">Contact</a>
    </div>
  </div>
</footer>

<a class="whatsapp-float" href="https://wa.me/33600000000" target="_blank" rel="noopener" aria-label="WhatsApp">
  <span>WhatsApp</span>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(base_url('assets/js/main.js')); ?>"></script>
</body>
</html>
