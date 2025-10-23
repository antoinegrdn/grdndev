<?php
/* Fichier de configuration personnalisé pour phpMyAdmin */

$cfg['blowfish_secret'] = 'Cl3S3cret3UltraS3cur1s3e!'; // Change cette clé pour renforcer la sécurité

$i = 0;
$i++;
$cfg['Servers'][$i]['auth_type'] = 'config'; // Connexion automatique sans mot de passe
$cfg['Servers'][$i]['host'] = '127.0.0.1';   // Adresse locale
$cfg['Servers'][$i]['user'] = 'root';        // Utilisateur MySQL
$cfg['Servers'][$i]['password'] = '';        // Mot de passe vide par défaut sur Laragon

$cfg['Servers'][$i]['compress'] = false;
$cfg['Servers'][$i]['AllowNoPassword'] = true;

$cfg['DefaultLang'] = 'fr';
$cfg['DefaultCharset'] = 'utf-8';
