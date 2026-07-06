-- ============================================
-- Script de création de la base de données
-- Forum Collège Maisonneuve
-- ============================================

CREATE DATABASE IF NOT EXISTS forum_maisonneuve
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE forum_maisonneuve;

-- --------------------------------------------
-- Table: utilisateur
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateur (
    idUtilisateur INT(11) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    nom_utilisateur VARCHAR(50) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_de_naissance DATE NOT NULL,
    PRIMARY KEY (idUtilisateur),
    UNIQUE KEY unique_username (nom_utilisateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------
-- Table: forum
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS forum (
    idForum INT(11) NOT NULL AUTO_INCREMENT,
    titre VARCHAR(100) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    article TEXT NOT NULL,
    Utilisateur_idUtilisateur INT(11) NOT NULL,
    PRIMARY KEY (idForum),
    CONSTRAINT fk_forum_utilisateur
        FOREIGN KEY (Utilisateur_idUtilisateur)
        REFERENCES utilisateur (idUtilisateur)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
