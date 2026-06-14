<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/functions.php';

$title = "Politique de confidentialité — " . $config['site']['name'];
$meta_description = "Politique de confidentialité et gestion des données personnelles.";
$current = '';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="section">
  <div class="container narrow">
    <div class="section__head">
      <h1>Politique de confidentialité</h1>
      <p class="muted">Données traitées uniquement pour répondre aux demandes.</p>
    </div>

    <div class="card">
      <h3>Données collectées</h3>
      <p class="muted">
        Via le formulaire : nom, email, téléphone, ville, message. Objectif : répondre à la demande et organiser l’intervention.
      </p>

      <h3>Base légale</h3>
      <p class="muted">
        Intérêt légitime : gestion des demandes entrantes et relation commerciale.
      </p>

      <h3>Durée de conservation</h3>
      <p class="muted">
        Maximum 12 mois pour les demandes sans suite, plus si une relation contractuelle est engagée (obligations légales).
      </p>

      <h3>Destinataires</h3>
      <p class="muted">
        Uniquement <?= e($config['site']['name']) ?>. Aucune revente de données.
      </p>

      <h3>Vos droits</h3>
      <p class="muted">
        Accès, rectification, suppression : contactez <?= e($config['site']['email_to']) ?>.
      </p>
    </div>

    <div class="banner" style="margin-top:16px">
      <div>
        <div class="banner__title">Dépannage / devis</div>
        <div class="muted">Besoin d’un rappel ? Fais ta demande.</div>
      </div>
      <div class="banner__actions">
        <a class="btn btn--primary" href="<?= e(url($config,'devis.php')) ?>">Demander un devis</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
