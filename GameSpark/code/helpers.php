<?php
require_once __DIR__ . '/db.php';

// Toegestane waarden (ook server-side gecontroleerd, niet alleen in de dropdown)
const STATUSSEN  = ['Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld'];
const PLATFORMEN = ['PC', 'PlayStation', 'Xbox', 'Switch', 'Mobiel', 'Overig'];
const GENRES     = ['Action', 'Adventure', 'RPG', 'Strategy', 'Simulation', 'Sports', 'Puzzle', 'Platformer', 'Overig'];
const SORTERINGEN = [
    'naam_asc'    => ['Naam A-Z',            'naam ASC'],
    'naam_desc'   => ['Naam Z-A',            'naam DESC'],
    'jaar_asc'    => ['Releasejaar oplopend', 'releasejaar ASC'],
    'jaar_desc'   => ['Releasejaar aflopend', 'releasejaar DESC'],
    'rating_desc' => ['Rating hoog-laag',     'rating DESC'],
    'rating_asc'  => ['Rating laag-hoog',     'rating ASC'],
];

// ---------- Output encoding (tegen XSS) ----------
function e($tekst): string
{
    return htmlspecialchars((string)$tekst, ENT_QUOTES, 'UTF-8');
}

// ---------- Game ophalen ----------
function haal_game(PDO $pdo, $id): ?array
{
    if (!is_string($id) || !ctype_digit($id)) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM games WHERE id = :id');
    $stmt->execute([':id' => (int)$id]);
    $game = $stmt->fetch();
    return $game ?: null;
}

// De veldnamen komen overeen met de parameters van UPDATE.
function lees_game_formulier(array $invoer): array
{
    return [
        'naam'            => trim((string)($invoer['naam'] ?? '')),
        'afbeelding_url'  => leeg_naar_null(trim((string)($invoer['afbeelding_url'] ?? ''))),
        'platform'        => (string)($invoer['platform'] ?? ''),
        'genre'           => leeg_naar_null((string)($invoer['genre'] ?? '')),
        'releasejaar'     => trim((string)($invoer['releasejaar'] ?? '')),
        'status'          => (string)($invoer['status'] ?? ''),
        'rating'          => leeg_naar_null(trim((string)($invoer['rating'] ?? ''))),
    ];
}

function valideer_game(PDO $pdo, array $game, int $id): array
{
    $fouten = [];

    if ($game['naam'] === '') {
        $fouten['naam'] = 'Naam is verplicht.';
    } elseif (mb_strlen($game['naam']) > 100) {
        $fouten['naam'] = 'Naam mag maximaal 100 tekens zijn.';
    }

    if ($game['afbeelding_url'] !== null) {
        $schema = strtolower((string)parse_url($game['afbeelding_url'], PHP_URL_SCHEME));
        if (!filter_var($game['afbeelding_url'], FILTER_VALIDATE_URL) || !in_array($schema, ['http', 'https'], true)) {
            $fouten['afbeelding_url'] = 'Vul een geldige afbeelding-URL in (begint met http:// of https://).';
        } elseif (strlen($game['afbeelding_url']) > 500) {
            $fouten['afbeelding_url'] = 'De URL is te lang (maximaal 500 tekens).';
        }
    }

    if (!in_array($game['platform'], PLATFORMEN, true)) {
        $fouten['platform'] = 'Kies een platform.';
    }

    if ($game['genre'] !== null && !in_array($game['genre'], GENRES, true)) {
        $fouten['genre'] = 'Kies een geldig genre.';
    }

    $maxJaar = (int)date('Y') + 3;
    if ($game['releasejaar'] === '') {
        $fouten['releasejaar'] = 'Releasejaar is verplicht.';
    } elseif (!ctype_digit($game['releasejaar']) || (int)$game['releasejaar'] < 1970 || (int)$game['releasejaar'] > $maxJaar) {
        $fouten['releasejaar'] = "Vul een geldig jaar in (1970 t/m $maxJaar).";
    }

    if (!in_array($game['status'], STATUSSEN, true)) {
        $fouten['status'] = 'Kies een status.';
    }

    if ($game['rating'] !== null && (!ctype_digit($game['rating']) || (int)$game['rating'] < 1 || (int)$game['rating'] > 5)) {
        $fouten['rating'] = 'Rating moet een getal van 1 t/m 5 zijn.';
    }

    // Dubbele game? Zelfde naam + zelfde releasejaar (hoofdletters maken niet uit). Andere jaren mogen wel.
    if (!isset($fouten['naam']) && !isset($fouten['releasejaar'])) {
        $stmt = $pdo->prepare(
            'SELECT id FROM games WHERE lower(naam) = lower(:naam) AND releasejaar = :jaar AND id <> :id'
        );
        $stmt->execute([
            'naam' => $game['naam'],
            'jaar' => $game['releasejaar'],
            'id'   => $id,
        ]);
        if ($stmt->fetch()) {
            $fouten['naam'] = 'Deze game bestaat al: "' . $game['naam'] . '" met releasejaar ' . $game['releasejaar'] . '.';
        }
    }

    return $fouten;
}

// Lege waarden worden NULL in de database
function leeg_naar_null(string $waarde): ?string
{
    if ($waarde === '') {
        return null;
    }
    return $waarde;
}

// ---------- Filteren, zoeken en sorteren ----------
function haal_filters(): array
{
    $f = [
        'q'          => trim((string)($_GET['q'] ?? '')),
        'platform'   => (string)($_GET['platform'] ?? ''),
        'genre'      => (string)($_GET['genre'] ?? ''),
        'status'     => (string)($_GET['status'] ?? ''),
        'rating_van' => (string)($_GET['rating_van'] ?? ''),
        'rating_tot' => (string)($_GET['rating_tot'] ?? ''),
        'sort'       => (string)($_GET['sort'] ?? ''),
    ];
    if (!isset(SORTERINGEN[$f['sort']])) {
        $f['sort'] = '';
    }
    return $f;
}

function zoek_games(PDO $pdo, array $f): array
{
    $waar = [];
    $params = [];

    if ($f['q'] !== '') {
        // %, _ en ! in de zoekterm zijn gewone tekens (ESCAPE-teken is !)
        $zoek = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $f['q']) . '%';
        $waar[] = "(naam LIKE :q1 ESCAPE '!' OR CAST(releasejaar AS CHAR) LIKE :q2 ESCAPE '!')";
        $params[':q1'] = $zoek;
        $params[':q2'] = $zoek;
    }
    if (in_array($f['platform'], PLATFORMEN, true)) {
        $waar[] = 'platform = :platform';
        $params[':platform'] = $f['platform'];
    }
    if (in_array($f['genre'], GENRES, true)) {
        $waar[] = 'genre = :genre';
        $params[':genre'] = $f['genre'];
    }
    if (in_array($f['status'], STATUSSEN, true)) {
        $waar[] = 'status = :status';
        $params[':status'] = $f['status'];
    }
    if (ctype_digit($f['rating_van']) && $f['rating_van'] >= 1 && $f['rating_van'] <= 5) {
        $waar[] = 'rating >= :rating_van';
        $params[':rating_van'] = (int)$f['rating_van'];
    }
    if (ctype_digit($f['rating_tot']) && $f['rating_tot'] >= 1 && $f['rating_tot'] <= 5) {
        $waar[] = 'rating <= :rating_tot';
        $params[':rating_tot'] = (int)$f['rating_tot'];
    }

    $sql = 'SELECT * FROM games';
    if ($waar) {
        $sql .= ' WHERE ' . implode(' AND ', $waar);
    }
    // Sorteerkolom komt uit een vaste lijst (nooit rechtstreeks uit de gebruiker)
    $sql .= ' ORDER BY ' . ($f['sort'] !== '' ? SORTERINGEN[$f['sort']][1] : 'id DESC');

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Bij een ontbrekende URL tonen we een icoon. Bij een kapotte URL toont de browser de alt-tekst.
function thumbnail(?string $url, string $naam): string
{
    $fallback = '<span class="thumb thumb-fallback" title="Geen afbeelding">🎮</span>';
    if (!$url) {
        return $fallback;
    }
    return '<img class="thumb" src="' . e($url) . '" alt="🎮 ' . e($naam) . '" referrerpolicy="no-referrer">';
}
