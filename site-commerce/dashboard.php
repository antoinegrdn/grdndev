<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<?php include 'includes/header.php'; ?>
<div class="content container py-5">
    <h2 class="text-center">Bienvenue, <?= htmlspecialchars($_SESSION['user_name']) ?> !</h2>
    <p class="text-center">Vous êtes connecté à votre espace client.</p>
    <div class="text-center mt-4">
        <a href="logout.php" class="btn btn-danger">Se déconnecter</a>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
