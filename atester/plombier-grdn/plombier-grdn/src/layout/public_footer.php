</main>

<footer class="border-top bg-white">
  <div class="container py-4">
    <div class="row g-3 align-items-center">
      <div class="col-md">
        <div class="fw-semibold"><?= e(app('APP_NAME','Plomberie')) ?></div>
        <div class="text-muted small">Interventions sur <?= e(app('APP_CITY','votre zone')) ?> et alentours.</div>
      </div>
      <div class="col-md text-md-end">
        <div class="small">
          <a class="text-decoration-none" href="<?= e(base_url('public/contact.php')) ?>">Contact</a>
          <span class="mx-2 text-muted">•</span>
          <a class="text-decoration-none" href="#" onclick="alert('Ajoute une page mentions-legales.php si besoin.');return false;">Mentions légales</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(base_url('public/assets/js/main.js')) ?>"></script>
</body>
</html>
