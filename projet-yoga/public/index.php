<?php
//require_once __DIR__ . '/../src/includes/auth.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Carrousel -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicateurs (petits points en bas) -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
    </div>

    <!-- Images -->
    <div class="carousel-inner">
        <!-- Première image -->
        <div class="carousel-item active">
            <img class="d-block w-100" src="data:image/gif;base64,R0lGODlhAQABAIAAAHd3dwAAACH5BAAAAAAALAAAAAABAAEAAAICRAEAOw==" alt="First slide">
            <div class="carousel-caption text-start">
                <h1>Example headline.</h1>
                <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam...</p>
                <p><a class="btn btn-lg btn-primary" href="#" role="button">Sign up today</a></p>
            </div>
        </div>

        <!-- Deuxième image -->
        <div class="carousel-item">
            <img class="d-block w-100" src="data:image/gif;base64,R0lGODlhAQABAIAAAHd3dwAAACH5BAAAAAAALAAAAAABAAEAAAICRAEAOw==" alt="Second slide">
            <div class="carousel-caption">
                <h1>Another example headline.</h1>
                <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam...</p>
                <p><a class="btn btn-lg btn-primary" href="#" role="button">Learn more</a></p>
            </div>
        </div>

        <!-- Troisième image -->
        <div class="carousel-item">
            <img class="d-block w-100" src="data:image/gif;base64,R0lGODlhAQABAIAAAHd3dwAAACH5BAAAAAAALAAAAAABAAEAAAICRAEAOw==" alt="Third slide">
            <div class="carousel-caption">
                <h1>Another example headline.</h1>
                <p>Cras justo odio, dapibus ac facilisis in, egestas eget quam...</p>
                <p><a class="btn btn-lg btn-primary" href="#" role="button">Learn more</a></p>
            </div>
        </div>
    </div>

    <!-- Contrôles -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Contenu texte -->
<div class="container py-5">
    <div class="row my-5 py-5">
        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
            <h2 class=" text-center pb-5">Mon approche du yoga</h2>
            <p class="text-center">
                Mon approche du yoga
                En tant qu’ancien athlète professionnel, j’ai d’abord considéré le yoga comme un excellent outil de récupération, d’optimisation de l’entraînement et d’amélioration des performances.</br>
                Au fil des ans, j’en suis venu à le considérer comme un mode de vie.</br>
                Le yoga est un outil pour de nombreuses choses : travail sur la respiration, pleine conscience, force, concentration, méditation et relâchement de la tension.</br>
                Mais le principal avantage est d’être pleinement présent dans l’instant et de profiter de la vie avec résilience, acceptation et joie.</br>
                Yuva, un terme inventé par un ami et moi-même, résume ce concept comme le secret pour atteindre la jeunesse éternelle de l’intérieur.</br>
                En sanskrit, « Yuva » signifie « jeunesse » – quelle coïncidence !
            </p>
        </div>
    </div>
    <div class="row my-5 py-5">
        <div class="col-6 d-flex flex-column justify-content-center align-items-center">
            <h2 class="text-center pb-5">Yoga du rythme de la nature</h2>
            <p class="text-center">
                Yoga du rythme de la nature
                    La nature est ma principale source d’inspiration pour la conception de cours et de projets divers.</br>
                    L’observation de la nature révèle une richesse de connaissances et l’harmonisation avec son rythme permet de cultiver la paix.</br>
                    Cette connexion se reflète dans les séances de yoga qui intègrent des éléments naturels tels que l’air, la terre, le feu, l’eau et la pleine conscience.</br>
                    Une séance de yoga au rythme de la nature est comme un voyage qui touche tous vos sens, de l’intérieur vers l’extérieur.</br>
                    Asana, Vinyasa, Pilates, danse et, surtout, travail sur la respiration sont incorporés dans ce flux de yoga, créant ainsi une expérience unique.
            </p>
        </div>
        <div class="col-6">
            <img class="presentation-img" src="assets/images/Yuva-Yoga-Antibes-laetitia-duhamel-cascade-05-1152x1536.webp" alt="">
        </div>
    </div>
</div>

<div class="container py-5">
  <div class="row g-4">
    <!-- Bloc Coaching Yoga -->
    <div class="col-md-6">
      <div class="banner-wrapper position-relative text-white">
        <!-- Image en background -->
        <div class="bg-img" style="background-image: url('https://yuva-yoga-antibes.com/wp-content/uploads/2024/05/cours-yoga-antibes-2-1-768x1024.jpg');"></div>
        
        <!-- Contenu overlay -->
        <div class="content-img text-center">
          <h2 class="fw-bold">Coaching en yoga</h2>
          <p>Vous pouvez choisir 3 types de sessions différentes</p>
        </div>
      </div>

      <!-- Texte sous le bloc -->
      <div class="text-center mt-3">
        <h3>Coaching en yoga</h3>
        <p>
          Vous avez le choix entre trois types de séances : yoga du guerrier, yoga de récupération ou massage de yoga.<br>
          Chaque séance est entièrement personnalisée en fonction de vos objectifs et de vos besoins.<br>
          Faites l’expérience d’une séance de yoga personnalisée à Antibes, que ce soit dans votre villa ou à bord d’un yacht.
        </p>
        <a href="https://yuva-yoga-antibes.com/fr/coaching-en-yoga/" class="btn btn-primary">En savoir plus</a>
      </div>
    </div>

    <!-- Bloc Massage Signature -->
    <div class="col-md-6">
      <div class="banner-wrapper position-relative text-white">
        <!-- Image en background -->
        <div class="bg-img" style="background-image: url('https://yuva-yoga-antibes.com/wp-content/uploads/2024/05/cours-yoga-antibes-2.png');"></div>
        
        <!-- Contenu overlay -->
        <div class="content-img text-center">
          <h2 class="fw-bold">Massage Signature</h2>
          <p>Du sport aux rituels de massage balinais</p>
        </div>
      </div>

      <!-- Texte sous le bloc -->
      <div class="text-center mt-3">
        <h3>Massage Signature</h3>
        <p>
          Des sports aux rituels de massage balinais, découvrez une séance de massage unique utilisant les meilleures techniques de la médecine ancestrale mondiale.<br>
          Profitez d’une combinaison de techniques de shiatsu, de massage en profondeur et de massage ayurvédique.<br>
          Faites l’expérience d’un massage entièrement personnalisé et précis à Antibes.
        </p>
        <a href="https://yuva-yoga-antibes.com/?page_id=8661" class="btn btn-primary">En savoir plus</a>
      </div>
    </div>
  </div>
</div>

<!-- CSS -->
<style>
.bg-img {
  background-size: cover;
  background-position: center;
  border-radius: 10px;
  height: 400px; /* hauteur du bloc */
}
.banner-wrapper {
  position: relative;
}
.content-img {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
</style>


</div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
