<?php
// src/controllers/AuthController.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// INSCRIPTION
if (isset($_POST['register'])) {

    // Vérification que les mots de passe correspondent
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
        header('Location: ../../public/register.php');
        exit();
    }

    // Récupération des données du formulaire
    $nom = $_POST['nom'] ?? null;
    $prenom = $_POST['prenom'] ?? null;
    $email = $_POST['email'] ?? null;
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);


    // Vérifie si l'email est déjà utilisé
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email déjà utilisé.";
        header('Location: ../../public/register.php');
        exit();
    }

    
    // Insertion de l'utilisateur
    try {
        $stmt = $pdo->prepare("
            INSERT INTO users (nom, prenom, email, password, telephone, adresse, ville, postal, siret)
            VALUES (:nom, :prenom, :email, :password, :telephone, :adresse, :ville, :postal, :siret)
        ");
        $stmt->execute([
            ':nom'       => $nom,
            ':prenom'    => $prenom,
            ':email'     => $email,
            ':password'  => $password,
            ':telephone' => $telephone,
            ':adresse'   => $adresse,
            ':ville'     => $ville,
            ':postal'    => $postal,
            ':siret'     => $siret,
        ]);

        $_SESSION['success'] = "Inscription réussie.";
        header('Location: ../../public/login.php');
        exit();
    } catch (PDOException $e) {
        echo "Erreur lors de l'insertion : " . $e->getMessage();
        exit();
    }
}
    


// CONNEXION

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: ../../public/dashboard.php');
            exit();
        } else {
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
            header('Location: ../../public/login.php');
            exit();
        }
    } catch (PDOException $e) {
        echo "Erreur PDO : " . $e->getMessage();
        exit();
    }
}


// MOT DE PASSE OUBLIÉ
if (isset($_POST['forgot'])) {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(50));
        $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_at = NOW() WHERE email = ?");
        $stmt->execute([$token, $email]);

        $resetLink = "http://localhost/public/reset-password.php?token=$token";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $_ENV['SMTP_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['SMTP_USER'];
            $mail->Password = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('no-reply@tonsite.com', 'Mon Service');
            $mail->addAddress($email);
            $mail->Subject = 'Réinitialisation de votre mot de passe';
            $mail->Body = "Cliquez ici pour réinitialiser votre mot de passe : $resetLink";

            $mail->send();
            $_SESSION['success'] = "Lien envoyé à votre adresse.";
        } catch (Exception $e) {
            $_SESSION['error'] = "Erreur lors de l'envoi de l'e-mail.";
        }
    } else {
        $_SESSION['error'] = "Adresse non trouvée.";
    }
    header('Location: ../../public/forgot-password.php');
    exit();
}

// RÉINITIALISATION DU MOT DE PASSE
if (isset($_POST['reset'])) {
    $token = $_POST['token'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_at > NOW() - INTERVAL 1 HOUR");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_at = NULL WHERE id = ?");
        $stmt->execute([$password, $user['id']]);
        $_SESSION['success'] = "Mot de passe mis à jour.";
        header('Location: ../../public/login.php');
        exit();
    } else {
        $_SESSION['error'] = "Lien invalide ou expiré.";
        header('Location: ../../public/reset-password.php?token=' . urlencode($token));
        exit();
    }
}
?>