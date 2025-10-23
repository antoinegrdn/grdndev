<?php
session_start();
require 'bdd.php'; // connexion PDO

// L'utilisateur est-il connecté ?
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Vérifie si l'abonnement est encore actif
$req = $pdo->prepare("SELECT abonnement_actif, abonnement_expire_le FROM users WHERE id = ?");
$req->execute([$_SESSION['user_id']]);
$user = $req->fetch();

$aujourdhui = date('Y-m-d');

// Mise à jour si l'abonnement a expiré
if ($user && $user['abonnement_actif'] && $user['abonnement_expire_le'] < $aujourdhui) {
    $update = $pdo->prepare("UPDATE users SET abonnement_actif = 0 WHERE id = ?");
    $update->execute([$_SESSION['user_id']]);
    $user['abonnement_actif'] = 0;
}

// Rediriger si non abonné
if (!$user || !$user['abonnement_actif']) {
    header('Location: abonnement.php');
    exit();
}
?>
