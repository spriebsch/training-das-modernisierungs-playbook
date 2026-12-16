# Geht derselbe Vergleich ohne Datenbank?

Ihr braucht PHP ab 8.4 mit `pdo_sqlite`. Führt einmal `composer install` in diesem Verzeichnis aus.

`SqlitePerformances` kapselt die Abfrage. Mit `php record.php > tests/rows.json` wurden ihre Ergebnisse einmalig aufgezeichnet. `ProgrammeHtmlTest` gibt diese Zeilen über einen Stub an den Spielplan weiter. Beide Tests verwenden dieselbe Datei `tests/expected.html`.

Startet nur den kürzeren Test mit `vendor/bin/phpunit --filter ProgrammeHtmlTest`. Ändert in `performances.sql` die 88 in 87 und führt jetzt `vendor/bin/phpunit` aus. Welcher Test bemerkt die Änderung?
