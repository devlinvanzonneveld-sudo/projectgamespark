<?php
require_once __DIR__ . '/helpers.php';

$filters = haal_filters();
$games = zoek_games($pdo, $filters);

$filterActief = false;
foreach ($filters as $waarde) {
    if ($waarde !== '') {
        $filterActief = true;
        break;
    }
}

$paginaTitel = 'Games';
require __DIR__ . '/header.php';
?>
<h1>Games</h1>
<?php if (isset($_GET['bewerkt'])): ?>
    <p role="status">De game is bijgewerkt.</p>
<?php endif; ?>

<!-- Zoeken, filteren en sorteren werken samen via dezelfde GET-parameters -->
<form method="get" class="filters">
    <div>
        <label for="q">Zoeken (naam of jaar)</label>
        <input type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="bijv. zelda of 2023">
    </div>
    <div>
        <label for="platform-filter">Platform</label>
        <select id="platform-filter" name="platform">
            <option value="">Alle platforms</option>
            <?php foreach (PLATFORMEN as $platform): ?>
                <option value="<?= e($platform) ?>" <?= $filters['platform'] === $platform ? 'selected' : '' ?>><?= e($platform) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="genre-filter">Genre</label>
        <select id="genre-filter" name="genre">
            <option value="">Alle genres</option>
            <?php foreach (GENRES as $genre): ?>
                <option value="<?= e($genre) ?>" <?= $filters['genre'] === $genre ? 'selected' : '' ?>><?= e($genre) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status-filter">Status</label>
        <select id="status-filter" name="status">
            <option value="">Alle statussen</option>
            <?php foreach (STATUSSEN as $status): ?>
                <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="rating-van">Rating van</label>
        <select id="rating-van" name="rating_van">
            <option value="">–</option>
            <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                <option value="<?= $rating ?>" <?= $filters['rating_van'] === (string)$rating ? 'selected' : '' ?>><?= $rating ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div>
        <label for="rating-tot">tot</label>
        <select id="rating-tot" name="rating_tot">
            <option value="">–</option>
            <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                <option value="<?= $rating ?>" <?= $filters['rating_tot'] === (string)$rating ? 'selected' : '' ?>><?= $rating ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div>
        <label for="sort">Sorteren</label>
        <select id="sort" name="sort">
            <option value="">Standaard (nieuwste eerst)</option>
            <?php foreach (SORTERINGEN as $sleutel => $optie): ?>
                <option value="<?= e($sleutel) ?>" <?= $filters['sort'] === $sleutel ? 'selected' : '' ?>><?= e($optie[0]) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <button type="submit">Toepassen</button>
        <?php if ($filterActief): ?><a href="index.php">Reset</a><?php endif; ?>
    </div>
</form>

<p class="hulp"><?= count($games) ?> game<?= count($games) === 1 ? '' : 's' ?> gevonden</p>

<?php if (!$games): ?>
    <p><?= $filterActief ? 'Geen games gevonden voor deze zoekopdracht of filters.' : 'Er staan nog geen games in de database.' ?></p>
<?php else: ?>
<div class="tabel-wrap">
<table>
    <thead>
        <tr><th>Afbeelding</th><th>Naam</th><th>Platform</th><th>Genre</th><th>Jaar</th><th>Status</th><th>Rating</th><th>Actie</th></tr>
    </thead>
    <tbody>
    <?php foreach ($games as $g): ?>
        <tr>
            <td><?= thumbnail($g['afbeelding_url'], $g['naam']) ?></td>
            <td><?= e($g['naam']) ?></td>
            <td><?= e($g['platform']) ?></td>
            <td><?= e($g['genre'] ?: '–') ?></td>
            <td><?= (int)$g['releasejaar'] ?></td>
            <td><?= e($g['status']) ?></td>
            <td><?= $g['rating'] === null ? '–' : (int)$g['rating'] . '/5' ?></td>
            <td class="acties">
                <a href="edit.php?id=<?= (int)$g['id'] ?>">Bewerken</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
