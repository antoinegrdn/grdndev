<?php

session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/../src/includes/header.php';
require_once __DIR__ . '/../src/includes/check_abonnement.php';

protectPage();
?>

<div class="container py-5">
  <h2 class="mb-4">Créer une nouvelle facture</h2>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <form action="save_factures.php" method="POST">
    <div class="row mb-3">
      <div class="col">
        <label for="date_facture" class="form-label">Date de la facture</label>
        <input type="date" name="date_facture" id="date_facture" class="form-control" value="<?= date('Y-m-d'); ?>" required>
      </div>
      <div class="col">
        <label for="date_echeance" class="form-label">Date d’échéance</label>
        <input type="date" name="date_echeance" id="date_echeance" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')); ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="client_nom" class="form-label">Nom du client</label>
      <input type="text" name="client_nom" id="client_nom" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="client_prenom" class="form-label">Prenom du client</label>
      <input type="text" name="client_prenom" id="client_prenom" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="email_client" class="form-label">Email du client</label>
      <input type="email" name="email_client" id="email_client" class="form-control" required>
    </div>

    <h5>Travaux / Services</h5>
    <div id="travaux">
      <div class="ligne-travail row mb-2">
        <div class="col-6">
          <input type="text" name="items[0][description]" placeholder="Description travail" class="form-control" required>
        </div>
        <div class="col-2">
          <input type="number" name="items[0][quantite]" min="1" value="1" class="form-control" required>
        </div>
        <div class="col-3">
          <input type="number" name="items[0][prix]" step="0.01" min="0" value="0" class="form-control" required>
        </div>
        <div class="col-1">
          <button type="button" class="btn btn-danger btn-sm supprimer-ligne">&times;</button>
        </div>
      </div>
    </div>

    <button type="button" id="ajouter-ligne" class="btn btn-secondary mb-3">Ajouter une ligne</button>

    <div class="mb-3">
      <label for="taux_tva" class="form-label">Taux de TVA (%)</label>
      <input type="number" name="taux_tva" id="taux_tva" class="form-control" min="0" step="0.01" value="20" required>
    </div>

    <button type="submit" name="save_facture" class="btn btn-primary">Créer la facture</button>
  </form>
</div>

<script>
let index = 1; // commence à 1 car le premier bloc a déjà l'index 0

document.getElementById('ajouter-ligne').addEventListener('click', function() {
  const container = document.getElementById('travaux');
  const newLine = document.createElement('div');
  newLine.classList.add('ligne-travail', 'row', 'mb-2');
  newLine.innerHTML = `
    <div class="col-6">
      <input type="text" name="items[${index}][description]" placeholder="Description travail" class="form-control" required>
    </div>
    <div class="col-2">
      <input type="number" name="items[${index}][quantite]" min="1" value="1" class="form-control" required>
    </div>
    <div class="col-3">
      <input type="number" name="items[${index}][prix]" step="0.01" min="0" value="0" class="form-control" required>
    </div>
    <div class="col-1">
      <button type="button" class="btn btn-danger btn-sm supprimer-ligne">&times;</button>
    </div>
  `;
  container.appendChild(newLine);
  index++;
});

document.getElementById('travaux').addEventListener('click', function(e) {
  if (e.target.classList.contains('supprimer-ligne')) {
    const lignes = document.querySelectorAll('.ligne-travail');
    if (lignes.length > 1) {
      e.target.closest('.ligne-travail').remove();
    }
  }
});
</script>


<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
