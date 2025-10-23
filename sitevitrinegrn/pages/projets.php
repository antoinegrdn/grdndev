
<?php 
    include '../includes/header.php';
?>


<section id="projects" class="py-5">
  <div class="container hero-section">
    <h2 class= mb-5 fw-bold">Mes projets</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card project-card">
          <img src="../img/site-artisan.jpg" class="card-img-top img-fluid" alt="Projet 1">
          <div class="card-body">
            <h5 class="card-title">Site Artisan</h5>
            <p class="card-text">Un site vitrine responsive pour un artisan local (HTML/CSS/PHP).</p>
            <a href="https://grdndev.fr/projet-artisan/index.php" class="btn btn-primary">Voir le projet</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card project-card">
          <img src="https://via.placeholder.com/600x300" class="card-img-top" alt="Projet 1">
          <div class="card-body">
            <h5 class="card-title">Outil de gestion</h5>
            <p class="card-text">Un outil pour micro et auto entrepreneur simple et efficace</p>
            <a href="https://grdndev.fr/monapp/public/index.php" class="btn btn-primary">Voir le projet</a>
          </div>
        </div>
      </div>




      <!-- Tu peux dupliquer cette colonne pour d'autres projets -->
    </div>
  </div>
</section>
<?php     
    include 'contact.php';
    include '../includes/footer.php';
?>
