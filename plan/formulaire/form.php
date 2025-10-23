<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Carrousel Artisan</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="carroussel/carroussel.css">
</head>
<body>


<form id="formArtisan" action="submit_form.php" method="POST" enctype="multipart/form-data" class="p-4 bg-light rounded needs-validation" novalidate>
  <div class="mb-3">
    <label for="nom" class="form-label">Nom *</label>
    <input type="text" class="form-control" id="nom" name="nom" required>
    <div class="invalid-feedback">Champ requis</div>
  </div>

  <div class="mb-3">
    <label for="prenom" class="form-label">Prénom *</label>
    <input type="text" class="form-control" id="prenom" name="prenom" required>
    <div class="invalid-feedback">Champ requis</div>
  </div>

  <div class="mb-3">
    <label for="entreprise" class="form-label">Nom de l'entreprise *</label>
    <input type="text" class="form-control" id="entreprise" name="entreprise" required>
    <div class="invalid-feedback">Champ requis</div>
  </div>

  <div class="mb-3">
    <label for="code_couleurs" class="form-label">Code couleur (max 3 couleurs)</label>
    <input type="text" class="form-control" id="code_couleurs" name="code_couleurs" placeholder="ex: noir,jaune,blanc" pattern="^([a-zA-Z]+)(,[a-zA-Z]+){0,2}$">
    <div class="invalid-feedback">Entrez jusqu'à 3 couleurs séparées par des virgules</div>
  </div>

  <div class="mb-3">
    <label for="presentation" class="form-label">Texte de présentation</label>
    <textarea class="form-control" id="presentation" name="presentation" rows="4"></textarea>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email *</label>
    <input type="email" class="form-control" id="email" name="email" required>
    <div class="invalid-feedback">Email invalide</div>
  </div>

  <div class="mb-3">
    <label for="telephone" class="form-label">Numéro de téléphone</label>
    <input type="tel" class="form-control" id="telephone" name="telephone" pattern="[0-9+ ]{6,20}">
    <div class="invalid-feedback">Numéro non valide</div>
  </div>

  <div class="mb-3">
    <label for="siret" class="form-label">SIRET (14 chiffres)</label>
    <input type="text" class="form-control" id="siret" name="siret" pattern="[0-9]{14}">
    <div class="invalid-feedback">Doit contenir exactement 14 chiffres</div>
  </div>

  <div class="mb-3">
    <label for="images" class="form-label">Images (max 3)</label>
    <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
    <div class="form-text">Jusqu'à 3 fichiers</div>
  </div>

  <button type="submit" class="btn btn-primary">Envoyer</button>
</form>

<!-- Bouton pour ouvrir la modale -->
<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#formModal">
  Formulaire de contact
</button>

<!-- Modale -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- taille large -->
    <div class="modal-content">
      <form class="needs-validation" id="modalForm" action="send.php" method="POST" enctype="multipart/form-data" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="formModalLabel">Formulaire de contact</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
            <div class="invalid-feedback">Champ requis</div>
          </div>

          <div class="mb-3">
            <label for="prenom" class="form-label">Prénom *</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
            <div class="invalid-feedback">Champ requis</div>
          </div>

          <div class="mb-3">
            <label for="entreprise" class="form-label">Nom de l'entreprise *</label>
            <input type="text" class="form-control" id="entreprise" name="entreprise" required>
            <div class="invalid-feedback">Champ requis</div>
          </div>

          <div class="mb-3">
            <label for="code_couleurs" class="form-label">Code couleur (max 3 couleurs)</label>
            <input type="text" class="form-control" id="code_couleurs" name="code_couleurs" placeholder="ex: noir,jaune,blanc" pattern="^([a-zA-Z]+)(,[a-zA-Z]+){0,2}$">
            <div class="invalid-feedback">Entrez jusqu'à 3 couleurs séparées par des virgules</div>
          </div>

          <div class="mb-3">
            <label for="presentation" class="form-label">Texte de présentation</label>
            <textarea class="form-control" id="presentation" name="presentation" rows="4"></textarea>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="invalid-feedback">Email invalide</div>
          </div>

          <div class="mb-3">
            <label for="telephone" class="form-label">Numéro de téléphone</label>
            <input type="tel" class="form-control" id="telephone" name="telephone" pattern="[0-9+ ]{6,20}">
            <div class="invalid-feedback">Numéro non valide</div>
          </div>

          <div class="mb-3">
            <label for="siret" class="form-label">SIRET (14 chiffres)</label>
            <input type="text" class="form-control" id="siret" name="siret" pattern="[0-9]{14}">
            <div class="invalid-feedback">Doit contenir exactement 14 chiffres</div>
          </div>

          <div class="mb-3">
            <label for="images" class="form-label">Images (max 3)</label>
            <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
            <div class="form-text">Jusqu'à 3 fichiers</div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Envoyer</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        </div>
      </form>
    </div>
  </div>
</div>


      </div>
    </div>
  </div>

  <!-- Bootstrap JS (avec Popper inclus) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="script.js"></script>
</body>
</html>