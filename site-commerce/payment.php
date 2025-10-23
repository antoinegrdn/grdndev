<?php
include 'includes/db.php';
include 'includes/header.php';

session_start();

if (empty($_SESSION['cart']) || empty($_SESSION['customer'])) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

// Calcul montant total
$products = [
    1 => ['name' => 'Produit A', 'price' => 1500],
    2 => ['name' => 'Produit B', 'price' => 2500],
    3 => ['name' => 'Produit C', 'price' => 1000],
];

$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    if (isset($products[$id])) {
        $total += $products[$id]['price'] * $qty;
    }
}

// Crée PaymentIntent Stripe
$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => $total,
    'currency' => 'eur',
    'metadata' => ['integration_check' => 'accept_a_payment'],
]);

$clientSecret = $paymentIntent->client_secret;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Paiement sécurisé</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://js.stripe.com/v3/"></script>
<style>
    body { background-color: #000; color: #fff; }
    .StripeElement {
        background-color: #111;
        color: #fff;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #28a745;
        margin-bottom: 15px;
    }
</style>
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4 text-center">Paiement sécurisé</h1>
    <form id="payment-form" class="mx-auto" style="max-width: 400px;">
        <div id="card-element" class="StripeElement"></div>
        <button id="submit" class="btn btn-success w-100">Payer <?= number_format($total/100, 2, ',', ' ') ?> €</button>
        <div id="error-message" role="alert" class="
