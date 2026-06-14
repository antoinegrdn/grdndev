<?php
session_start();

// Récupère les messages flash (succès ou erreur)
$flash_success = isset($_SESSION['success']) ? $_SESSION['success'] : null;
$flash_error   = isset($_SESSION['error'])   ? $_SESSION['error']   : null;
unset($_SESSION['success'], $_SESSION['error']);

$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="MecaMobile - Mécanicien mobile à domicile sur Cannes, Antibes, Grasse et alentours. Entretien, freinage, batterie directement chez vous." />
  <title>MecaMobile – Mécanicien à domicile</title>

  <!-- Bootstrap 5.3 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <!-- CSS personnalisé -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>

<!-- ========================================================
     HEADER FIXE
======================================================== -->
<header id="header" class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="#accueil">
      <i class="bi bi-wrench-adjustable-circle-fill text-danger fs-3"></i>
      <span class="fw-bold">Meca<span class="text-danger">Mobile</span></span>
    </a>

    <!-- Toggler mobile -->
    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-controls="navMenu" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="#accueil">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#tarifs">Tarifs</a></li>
        <li class="nav-item"><a class="nav-link" href="#rdv">Rendez-vous</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item ms-lg-2">
          <a class="btn btn-whatsapp btn-sm"
             href="https://wa.me/33600000000?text=Bonjour%2C%20je%20souhaite%20prendre%20rendez-vous%20pour%20mon%20v%C3%A9hicule."
             target="_blank" rel="noopener noreferrer">
            <i class="bi bi-whatsapp me-1"></i>WhatsApp
          </a>
        </li>
      </ul>
    </div>

  </div>
</header>

<!-- ========================================================
     MESSAGES FLASH
======================================================== -->
<?php if ($flash_success): ?>
<div class="alert alert-success alert-dismissible fade show flash-alert" role="alert">
  <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($flash_success) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($flash_error): ?>
<div class="alert alert-danger alert-dismissible fade show flash-alert" role="alert">
  <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($flash_error) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ========================================================
     SECTION HERO
======================================================== -->
<section id="accueil" class="hero-section d-flex align-items-center">
  <div class="container text-center text-white">

    <span class="badge bg-danger text-white mb-3 py-2 px-3 fs-6">
      <i class="bi bi-geo-alt-fill me-1"></i>Cannes · Antibes · Grasse · Cagnes-sur-Mer
    </span>

    <h1 class="hero-title fw-bold">
      Mécanicien <span class="text-danger">mobile</span><br>à domicile
    </h1>

    <p class="hero-subtitle mx-auto">
      Entretien courant, freinage et petites interventions directement chez vous.
      Gagnez du temps, je me déplace.
    </p>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
      <a href="#rdv" class="btn btn-danger btn-lg btn-rounded px-5">
        <i class="bi bi-calendar-check me-2"></i>Prendre rendez-vous
      </a>
      <a href="https://wa.me/33600000000?text=Bonjour%2C%20je%20souhaite%20prendre%20rendez-vous%20pour%20mon%20v%C3%A9hicule."
         class="btn btn-whatsapp btn-lg btn-rounded px-5"
         target="_blank" rel="noopener noreferrer">
        <i class="bi bi-whatsapp me-2"></i>Me contacter sur WhatsApp
      </a>
    </div>

    <!-- Badges de réassurance -->
    <div class="hero-badges d-flex flex-wrap justify-content-center gap-4 mt-5">
      <div class="hero-badge">
        <i class="bi bi-shield-check text-danger fs-4"></i>
        <span>Intervention sécurisée</span>
      </div>
      <div class="hero-badge">
        <i class="bi bi-clock-history text-danger fs-4"></i>
        <span>Rapide &amp; flexible</span>
      </div>
      <div class="hero-badge">
        <i class="bi bi-currency-euro text-danger fs-4"></i>
        <span>Prix transparents</span>
      </div>
    </div>

  </div>
</section>

<!-- ========================================================
     SECTION SERVICES
======================================================== -->
<section id="services" class="section-padding">
  <div class="container">

    <div class="section-header text-center mb-5">
      <span class="section-badge">Ce que je propose</span>
      <h2 class="section-title">Mes <span class="text-danger">services</span></h2>
      <p class="section-subtitle">Des prestations d'entretien et de réparation réalisées directement à votre domicile ou sur votre lieu de travail.</p>
    </div>

    <div class="row g-4">

      <!-- Carte 1 -->
      <div class="col-sm-6 col-lg-4">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-droplet-fill"></i>
          </div>
          <h3 class="service-title">Vidange + filtre à huile</h3>
          <p class="service-desc">Vidange complète et remplacement du filtre à huile pour préserver votre moteur.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

      <!-- Carte 2 -->
      <div class="col-sm-6 col-lg-4">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-wind"></i>
          </div>
          <h3 class="service-title">Vidange + filtre huile + filtre habitacle</h3>
          <p class="service-desc">Pack complet pour un air sain dans l'habitacle et un moteur bien lubrifié.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

      <!-- Carte 3 -->
      <div class="col-sm-6 col-lg-4">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-tools"></i>
          </div>
          <h3 class="service-title">Entretien périodique complet</h3>
          <p class="service-desc">Révision complète selon le carnet d'entretien de votre véhicule.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

      <!-- Carte 4 -->
      <div class="col-sm-6 col-lg-4">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-circle"></i>
          </div>
          <h3 class="service-title">Changement de plaquettes de frein</h3>
          <p class="service-desc">Remplacement des plaquettes avant ou arrière pour une sécurité optimale.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

      <!-- Carte 5 -->
      <div class="col-sm-6 col-lg-4">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-disc"></i>
          </div>
          <h3 class="service-title">Plaquettes + disques de frein</h3>
          <p class="service-desc">Remplacement des plaquettes et disques avant ou arrière pour des freins neufs.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

      <!-- Carte 6 -->
      <div class="col-sm-6 col-lg-4">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-battery-charging"></i>
          </div>
          <h3 class="service-title">Remplacement de batterie</h3>
          <p class="service-desc">Diagnostic et remplacement de batterie sans déplacer votre voiture.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

      <!-- Carte 7 - full width centré -->
      <div class="col-sm-6 col-lg-4 mx-auto">
        <div class="service-card h-100">
          <div class="service-icon">
            <i class="bi bi-lightbulb"></i>
          </div>
          <h3 class="service-title">Ampoules &amp; petites interventions</h3>
          <p class="service-desc">Remplacement d'ampoules, petites réparations et diagnostics rapides à domicile.</p>
          <a href="#rdv" class="btn btn-outline-danger btn-sm btn-rounded mt-auto">Prendre RDV</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================
     SECTION TARIFS
======================================================== -->
<section id="tarifs" class="section-padding bg-dark-section">
  <div class="container">

    <div class="section-header text-center mb-5">
      <span class="section-badge">Grille tarifaire</span>
      <h2 class="section-title text-white">Nos <span class="text-danger">tarifs</span></h2>
      <p class="section-subtitle text-white-50">
        Les prix indiqués correspondent uniquement à la <strong class="text-white">main d'œuvre</strong>.<br>
        Les pièces sont à fournir par le client ou facturées séparément.
      </p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-lg-8">
        <div class="price-table">

          <div class="price-row">
            <div class="price-service">
              <i class="bi bi-droplet-fill text-danger me-2"></i>
              Vidange + filtre huile
            </div>
            <div class="price-value">100 € – 120 €</div>
          </div>

          <div class="price-row">
            <div class="price-service">
              <i class="bi bi-wind text-danger me-2"></i>
              Vidange + filtre huile + filtre habitacle
            </div>
            <div class="price-value">120 € – 140 €</div>
          </div>

          <div class="price-row">
            <div class="price-service">
              <i class="bi bi-tools text-danger me-2"></i>
              Entretien complet
            </div>
            <div class="price-value">140 € – 180 €</div>
          </div>

          <div class="price-row">
            <div class="price-service">
              <i class="bi bi-circle text-danger me-2"></i>
              Plaquettes avant ou arrière
            </div>
            <div class="price-value">120 € – 150 €</div>
          </div>

          <div class="price-row">
            <div class="price-service">
              <i class="bi bi-disc text-danger me-2"></i>
              Plaquettes + disques avant ou arrière
            </div>
            <div class="price-value">150 € – 180 €</div>
          </div>

          <div class="price-row">
            <div class="price-service">
              <i class="bi bi-battery-charging text-danger me-2"></i>
              Batterie
            </div>
            <div class="price-value">40 € – 60 €</div>
          </div>

          <div class="price-row price-row--last">
            <div class="price-service">
              <i class="bi bi-lightbulb text-danger me-2"></i>
              Petite intervention
            </div>
            <div class="price-value">à partir de 30 €</div>
          </div>

        </div>

        <!-- Mention déplacement -->
        <div class="price-mention text-center mt-4">
          <i class="bi bi-geo-alt-fill text-danger me-1"></i>
          <strong>Déplacement inclus</strong> dans la zone locale (Cannes, Antibes, Grasse, Cagnes-sur-Mer).
          Supplément possible hors secteur.
        </div>

      </div>
    </div>

    <div class="text-center mt-5">
      <a href="#rdv" class="btn btn-danger btn-lg btn-rounded px-5">
        <i class="bi bi-calendar-check me-2"></i>Prendre rendez-vous
      </a>
    </div>

  </div>
</section>

<!-- ========================================================
     SECTION POURQUOI CHOISIR MECAMOBILE
======================================================== -->
<section id="pourquoi" class="section-padding">
  <div class="container">

    <div class="section-header text-center mb-5">
      <span class="section-badge">Nos atouts</span>
      <h2 class="section-title">Pourquoi choisir <span class="text-danger">MecaMobile</span> ?</h2>
    </div>

    <div class="row g-4 text-center">

      <div class="col-sm-6 col-lg-3">
        <div class="argument-card">
          <div class="argument-icon">
            <i class="bi bi-house-check-fill"></i>
          </div>
          <h4 class="argument-title">Intervention à domicile</h4>
          <p class="argument-desc">Je viens chez vous, à votre domicile ou sur votre lieu de travail. Zéro contrainte de déplacement.</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="argument-card">
          <div class="argument-icon">
            <i class="bi bi-hourglass-split"></i>
          </div>
          <h4 class="argument-title">Gain de temps</h4>
          <p class="argument-desc">Pas de trajet en garage, pas d'attente. Votre voiture est réparée pendant que vous vaquéz à vos occupations.</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="argument-card">
          <div class="argument-icon">
            <i class="bi bi-tags-fill"></i>
          </div>
          <h4 class="argument-title">Prix clairs</h4>
          <p class="argument-desc">Des tarifs affichés sans surprise. Devis transparent avant toute intervention, main d'œuvre et déplacement inclus.</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="argument-card">
          <div class="argument-icon">
            <i class="bi bi-chat-dots-fill"></i>
          </div>
          <h4 class="argument-title">Contact rapide</h4>
          <p class="argument-desc">Réponse rapide par WhatsApp, email ou formulaire. Je m'engage à vous répondre sous 24h.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================
     SECTION FORMULAIRE RENDEZ-VOUS
======================================================== -->
<section id="rdv" class="section-padding bg-dark-section">
  <div class="container">

    <div class="section-header text-center mb-5">
      <span class="section-badge">Réservation</span>
      <h2 class="section-title text-white">Prendre <span class="text-danger">rendez-vous</span></h2>
      <p class="section-subtitle text-white-50">Remplissez le formulaire ci-dessous, je vous confirme le créneau rapidement.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="form-card">

          <form id="appointmentForm" action="send_appointment.php" method="POST" novalidate>

            <!-- Ligne 1 : Nom / Prénom -->
            <div class="row g-3">
              <div class="col-md-6">
                <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" id="nom" name="nom" class="form-control form-control-dark"
                       placeholder="Dupont" required maxlength="100" />
                <div class="invalid-feedback">Veuillez saisir votre nom.</div>
              </div>
              <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                <input type="text" id="prenom" name="prenom" class="form-control form-control-dark"
                       placeholder="Jean" required maxlength="100" />
                <div class="invalid-feedback">Veuillez saisir votre prénom.</div>
              </div>
            </div>

            <!-- Ligne 2 : Téléphone / Email -->
            <div class="row g-3 mt-1">
              <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                <input type="tel" id="telephone" name="telephone" class="form-control form-control-dark"
                       placeholder="06 12 34 56 78" required maxlength="20" />
                <div class="invalid-feedback">Veuillez saisir votre numéro de téléphone.</div>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" class="form-control form-control-dark"
                       placeholder="jean.dupont@email.com" required maxlength="150" />
                <div class="invalid-feedback">Veuillez saisir un email valide.</div>
              </div>
            </div>

            <!-- Ligne 3 : Adresse -->
            <div class="row g-3 mt-1">
              <div class="col-12">
                <label for="adresse" class="form-label">Adresse / lieu d'intervention <span class="text-danger">*</span></label>
                <input type="text" id="adresse" name="adresse" class="form-control form-control-dark"
                       placeholder="12 rue des Fleurs, 06400 Cannes" required maxlength="255" />
                <div class="invalid-feedback">Veuillez indiquer l'adresse d'intervention.</div>
              </div>
            </div>

            <!-- Ligne 4 : Véhicule -->
            <div class="row g-3 mt-1">
              <div class="col-md-8">
                <label for="vehicule" class="form-label">Marque et modèle du véhicule <span class="text-danger">*</span></label>
                <input type="text" id="vehicule" name="vehicule" class="form-control form-control-dark"
                       placeholder="Renault Clio IV 1.5 dCi" required maxlength="150" />
                <div class="invalid-feedback">Veuillez indiquer la marque et le modèle.</div>
              </div>
              <div class="col-md-4">
                <label for="immatriculation" class="form-label">Immatriculation <span class="text-danger">*</span></label>
                <input type="text" id="immatriculation" name="immatriculation" class="form-control form-control-dark"
                       placeholder="AA-123-BB" required maxlength="20" />
                <div class="invalid-feedback">Veuillez saisir la plaque.</div>
              </div>
            </div>

            <!-- Ligne 5 : Service -->
            <div class="row g-3 mt-1">
              <div class="col-12">
                <label for="service" class="form-label">Service demandé <span class="text-danger">*</span></label>
                <select id="service" name="service" class="form-select form-select-dark" required>
                  <option value="" disabled selected>-- Choisissez une prestation --</option>
                  <option value="Vidange + filtre huile">Vidange + filtre huile</option>
                  <option value="Vidange + filtre huile + filtre habitacle">Vidange + filtre huile + filtre habitacle</option>
                  <option value="Entretien complet">Entretien complet</option>
                  <option value="Plaquettes de frein">Plaquettes de frein</option>
                  <option value="Plaquettes + disques">Plaquettes + disques</option>
                  <option value="Batterie">Batterie</option>
                  <option value="Petite intervention">Petite intervention</option>
                  <option value="Autre demande">Autre demande</option>
                </select>
                <div class="invalid-feedback">Veuillez sélectionner un service.</div>
              </div>
            </div>

            <!-- Ligne 6 : Date / Créneau -->
            <div class="row g-3 mt-1">
              <div class="col-md-6">
                <label for="date_souhaitee" class="form-label">Date souhaitée <span class="text-danger">*</span></label>
                <input type="date" id="date_souhaitee" name="date_souhaitee" class="form-control form-control-dark"
                       required min="<?= date('Y-m-d', strtotime('+1 day')) ?>" />
                <div class="invalid-feedback">Veuillez choisir une date.</div>
              </div>
              <div class="col-md-6">
                <label for="creneau" class="form-label">Créneau souhaité <span class="text-danger">*</span></label>
                <select id="creneau" name="creneau" class="form-select form-select-dark" required>
                  <option value="" disabled selected>-- Choisissez un créneau --</option>
                  <option value="Matin (8h - 12h)">Matin (8h – 12h)</option>
                  <option value="Après-midi (12h - 18h)">Après-midi (12h – 18h)</option>
                  <option value="Flexible">Flexible (peu importe)</option>
                </select>
                <div class="invalid-feedback">Veuillez choisir un créneau.</div>
              </div>
            </div>

            <!-- Ligne 7 : Message -->
            <div class="row g-3 mt-1">
              <div class="col-12">
                <label for="message" class="form-label">Message complémentaire</label>
                <textarea id="message" name="message" class="form-control form-control-dark"
                          rows="4" placeholder="Décrivez votre problème ou toute information utile..." maxlength="2000"></textarea>
              </div>
            </div>

            <!-- Mentions + Bouton -->
            <div class="row mt-4">
              <div class="col-12">
                <p class="form-mention text-muted small">
                  <i class="bi bi-lock-fill me-1"></i>
                  Vos données sont utilisées uniquement pour le traitement de votre demande de rendez-vous.
                </p>
                <button type="submit" class="btn btn-danger btn-lg btn-rounded w-100" id="submitBtn">
                  <i class="bi bi-send-fill me-2"></i>Envoyer ma demande
                </button>
              </div>
            </div>

          </form>

        </div>
      </div>
    </div>

  </div>
</section>

<!-- ========================================================
     SECTION CONTACT
======================================================== -->
<section id="contact" class="section-padding">
  <div class="container">

    <div class="section-header text-center mb-5">
      <span class="section-badge">Nous joindre</span>
      <h2 class="section-title">Contactez <span class="text-danger">MecaMobile</span></h2>
    </div>

    <div class="row g-4 justify-content-center text-center">

      <div class="col-sm-6 col-lg-3">
        <div class="contact-card">
          <div class="contact-icon">
            <i class="bi bi-telephone-fill"></i>
          </div>
          <h5 class="contact-label">Téléphone</h5>
          <a href="tel:+33600000000" class="contact-value">06 00 00 00 00</a>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="contact-card">
          <div class="contact-icon">
            <i class="bi bi-envelope-fill"></i>
          </div>
          <h5 class="contact-label">Email</h5>
          <a href="mailto:contact@mecamobile.fr" class="contact-value">contact@mecamobile.fr</a>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="contact-card">
          <div class="contact-icon">
            <i class="bi bi-geo-alt-fill"></i>
          </div>
          <h5 class="contact-label">Zone d'intervention</h5>
          <p class="contact-value mb-0">Cannes · Antibes · Grasse<br>Cagnes-sur-Mer et alentours</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="contact-card">
          <div class="contact-icon contact-icon--whatsapp">
            <i class="bi bi-whatsapp"></i>
          </div>
          <h5 class="contact-label">WhatsApp</h5>
          <a href="https://wa.me/33600000000?text=Bonjour%2C%20je%20souhaite%20prendre%20rendez-vous%20pour%20mon%20v%C3%A9hicule."
             class="btn btn-whatsapp btn-rounded btn-sm mt-2"
             target="_blank" rel="noopener noreferrer">
            Nous écrire
          </a>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ========================================================
     FOOTER
======================================================== -->
<footer class="footer">
  <div class="container text-center">
    <p class="footer-brand mb-1">
      <i class="bi bi-wrench-adjustable-circle-fill text-danger me-1"></i>
      <strong>MecaMobile</strong>
    </p>
    <p class="footer-copy mb-0">
      &copy; <?= $current_year ?> MecaMobile – Mécanicien mobile à domicile.
      Cannes, Antibes, Grasse, Cagnes-sur-Mer et alentours.
    </p>
    <p class="footer-legal mt-2">
      <small>Site réservé aux particuliers. Toutes interventions sous réserve de disponibilité.</small>
    </p>
  </div>
</footer>

<!-- ========================================================
     BOUTON FLOTTANT WHATSAPP
======================================================== -->
<a href="https://wa.me/33600000000?text=Bonjour%2C%20je%20souhaite%20prendre%20rendez-vous%20pour%20mon%20v%C3%A9hicule."
   class="whatsapp-float"
   target="_blank" rel="noopener noreferrer"
   title="Nous contacter sur WhatsApp">
  <i class="bi bi-whatsapp"></i>
  <span class="whatsapp-float-label">WhatsApp</span>
</a>

<!-- Bootstrap 5.3 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- JS personnalisé -->
<script src="assets/js/main.js"></script>
</body>
</html>
