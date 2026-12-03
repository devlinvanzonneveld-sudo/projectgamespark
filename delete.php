<?php
// DELETE: review verwijderen (alleen via POST vanuit index.php)
require "conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("DELETE FROM games WHERE id = ?");
    $stmt->execute([(int)$_POST["id"]]);
}

header("Location: index.php");
exit;
