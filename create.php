<?php
// CREATE: nieuwe review toevoegen
require "conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO games (titel, platform, rating, review) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST["titel"], $_POST["platform"], (int)$_POST["rating"], $_POST["review"]]);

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
    <link rel="stylesheet" href="css/style.css">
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
            <label>Platform:</label><br>
            <input type="radio" name="platform" value="PS5" required> PS5<br>
            <input type="radio" name="platform" value="PC"> PC<br>
            <input type="radio" name="platform" value="Xbox"> Xbox
        </p>
        <p>
            <label>Rating (1-5):<br>
                <input type="number" name="rating" min="1" max="5" required>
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