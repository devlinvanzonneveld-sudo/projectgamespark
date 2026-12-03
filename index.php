<?php
// READ: alle games ophalen en in een tabel tonen
require "conn.php";

$games = $pdo->query("SELECT * FROM games ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Reviews</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
    </style>
</head>
<body>

    <h1>Game Reviews</h1>

    <p><a href="GameSpark/">GameSpark-overzicht</a></p>

    <p><a href="create.php">Review toevoegen</a></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Game</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Acties</th>
        </tr>
        <?php if (count($games) === 0): ?>
            <tr><td colspan="5">Nog geen reviews.</td></tr>
        <?php endif; ?>
        <?php foreach ($games as $game): ?>
            <tr>
                <td><?= $game["id"] ?></td>
                <td><?= htmlspecialchars($game["titel"]) ?></td>
                <td><?= $game["rating"] ?>/10</td>
                <td><?= nl2br(htmlspecialchars($game["review"])) ?></td>
                <td>
                    <a href="edit.php?id=<?= $game["id"] ?>">Bewerken</a>
                    <form method="post" action="delete.php" style="display:inline"
                          onsubmit="return confirm('Weet je zeker dat je deze review wilt verwijderen?');">
                        <input type="hidden" name="id" value="<?= $game["id"] ?>">
                        <button type="submit">Verwijderen</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>