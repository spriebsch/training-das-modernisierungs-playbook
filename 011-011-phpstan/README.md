# PHPStan schrittweise einführen

Ein kleines PHP-Programm erstellt einen Bestellüberblick. Die Verzeichnisse enthalten aufeinanderfolgende Fassungen desselben Beispiels. `00-ausgangsstand` ist der Start; danach folgen zehn Stationen.

## Vorbereitung

PHP 8.2 oder neuer und Composer müssen verfügbar sein. In den verteilten Übungskopien sind die Abhängigkeiten bereits enthalten. Ein `composer install` ist nicht nötig.

Jedes Stationsverzeichnis ist ein eigenständiges Projekt. Immer nur eine Station öffnen und die Befehle in diesem Verzeichnis ausführen. Die Stationen definieren dieselben Klassen und dürfen nicht gemeinsam geladen werden.

## Stationen

In den Stationen 01 bis 09 bezeichnet der Verzeichnisname den bereits erreichten Level. `composer analyse` prüft dort den jeweils nächsten Level. Station 10 schließt die Arbeit an Level 10 ab.

| Verzeichnis | Konfigurierter PHPStan-Level |
| --- | --- |
| [00-ausgangsstand](00-ausgangsstand/README.md) | 0 |
| [01-level-1](01-level-1/README.md) | 2 |
| [02-level-2](02-level-2/README.md) | 3 |
| [03-level-3](03-level-3/README.md) | 4 |
| [04-level-4](04-level-4/README.md) | 5 |
| [05-level-5](05-level-5/README.md) | 6 |
| [06-level-6](06-level-6/README.md) | 7 |
| [07-level-7](07-level-7/README.md) | 8 |
| [08-level-8](08-level-8/README.md) | 9 |
| [09-level-9](09-level-9/README.md) | 10 |
| [10-level-10](10-level-10/README.md) | 10 |

## Start und Tests

Im Verzeichnis der gewählten Station:

```sh
php demo.php
php tests/run.php
composer analyse
```

Alternativ starten `composer demo` und `composer test` das Beispiel und die Tests. `composer dump` erzeugt bei Änderungen an der Klassenstruktur den Autoloader neu.

## Auftrag

1. Bei `00-ausgangsstand` beginnen. Code, Demo und Tests ansehen und den konfigurierten PHPStan-Level ausführen.
2. Im Ausgangsstand `vendor/bin/phpstan analyse --level=1` ausführen. Ab Station 01 genügt `composer analyse`. Die Meldungen einzeln untersuchen und erklären, welche Ausführungspfade betroffen sind.
3. Die kleinste passende Änderung vorschlagen und umsetzen. Überlegen, welche Tests für die Änderung nötig sind. Demo, Tests und Analyse erneut ausführen.
4. Die eigene Änderung mit der folgenden Station vergleichen. Neben `src/` auch Tests und Konfiguration beachten.
5. In Station 09 zunächst nur die Meldung zum Kundennamen bearbeiten. Die beiden übrigen Meldungen zur Zwischensumme und zum Expressversand bilden die Abschlussaufgabe in Station 10. Beobachtungen zu den Grenzen der Analyse und zu möglichen Verhaltensänderungen festhalten.

Die Anwendung arbeitet mit lokalen Beispieldaten; es sind keine Dienste oder Zugangsdaten nötig.
