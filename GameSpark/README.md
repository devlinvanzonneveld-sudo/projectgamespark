# GameSpark — Challenge week 2

Gameoverzicht voor Liam met zoek-, filter- en sorteermogelijkheden. Bestaande games kunnen via Bewerken worden aangepast. De site gebruikt PHP en MySQL.

## Starten

Met Herd: open `http://challenge-3.test/GameSpark/`.

Zonder Herd:

```bash
php -S localhost:8000 -t GameSpark
```

Open daarna http://localhost:8000.

## Database (MySQL / phpMyAdmin)

- Database `gamespark`, tabel `games`. Importeer `database.sql` in phpMyAdmin om de drie voorbeeldgames uit het wireframe te laden.
- Verbindingsgegevens staan in `code/config.php` (standaard: `127.0.0.1`, gebruiker `root`, geen wachtwoord).
- MySQL moet draaien (bijv. via Herd of `brew services start mysql@8.4`).

## Bestanden

| Bestand | Wat het doet |
|---|---|
| `code/config.php` | Databasegegevens |
| `code/db.php` | Database-verbinding en tabel `games` (UNIQUE op naam + releasejaar) |
| `database.sql` | SQL om de database in phpMyAdmin te importeren |
| `code/helpers.php` | Constanten, validatie, CSRF, zoeken/filteren/sorteren |
| `code/index.php` | Gameoverzicht met filters, zoeken en sorteren |
| `code/edit.php` | Bestaande game bewerken |
| `code/header.php`, `code/footer.php` | Gedeelde paginakop en -afsluiting |
| `css/style.css` | Basisopmaak van het overzicht en formulier |

## User stories

In deze versie beschikbaar: status (A2), filters (C1), rating (D1), thumbnail (F1), zoeken (C2) en sorteren (C3). Bewerken (B1) is toegevoegd omdat UPDATE al in de les is behandeld.

## Beveiliging (voor VV1.1 / VV1.3)

- **SQL-injectie:** overal prepared statements met parameters; de sorteerkolom komt uit een vaste lijst.
- **XSS:** alle uitvoer gaat door `e()` (`htmlspecialchars`).
- **Validatie:** server-side (platform, genre, status uit vaste lijsten; jaar, rating, lengtes; URL alleen http/https).
- Foutmeldingen tonen geen databasedetails.
