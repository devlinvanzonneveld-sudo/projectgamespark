<?php
// UPDATE: bestaande review bewerken
require "conn.php";

// Opslaan als het formulier verstuurd is
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("UPDATE games SET titel = ?, platform = ?, rating = ?, review = ? WHERE id = ?");
    $stmt->execute([$_POST["titel"], $_POST["platform"], (int)$_POST["rating"], $_POST["review"], (int)$_POST["id"]]);

    header("Location: index.php");
    exit;
}

// Anders: de game ophalen die bewerkt moet worden
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([(int)($_GET["id"] ?? 0)]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

// Bestaat de game niet? Terug naar de overzichtspagina
if (!$game) {
    header("Location: index.php");
    exit;
}

// Het opgeslagen platform (leeg bij oude reviews zonder platform)
$platform = $game["platform"] ?? "";
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review bewerken</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Review bewerken</h1>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= $game["id"] ?>">
        <p>
            <label>Game titel:<br>
                <input type="text" name="titel" required value="<?= htmlspecialchars($game["titel"]) ?>">
            </label>
        </p>
        <p>
            <label>Platform:</label><br>
            <input type="radio" name="platform" value="PS5" required <?= $platform === "PS5" ? "checked" : "" ?>> PS5<br>
            <input type="radio" name="platform" value="PC" <?= $platform === "PC" ? "checked" : "" ?>> PC<br>
            <input type="radio" name="platform" value="Xbox" <?= $platform === "Xbox" ? "checked" : "" ?>> Xbox
        </p>
        <p>
            <label>Rating (1-5):<br>
                <input type="number" name="rating" min="1" max="5" required value="<?= $game["rating"] ?>">
            </label>
        </p>
        <p>
            <label>Review:<br>
                <textarea name="review" rows="4" cols="40" required><?= htmlspecialchars($game["review"]) ?></textarea>
            </label>
        </p>
        <p>
            <button type="submit">Opslaan</button>
            <button><a href="index.php">Annuleren</a></button>
        </p>
    </form>

</body>
</html>