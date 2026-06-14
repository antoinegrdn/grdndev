<?php
require_once __DIR__ . "/../lib/helpers.php";

require_once __DIR__ . '/../lib/csrf.php';
$title = "Prendre rendez-vous — " . config()['site_name'];
require_once __DIR__ . '/../includes/header.php';
csrf_init();
?>
<div class="container py-5" style="max-width: 920px;">
  <h1 class="mb-2">Prendre rendez-vous</h1>
  <p class="text-muted mb-4">Choisis une date, puis un créneau disponible.</p>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="post" action="/rendezvous_store.php" id="rdvForm" class="row g-3">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="col-md-6">
          <label class="form-label">Prénom</label>
          <input class="form-control" name="first_name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nom</label>
          <input class="form-control" name="last_name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Téléphone</label>
          <input class="form-control" name="phone" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email (optionnel)</label>
          <input class="form-control" type="email" name="email">
        </div>

        <div class="col-md-6">
          <label class="form-label">Date</label>
          <input class="form-control" type="date" name="date" id="dateInput" required>
          <div class="form-text">Les créneaux sont générés selon les horaires configurés.</div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Créneau</label>
          <select class="form-select" name="time" id="timeSelect" required disabled>
            <option value="">Choisis une date d’abord</option>
          </select>
          <div class="form-text" id="timeHelp"></div>
        </div>

        <div class="col-12">
          <label class="form-label">Message (optionnel)</label>
          <textarea class="form-control" name="note" rows="3"></textarea>
        </div>

        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary" type="submit" id="submitBtn" disabled>Réserver</button>
          <a class="btn btn-outline-secondary" href="/">Retour</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const dateInput = document.getElementById('dateInput');
const timeSelect = document.getElementById('timeSelect');
const submitBtn = document.getElementById('submitBtn');
const timeHelp = document.getElementById('timeHelp');

async function loadSlots(date){
  timeSelect.innerHTML = '';
  timeSelect.disabled = true;
  submitBtn.disabled = true;
  timeHelp.textContent = '';

  const res = await fetch(`/fetch_slots.php?date=${encodeURIComponent(date)}`, { headers: { 'Accept': 'application/json' }});
  const data = await res.json();

  if (!data.ok) {
    timeHelp.textContent = data.error || "Impossible de charger les créneaux.";
    timeSelect.innerHTML = `<option value="">Erreur</option>`;
    return;
  }

  if (data.slots.length === 0) {
    timeHelp.textContent = "Aucun créneau disponible pour cette date.";
    timeSelect.innerHTML = `<option value="">Aucun créneau</option>`;
    return;
  }

  timeSelect.disabled = false;
  timeSelect.innerHTML = `<option value="">Choisir un créneau</option>` + data.slots.map(t => `<option value="${t}">${t}</option>`).join('');
}

dateInput.addEventListener('change', () => {
  const date = dateInput.value;
  if (!date) return;
  loadSlots(date);
});

timeSelect.addEventListener('change', () => {
  submitBtn.disabled = !timeSelect.value;
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
