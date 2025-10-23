<?php
require_once '../src/db.php'; // connexion à la BDD
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sécurisation des champs
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $email = htmlspecialchars(trim($_POST['email']));
    $telephone = htmlspecialchars(trim($_POST['telephone']));
    $adresse = htmlspecialchars(trim($_POST['adresse']));
    $siret = htmlspecialchars(trim($_POST['siret']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $logo = null;

    // Vérification du mot de passe
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    // Vérifie si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "Un compte avec cet email existe déjà.";
    }

    // Upload du logo
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);

        if (in_array(strtolower($file_ext), $allowed)) {
            $filename = uniqid('logo_') . '.' . $file_ext;
            $destination = __DIR__ . '/uploads/' . $filename;

            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $destination)) {
                $errors[] = "Erreur lors de l'upload du logo.";
            } else {
                $logo = 'uploads/' . $filename;
            }
        } else {
            $errors[] = "Format de logo non supporté.";
        }
    }

    // Si tout est OK, on insère en BDD
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password, telephone, adresse, siret, logo_entreprise)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $hash, $telephone, $adresse, $siret, $logo]);

        $_SESSION['success'] = "Compte créé avec succès. Vous pouvez vous connecter.";
        header("Location: login.php");
        exit;
    }
}
?>

<!-- Formulaire HTML Bootstrap -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h1 class="mb-4">Créer un compte auto-entrepreneur</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" required>
        </div>
        <div class="col-12">
            <label>Adresse</label>
            <textarea name="adresse" class="form-control" rows="2" required></textarea>
        </div>
        <div class="col-md-6">
            <label>Numéro de SIRET</label>
            <input type="text" name="siret" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Logo de l’entreprise (optionnel)</label>
            <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="col-md-6">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary">Créer mon compte</button>
        </div>
    </form>
</body>
</html>
