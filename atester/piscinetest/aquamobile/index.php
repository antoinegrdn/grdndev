<?php
/**
 * AquaMobile — Page d'accueil
 * Landing page orientée conversion — Entretien de piscine Côte d'Azur
 */
$tel        = '0600000000';
$telDisplay = '06 00 00 00 00';
$waNumber   = '33600000000';
$waText     = urlencode('Bonjour, je souhaite un entretien de piscine sur la Côte d\'Azur.');
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Entretien de piscine à domicile sur la Côte d'Azur. Je m'occupe de tout : nettoyage, traitement de l'eau, contrôle. Devis gratuit.">
    <title>AquaMobile — Votre piscine propre, sans y penser</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ============================================================
     BARRE DE NAVIGATION
============================================================ -->
<nav id="mainNav" class="navbar navbar-expand-lg fixed-top navbar-dark nav-transparent">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#hero">
            <i class="bi bi-droplet-fill text-info fs-4"></i>
            AquaMobile
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 py-3 py-lg-0">
                <li class="nav-item"><a class="nav-link fw-medium" href="#solution">Ma solution</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="#tarifs">Tarifs</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="#avis">Avis</a></li>
                <li class="nav-item ms-lg-2">
                    <a href="tel:<?= $tel ?>" class="btn btn-outline-light rounded-pill px-3 fw-semibold me-1">
                        <i class="bi bi-telephone me-1"></i><?= $telDisplay ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        Devis gratuit
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- ============================================================
     HERO — Problème + Solution + CTA
============================================================ -->
<section id="hero" class="hero-section d-flex align-items-center">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-1">
        <div class="row min-vh-100 align-items-center py-5">
            <div class="col-lg-7 pt-5">

                <span class="badge bg-info text-dark rounded-pill px-3 py-2 mb-4 fw-normal fs-6">
                    <i class="bi bi-geo-alt-fill me-1"></i>Côte d'Azur — Intervention à domicile
                </span>

                <h1 class="display-4 fw-bold text-white mb-4 lh-sm">
                    Votre piscine propre<br>
                    et saine,<br>
                    <span class="text-info">sans y penser.</span>
                </h1>

                <p class="lead mb-5" style="color:rgba(255,255,255,.88);">
                    J'entretiens votre piscine régulièrement : nettoyage, contrôle de l'eau,
                    traitement. Vous profitez, je m'occupe du reste.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="#contact"
                       class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow">
                        <i class="bi bi-calendar-plus me-2"></i>Devis gratuit
                    </a>
                    <a href="tel:<?= $tel ?>"
                       class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold shadow">
                        <i class="bi bi-telephone-fill me-2 text-primary"></i><?= $telDisplay ?>
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4">
                    <div class="d-flex align-items-center gap-2" style="color:rgba(255,255,255,.8)">
                        <i class="bi bi-check-circle-fill text-info fs-5"></i>
                        <span class="small fw-medium">Zéro contrainte</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="color:rgba(255,255,255,.8)">
                        <i class="bi bi-check-circle-fill text-info fs-5"></i>
                        <span class="small fw-medium">Eau contrôlée à chaque passage</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="color:rgba(255,255,255,.8)">
                        <i class="bi bi-check-circle-fill text-info fs-5"></i>
                        <span class="small fw-medium">Devis gratuit sous 24h</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <a href="#probleme" class="hero-scroll text-white text-decoration-none">
        <i class="bi bi-chevron-compact-down fs-2"></i>
    </a>
</section>


<!-- ============================================================
     LE PROBLÈME — Identification client
============================================================ -->
<section id="probleme" class="py-section bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">

                <span class="section-badge badge rounded-pill px-3 py-2 mb-3">Vous vous reconnaissez ?</span>
                <h2 class="display-6 fw-bold mb-5">
                    Une piscine, c'est du bonheur.<br>
                    <span class="text-muted fw-normal">Mais aussi du travail.</span>
                </h2>

                <div class="row g-4 text-start mt-2">

                    <div class="col-md-4">
                        <div class="problem-card p-4 rounded-4 h-100">
                            <div class="fs-1 mb-3">😓</div>
                            <h5 class="fw-bold mb-2">Pas le temps</h5>
                            <p class="text-muted mb-0">
                                Vous travaillez, vous avez une famille.
                                Entretenir la piscine chaque semaine,
                                c'est une contrainte de plus.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="problem-card p-4 rounded-4 h-100">
                            <div class="fs-1 mb-3">🟢</div>
                            <h5 class="fw-bold mb-2">Eau verte ou trouble</h5>
                            <p class="text-muted mb-0">
                                Le chlore, le pH, l'algaecide… vous ne
                                savez plus quoi mettre et l'eau ne
                                ressemble plus à rien.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="problem-card p-4 rounded-4 h-100">
                            <div class="fs-1 mb-3">🤷</div>
                            <h5 class="fw-bold mb-2">On ne sait jamais si c'est bon</h5>
                            <p class="text-muted mb-0">
                                Est-ce que l'eau est vraiment saine ?
                                Est-ce que le filtre fonctionne ?
                                On doute, on hésite.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     MA SOLUTION — Réponse au problème
============================================================ -->
<section id="solution" class="py-section" style="background:#f0f7ff;">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Texte -->
            <div class="col-lg-6">
                <span class="section-badge badge rounded-pill px-3 py-2 mb-3">La solution simple</span>
                <h2 class="display-6 fw-bold mb-4">
                    Je m'en occupe.<br>Vous profitez.
                </h2>
                <p class="lead text-muted mb-4">
                    Je viens chez vous régulièrement, je nettoie, je contrôle l'eau
                    et je traite si besoin. Quand vous arrivez au bord de votre
                    piscine, elle est propre, saine et prête.
                </p>

                <div class="d-flex flex-column gap-3 mb-4">
                    <?php
                    $bénéfices = [
                        ['icon' => 'bi-calendar-check',   'titre' => 'Un passage régulier et fiable',        'desc' => 'Vous choisissez la fréquence, je suis là.'],
                        ['icon' => 'bi-droplet-half',      'titre' => 'Une eau analysée à chaque visite',     'desc' => 'pH, chlore — tout est vérifié.'],
                        ['icon' => 'bi-chat-dots',         'titre' => 'Un compte-rendu après chaque passage', 'desc' => 'Je vous dis ce que j\'ai fait et l\'état de la piscine.'],
                        ['icon' => 'bi-telephone-outbound','titre' => 'Joignable facilement',                 'desc' => 'Un problème ? Un message et je réponds.'],
                    ];
                    foreach ($bénéfices as $b): ?>
                        <div class="d-flex align-items-start gap-3">
                            <div class="solution-icon bg-primary bg-opacity-10 text-primary rounded-3 flex-shrink-0">
                                <i class="bi <?= $b['icon'] ?> fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-semibold"><?= $b['titre'] ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($b['desc']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <a href="#contact" class="btn btn-primary rounded-pill px-5 py-3 fw-bold">
                    <i class="bi bi-calendar-plus me-2"></i>Je veux un devis gratuit
                </a>
            </div>

            <!-- Carte visuelle -->
            <div class="col-lg-6">
                <div class="card border-0 shadow rounded-4 p-4 p-md-5" style="background:linear-gradient(145deg,#0d3a6e,#0d6efd);">
                    <p class="text-white-50 small text-uppercase fw-bold mb-4 letter-spacing">Ce que vous gagnez</p>

                    <?php
                    $gains = [
                        ['emoji' => '⏰', 'txt' => 'Du temps libéré chaque semaine'],
                        ['emoji' => '💧', 'txt' => 'Une eau propre et saine en permanence'],
                        ['emoji' => '😌', 'txt' => 'La tranquillité d\'esprit'],
                        ['emoji' => '👶', 'txt' => 'Une piscine sûre pour vos enfants'],
                        ['emoji' => '🏠', 'txt' => 'Un équipement qui dure plus longtemps'],
                        ['emoji' => '☀️', 'txt' => 'Profiter de l\'été sans stress'],
                    ];
                    foreach ($gains as $g): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="fs-4"><?= $g['emoji'] ?></span>
                            <span class="text-white fw-medium"><?= htmlspecialchars($g['txt']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
     SERVICES — Ce que je fais concrètement
============================================================ -->
<section id="services" class="py-section bg-white">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-badge badge rounded-pill px-3 py-2 mb-3">Ce que je fais</span>
            <h2 class="display-6 fw-bold mb-3">Concrètement, voici mon travail</h2>
            <p class="text-muted col-lg-6 mx-auto">
                Pas de jargon, pas de surprise. Voilà exactement ce que je fais
                à chaque passage chez vous.
            </p>
        </div>

        <div class="row g-4">

            <?php
            $services = [
                [
                    'icon'  => 'bi-droplet-half',
                    'color' => 'primary',
                    'titre' => 'Nettoyage complet',
                    'desc'  => 'Aspiration du fond, brossage des parois, nettoyage du skimmer et des lignes d\'eau. Votre bassin est impeccable.',
                ],
                [
                    'icon'  => 'bi-eyedropper',
                    'color' => 'info',
                    'titre' => 'Contrôle de l\'eau',
                    'desc'  => 'Je mesure le pH, le chlore, l\'alcalinité à chaque passage et j\'ajuste si nécessaire. Eau saine garantie.',
                ],
                [
                    'icon'  => 'bi-gear',
                    'color' => 'warning',
                    'titre' => 'Entretien du filtre',
                    'desc'  => 'Rétrolavage régulier, vérification de la pompe et du système de filtration. Tout fonctionne comme il faut.',
                ],
                [
                    'icon'  => 'bi-arrow-clockwise',
                    'color' => 'success',
                    'titre' => 'Remise en route',
                    'desc'  => 'Au printemps, je réouvre votre piscine : retrait de la bâche, traitement de l\'eau, vérification des équipements.',
                ],
                [
                    'icon'  => 'bi-snow',
                    'color' => 'secondary',
                    'titre' => 'Hivernage',
                    'desc'  => 'En fin de saison, je prépare votre piscine pour l\'hiver : traitement, soufflage, protection. Rien à faire de votre côté.',
                ],
                [
                    'icon'  => 'bi-chat-dots',
                    'color' => 'danger',
                    'titre' => 'Compte-rendu à chaque visite',
                    'desc'  => 'Après chaque passage, je vous envoie un message avec ce que j\'ai fait et l\'état de l\'eau. Transparence totale.',
                ],
            ];
            foreach ($services as $s): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card card border-0 shadow-sm h-100 p-4">
                        <div class="service-icon bg-<?= $s['color'] ?> bg-opacity-10 text-<?= $s['color'] ?>">
                            <i class="bi <?= $s['icon'] ?> fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?= htmlspecialchars($s['titre']) ?></h5>
                        <p class="text-muted mb-0 small"><?= htmlspecialchars($s['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- ============================================================
     CONFIANCE — Pourquoi me faire confiance
============================================================ -->
<section id="confiance" class="py-section" style="background:#f8f9fa;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-badge badge rounded-pill px-3 py-2 mb-3">Pourquoi moi ?</span>
            <h2 class="display-6 fw-bold mb-3">Simple, honnête, fiable.</h2>
            <p class="text-muted col-lg-6 mx-auto">
                Pas une grande entreprise avec des sous-traitants. C'est moi qui viens,
                c'est moi que vous appelez, c'est moi qui connais votre piscine.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <?php
            $atouts = [
                ['icon' => 'bi-person-check',   'titre' => 'Toujours la même personne',   'desc' => 'C\'est moi qui viens à chaque fois. Pas de rotation de personnel, pas de surprise.'],
                ['icon' => 'bi-shield-check',   'titre' => 'Assuré et sérieux',            'desc' => 'J\'interviens avec le matériel adapté, en toute sécurité, et je suis assuré pour mes interventions.'],
                ['icon' => 'bi-geo-alt',        'titre' => 'Local, Côte d\'Azur',          'desc' => 'Je suis basé sur la Côte d\'Azur. Pas de délai, pas de frais de déplacement excessifs.'],
                ['icon' => 'bi-clock',          'titre' => 'Ponctuel et régulier',         'desc' => 'Je respecte mes engagements. Si je viens le jeudi, vous savez que je serai là le jeudi.'],
                ['icon' => 'bi-currency-euro',  'titre' => 'Tarifs clairs',                'desc' => 'Pas de frais cachés. Je vous dis combien ça coûte avant de commencer. C\'est tout.'],
                ['icon' => 'bi-chat-heart',     'titre' => 'Disponible et réactif',        'desc' => 'Un doute, une question, un problème urgent ? Je réponds vite, par téléphone ou WhatsApp.'],
            ];
            foreach ($atouts as $a): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="trust-card d-flex align-items-start gap-3 p-4 bg-white rounded-4 shadow-sm h-100">
                        <div class="trust-icon bg-primary bg-opacity-10 text-primary rounded-3 flex-shrink-0">
                            <i class="bi <?= $a['icon'] ?> fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold mb-1"><?= htmlspecialchars($a['titre']) ?></div>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($a['desc']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- ============================================================
     TARIFS
============================================================ -->
<section id="tarifs" class="py-section bg-white">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-badge badge rounded-pill px-3 py-2 mb-3">Tarifs transparents</span>
            <h2 class="display-6 fw-bold mb-3">Ce que ça coûte, clairement.</h2>
            <p class="text-muted col-lg-6 mx-auto">
                Les prix dépendent de la taille de votre piscine et de l'état de l'eau.
                Je vous donne un devis précis après un premier échange gratuit.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <?php
            $offres = [
                [
                    'icon'    => 'bi-calendar-event',
                    'color'   => 'primary',
                    'titre'   => 'Passage ponctuel',
                    'prix'    => '60 – 100€',
                    'unite'   => 'par passage',
                    'desc'    => 'Je viens une fois, je nettoie et contrôle l\'eau. Idéal pour une remise en ordre rapide.',
                    'featured'=> false,
                ],
                [
                    'icon'    => 'bi-calendar2-week',
                    'color'   => 'white',
                    'titre'   => '2 passages / mois',
                    'prix'    => '150 – 180€',
                    'unite'   => 'par mois',
                    'desc'    => 'La formule la plus choisie. Votre piscine est suivie régulièrement sans y penser.',
                    'featured'=> true,
                ],
                [
                    'icon'    => 'bi-calendar3',
                    'color'   => 'success',
                    'titre'   => 'Suivi hebdomadaire',
                    'prix'    => '180 – 300€',
                    'unite'   => 'par mois',
                    'desc'    => 'Un passage chaque semaine. Parfait pour les grandes piscines ou les locations saisonnières.',
                    'featured'=> false,
                ],
                [
                    'icon'    => 'bi-arrow-clockwise',
                    'color'   => 'warning',
                    'titre'   => 'Remise en route',
                    'prix'    => '180 – 300€',
                    'unite'   => 'par intervention',
                    'desc'    => 'Réouverture complète de votre piscine au printemps. Prête à l\'emploi.',
                    'featured'=> false,
                ],
                [
                    'icon'    => 'bi-snow',
                    'color'   => 'info',
                    'titre'   => 'Hivernage',
                    'prix'    => '150 – 250€',
                    'unite'   => 'par intervention',
                    'desc'    => 'Je prépare votre piscine pour l\'hiver. Protection complète, rien à faire.',
                    'featured'=> false,
                ],
            ];
            foreach ($offres as $o):
                if ($o['featured']): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="pricing-card pricing-featured card border-0 shadow h-100 text-center p-4 p-md-5 position-relative">
                            <span class="badge bg-white text-primary position-absolute top-0 start-50 translate-middle rounded-pill px-3 py-2 fw-semibold shadow-sm">
                                ★ La plus choisie
                            </span>
                            <i class="bi <?= $o['icon'] ?> fs-1 text-white mb-3 d-block mt-3"></i>
                            <h5 class="fw-bold mb-1 text-white"><?= htmlspecialchars($o['titre']) ?></h5>
                            <div class="pricing-price text-white"><?= $o['prix'] ?></div>
                            <p class="small mb-4" style="color:rgba(255,255,255,.7)"><?= htmlspecialchars($o['unite']) ?></p>
                            <p class="small mb-4" style="color:rgba(255,255,255,.8)"><?= htmlspecialchars($o['desc']) ?></p>
                            <a href="#contact" class="btn btn-light text-primary rounded-pill px-4 mt-auto fw-bold">Je veux cette formule</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="pricing-card card border-0 shadow-sm h-100 text-center p-4 p-md-5">
                            <i class="bi <?= $o['icon'] ?> fs-1 text-<?= $o['color'] ?> mb-3 d-block"></i>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($o['titre']) ?></h5>
                            <div class="pricing-price text-<?= $o['color'] ?>"><?= $o['prix'] ?></div>
                            <p class="text-muted small mb-4"><?= htmlspecialchars($o['unite']) ?></p>
                            <p class="text-muted small mb-4"><?= htmlspecialchars($o['desc']) ?></p>
                            <a href="#contact" class="btn btn-outline-<?= $o['color'] ?> rounded-pill px-4 mt-auto">Demander un devis</a>
                        </div>
                    </div>
                <?php endif;
            endforeach; ?>

        </div>

        <p class="text-center text-muted small mt-5">
            <i class="bi bi-info-circle me-1"></i>
            Tarifs indicatifs. Je vous donne un devis précis et gratuit après un premier échange.
            Aucun engagement.
        </p>

    </div>
</section>


<!-- ============================================================
     TÉMOIGNAGES — Preuve sociale
============================================================ -->
<section id="avis" class="py-section" style="background:#f0f7ff;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-badge badge rounded-pill px-3 py-2 mb-3">Ils me font confiance</span>
            <h2 class="display-6 fw-bold mb-3">Ce que disent mes clients</h2>
        </div>

        <div class="row g-4 justify-content-center">

            <?php
            $temoignages = [
                [
                    'nom'    => 'Sophie M.',
                    'ville'  => 'Antibes',
                    'note'   => 5,
                    'texte'  => 'Depuis qu\'il s\'occupe de ma piscine, je n\'y pense plus. L\'eau est toujours nickel, même après le weekend. Vraiment top.',
                    'avatar' => 'S',
                    'color'  => 'primary',
                ],
                [
                    'nom'    => 'Jean-Pierre L.',
                    'ville'  => 'Cannes',
                    'note'   => 5,
                    'texte'  => 'Très professionnel, ponctuel et honnête. Il m\'explique ce qu\'il fait à chaque passage. C\'est rassurant. Je recommande sans hésiter.',
                    'avatar' => 'J',
                    'color'  => 'success',
                ],
                [
                    'nom'    => 'Isabelle R.',
                    'ville'  => 'Nice',
                    'note'   => 5,
                    'texte'  => 'J\'avais l\'eau qui devenait verte tous les étés. Depuis qu\'il vient 2 fois par mois, aucun problème. Et le prix est raisonnable.',
                    'avatar' => 'I',
                    'color'  => 'info',
                ],
            ];
            foreach ($temoignages as $t): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <!-- Étoiles -->
                        <div class="mb-3">
                            <?php for ($i = 0; $i < $t['note']; $i++): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endfor; ?>
                        </div>
                        <!-- Texte -->
                        <p class="text-muted mb-4 fst-italic">
                            "<?= htmlspecialchars($t['texte']) ?>"
                        </p>
                        <!-- Auteur -->
                        <div class="d-flex align-items-center gap-3 mt-auto">
                            <div class="avatar-initiale bg-<?= $t['color'] ?> bg-opacity-15 text-<?= $t['color'] ?> rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                 style="width:44px;height:44px;flex-shrink:0;">
                                <?= $t['avatar'] ?>
                            </div>
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($t['nom']) ?></div>
                                <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($t['ville']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- ============================================================
     CALL-TO-ACTION FINAL + FORMULAIRE
============================================================ -->
<section id="contact" class="py-section bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="text-center mb-5">
                    <span class="section-badge badge rounded-pill px-3 py-2 mb-3">C'est simple et gratuit</span>
                    <h2 class="display-6 fw-bold mb-3">
                        Prêt à ne plus vous occuper<br>de votre piscine ?
                    </h2>
                    <p class="text-muted">
                        Remplissez le formulaire ou appelez-moi directement.
                        Je vous rappelle sous 24h avec un devis clair et sans engagement.
                    </p>
                    <!-- Boutons d'action rapide -->
                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-4 mb-2">
                        <a href="tel:<?= $tel ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-telephone-fill me-2"></i>Appeler maintenant
                        </a>
                        <a href="https://wa.me/<?= $waNumber ?>?text=<?= $waText ?>"
                           target="_blank" rel="noopener"
                           class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-whatsapp me-2"></i>WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Alertes formulaire -->
                <div id="formSuccess" class="alert alert-success d-flex gap-3 rounded-3 mb-4 d-none" role="alert">
                    <i class="bi bi-check-circle-fill flex-shrink-0 fs-4 mt-1"></i>
                    <div>
                        <strong>Message envoyé !</strong><br>
                        <span id="formSuccessMsg"></span>
                    </div>
                </div>
                <div id="formError" class="alert alert-danger d-flex gap-3 rounded-3 mb-4 d-none" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 fs-4 mt-1"></i>
                    <span id="formErrorMsg">Une erreur s'est produite. Veuillez réessayer.</span>
                </div>

                <!-- Formulaire -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form id="rdvForm" novalidate>

                            <!-- Coordonnées -->
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 letter-spacing">
                                <i class="bi bi-person me-2 text-primary"></i>Vos coordonnées
                            </h6>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control rounded-3" name="first_name" placeholder="Jean" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control rounded-3" name="last_name" placeholder="Dupont" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control rounded-3" name="phone" placeholder="06 12 34 56 78" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control rounded-3" name="email" placeholder="jean@email.fr" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Adresse de la piscine <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control rounded-3" name="address" placeholder="12 avenue de la Mer, 06000 Nice" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Piscine -->
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 letter-spacing">
                                <i class="bi bi-droplet me-2 text-primary"></i>Votre piscine
                            </h6>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Type de piscine</label>
                                    <select class="form-select rounded-3" name="pool_type">
                                        <option value="">— Sélectionner —</option>
                                        <option>Creusée (béton / liner)</option>
                                        <option>Hors-sol</option>
                                        <option>Semi-enterrée</option>
                                        <option>Spa / Jacuzzi</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Taille approximative</label>
                                    <input type="text" class="form-control rounded-3" name="pool_size" placeholder="Ex : 8×4m">
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Demande -->
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 letter-spacing">
                                <i class="bi bi-clipboard-check me-2 text-primary"></i>Ce que vous voulez
                            </h6>
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Prestation <span class="text-danger">*</span></label>
                                    <select class="form-select rounded-3" name="service" required>
                                        <option value="">— Sélectionner —</option>
                                        <option>Entretien régulier (2×/mois)</option>
                                        <option>Entretien hebdomadaire</option>
                                        <option>Passage ponctuel</option>
                                        <option>Remise en route</option>
                                        <option>Hivernage</option>
                                        <option>Je ne sais pas encore</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-medium">Quand voulez-vous commencer ?</label>
                                    <input type="date" class="form-control rounded-3" name="desired_date"
                                           min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium">Dites-moi en quelques mots</label>
                                    <textarea class="form-control rounded-3" name="message" rows="3"
                                              placeholder="État actuel de l'eau, fréquence souhaitée, questions…"></textarea>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" id="submitBtn"
                                        class="btn btn-primary btn-lg rounded-pill py-3 fw-bold">
                                    <span id="submitText">
                                        <i class="bi bi-send me-2"></i>Envoyer ma demande
                                    </span>
                                    <span id="submitSpinner" class="d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Envoi…
                                    </span>
                                </button>
                            </div>

                            <p class="text-muted text-center small mt-3 mb-0">
                                <i class="bi bi-lock me-1"></i>
                                Vos informations restent confidentielles. Aucun engagement.
                            </p>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     FOOTER
============================================================ -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-droplet-fill text-info fs-4"></i>
                    <span class="fw-bold fs-5">AquaMobile</span>
                </div>
                <p class="small mb-1" style="color:rgba(255,255,255,.6)">
                    Entretien de piscine à domicile — Côte d'Azur
                </p>
                <a href="tel:<?= $tel ?>" class="text-info text-decoration-none fw-semibold">
                    <i class="bi bi-telephone me-1"></i><?= $telDisplay ?>
                </a>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex flex-wrap justify-content-md-end gap-3 mb-3">
                    <a href="#solution"  class="text-decoration-none small" style="color:rgba(255,255,255,.6)">Ma solution</a>
                    <a href="#services"  class="text-decoration-none small" style="color:rgba(255,255,255,.6)">Services</a>
                    <a href="#tarifs"    class="text-decoration-none small" style="color:rgba(255,255,255,.6)">Tarifs</a>
                    <a href="#avis"      class="text-decoration-none small" style="color:rgba(255,255,255,.6)">Avis</a>
                    <a href="#contact"   class="text-decoration-none small" style="color:rgba(255,255,255,.6)">Contact</a>
                    <a href="admin/login.php" class="text-decoration-none small" style="color:rgba(255,255,255,.25)">Admin</a>
                </div>
                <p class="small mb-0" style="color:rgba(255,255,255,.35)">
                    © <?= date('Y') ?> AquaMobile. Tous droits réservés.
                </p>
            </div>
        </div>
    </div>
</footer>


<!-- ============================================================
     BOUTONS FLOTTANTS — WhatsApp + Appel
============================================================ -->
<div class="floating-actions">
    <a href="tel:<?= $tel ?>"
       class="floating-btn floating-call"
       title="Appeler maintenant"
       aria-label="Appeler">
        <i class="bi bi-telephone-fill"></i>
    </a>
    <a href="https://wa.me/<?= $waNumber ?>?text=<?= $waText ?>"
       target="_blank" rel="noopener"
       class="floating-btn floating-wa"
       title="WhatsApp"
       aria-label="WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
