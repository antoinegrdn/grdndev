-- ============================================================
-- MecaMobile — Schéma de base de données MySQL
-- ============================================================
-- Étape 1 : importez ce fichier dans phpMyAdmin ou via CLI :
--   mysql -u root -p mecamobile < database/schema.sql
-- Étape 2 : lancez http://votresite.com/install_admin.php
-- Étape 3 : SUPPRIMEZ install_admin.php !
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+02:00';

-- -------------------------------------------------------
-- Table : admins
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- Table : appointments (rendez-vous)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `appointments` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lastname`          VARCHAR(100) NOT NULL COMMENT 'Nom',
  `firstname`         VARCHAR(100) NOT NULL COMMENT 'Prénom',
  `phone`             VARCHAR(20)  NOT NULL COMMENT 'Téléphone',
  `email`             VARCHAR(150) NOT NULL COMMENT 'Email client',
  `address`           VARCHAR(255) NOT NULL COMMENT 'Adresse intervention',
  `vehicle`           VARCHAR(150) NOT NULL COMMENT 'Marque et modèle',
  `license_plate`     VARCHAR(20)  NOT NULL COMMENT 'Plaque immatriculation',
  `service`           VARCHAR(100) NOT NULL COMMENT 'Prestation demandée',
  `desired_date`      DATE         NOT NULL COMMENT 'Date souhaitée',
  `desired_time_slot` VARCHAR(50)  NOT NULL COMMENT 'Créneau horaire',
  `message`           TEXT         COMMENT 'Message complémentaire',
  `status`            ENUM('new','contacted','confirmed','cancelled','done')
                      NOT NULL DEFAULT 'new' COMMENT 'Statut du dossier',
  `admin_note`        TEXT         COMMENT 'Note interne admin',
  `created_at`        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
                      ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_status`       (`status`),
  INDEX `idx_desired_date` (`desired_date`),
  INDEX `idx_created_at`   (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
