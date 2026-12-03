<?php
// Database-verbinding (MySQL via PDO). De database en tabel worden automatisch aangemaakt als ze nog niet bestaan.
// Je kunt ze ook zelf aanmaken door database.sql te importeren in phpMyAdmin.
$cfg = require __DIR__ . '/config.php';

$opties = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // echte prepared statements
];

try {
    $pdo = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};charset=utf8mb4", $cfg['gebruiker'], $cfg['wachtwoord'], $opties);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$cfg['naam']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$cfg['naam']}`");

    // Eén tabel; UNIQUE(naam + releasejaar) voorkomt dubbele games (user story A3).
    // De collation _ci maakt de vergelijking hoofdletterongevoelig.
    $pdo->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (PDOException $fout) {
    // Geen technische details tonen aan de bezoeker (veiligheid); de echte fout staat in het serverlog.
    error_log('GameSpark database-fout: ' . $fout->getMessage());
    http_response_code(500);
    exit('De database is niet bereikbaar. Controleer of MySQL draait en of de gegevens in code/config.php kloppen.');
}
