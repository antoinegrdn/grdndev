<?php
  include "../includes/header.php";
?>

    <div class="container py-5 hero-section">
        <div class="animate-on-scroll p-4 rounded mb-4">
            <h2 class="h4 pack-starter"> Starter Pack - <strong>Offre de Lancement à 800 € TTC</strong></h2>
            <p>Idéal pour se lancer rapidement sur le web avec un site vitrine simple, efficace et professionnel.</p>
            <ul>
                <li>Site 100% responsive (PC, tablette, mobile)</li>
                <li>Design personnalisé (couleurs, logo, structure)</li>
                <li>Formulaire de contact fonctionnel avec PHPMailer</li>
                <li>Pages incluses : Accueil - Services - Contact</li>
                <li>Mise en ligne incluse (OVH ou autre)</li>
                <li>Délais rapides : 7 à 10 jours</li>
            </ul>
            <a href="contact.php" class="btn btn-primary btn-lg btn-offer-starter" data-bs-toggle="modal" data-bs-target="#formModal">Choisir cette offre</a>

        </div>

        <div class="animate-on-scroll p-4 rounded mb-4">
            <h2 class="h4 pack-standard">Offre Standard - <strong>1200 € TTC</strong></h2>
            <p>Une solution plus complète pour les professionnels souhaitant présenter leurs services de manière plus détaillée.</p>
            <ul>
                <li>Jusqu’à 6 pages (Accueil, Services, À propos, Réalisations, Avis, Contact)</li>
                <li>Galerie photo dynamique (JS + effet lightbox)</li>
                <li>Affichage d'avis clients (slider ou liste)</li>
                <li>Formulaire de contact avancé (objet + confirmation)</li>
                <li>Design responsive & plus travaillé (effets visuels, animations au scroll)</li>
                <li>Référencement naturel optimisé (balises SEO, structure propre)</li>
                <li>Hébergement + nom de domaine (si besoin)</li>
            </ul>
            <p class="mt-3"><strong>Délai :</strong> 10 à 15 jours ouvrés selon retour client</p>
            <a href="#" class="btn btn-primary btn-lg btn-offer-standard" data-bs-toggle="modal" data-bs-target="#formModal">Choisir cette offre</a>

        </div>

        <div class="animate-on-scroll p-4 rounded mb-4">
            <h2 class="h4 pack-premium">Offre Premium - <strong>2000 € TTC</strong></h2>
            <p>Le pack le plus complet pour mettre en valeur votre activité avec des fonctionnalités avancées et un design impactant.</p>
            <ul>
                <li>Site complet de 8 à 10 pages</li>
                <li>Animations fluides (scroll reveal, carrousel, galeries filtrables)</li>
                <li>Section “Devis express” ou “Demande de RDV” interactive</li>
                <li>Google Maps intégré + lien WhatsApp ou Messenger</li>
                <li>FAQ dynamique (accordéon)</li>
                <li>Insertion de vidéos (présentation, témoignages, etc.)</li>
                <li>Optimisation SEO (métas, performance, sitemap, indexation)</li>
                <li>Maintenance offerte pendant 1 mois (petits ajustements)</li>
                <li>Accompagnement à la prise en main du site (tuto vidéo ou PDF)</li>
            </ul>
            <p class="mt-3"><strong>Délai :</strong> 15 à 20 jours ouvrés (selon retour client)</p>
            <a href="#" class="btn btn-primary btn-lg btn-offer-premium" data-bs-toggle="modal" data-bs-target="#formModal">Choisir cette offre</a>

        </div>

    <div class="container my-5">
    <h2 class="text-center mb-4">Comparatif des Offres</h2>
    <div class="animate-on-scroll table-responsive">
        <table class="table table-light text-dark table-bordered text-center align-middle">
        <thead class="table-primary text-dark">
            <tr>
            <th>Fonctionnalités</th>
            <th>Starter<br><span class="text-muted">800 € TTC</span></th>
            <th>Standard<br><span class="text-muted">1200 € TTC</span></th>
            <th>Premium<br><span class="text-muted">2000 € TTC</span></th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td>Nombre de pages</td>
            <td>3</td>
            <td>6</td>
            <td>8 à 10</td>
            </tr>
            <tr>
            <td>Design responsive</td>
            <td>✔️</td>
            <td>✔️</td>
            <td>✔️</td>
            </tr>
            <tr>
            <td>Formulaire de contact</td>
            <td>Basique</td>
            <td>Avancé (objet + message)</td>
            <td>Avancé + confirmation JS</td>
            </tr>
            <tr>
            <td>Galerie photo</td>
            <td>–</td>
            <td>✔️</td>
            <td>✔️ + filtrage</td>
            </tr>
            <tr>
            <td>Avis clients</td>
            <td>–</td>
            <td>✔️ (liste)</td>
            <td>✔️ (carrousel/slider)</td>
            </tr>
            <tr>
            <td>Animations / JS</td>
            <td>–</td>
            <td>Basique</td>
            <td>✔️ (scroll, slider, accordéon)</td>
            </tr>
            <tr>
            <td>Référencement (SEO)</td>
            <td>Basique</td>
            <td>Optimisé</td>
            <td>Optimisé + sitemap</td>
            </tr>
            <tr>
            <td>Nom de domaine / hébergement</td>
            <td>Sur demande</td>
            <td>✔️</td>
            <td>✔️</td>
            </tr>
            <tr>
            <td>Maintenance offerte</td>
            <td>–</td>
            <td>–</td>
            <td>1 mois inclus</td>
            </tr>
            <tr>
            <td>Délai de livraison</td>
            <td>7 à 10 jours</td>
            <td>10 à 15 jours</td>
            <td>15 à 20 jours</td>
            </tr>
            <tr class="table-primary text-dark fw-grey">
            <td><p></p></td>
            <td><p></p></td>
            <td><p></p></td>
            <td><p></p></td>
            </tr>
        </tbody>
        </table>
    </div>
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
  include '../includes/footer.php'
?>
