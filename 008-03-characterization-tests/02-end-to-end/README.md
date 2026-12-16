# Wie halten wir die heutige Ausgabe fest?

Ihr braucht PHP ab 8.4 mit `pdo_sqlite`. Führt einmal `composer install` in diesem Verzeichnis aus.

Der Anwendungscode ist unverändert. `php index.php > tests/expected.html` zeichnet die Ausgabe einmalig auf. Die Aufnahme liegt schon bei. Schaut sie euch an und führt `vendor/bin/phpunit` aus. Der Test ruft den Einstiegspunkt direkt auf und vergleicht die gesamte Ausgabe einschließlich der Zeilenumbrüche.

Ändert die Zahl verkaufter Karten in `performances.sql` und wiederholt nur den Testlauf. Eine neue Aufnahme würde die Änderung als Erwartung übernehmen.
