<?php
// Databaseverbinding. Wordt in alle andere bestanden met require gebruikt.
$host = "localhost";
$dbnaam = "game_reviews";
$gebruiker = "root";
$wachtwoord = "";

try {
    // Verbinden met MySQL en database aanmaken als hij nog niet bestaat
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $gebruiker, $wachtwoord);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbnaam`");
    $pdo->exec("USE `$dbnaam`");

    // Tabel aanmaken als hij nog niet bestaat
    $pdo->exec("CREATE TABLE IF NOT EXISTS games (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titel VARCHAR(100) NOT NULL,
        rating TINYINT NOT NULL,
        review TEXT NOT NULL
    )");
} catch (PDOException $e) {
    die("Database fout: " . $e->getMessage());
}