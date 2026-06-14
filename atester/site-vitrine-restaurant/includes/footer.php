<?php
// includes/footer.php
?>
<footer class="py-4 border-top">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
    <div class="text-muted small">
      © <span id="year"></span> <!-- TODO: Nom --> — Tous droits réservés.
    </div>

    <div class="d-flex align-items-center gap-3">
      <a class="link-secondary small" href="/mentions-legales.php">Mentions légales</a>
      <a class="link-secondary small" href="/confidentialite.php">Politique de confidentialité</a>
      <a class="link-secondary small" href="javascript:void(0)">Cookies</a>
    </div>
  </div>
</footer>

<!-- ========================= -->
<!-- MODAL RESERVATION (POPUP) -->
<!-- ========================= -->
<div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4">

      <div class="modal-header">
        <h5 class="modal-title" id="reservationModalLabel">Réserver une table</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <form method="post" action="/reservation_submit.php" class="needs-validation" novalidate>
        <div class="modal-body">

          <!-- Anti-spam honeypot -->
          <div style="position:absolute; left:-9999px;" aria-hidden="true">
            <label>Website</label>
            <input type="text" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nom</label>
              <input name="full_name" type="text" class="form-control" required maxlength="120">
              <div class="invalid-feedback">Champ requis.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Téléphone</label>
              <input name="phone" type="tel" class="form-control" required maxlength="40">
              <div class="invalid-feedback">Champ requis.</div>
            </div>

            <div class="col-12">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required maxlength="190">
              <div class="invalid-feedback">Email invalide.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Date</label>
              <input name="reservation_date" type="date" class="form-control" required>
              <div class="invalid-feedback">Date requise.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Heure</label>
              <input name="reservation_time" type="time" class="form-control" required>
              <div class="invalid-feedback">Heure requise.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Personnes</label>
              <select name="guests" class="form-select" required>
                <?php for($i=1; $i<=12; $i++): ?>
                  <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
                <option value="15">15</option>
                <option value="20">20</option>
              </select>
              <div class="invalid-feedback">Sélection requise.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Occasion (optionnel)</label>
              <select name="occasion" class="form-select">
                <option value="">—</option>
                <option value="anniversaire">Anniversaire</option>
                <option value="business">Business</option>
                <option value="autre">Autre</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label">Message (optionnel)</label>
              <textarea name="message" class="form-control" rows="3" maxlength="2000"></textarea>
            </div>
          </div>

          <div class="alert alert-light mt-3 mb-0">
            <small class="text-muted">
              <!-- TODO: conditions réservation -->
              Exemple : créneaux midi/soir • retard max • annulation • groupes.
            </small>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-dark">Envoyer</button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // année
  document.getElementById('year').textContent = new Date().getFullYear();

  // Validation Bootstrap
  (() => {
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();

  // Option pratique : si index.php?error=... => ouvrir la modal automatiquement
  (function(){
    const params = new URLSearchParams(window.location.search);
    if (params.has('error')) {
      const modalEl = document.getElementById('reservationModal');
      if (modalEl) new bootstrap.Modal(modalEl).show();
    }
  })();
</script>

</body>
</html>
