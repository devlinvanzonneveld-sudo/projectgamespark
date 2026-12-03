<?php
// UPDATE: bestaande review bewerken
require "conn.php";

// Opslaan als het formulier verstuurd is
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("UPDATE games SET titel = ?, rating = ?, review = ? WHERE id = ?");
    $stmt->execute([$_POST["titel"], (int)$_POST["rating"], $_POST["review"], (int)$_POST["id"]]);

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
?>

    <h1>Review bewerken</h1>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= $game["id"] ?>">
        <p>
            <label>Game titel:<br>
                <input type="text" name="titel" required value="<?= htmlspecialchars($game["titel"]) ?>">
            </label>
        </p>
        <p>
            <label>Rating (1-10):<br>
                <input type="number" name="rating" min="1" max="10" required value="<?= $game["rating"] ?>">
            </label>
        </p>
        <p>
            <label>Review:<br>
                <textarea name="review" rows="4" cols="40" required><?= htmlspecialchars($game["review"]) ?></textarea>
            </label>
        </p>
        <p>
            <button type="submit">Opslaan</button>
            <a href="index.php">Annuleren</a>
        </p>
    </form>
    
    <?php
// DELETE: review verwijderen (alleen via POST vanuit index.php)
require "conn.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("DELETE FROM games WHERE id = ?");
    $stmt->execute([(int)$_POST["id"]]);
}

header("Location: index.php");
exit;

