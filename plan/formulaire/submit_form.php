<?php
// Connexion à la base
$host = 'localhost';
$db   = 'nom_de_la_bdd';
$user = 'utilisateur';
$pass = 'motdepasse';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion BDD : ' . $e->getMessage());
}

// Nettoyage & récupération des données POST
$nom = htmlspecialchars($_POST['nom']);
$prenom = htmlspecialchars($_POST['prenom']);
$entreprise = htmlspecialchars($_POST['entreprise']);
$code_couleurs = htmlspecialchars($_POST['code_couleurs']);
$presentation = htmlspecialchars($_POST['presentation']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$telephone = htmlspecialchars($_POST['telephone']);
$siret = htmlspecialchars($_POST['siret']);

// Validation simple email
if (!$email) {
    die("Email invalide.");
}

// Gestion des fichiers images (max 3)
$uploadedImages = [];
$uploadDir = __DIR__ . '/uploads/';

// Crée le dossier uploads s'il n'existe pas
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!empty($_FILES['images']['name'][0])) {
    $totalFiles = count($_FILES['images']['name']);
    if ($totalFiles > 3) $totalFiles = 3; // Limite à 3 fichiers

    for ($i = 0; $i < $totalFiles; $i++) {
        $tmpName = $_FILES['images']['tmp_name'][$i];
        $fileName = basename($_FILES['images']['name'][$i]);
        $fileSize = $_FILES['images']['size'][$i];
        $fileType = mime_content_type($tmpName);

        // Validation simple : type image et taille max 3Mo
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($fileType, $allowedTypes) && $fileSize <= 3 * 1024 * 1024) {
            $uniqueName = uniqid() . "-" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fileName);
            $destination = $uploadDir . $uniqueName;
            if (move_uploaded_file($tmpName, $destination)) {
                $uploadedImages[] = $uniqueName;
            }
        }
    }
}

// Enregistrement en BDD
try {
    $stmt = $pdo->prepare("INSERT INTO artisans (nom, prenom, entreprise, code_couleurs, presentation, email, telephone, siret, images) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $nom,
        $prenom,
        $entreprise,
        $code_couleurs,
        $presentation,
        $email,
        $telephone,
        $siret,
        implode(',', $uploadedImages)
    ]);
    echo "Données enregistrées avec succès.";
} catch (Exception $e) {
    echo "Erreur lors de l'enregistrement : " . $e->getMessage();
}
?>