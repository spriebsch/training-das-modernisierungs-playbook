# Wer fährt mit Moos in den Perlacher Forst?

Moos ist ein Igel. Vor sechs Wochen kam er mit einer Schnittverletzung in die Wildtierstation Isarwinkel. Inzwischen darf er wieder raus. Wer ihn am Donnerstag in den Perlacher Forst bringt, steht auf dem Whiteboard. Hoffentlich hat jemand den Stift gefunden.

## Auftrag der Stationsleitung

Im Stationsbuch können wir nachsehen, wann Moos zu uns kam, wo wir ihn untergebracht haben und wann wir ihn wieder freigelassen haben. Wie die Kollegen die Freilassungen vorbereiten, erzählt uns die Stationsleiterin.

> Montags planen wir die Fahrten für die Woche. Letzten Donnerstag sind zwei Kollegen losgefahren, um denselben Igel abzuholen. Könnt ihr uns im Stationsbuch anzeigen, welche Tiere wir schon freilassen dürfen und wer welche Fahrt übernimmt? Und wenn ich spontan ein Tier mitnehmen kann, möchte ich dafür nicht erst einen Termin eintragen müssen.

Sobald Sabines Name auf dem Whiteboard steht, ist die Fahrt vergeben. Ist damit der Platz im Gehege schon frei? Frag mal den Igel.

## Schauen wir uns das Stationsbuch an

Öffne `modernizing/wildlife-rescue` in deiner IDE. Jede Gruppe arbeitet lokal mit einer eigenen Kopie und den mitgelieferten fiktiven Daten.

### Mit der PHP-Devbox

Beim ersten Mal brauchen wir die HTTP Abstraction und eine Datenbank.

```sh
php-devbox composer install
php-devbox composer reset
```

Mit `php-devbox composer reset` kannst du jederzeit von vorne anfangen. Dabei gehen deine Änderungen an den Daten in `data/station.sqlite` verloren. Danach haben wir wieder 14 Tiere in der Station und 96 Freilassungen im Archiv. Moos ist dann wieder vor genau sechs Wochen zu uns gekommen.

Um den Webserver zu starten, reicht künftig dieser Aufruf.

```sh
php-devbox --web=8999 php -d opcache.jit=disable -S 0.0.0.0:8000 -t public public/index.php
```

Öffne das [Stationsbuch](http://127.0.0.1:8999/) im Browser. Port 8999 ist schon belegt? Dann ändere ihn bei `--web=8999` und im Browser. Im Container hört PHP weiterhin auf Port 8000.

### Ohne Devbox

Du brauchst PHP ab 8.4 mit `pdo_sqlite` und Composer. Ruf einmal `composer install` und `composer reset` auf. Auch hier überschreibt ein Reset die Stationsdaten. Mit `composer serve` startest du den Webserver. Das [Stationsbuch](http://127.0.0.1:8000/) findest du dann auf Port 8000.

## Vor dem ersten Umbau

Nimm im Browser ein Tier auf, verlege es in ein anderes Gehege und lass es mit schriftlicher Freigabe wieder frei. Was ändert sich nach jedem Schritt in den drei Berichten? Versuch jetzt mal, Pico freizulassen. Verfolge in der IDE einen Request von `public/index.php` bis zur HTML-Ausgabe.

Schreib für den ganzen Ablauf einen Characterization Test mit PHPUnit. Mit `FakeHttpRequest`, einer gemeinsamen `FakeSession` und einer SQLite-Datenbank im Arbeitsspeicher (`new Database(':memory:')`) geht das komplett auf dem Server. Schau dir dazu `tests/StationTest.php` an.

Setz die Stationsdaten zurück und lass mit `php-devbox phpunit` alle Tests laufen. Geh die Aufgaben der Reihe nach durch. Nach jeder Aufgabe soll die Anwendung laufen und mindestens ein neuer Test dazukommen. Composer findet deine neue Klasse nicht? Dann hilft `php-devbox composer dump-autoload`.

Wir wollen eine bestehende Anwendung schrittweise modernisieren. Wenn du dabei etwas entdeckst, das du schon immer mal anders machen wolltest, schreib es dir auf. Wir haben heute noch etwas vor.

## 1 · Left or Right

Wo würdest du im alten MVC-Framework einen neuen Controller einbauen? Und wie weit kommst du, wenn du das Framework für die neue Seite gar nicht erst startest?

Verlinke im Stationsbuch die Seite `/planung`. Entscheide schon in `public/index.php`, welche der beiden Anwendungen den Request bekommt. Fürs Erste reicht uns auf der neuen Seite die Überschrift „Auswilderungen planen“.

**Erwartetes Ergebnis**

Die neue Seite kommt ohne das MVC-Framework aus. Alle bisherigen URLs funktionieren noch. Probier auch die Formulare aus. Für eine unbekannte URL bekommst du weiterhin einen HTTP-Statuscode 404.

## 2 · Legacy Bridge

Wie kommt Moos auf die neue Seite? Das Stationsbuch kann uns schon sagen, welche Tiere gerade bei uns sind. Schau mal nach, woher der Controller für den Tierbestand seine Daten bekommt.

Ruf denselben Code über eine Legacy Bridge auf. Was du für den Aufruf erst einmal erzeugen musst, gehört ebenfalls in die Bridge. Zeig für jedes Tier die Fallnummer, den Rufnamen und die Tierart an. Die Arrays aus dem alten Programm geben wir erst einmal so weiter, wie wir sie bekommen.

Schreib einen Integrationstest für die Bridge mit demselben SQLite-Schema wie im Stationsbuch.

**Erwartetes Ergebnis**

Nimm ein Tier auf und lade die neue Seite noch einmal. Das Tier ist da. Lass es frei und lade die Seite erneut. Es ist weg. Dafür hast du weder ein zweites Mal das SQL für den Tierbestand geschrieben noch das HTML der alten Seite auseinandergepflückt.

### Woher weißt du eigentlich, dass Moos ein Igel ist?

Schau dir die Zeile an, in der du die Tierart ausgibst. Wie heißt der Array-Schlüssel, den du da verwendest? Wer hat sich den Namen ausgedacht? Und wo müsstest du überall etwas ändern, wenn der Kollege, der das Stationsbuch wartet, den Schlüssel umbenennt?

Schau dir im Debugger an, was die Bridge für Moos und Pico zurückgibt. Bei beiden steht in `state` eine `30` und in `vet` ein `J`. Warum dürfen wir Moos freilassen und Pico noch nicht? Such im alten Code die Stelle, an der sich das entscheidet.

Bislang kennt unsere neue Seite schon die Namen der Array-Schlüssel. Wenn wir jetzt auch noch `$tier['state'] === 30` in den neuen Code schreiben, muss jeder, der ihn liest, wissen, was die `30` bedeutet. Was nimmt uns die Bridge also ab und was wissen wir immer noch über das alte Programm?

## 3 · Anti-Corruption Layer

Wie man das alte Programm aufruft, weiß nur noch die Bridge. Was zurückkommt, haben wir erst mal so genommen, wie es ist. Das war für den Anfang völlig in Ordnung. Jetzt hätten wir aber gerne genau eine Stelle, an der jemand wissen muss, was die `30` und das `J` bedeuten.

Überleg dir, wie du die Fallnummer, die Freigabe und den frühesten Tag der Freilassung in der Planung ausdrücken möchtest. Schreib die Schnittstelle, die du dir als Entwickler der Planung wünschen würdest. Implementiere sie im Anti-Corruption Layer. Dort übersetzt du die Daten aus der Bridge.

**Erwartetes Ergebnis**

Du kannst den neuen Code mit einem Testdouble für deine Schnittstelle testen. Weder der neue Code noch sein Test kennen das alte Framework, die Spaltennamen oder die Statuscodes. Stell dir noch einmal vor, der Kollege benennt den Array-Schlüssel um. Wo musst du jetzt noch etwas ändern?

## 4 · Wen dürfen wir heute freilassen?

Schreib eine Query, die uns diese Frage beantwortet. Die tierärztliche Freigabe muss im Stationsbuch stehen. Ist ein frühester Termin eingetragen, zählt dieser Tag schon mit. Ohne Termin gibt es keine Sperrfrist.

Gib der Query den Stichtag mit. Sonst kann es dir passieren, dass der Test für Pico heute und morgen grün ist und übermorgen fehlschlägt. Was ist übermorgen anders?

**Erwartetes Ergebnis**

Am Tag, an dem du die Datenbank neu angelegt hast, kommen genau fünf Tiere infrage. Hier sind ein paar Fälle zum Vergleichen.

| Tier | Darf heute raus? | Warum? |
| --- | --- | --- |
| Moos | Ja | Die Sperrfrist ist abgelaufen. |
| Klee | Nein | Die Freigabe fehlt. |
| Pico | Nein | Die Sperrfrist läuft noch. |
| Nuss | Ja | Heute ist der erste mögliche Tag. |
| Lotte | Ja | Die Freigabe liegt vor und es gibt keine Sperrfrist. |

Du kannst die Query beliebig oft aufrufen. An den Daten ändert sich dabei nichts.

## 5 · Wer fährt am Donnerstag?

Sabine fährt nächsten Donnerstag mit Moos in den Perlacher Forst. Diese vier Angaben hätten wir gerne in einem Formular. Für Sabines Namen reicht ein Textfeld. Eine Anmeldung und eine Benutzerverwaltung sparen wir uns.

Schreib dazu den Command `AuswilderungPlanen` und speichere die Fahrten in einer eigenen SQLite-Datenbank.

Was passiert, wenn jemand Moos freilässt, während Sabine das Formular noch offen hat? Stell beim Speichern sicher, dass wir das Tier heute freilassen dürften. Alle vier Felder müssen ausgefüllt sein und der Termin darf nicht in der Vergangenheit liegen.

**Erwartetes Ergebnis**

Auch nach einem Neustart steht Sabines Fahrt auf der Liste. Versuch jetzt, für Moos eine zweite Fahrt einzutragen. Solange Sabines Fahrt noch offen ist, darf das nicht gehen. Im Tierbestand, in der Gehegebelegung und in der Statistik hat sich nichts geändert.

Und wenn zwei Kollegen gleichzeitig auf „Speichern“ klicken? Concurrency-Probleme lassen wir in dieser Übung ausdrücklich außen vor.

## 6 · Moos ist schon weg

Zeig die offenen Fahrten und die Tiere, für die wir noch eine Fahrt planen können, in zwei Listen an. Storniere Sabines Fahrt. Auf welcher Liste steht Moos jetzt?

Plane die Fahrt noch einmal. Lass Moos dann direkt im Stationsbuch frei. Davon hat unsere neue Anwendung erst einmal nichts mitbekommen. Wie findest du beim Laden der Seite über den Anti-Corruption Layer heraus, ob Sabine am Donnerstag noch losfahren muss? Die beiden Datenbanken brauchst du dafür nicht zu synchronisieren.

**Erwartetes Ergebnis**

Moos steht auf keiner der beiden Listen mehr. Sein Platz ist frei und die Statistik zählt genau eine Freilassung mehr. Um das herauszufinden, musstest du beim Lesen keine Daten ändern.

## Vertiefung · Geht das auch mit einem Klick?

Sabine kommt aus dem Perlacher Forst zurück. Wer wann welches Tier wohin gebracht hat, wissen wir schon. Warum soll sie das jetzt noch einmal eingeben?

Ergänze bei der offenen Fahrt einen Button „Freilassung bestätigen“. Ruf über den Anti-Corruption Layer und die Bridge den Code auf, mit dem das Stationsbuch die Freilassung samt Eintrag ins Journal speichert.

**Erwartetes Ergebnis**

Nach der Freilassung verschwindet Sabines Fahrt aus der Liste und die Statistik zählt eine Freilassung mehr. Lehnt das Stationsbuch die Freilassung ab, erfährt Sabine, warum. Die Fahrt bleibt offen.
