# PHPStan: Station 04

Diese Fassung gehört zur Übung „PHPStan schrittweise einführen“. Der PHPStan-Level ist in `phpstan.neon` auf `5` gesetzt.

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

Vergleiche die Meldungen von `composer analyse` mit dem Ergebnis auf Level 4. Den bisherigen Level prüfst du mit folgendem Befehl.

```sh
vendor/bin/phpstan analyse --level=4
```

Die Meldungen erklären, passende Änderungen und Tests erarbeiten und mit Station 05 vergleichen.
