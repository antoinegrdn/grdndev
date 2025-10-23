<?php
session_start();              // Démarre la session
session_unset();              // Supprime toutes les variables de session
session_destroy();            // Détruit la session
header('Location: index.php'); // Redirection vers la page d'accueil
exit;
?>
