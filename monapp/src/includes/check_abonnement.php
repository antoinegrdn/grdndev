<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../../vendor/autoload.php';



$id_user = $_SESSION['user']['id'] ?? null;

if ($id_user) {
    $stmt = $pdo->prepare("SELECT statut FROM abonnements WHERE id_user = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$id_user]);
    $abonnement = $stmt->fetch();

    if (!$abonnement || $abonnement['statut'] !== 'actif') {
        header("Location: ../public/abonnement.php");
        exit;
    }
} else {
    header("Location: /public/login.php");
    exit;
}
