<?php
// Connexion à la base de données
include '../bdd.php';


// Récupération des données du formulaire
$nom = $_POST['nom'] ?? '';
$prenom = $_POST['prenom'] ?? '';
$entreprise = $_POST['entreprise'] ?? '';
$couleurs = $_POST['couleurs'] ?? '';
$presentation = $_POST['presentation'] ?? '';
$email = $_POST['email'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$siret = $_POST['siret'] ?? '';
$date_envoi = date('Y-m-d H:i:s');

// Gestion des images
$uploadedImages = [];
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
        $imageName = basename($_FILES['images']['name'][$key]);
        $targetFile = $uploadDir . time() . '-' . $imageName;
        if (move_uploaded_file($tmpName, $targetFile)) {
            $uploadedImages[] = $targetFile;
        }
    }
}
$images = implode(',', $uploadedImages);

// Insertion dans la BDD
$sql = "INSERT INTO clients (nom, prenom, entreprise, couleurs, presentation, email, telephone, siret, images, date_envoi)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $prenom, $entreprise, $couleurs, $presentation, $email, $telephone, $siret, $images, $date_envoi]);

// Redirection
header('Location: merci.php');
exit();
