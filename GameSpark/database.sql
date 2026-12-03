-- GameSpark database. Importeer dit bestand in phpMyAdmin (tab "Importeren") of laat de app het automatisch aanmaken.
CREATE DATABASE IF NOT EXISTS `gamespark` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gamespark`;

CREATE TABLE IF NOT EXISTS games (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    naam            VARCHAR(100) NOT NULL,
    afbeelding_url  VARCHAR(500) NULL,
    platform        VARCHAR(30)  NOT NULL,
    genre           VARCHAR(30)  NULL,
    releasejaar     SMALLINT UNSIGNED NOT NULL,
    status          ENUM('Wishlist','In bezit','Speelt nu','Uitgespeeld') NOT NULL,
    rating          TINYINT UNSIGNED NULL,
    UNIQUE KEY uniek_naam_jaar (naam, releasejaar),
    CONSTRAINT rating_1_tot_5 CHECK (rating IS NULL OR rating BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Voorbeeldgames uit het wireframe voor het overzicht van week 2.
INSERT IGNORE INTO games (naam, platform, genre, releasejaar, status, rating)
VALUES
    ('God of War', 'PlayStation', 'Action', 2018, 'In bezit', 5),
    ('Hollow Knight', 'PC', 'Platformer', 2017, 'Speelt nu', 4),
    ('Stardew Valley', 'PC', 'Simulation', 2016, 'Uitgespeeld', 5);
