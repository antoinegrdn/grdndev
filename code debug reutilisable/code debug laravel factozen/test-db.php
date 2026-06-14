<?php
error_reporting(E_ALL); ini_set('display_errors',1);
try {
  $dsn = 'mysql:host=factozbfactozen.mysql.db;port=3306;dbname=factozbfactozen;charset=utf8mb4';
  $pdo = new PDO($dsn, 'factozbfactozen', 'VOTRE_MOT_DE_PASSE', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  echo "OK: connexion MySQL réussie";
} catch (Throwable $e) { var_dump($e->getMessage()); }
