<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/includes/auth.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['facture_id'])) {
    $facture_id = (int)$_POST['facture_id'];
    $payee = isset($_POST['payee']) ? 1 : 0;

    $stmt = $pdo->prepare("UPDATE factures SET payee = ? WHERE id = ? AND id_user = ?");
    $stmt->execute([$payee, $facture_id, $_SESSION['user']['id']]);
}

header('Location: factures.php');
exit();
