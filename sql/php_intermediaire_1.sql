-- Base de données du projet « PHP intermédiaire (1/2) »
-- À importer dans phpMyAdmin (onglet Importer) ou à coller dans l'onglet SQL.

CREATE DATABASE IF NOT EXISTS php_intermediaire_1
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_intermediaire_1;

DROP TABLE IF EXISTS search;
DROP TABLE IF EXISTS villes;
DROP TABLE IF EXISTS users;

-- Utilisateurs (mots de passe hachés avec password_hash)
CREATE TABLE users (
    user_id INT NOT NULL AUTO_INCREMENT,
    login VARCHAR(50) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id),
    UNIQUE KEY uk_users_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Villes
CREATE TABLE villes (
    ville_id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    pays VARCHAR(100) NOT NULL,
    population INT NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (ville_id),
    KEY idx_villes_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Recherches : quel utilisateur a recherché quelle ville
CREATE TABLE search (
    search_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    ville_id INT NOT NULL,
    PRIMARY KEY (search_id),
    CONSTRAINT fk_search_user FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_search_ville FOREIGN KEY (ville_id) REFERENCES villes (ville_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comptes de test : alice / Alice2026!  et  bruno / Bruno2026!
INSERT INTO users (login, mot_de_passe) VALUES
('alice', '$2y$10$4vOxLTxcqtKEZ7Coyh.UIuj30C0zjjxw5ZpFugwOQVQWph43QPKLu'),
('bruno', '$2y$10$0KS2qd4tLB5.uPHD1vekoucV4RZ1lFYvTf4avk9WCAooHLZOHBDL2');

INSERT INTO villes (nom, pays, population, description) VALUES
('Paris', 'France', 2102650, 'Capitale de la France, connue pour la tour Eiffel, le Louvre et la Seine.'),
('Lyon', 'France', 522250, 'Ville au confluent du Rhône et de la Saône, réputée pour sa gastronomie.'),
('Marseille', 'France', 873076, 'Grand port de la Méditerranée et plus ancienne ville de France.'),
('Rome', 'Italie', 2748109, 'Capitale de l''Italie, riche de plus de deux mille ans d''histoire.'),
('Berlin', 'Allemagne', 3755251, 'Capitale de l''Allemagne, marquée par l''histoire de son mur.'),
('Madrid', 'Espagne', 3332035, 'Capitale de l''Espagne, célèbre pour ses musées et ses places animées.'),
('Londres', 'Royaume-Uni', 8866180, 'Capitale du Royaume-Uni, traversée par la Tamise.'),
('Lisbonne', 'Portugal', 545923, 'Capitale du Portugal, bâtie sur sept collines au bord du Tage.'),
('Bruxelles', 'Belgique', 1241175, 'Capitale de la Belgique et siège de nombreuses institutions européennes.'),
('Amsterdam', 'Pays-Bas', 931298, 'Capitale des Pays-Bas, connue pour ses canaux et ses vélos.'),
('Vienne', 'Autriche', 2005760, 'Capitale de l''Autriche, ville de la musique classique.'),
('Colombo', 'Sri Lanka', 752993, 'Plus grande ville du Sri Lanka et principal port du pays.');
