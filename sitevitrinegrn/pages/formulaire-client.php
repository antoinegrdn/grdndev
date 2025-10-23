<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">

</head>
<body class="container py-5">

  <h1 class="mb-4">Formulaire de démarrage projet</h1>

  <form action="traitement-formulaire.php" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
      <label class="form-label">Nom</label>
      <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Prénom</label>
      <input type="text" name="prenom" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nom de l'entreprise</label>
      <input type="text" name="entreprise" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Texte de présentation</label>
      <textarea name="presentation" class="form-control" rows="4"></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Numéro de téléphone</label>
      <input type="text" name="telephone" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">SIRET (si disponible)</label>
      <input type="text" name="siret" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Images (facultatif, .jpg/.png)</label>
      <input type="file" name="images[]" class="form-control" multiple accept="image/*">
    </div>

    <button type="submit" class="btn btn-custom">Envoyer</button>
  </form>

</body>
</html>
