<?php
// CREATE: nieuwe review toevoegen
require "conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO games (titel, rating, review) VALUES (?, ?, ?)");
    $stmt->execute([$_POST["titel"], (int)$_POST["rating"], $_POST["review"]]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review toevoegen</title>
</head>
<body>

    <h1>Review toevoegen</h1>

    <form method="post" action="create.php">
        <p>
            <label>Game titel:<br>
                <input type="text" name="titel" required>
            </label>
        </p>
        <p>
            <label>Rating (1-10):<br>
                <input type="number" name="rating" min="1" max="10" required>
            </label>
        </p>
        <p>
            <label>Review:<br>
                <textarea name="review" rows="4" cols="40" required></textarea>
            </label>
        </p>
        <p>
            <button type="submit">Toevoegen</button>
            <a href="index.php">Annuleren</a>
        </p>
    </form>

</body>
</html>