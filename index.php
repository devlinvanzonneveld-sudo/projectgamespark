<?php
// READ: alle games ophalen en in een tabel tonen
require "conn.php";

$games = $pdo->query("SELECT * FROM games ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Games met dezelfde titel bij elkaar zetten (hoofdletters en spaties maken niet uit)
$groepen = [];
foreach ($games as $game) {
    $sleutel = mb_strtolower(trim($game["titel"]));
    $groepen[$sleutel][] = $game;
}

// Zijn er games met meerdere reviews? Dan hebben we het zijpaneel nodig
$heeftMeerdere = false;
foreach ($groepen as $lijst) {
    if (count($lijst) > 1) {
        $heeftMeerdere = true;
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Reviews</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Game Reviews</h1>

    <button><p><a href="create.php">Review toevoegen</a></p></button>

    <div class="layout">

        <table>
            <tr>
                <th>Game</th>
                <th>Platform</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Acties</th>
            </tr>
            <?php if (count($games) === 0): ?>
                <tr><td colspan="5">Nog geen reviews.</td></tr>
            <?php endif; ?>

            <?php $nummer = 0; ?>
            <?php foreach ($groepen as $lijst): ?>
                <?php $nummer++; ?>
                <?php $game = $lijst[0]; ?>

                <?php if (count($lijst) > 1): ?>
                    <!-- Game met meerdere reviews: 1 rij met de gemiddelde rating -->
                    <?php $gemiddelde = array_sum(array_column($lijst, "rating")) / count($lijst); ?>
                    <?php
                        // Alle platforms van deze game, zonder dubbele en zonder lege
                        $platforms = array_unique(array_filter(array_column($lijst, "platform")));
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($game["titel"]) ?></td>
                        <td><?= htmlspecialchars(implode(", ", $platforms)) ?></td>
                        <td>
                            <?= number_format($gemiddelde, 1, ",", "") ?>   
                        </td>
                        
                        <td><button type="button" class="toonReviews" data-groep="groep<?= $nummer ?>"><?= count($lijst) ?> reviews</button></td>
                        <td>Open "Reviews" om te bewerken</td>
                    </tr>
                <?php else: ?>
                    <!-- Game met 1 review: gewoon zoals eerst -->
                    <tr>
                        <td><?= htmlspecialchars($game["titel"]) ?></td>
                        <td><?= htmlspecialchars($game["platform"] ?? "") ?></td>
                        <td><?= $game["rating"] ?>/5</td>
                        <td><?= nl2br(htmlspecialchars($game["review"])) ?></td>
                        <td>
                            <button><a href="edit.php?id=<?= $game["id"] ?>">Bewerken</a></button>
                            <form method="post" action="delete.php" style="display:inline"
                                  onsubmit="return confirm('Weet je zeker dat je deze review wilt verwijderen?');">
                                <input type="hidden" name="id" value="<?= $game["id"] ?>">
                                <button type="submit">Verwijderen</button>
                            </form>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </table>

        <?php if ($heeftMeerdere): ?>
            <!-- Zijpaneel aan de rechterkant, standaard verborgen -->
            <div id="zijpaneel">
                <?php $nummer = 0; ?>
                <?php foreach ($groepen as $lijst): ?>
                    <?php $nummer++; ?>
                    <?php if (count($lijst) > 1): ?>
                        <div class="groep" id="groep<?= $nummer ?>">
                            <h2><?= htmlspecialchars($lijst[0]["titel"]) ?></h2>
                            <?php foreach ($lijst as $game): ?>
                                <div class="review-item">
                                    <p>Platform: <?= htmlspecialchars($game["platform"] ?? "") ?></p>
                                    <p>Rating: <?= $game["rating"] ?>/5</p>
                                    <p><?= nl2br(htmlspecialchars($game["review"])) ?></p>
                                    <button><a href="edit.php?id=<?= $game["id"] ?>">Bewerken</a></button>
                                    <form method="post" action="delete.php" style="display:inline"
                                          onsubmit="return confirm('Weet je zeker dat je deze review wilt verwijderen?');">
                                        <input type="hidden" name="id" value="<?= $game["id"] ?>">
                                        <button type="submit">Verwijderen</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <script>
        const paneel = document.getElementById("zijpaneel");
        const groepen = document.querySelectorAll(".groep");
        const knoppen = document.querySelectorAll(".toonReviews");
        let openGroep = null;

        knoppen.forEach(function (knop) {
            knop.addEventListener("click", function () {
                const id = knop.dataset.groep;

                // Nog een keer op dezelfde knop: paneel sluiten
                if (openGroep === id) {
                    paneel.classList.remove("open");
                    openGroep = null;
                    return;
                }

                // Alleen de reviews van deze game tonen
                groepen.forEach(function (groep) {
                    groep.classList.toggle("open", groep.id === id);
                });
                paneel.classList.add("open");
                openGroep = id;
            });
        });
    </script>

</body>
</html>