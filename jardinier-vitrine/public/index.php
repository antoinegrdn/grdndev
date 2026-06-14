<?php
declare(strict_types=1);

require __DIR__ . '/../src/functions.php';
$config = require __DIR__ . '/../src/config.php';

$title = $config['site']['name'] . ' — Jardinier paysagiste';
$meta_description = 'Entretien de jardin, taille de haies, pelouse, débroussaillage et création. Intervention rapide. Devis gratuit.';
$current = 'index';

require __DIR__ . '/../src/partials/header.php';
?>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-content">
      <h1>Un jardin propre, net et vivant. Toute l’année.</h1>
      <p class="lead">
        Entretien, taille, tonte, débroussaillage et création de massifs.
        Intervention sur <?= e($config['site']['city']) ?>.
      </p>

      <div class="hero-actions">
        <a class="btn" href="<?= e(base_url('contact.php')) ?>">Demander un devis</a>
        <a class="btn btn-ghost" href="<?= e(base_url('realisations.php')) ?>">Voir les réalisations</a>
      </div>

      <div class="hero-badges">
        <span class="badge">Devis gratuit</span>
        <span class="badge">Ponctuel & soigné</span>
        <span class="badge">Matériel pro</span>
      </div>
    </div>

    <div class="hero-card">
      <div class="card">
        <div class="card-title">Interventions</div>
        <ul class="list">
          <li>Tonte & scarification</li>
          <li>Taille de haies / arbustes</li>
          <li>Élagage léger</li>
          <li>Création de massifs</li>
          <li>Débroussaillage</li>
        </ul>
        <a class="btn btn-small" href="<?= e(base_url('services.php')) ?>">Tous les services</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Une méthode simple : diagnostic → action → résultat</h2>
    <div class="grid-3">
      <div class="feature">
        <h3>1. Diagnostic</h3>
        <p class="muted">État du jardin, priorités, contraintes, fréquence.</p>
      </div>
      <div class="feature">
        <h3>2. Intervention</h3>
        <p class="muted">Travail propre, évacuation des déchets, finitions.</p>
      </div>
      <div class="feature">
        <h3>3. Suivi</h3>
        <p class="muted">Conseils d’entretien et planification si besoin.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta">
      <div>
        <h2>Besoin d’un entretien ponctuel ou régulier ?</h2>
        <p class="muted">Réponse sous 24h ouvrées (projet fictif).</p>
      </div>
      <a class="btn" href="<?= e(base_url('contact.php')) ?>">Obtenir mon devis</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
