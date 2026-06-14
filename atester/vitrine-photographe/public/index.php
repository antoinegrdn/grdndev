<?php ?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nom Photographe — Mariage • Couple • Portrait</title>
  <meta name="description" content="Photographe — mariages, couples, portraits. Galerie, prestations, contact.">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom -->
  <link rel="stylesheet" href="assets/css/style.css?v=1">
</head>

<body class="bg-app">

  <!-- NAV (minimal) -->
  <nav class="navbar navbar-expand-lg navbar-light py-3 nav-min sticky-top">
    <div class="container">
      <a class="navbar-brand brand" href="#top">Nom Photographe</a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
              aria-controls="nav" aria-expanded="false" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
          <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
          <li class="nav-item"><a class="nav-link" href="#apropos">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="#prestations">Prestations</a></li>
          <li class="nav-item"><a class="nav-link" href="#avis">Avis</a></li>
          <li class="nav-item ms-lg-2">
            <a class="btn btn-dark rounded-pill px-4 btn-cta" href="#contact">Contact</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main id="top">

    <!-- HERO (full editorial) -->
    <header class="hero">
      <div class="container">
        <div class="row align-items-end g-4">
          <div class="col-lg-6">
            <p class="kicker mb-2">Photographe • Côte d’Azur</p>
            <h1 class="display-title mb-3">
              Des images naturelles, lumineuses,<br class="d-none d-md-block">
              et pleines d’émotion.
            </h1>
            <p class="lead lead-soft mb-4">
              Mariages, couples, portraits. Une approche discrète, un rendu élégant, et un accompagnement simple.
            </p>

            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-dark rounded-pill px-4" href="#contact">Réserver une date</a>
              <a class="btn btn-outline-dark rounded-pill px-4" href="#portfolio">Voir la galerie</a>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2">
              <span class="pill">Mariages</span>
              <span class="pill">Couples</span>
              <span class="pill">Portraits</span>
              <span class="pill">Lifestyle</span>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-media">
              <img
                src="https://picsum.photos/seed/photo-hero/1600/1200"
                alt="Photo couverture"
                loading="lazy"
              >
              <div class="hero-badge">
                <div class="small text-muted">Disponible</div>
                <div class="fw-semibold">Saison <?= date('Y'); ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- QUICK INFO STRIP -->
    <section class="py-4">
      <div class="container">
        <div class="info-strip">
          <div class="info-item">
            <div class="info-title">Zone</div>
            <div class="info-text">Alpes-Maritimes • PACA</div>
          </div>
          <div class="info-item">
            <div class="info-title">Délai</div>
            <div class="info-text">Galerie livrée 2–4 semaines</div>
          </div>
          <div class="info-item">
            <div class="info-title">Style</div>
            <div class="info-text">Naturel • Éditorial • Couleurs douces</div>
          </div>
          <div class="info-item">
            <div class="info-title">Contact</div>
            <div class="info-text">Réponse sous 24/48h</div>
          </div>
        </div>
      </div>
    </section>

    <!-- PORTFOLIO -->
    <section class="section" id="portfolio">
      <div class="container">
        <div class="section-head">
          <h2 class="h2-title">Portfolio</h2>
          <p class="p-soft">Une sélection d’images. Clique pour agrandir (lightbox simple).</p>
        </div>

        <!-- Masonry-ish (Bootstrap columns) -->
        <div class="row g-3" data-gallery>
          <?php
            $seeds = ['w1','w2','w3','w4','w5','w6','w7','w8','w9','w10','w11','w12'];
            foreach($seeds as $i => $seed):
              // vary heights
              $h = [900,1200,1000,1100][($i % 4)];
          ?>
          <div class="col-6 col-lg-4">
            <a class="shot" href="https://picsum.photos/seed/<?= $seed ?>/1800/<?= $h ?>" data-full>
              <img src="https://picsum.photos/seed/<?= $seed ?>/900/<?= (int)($h*0.6) ?>" alt="Photo <?= $i+1 ?>" loading="lazy">
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="section section-alt" id="apropos">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <div class="about-media">
              <img src="https://picsum.photos/seed/about-ph/1400/1100" alt="Portrait photographe" loading="lazy">
            </div>
          </div>

          <div class="col-lg-6">
            <p class="kicker mb-2">À propos</p>
            <h2 class="h2-title mb-3">Une approche douce, simple, humaine.</h2>
            <p class="p-soft mb-3">
              Je photographie l’essentiel : des gestes, des regards, une ambiance. J’aime les images naturelles,
              élégantes et intemporelles.
            </p>

            <div class="list-soft mb-4">
              <div class="list-item">• Direction légère pour rester naturel</div>
              <div class="list-item">• Couleurs douces, retouche propre</div>
              <div class="list-item">• Accompagnement avant/après la séance</div>
            </div>

            <a class="btn btn-outline-dark rounded-pill px-4" href="#prestations">Voir les prestations</a>
          </div>
        </div>
      </div>
    </section>

    <!-- PRESTATIONS -->
    <section class="section" id="prestations">
      <div class="container">
        <div class="section-head">
          <h2 class="h2-title">Prestations</h2>
          <p class="p-soft">Des formules claires. Ajustables selon ton projet.</p>
        </div>

        <div class="row g-3 g-lg-4">
          <div class="col-md-6 col-lg-4">
            <div class="card-soft h-100">
              <p class="kicker mb-2">Couple</p>
              <h3 class="h5 fw-semibold mb-2">Séance Couple</h3>
              <p class="p-soft mb-3">1h • 1 lieu • sélection d’images retouchées • galerie privée.</p>
              <ul class="ul-soft mb-4">
                <li>Préparation & conseils tenues</li>
                <li>Guidage naturel</li>
                <li>Livraison web HD</li>
              </ul>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <div class="price">à partir de <strong>190€</strong></div>
                <a class="btn btn-dark btn-sm rounded-pill px-3" href="#contact">Réserver</a>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card-soft h-100 featured">
              <p class="kicker mb-2">Mariage</p>
              <h3 class="h5 fw-semibold mb-2">Mariage Essentiel</h3>
              <p class="p-soft mb-3">Préparatifs • cérémonie • couple • cocktail • galerie complète.</p>
              <ul class="ul-soft mb-4">
                <li>Appel préparation</li>
                <li>Timeline photo</li>
                <li>Galerie privée + téléchargement</li>
              </ul>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <div class="price">à partir de <strong>1290€</strong></div>
                <a class="btn btn-dark btn-sm rounded-pill px-3" href="#contact">Demander dispo</a>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-4">
            <div class="card-soft h-100">
              <p class="kicker mb-2">Portrait</p>
              <h3 class="h5 fw-semibold mb-2">Portrait / Lifestyle</h3>
              <p class="p-soft mb-3">30–45min • rendu éditorial • idéal pro / réseaux.</p>
              <ul class="ul-soft mb-4">
                <li>Conseils poses simples</li>
                <li>Retouche propre</li>
                <li>Formats web + print</li>
              </ul>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <div class="price">à partir de <strong>150€</strong></div>
                <a class="btn btn-dark btn-sm rounded-pill px-3" href="#contact">Réserver</a>
              </div>
            </div>
          </div>
        </div>

        <!-- CTA band -->
        <div class="cta-band mt-4">
          <div>
            <div class="fw-semibold">Tu veux une formule sur-mesure ?</div>
            <div class="text-muted">On en parle et je te propose quelque chose de simple.</div>
          </div>
          <a class="btn btn-outline-dark rounded-pill px-4" href="#contact">Me contacter</a>
        </div>
      </div>
    </section>

    <!-- AVIS -->
    <section class="section section-alt" id="avis">
      <div class="container">
        <div class="section-head">
          <h2 class="h2-title">Avis</h2>
          <p class="p-soft">Ce que les clients retiennent (exemples).</p>
        </div>

        <div class="row g-3 g-lg-4">
          <div class="col-lg-4">
            <div class="quote">
              <div class="stars">★★★★★</div>
              <p class="mb-3">“Une présence discrète, des photos sublimes. Tout est naturel.”</p>
              <div class="text-muted small">— Mariage, Antibes</div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="quote">
              <div class="stars">★★★★★</div>
              <p class="mb-3">“Hyper à l’aise pendant la séance, rendu très élégant.”</p>
              <div class="text-muted small">— Couple, Nice</div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="quote">
              <div class="stars">★★★★★</div>
              <p class="mb-3">“Livraison rapide et galerie super pratique à partager.”</p>
              <div class="text-muted small">— Portrait, Cannes</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section class="section" id="contact">
      <div class="container">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <p class="kicker mb-2">Contact</p>
            <h2 class="h2-title mb-3">Parlons de ton projet.</h2>
            <p class="p-soft mb-4">
              Dis-moi la date (si mariage), la ville, et le type de séance. Réponse sous 24/48h.
            </p>

            <div class="contact-cards">
              <div class="contact-card">📍 Côte d’Azur / PACA</div>
              <div class="contact-card">✉️ contact@exemple.fr</div>
              <div class="contact-card">📞 06 00 00 00 00</div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="form-wrap">
              <form action="#" method="post" class="row g-3">
                <div class="col-md-6">
                  <input class="form-control input-soft" type="text" name="name" placeholder="Nom">
                </div>
                <div class="col-md-6">
                  <input class="form-control input-soft" type="email" name="email" placeholder="Email">
                </div>
                <div class="col-12">
                  <input class="form-control input-soft" type="text" name="subject" placeholder="Sujet (Mariage / Couple / Portrait)">
                </div>
                <div class="col-12">
                  <textarea class="form-control input-soft" name="message" rows="6" placeholder="Date, ville, type de séance, détails…"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end">
                  <button class="btn btn-dark rounded-pill px-4" type="submit">Envoyer</button>
                </div>
              </form>
            </div>

            <p class="text-muted small mt-3 mb-0">
              *Exemple : “Mariage le 12/07 à Antibes, préparation + cérémonie + couple”.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-4 border-top">
      <div class="container d-flex flex-wrap justify-content-between gap-2">
        <div class="text-muted small">© <?= date('Y') ?> — Nom Photographe</div>
        <div class="d-flex gap-3 small">
          <a class="link-muted" href="#portfolio">Portfolio</a>
          <a class="link-muted" href="#prestations">Prestations</a>
          <a class="link-muted" href="#contact">Contact</a>
        </div>
      </div>
    </footer>

  </main>

  <!-- LIGHTBOX (simple, vanilla JS) -->
  <div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox-close" type="button" aria-label="Fermer">×</button>
    <img class="lightbox-img" alt="Agrandissement">
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Mini JS lightbox -->
  <script>
    (function(){
      const lb = document.getElementById('lightbox');
      const img = lb.querySelector('.lightbox-img');
      const closeBtn = lb.querySelector('.lightbox-close');

      function open(src){
        img.src = src;
        lb.classList.add('open');
        lb.setAttribute('aria-hidden','false');
      }
      function close(){
        lb.classList.remove('open');
        lb.setAttribute('aria-hidden','true');
        img.src = '';
      }

      document.querySelectorAll('[data-gallery] a[data-full]').forEach(a=>{
        a.addEventListener('click', (e)=>{
          e.preventDefault();
          open(a.getAttribute('href'));
        });
      });

      closeBtn.addEventListener('click', close);
      lb.addEventListener('click', (e)=>{ if(e.target === lb) close(); });
      document.addEventListener('keydown', (e)=>{ if(e.key === 'Escape') close(); });
    })();
  </script>
</body>
</html>
