<?php
require_once __DIR__ . '/helpers.php';

$game = haal_game($pdo, $_GET['id'] ?? '');
if (!$game) {
    http_response_code(404);
    exit('Deze game bestaat niet (meer).');
}

$id = (int)$game['id'];
$fouten = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $game = lees_game_formulier($_POST);
    $fouten = valideer_game($pdo, $game, $id);

    if (!$fouten) {
        $sql = 'UPDATE games
                SET naam = :naam, afbeelding_url = :afbeelding_url, platform = :platform, genre = :genre,
                    releasejaar = :releasejaar, status = :status, rating = :rating
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $game['id'] = $id;
        $stmt->execute($game);

        header('Location: index.php?bewerkt=1');
        exit;
    }
}

function toon_veld_fout(array $fouten, string $veld): void
{
    if (isset($fouten[$veld])) {
        echo '<p class="veld-fout">' . e($fouten[$veld]) . '</p>';
    }
}

$paginaTitel = 'Game bewerken';
require __DIR__ . '/header.php';
?>
<a href="index.php">← Terug naar games</a>
<h1><?= e($paginaTitel) ?></h1>

<?php if ($fouten): ?>
    <div class="melding melding-fout" role="alert">Controleer de gemarkeerde velden en probeer het opnieuw.</div>
<?php endif; ?>

<form method="post" class="formulier" novalidate>
    <div class="rij">
        <label for="naam">Naam game *</label>
        <div>
            <input type="text" id="naam" name="naam" maxlength="100" value="<?= e($game['naam'] ?? '') ?>" required>
            <?php toon_veld_fout($fouten, 'naam'); ?>
        </div>
    </div>

    <div class="rij">
        <label for="afbeelding_url">Afbeelding (URL)</label>
        <div>
            <input type="url" id="afbeelding_url" name="afbeelding_url" maxlength="500" placeholder="https://..." value="<?= e($game['afbeelding_url'] ?? '') ?>">
            <?php toon_veld_fout($fouten, 'afbeelding_url'); ?>
        </div>
    </div>

    <div class="rij">
        <label for="platform">Platform *</label>
        <div>
            <select id="platform" name="platform" required>
                <option value="">Selecteer platform</option>
                <?php foreach (PLATFORMEN as $p): ?>
                    <option value="<?= e($p) ?>" <?= ($game['platform'] ?? '') === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                <?php endforeach; ?>
            </select>
            <?php toon_veld_fout($fouten, 'platform'); ?>
        </div>
    </div>

    <div class="rij">
        <label for="genre">Genre</label>
        <div>
            <select id="genre" name="genre">
                <option value="">Selecteer genre</option>
                <?php foreach (GENRES as $g): ?>
                    <option value="<?= e($g) ?>" <?= ($game['genre'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
            <?php toon_veld_fout($fouten, 'genre'); ?>
        </div>
    </div>

    <div class="rij">
        <label for="releasejaar">Releasejaar *</label>
        <div>
            <input type="number" id="releasejaar" name="releasejaar" min="1970" max="<?= (int)date('Y') + 3 ?>" value="<?= e($game['releasejaar'] ?? '') ?>" required>
            <?php toon_veld_fout($fouten, 'releasejaar'); ?>
        </div>
    </div>

    <div class="rij">
        <label for="status">Status *</label>
        <div>
            <select id="status" name="status" required>
                <option value="">Selecteer status</option>
                <?php foreach (STATUSSEN as $s): ?>
                    <option value="<?= e($s) ?>" <?= ($game['status'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
            <?php toon_veld_fout($fouten, 'status'); ?>
        </div>
    </div>

    <div class="rij">
        <label for="rating">Rating (1-5)</label>
        <div>
            <input type="number" id="rating" name="rating" min="1" max="5" value="<?= e($game['rating'] ?? '') ?>">
            <?php toon_veld_fout($fouten, 'rating'); ?>
        </div>
    </div>

    <p class="hulp">Velden met * zijn verplicht.</p>

    <div class="knoppen">
        <button type="submit">Wijzigingen opslaan</button>
        <a href="index.php">Annuleren</a>
    </div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
