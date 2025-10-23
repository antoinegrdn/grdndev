<?php
include './includes/header.php';

// Valeurs par défaut si les couleurs ne sont pas définies
$colors = [
    'primary' => '#0d6efd',
    'secondary' => '#6c757d',
    'background' => '#ffffff',
    'text' => '#000000',
    'bouton' => '#198754'
];

// Récupération des couleurs enregistrées si dispo
if (!empty($nom_projet)) {
    require './includes/db.php'; // Connexion PDO

    $stmt = $pdo->prepare("SELECT * FROM couleurs_site WHERE nom_projet = ?");
    $stmt->execute([$nom_projet]);
    $data = $stmt->fetch();

    if ($data) {
        $colors['primary'] = $data['primary_color'] ?? $colors['primary'];
        $colors['secondary'] = $data['secondary_color'] ?? $colors['secondary'];
        $colors['background'] = $data['background_color'] ?? $colors['background'];
        $colors['text'] = $data['text_color'] ?? $colors['text'];
        $colors['bouton'] = $data['bouton_color'] ?? $colors['bouton'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Palette - <?= htmlspecialchars($nom_projet) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    p {
        padding-top: 30px;
    }
    .headerstyle {
        height: 100px;
        background-color: <?= $colors['secondary'] ?>;
        color: <?= $colors['text'] ?>;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem ;

    }
    .preview {
        height: 800px;
        background-color: <?= $colors['primary'] ?>;
        color: <?= $colors['text'] ?>;
        padding: 20px;
        border-radius: 10px;
        padding: 0px 20px;
        margin: 0;
    }
    .stylebouton {
        background-color: <?= $colors['bouton'] ?>;
        color: <?= $colors['text'] ?>;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        margin-top: 10px;
    }
    .carre {
        background-color: <?= $colors['secondary'] ?>;
        color: <?= $colors['text'] ?>;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        margin-top: 10px;
        height: 250px;
        width: 250px
    }
  </style>
</head>
<body class="p-5">
  <div class="container">
    <h1>🎨 Personnaliser les couleurs du projet : <span class="text-primary"><?= htmlspecialchars($nom_projet) ?></span></h1>

    <form action="save_colors.php" method="POST" class="row g-3 mt-4">
      <div class="col-md-12">
        <label for="nom_projet" class="form-label">Nom du projet :</label>
        <input type="text" id="nom_projet" name="nom_projet" class="form-control" required value="<?= htmlspecialchars($nom_projet) ?>">
    </div>
      <div class="col-md-6">
        <label for="primary" class="form-label">Couleur principale</label>
        <input type="color" id="primary" name="primary" class="form-control form-control-color" value="<?= $colors['primary'] ?>">
      </div>
      <div class="col-md-6">
        <label for="secondary" class="form-label">Couleur secondaire</label>
        <input type="color" id="secondary" name="secondary" class="form-control form-control-color" value="<?= $colors['secondary'] ?>">
      </div>
      <!--<div class="col-md-6">
        <label for="background" class="form-label">Fond</label>
        <input type="color" id="background" name="background" class="form-control form-control-color" value="<?= $colors['background'] ?>">
      </div>-->
      <div class="col-md-6">
        <label for="text" class="form-label">Texte</label>
        <input type="color" id="text" name="text" class="form-control form-control-color" value="<?= $colors['text'] ?>">
      </div>
      <div class="col-md-6">
        <label for="bouton" class="form-label">Bouton</label>
        <input type="color" id="bouton" name="bouton" class="form-control form-control-color" value="<?= $colors['bouton'] ?>">
      </div>

      <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary">💾 Enregistrer les couleurs</button>
      </div>
    </form>

    <div class="preview mt-5">
        <p class="headerstyle">Header</p>
        <h2>Aperçu</h2>
        <p>Voici un aperçu du rendu avec les couleurs sélectionnées.</p>
        <a class="stylebouton">Exemple de bouton</a>
        <div class="row mt-4">
            <div class="col-md-6">
                <p class="d-flex align-items-center justify-content-center text-center">
                Contenu du site avec du texte et/ou images
                </p>
            </div>
            <div class="col-md-6">
                <a class="carre d-block mx-auto"></a>
            </div>
        </div>
    </div>
  </div>

  <script>
    const inputs = document.querySelectorAll('input[type=color]');
    const preview = document.querySelector('.preview');
    const header = document.querySelector('.headerstyle');
    const bouton = document.querySelector('.stylebouton');
    const carre = document.querySelector('.carre');
    /*const body = document.body;*/

    inputs.forEach(input => {
      input.addEventListener('input', () => {
        /*body.style.backgroundColor = document.getElementById("background").value;
        body.style.color = document.getElementById("text").value;*/
        preview.style.backgroundColor = document.getElementById("primary").value;
        preview.style.color = document.getElementById("text").value;
        header.style.backgroundColor = document.getElementById("secondary").value;
        header.style.color = document.getElementById("text").value;
        bouton.style.backgroundColor = document.getElementById("bouton").value;
        bouton.style.color = document.getElementById("text").value;
        carre.style.backgroundColor = document.getElementById("secondary").value;
      });
    });
  </script>
</body>
</html>
