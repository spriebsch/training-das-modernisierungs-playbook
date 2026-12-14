# Trainings-Repo einrichten

PHP ab Version 8.5 und Composer müssen im `PATH` liegen. Wenn du php-devbox verwendest, starte sie im Trainingsverzeichnis und führe alle folgenden Befehle einschließlich `git pull` darin aus. Starte einmal die Einrichtung im Trainings-Repo.

```sh
./bin/init
```

Das Skript erzeugt die Composer-Autoloader und aktiviert die Git-Hooks für diesen Klon. Bei späteren `git pull`-Aufrufen mit Änderungen werden die Autoloader der betroffenen Beispiele erneuert. Unter Windows führst du das Skript in Git Bash aus.

Die mitgelieferten Pakete bleiben im jeweiligen `vendor/`. Beispiele mit fehlenden Paketen werden übersprungen. Bereite deren Abhängigkeiten anhand der Anleitung zum Beispiel vor.

Mit `php bin/training-autoload.php --all` kannst du die Autoloader jederzeit erneut erzeugen.
