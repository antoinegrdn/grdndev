-- ============================================================
-- AquaMobile - Schéma de base de données
-- Importez ce fichier via phpMyAdmin ou la commande :
--   mysql -u root -p < database/schema.sql
-- ============================================================

-- Création de la base de données (si elle n'existe pas déjà)
CREATE DATABASE IF NOT EXISTS aquamobile
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE aquamobile;

-- ============================================================
-- Table : admins
-- Stocke les comptes du back-office.
-- Le mot de passe est toujours stocké en hash bcrypt (jamais en clair).
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(255) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,           -- Hash bcrypt généré par password_hash()
    name       VARCHAR(100) NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table : clients
-- Chaque personne qui envoie une demande de RDV crée (ou met à jour) son profil client.
-- L'email est unique : un email = un client.
-- ============================================================
CREATE TABLE IF NOT EXISTS clients (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(255) NOT NULL UNIQUE,
    phone      VARCHAR(20),
    address    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table : appointments
-- Un rendez-vous est toujours rattaché à un client (clé étrangère).
-- ============================================================
CREATE TABLE IF NOT EXISTS appointments (
    id           INT          AUTO_INCREMENT PRIMARY KEY,
    client_id    INT          NOT NULL,

    -- Informations sur la piscine du client
    pool_type    VARCHAR(50),                    -- Ex: Creusée, Hors-sol, Spa
    pool_size    VARCHAR(50),                    -- Ex: 5x10m, 8x4m

    -- Demande du client
    service      VARCHAR(150) NOT NULL,          -- Service demandé
    frequency    VARCHAR(50),                    -- Fréquence souhaitée
    desired_date DATE,                           -- Date souhaitée pour l'intervention
    message      TEXT,                           -- Message libre du client

    -- Suivi administrateur
    status       ENUM('new','contacted','confirmed','cancelled','done') DEFAULT 'new',
    admin_note   TEXT,                           -- Note interne visible uniquement dans le back-office

    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Si le client est supprimé, ses rendez-vous le sont aussi (CASCADE)
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,

    -- Index pour accélérer les requêtes fréquentes
    INDEX idx_status     (status),
    INDEX idx_client_id  (client_id),
    INDEX idx_created_at (created_at)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Création du compte admin par défaut
-- IMPORTANT : Exécutez ensuite create_admin.php dans votre navigateur
-- pour définir un mot de passe sécurisé.
--
-- URL : http://localhost/aquamobile/create_admin.php
-- ============================================================
