# PHPStan: Station 10

Diese Fassung gehört zur Übung „PHPStan schrittweise einführen“. Der PHPStan-Level ist in `phpstan.neon` auf `10` gesetzt.

## Vorbereitung

PHP 8.2 oder neuer und Composer. Die verteilte Übung enthält alle Abhängigkeiten; `composer install` ist nicht nötig. Dieses Verzeichnis als eigenständiges Projekt öffnen.

## Ausführen

Im Verzeichnis dieser Station:

```sh
php demo.php
php tests/run.php
composer analyse
```

Alternativ: `composer demo` und `composer test`. Nach Änderungen an der Klassenstruktur den Autoloader mit `composer dump` aktualisieren.

## Auftrag

Vergleiche zuerst `customerName()` mit deiner Lösung aus Station 09. Untersuche anschließend die beiden verbleibenden Meldungen zur Zwischensumme in Cent und zum Expressversand.

1. Führe `vendor/bin/phpstan analyse --level=9` und anschließend `composer analyse` aus. Warum meldet nur Level 10 Fehler, obwohl die Tests erfolgreich sind?
2. Ergänze Tests für fehlende Felder, `null` und falsche Datentypen. Wie sollen sich `0` und `false` von fehlenden Werten unterscheiden?
3. Passe `OrderInput` so an, dass `subtotal` eine ganze Zahl und `express` ein boolescher Wert sein muss. Weise ungültige Eingaben wie bei `customerName()` mit einer `InvalidArgumentException` zurück.
4. Führe Demo, Tests und Analyse erneut aus.
