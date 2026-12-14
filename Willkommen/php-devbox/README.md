# Wann ist php-devbox sinnvoll?

Vielleicht braucht dein aktuelles Projekt noch ein älteres PHP. Mit [php-devbox](https://php-devbox.de/) kannst du deine Installation so lassen, wie sie ist. Auch wenn dir PHP oder Composer fehlt, ist die Devbox praktisch. Sie bringt PHP 8.5, Composer, PHPUnit und Git in einem Container mit.

Du brauchst Podman oder Docker. Öffne unter Linux ein zweites Terminal und installiere die Devbox außerhalb des Trainingsverzeichnisses.

```sh
cd ~
git clone https://github.com/spriebsch/php-devbox.git
cd php-devbox
./bin/install
```

Der Installer baut das Image und braucht für die Einrichtung unter `/usr/local/bin` einmalig `sudo`. Lass das Verzeichnis `php-devbox` anschließend stehen. Der Befehl verweist auf ein Skript darin.

Wechsle zurück ins erste Terminal. Starte die Devbox im Trainingsverzeichnis und führe deine erste Aufgabe darin aus.

```sh
php-devbox
php 001-hello-world/hello-world.php
```

Bleib zum [Einrichten der Git-Hooks](../git-hooks/README.md) und zum [Abrufen der Beispiele](../beispiele/README.md) in dieser Shell. Mit `exit` verlässt du die Devbox. Deine Dateien bleiben erhalten.
