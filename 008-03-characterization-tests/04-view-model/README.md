# Wie testen wir die Platzangabe ohne HTML?

Ihr braucht PHP ab 8.4 mit `pdo_sqlite`. Führt einmal `composer install` in diesem Verzeichnis aus.

Führt `vendor/bin/phpunit --filter ProgrammeTest` aus. Der Test prüft Titel und Platzangabe für null, einen und zwei freie Plätze. Im View Model steht noch „Romeo & Julia“. Erst die HTML-Ausgabe macht daraus `Romeo &amp; Julia`.

Tauscht in `Programme::html()` die Liste von `ul` auf `ol` und startet mit `vendor/bin/phpunit` alle Tests. Nehmt die Änderung zurück. Ändert nun die Einzahl in `viewModels()`. Welche Tests schlagen jeweils fehl?
