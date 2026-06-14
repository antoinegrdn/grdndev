<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/functions.php';

$title = "Électricien d'urgence — " . $config['site']['city'] . " — " . $config['site']['name'];
$meta_description = "Électricien urgence 24/7 : disjonction, panne, court-circuit, prise qui chauffe, tableau. Appel gratuit. Intervention rapide sur " . $config['site']['service_area'] . ".";
$current = 'home';

$reviews = [
  ['name'=>'Claire P.', 'text'=>"Intervention rapide, explications claires, travail propre. Très rassurant en situation d’urgence."],
  ['name'=>'Adrien D.', 'text'=>"Deuxième intervention : toujours pro. Diagnostic précis et tarif annoncé avant."],
  ['name'=>'Charlie D.', 'text'=>"Très disponible et efficace. Il a trouvé la cause de la disjonction rapidement."],
];

require __DIR__ . '/../src/partials/header.php';
?>

<section class="hero">
  <div class="container hero__grid">
    <div>
      <div class="badge"><i></i> Électricien d’urgence à proximité — <?= e($config['site']['hours']) ?></div>
      <h1>Disjonction, panne, odeur de chaud ?<br>On sécurise et on répare.</h1>
      <p class="lead">
        Dépannage électrique urgent (coupure, court-circuit), remise en sécurité, tableau électrique, prises, éclairage.
        Intervention sur <strong><?= e($config['site']['service_area']) ?></strong>.
      </p>

      <div class="hero-actions">
        <a class="btn btn--hot btn--lg" href="tel:<?= e($config['site']['phone_tel']) ?>">Appeler <?= e($config['site']['phone_display']) ?></a>
        <a class="btn btn--blue btn--lg" href="<?= e(url($config,'devis.php')) ?>">Devis (gratuit)</a>
        <a class="btn btn--ghost btn--lg" href="<?= e(url($config,'services.php')) ?>">Voir les pannes</a>
      </div>

      <div class="kpis">
        <div class="kpi"><strong>Tarif annoncé</strong><span>avant action (selon cas)</span></div>
        <div class="kpi"><strong>Mise en sécurité</strong><span>priorité si risque</span></div>
        <div class="kpi"><strong>Intervention</strong><span>selon disponibilité/zone</span></div>
        <div class="kpi"><strong>Travail propre</strong><span>tests & finitions</span></div>
      </div>
    </div>

    <aside class="card">
      <div style="font-weight:950; font-size:1.1rem; margin-bottom:10px">Rappel rapide</div>
      <p class="muted" style="margin-top:0">Tu décris la panne. On te rappelle pour confirmer le diagnostic et le créneau.</p>

      <form class="form" method="post" action="<?= e(url($config,'devis.php')) ?>">
        <div class="field">
          <label for="city">Ville</label>
          <input id="city" name="city" type="text" placeholder="<?= e($config['site']['city']) ?>">
        </div>
        <div class="field">
          <label for="phone">Téléphone</label>
          <input id="phone" name="phone" type="tel" placeholder="06 00 00 00 00">
        </div>
        <div class="field">
          <label for="message">Symptôme</label>
          <textarea id="message" name="message" rows="4" placeholder="Ex : ça disjoncte quand j’allume la cuisine…"></textarea>
        </div>
        <button class="btn btn--blue w-100" type="submit">Être rappelé</button>
        <p class="muted micro" style="margin:10px 0 0">
          Urgence immédiate : <a href="tel:<?= e($config['site']['phone_tel']) ?>"><?= e($config['site']['phone_display']) ?></a>
        </p>
      </form>
    </aside>
  </div>
</section>

<section class="strip">
  <div class="container strip__inner">
    <div style="display:flex; align-items:center; gap:12px">
      <span class="dot" aria-hidden="true"></span>
      <div>
        <strong>Conseil sécurité :</strong>
        <span class="muted">odeur de brûlé / étincelles / câble chaud → coupe le disjoncteur général et appelle.</span>
      </div>
    </div>
    <a class="btn btn--hot" href="tel:<?= e($config['site']['phone_tel']) ?>">Appel gratuit</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Pannes fréquentes</h2>
    <p class="lead">On intervient sur les cas les plus courants (et on t’explique clairement ce qu’on fait).</p>

    <div class="grid3" style="margin-top:14px">
      <div class="tile"><h3>Coupure / disjonction</h3><p>Isolement du circuit, diagnostic, remise en sécurité.</p></div>
      <div class="tile"><h3>Court-circuit</h3><p>Recherche de défaut, correction et tests finaux.</p></div>
      <div class="tile"><h3>Prise qui chauffe</h3><p>Serrage/section/protections, remplacement si besoin.</p></div>
      <div class="tile"><h3>Tableau électrique</h3><p>Mise à niveau, protections adaptées, repérage clair.</p></div>
      <div class="tile"><h3>Éclairage</h3><p>Va-et-vient, LED, luminaires, pannes intermittentes.</p></div>
      <div class="tile"><h3>Mise en sécurité</h3><p>Priorité à la suppression du risque avant réparation.</p></div>
    </div>

    <div class="cta">
      <div>
        <div style="font-weight:950; font-size:1.15rem">Tu as une urgence ?</div>
        <div class="muted">Appel direct recommandé. Sinon demande un devis rapide.</div>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap">
        <a class="btn btn--hot" href="tel:<?= e($config['site']['phone_tel']) ?>">Appeler</a>
        <a class="btn btn--blue" href="<?= e(url($config,'devis.php')) ?>">Devis</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Avis clients</h2>
    <p class="lead">Exemples (remplace par tes vrais avis Google quand tu en as).</p>

    <div class="reviews">
      <?php foreach ($reviews as $r): ?>
        <div class="review">
          <div class="stars">★★★★★</div>
          <div class="name"><?= e($r['name']) ?></div>
          <p><?= e($r['text']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Questions fréquentes</h2>
    <div class="faq">
      <details>
        <summary>En combien de temps pouvez-vous intervenir ?</summary>
        <p>Selon la zone et la disponibilité. On te rappelle pour confirmer le créneau et la priorité sécurité.</p>
      </details>
      <details>
        <summary>Annoncez-vous le tarif avant intervention ?</summary>
        <p>Oui : on explique le diagnostic et on annonce le prix avant action (selon le cas).</p>
      </details>
      <details>
        <summary>Que faire si ça sent le brûlé ?</summary>
        <p>Coupe le disjoncteur général, évite de manipuler, et appelle immédiatement.</p>
      </details>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../src/partials/footer.php'; ?>
