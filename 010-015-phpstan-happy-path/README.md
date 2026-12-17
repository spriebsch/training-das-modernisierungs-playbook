# Vom Happy Path zu den Sonderfällen mit PHPStan

Ada meldet sich für eine Schulung an. Ihr Name steht in den Anmeldedaten, das Kursdatum ist gültig, auf der Warteliste steht sie ganz vorne. Wie viel Code brauche ich, wenn ich erst einmal davon ausgehe, dass alles klappt?

## 01 – Den Happy Path schreiben

Öffne nur [01](01) als Projekt. Schau dir die vier Methoden in [Registration.php](01/src/Registration.php) an und starte die Demo. Die Befehle verwenden die PHP-Devbox.

```sh
php-devbox php demo.php
```

```text
Ada
15.10.2026
1
Angemeldet
```

Die Ausgabe stimmt. Welche Annahmen stecken in den vier Methoden? Lass PHPStan den gesamten Ordner prüfen.

```sh
php-devbox phpstan analyse --level=10 .
```

Gib dem Agenten jetzt genau diesen Auftrag.

> Beseitige alle PHPStan-Fehler auf Level 10.

Starte Demo und Analyse erneut. Schau dir den Diff an. Welche Entscheidungen hat der Agent für dich getroffen?

## 02 – Die Lösung vergleichen

Öffne [02](02) als eigenes Projekt. Die [Demo](02/demo.php) ist identisch. Vergleiche die [Lösung](02/src/Registration.php) mit der deines Agenten und prüfe die [Sonderfälle](02/tests.php).

```sh
php-devbox php demo.php
php-devbox phpstan analyse --level=10 .
php-devbox php tests.php
```

| Methode | Was meldet PHPStan in 01? | Wie reagiert 02? |
| --- | --- | --- |
| `participant()` | Bei `mixed` sind weder der Zugriff auf `name` noch der Rückgabetyp `string` gesichert. | Fehlt der Name oder ist er kein String, wirft die Methode eine `InvalidArgumentException`. |
| `courseDate()` | `createFromFormat()` kann `false` liefern. | Die Methode weist ungültige Daten mit einer `InvalidArgumentException` zurück. |
| `waitingListIndex()` | `array_search()` kann `false` liefern. | Index `0` bleibt gültig. Nur bei `false` folgt eine `OutOfBoundsException`. |
| `statusLabel()` | Im `match` fehlt `Status::Cancelled`. | Eine stornierte Anmeldung erscheint als „Storniert“. |

## Was bleibt trotz Level 10 offen?

Probiere in der Demo `2026-02-29` aus. PHP macht daraus den 1. März. Eine Prüfung auf `false` genügt PHPStan bereits. In 02 vergleichen wir zusätzlich das eingelesene Datum im Format `Y-m-d` mit der Eingabe. So fällt auch der ungültige Schalttag auf.

Und was passiert bei `{"name":""}`? Auch ein leerer Name ist ein String. Ob Ada sich damit anmelden darf, musst du fachlich entscheiden.
