<?php
include "../includes/header.php";
?>

  <div class="container py-5 hero-section">
    <h1 class="text-center mb-4">Pack Site Vitrine Artisan</h1>

    <div class="rounded p-4 mb-4">
      <h2 class="h4">Offre de Lancement : <strong>800 € TTC</strong></h2>
      <p class="mb-0">Site complet, responsive et mis en ligne en 7 à 10 jours ouvrés.</p>
    </div>

    <div class="animate-on-scroll mb-4">
      <h3>✅ Ce qui est inclus :</h3>
      <ul>
        <li>Page d’accueil sur mesure</li>
        <li>Page "À propos" / Bio</li>
        <li>Page "Services"</li>
        <li>Formulaire de contact avec PHPMailer</li>
        <li>Mentions légales + politique de confidentialité</li>
        <li>Design responsive Bootstrap</li>
        <li>Mise en ligne (OVH ou autre)</li>
        <li>Optimisation SEO basique</li>
      </ul>
    </div>

    <div class="animate-on-scroll mb-4">
      <h3>📂 À fournir :</h3>
      <ul>
        <li>Logo (si existant)</li>
        <li>Textes de présentation</li>
        <li>Photos (portrait, chantiers, produits...)</li>
        <li>Coordonnées (téléphone, mail, adresse)</li>
      </ul>
    </div>

    <div class="animate-on-scroll mb-4">
      <h3>🛠️ Options supplémentaires (sur demande) :</h3>
      <ul>
        <li>Galerie photos / réalisations</li>
        <li>Google Maps</li>
        <li>Avis clients</li>
        <li>Formulaire de devis</li>
        <li>Réseaux sociaux intégrés</li>
      </ul>
    </div>

    <div class="animate-on-scroll text-center p-4 rounded">
      <p class="mb-0"><strong>⚡ Bonus lancement :</strong> Tarif réduit en échange d’un avis client et l’autorisation d’ajouter le site à mon portfolio.</p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
      // Animation d'apparition au scroll
  document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("fade-in");
        }
      });
    }, {
      threshold: 0.2
    });

    elements.forEach(el => observer.observe(el));
  });
  </script>


<?php    
  include 'contact.php';
  include '../includes/footer.php';
?>