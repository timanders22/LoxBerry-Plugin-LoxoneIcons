# LoxoneIcons NG — LoxBerry-Plugin

Holt die Symbole des Loxone-Konfigurators für den Touch Pure Flex von der
öffentlichen Loxone-Seite und stellt sie auf dem LoxBerry als Archiv zum
Herunterladen bereit.

LoxoneIcons NG ist eine eigenständig weitergeführte Abspaltung von
[LoxBerry-Plugin-LoxoneIcons](https://github.com/mschlenstedt/LoxBerry-Plugin-LoxoneIcons)
(Michael Schlenstedt). Seit 2.0.5 trägt sie den Titel „NG“, weil Oberfläche
und Verhalten vom Original abweichen. Die interne Kennung bleibt `loxoneicons`
— bestehende Installationen werden wie bisher aktualisiert.

## Neu in 2.0.22

- Der Reiter „Symbole“ liest das Verzeichnis der Loxone-Symbole in einem Zug statt Datei für Datei; Anzeige und Reihenfolge bleiben gleich.
- **Schaubild im Reiter „Symbole“:** Unter der Sammlung steht der Bestand als Balken – die Originale von Loxone (gefüllt und umrissen) neben den mitgelieferten Wetter- und gemischten Symbolen – und je Sammlung eine Karte mit Zahl, Größe und Stand des Archivs sowie dem letzten Abruf. Es wird dafür nichts abgerufen.
- **Berichtigt – Entfernen eines anderen Plugins:** LoxBerry ruft beim Entfernen eines Plugins auch die Entfernungsskripte der Plugins auf, deren Name gleich beginnt. Dieses Plugin prüft jetzt, ob es selbst gemeint ist, und tut sonst nichts.
- Das Entfernungsskript erkennt das LoxBerry-Verzeichnis nur noch an, wenn darin `config/system/general.json` liegt.
- Beschriftungen sind mit ihrem Eingabefeld verbunden: Ein Klick auf den Text setzt den Cursor in das Feld, und ein Vorleseprogramm nennt es.
- Kommt ein Eingabewert als Liste statt als Text, antwortet das Plugin mit „400“ und einer Erklärung statt mit einer PHP-Meldung.

## Neu in 2.0.21

- **Neuer Reiter „Symbole“** (Beitrag von stefan01220, Pull Request #1): alle Symbole zum Durchsuchen auf Deutsch oder Englisch, mit Vorschau; ein einzelnes Symbol lässt sich als PNG in Wunschfarbe und -größe oder als SVG laden.
- **Loxone lieferte die einzelnen Symbole am 24.12.2026 nicht mehr öffentlich aus** (gemessen: HTTP 404 für alle 184 geprüften Adressen, der Konfigurator verlangt eine Anmeldung). Solange das so ist, bringt ein Abruf nichts Neues, und auf einer neuen Anlage fehlen die Loxone-Symbole. Ein vorhandener Satz bleibt erhalten und lässt sich weiter durchsuchen und laden. Oberfläche, Hilfe und Installationsmeldung sagen das jetzt.
- Archive unter 0,1 MB zeigen ihre Größe in KB statt „0,0 MB“.
- Nach einem Abruf bleibt der Reiter offen, der gerade zu sehen ist; bisher sprang die Seite zu *Einstellungen*.
- Startseite, Statusübersicht und die übrigen Reiter sind sonst unverändert.
- Am Gerät nicht gemessen.

## Neu in 2.0.19

- **Gespeichertes Aktionstoken, das beim Laden nicht gilt (Entscheidung des Hausherrn 23./24.11.2026, Regeln/05 „Lade-Beanstandungen“):** Steht in der Konfiguration ein Aktionstoken außerhalb des Musters (von Hand bearbeitet, etwa als Zahl), sagt das Plugin es jetzt: ein gelber Kasten über den Reitern nennt es (ohne seinen Wert), der Reiter *Test* zeigt die Zeile „Gelten die gespeicherten Einstellungen beim Laden so, wie sie gespeichert sind?“ rot, und das Protokoll nennt es einmal. Bis 2.0.18 wurde ein Token, das kein Text war, beim Öffnen der Oberfläche still durch ein neues ersetzt, und jede Adresse im Miniserver bekam danach 403. Jetzt bleibt es stehen; berichtigt wird es mit „Token neu“. Gemeinsames Sicherungsmodul 1.3.0.

## Neu in 2.0.18

- Die Kopfzeile zeigt jetzt die installierte Fassung in derselben Form wie alle Plugins (bisher mit vorangestelltem „V“).

## Neu in 2.0.17

- **Verhalten geändert – Einstellungen sichern und zurückspielen nach der gemeinsamen Vorlage:** Die Knöpfe im
  Reiter *Einstellungen* arbeiten jetzt mit demselben Sicherungsmodul (1.2.11) wie die übrigen Plugins dieser Reihe.
  Für den Anwender ändert sich:
  - Die Sicherungsdatei trägt im Kopf das Kennzeichen des Plugins (`_plugin`) und die Fassung (`_fassung`). Eine
    Datei eines anderen Plugins und eine Datei ohne Kennzeichen werden als Ganzes abgewiesen; es ändert sich dann
    nichts. Sicherungen dieses Plugins von 2.0.5 bis 2.0.16 tragen noch kein Kennzeichen; sie werden an ihrem Kopf
    `_hinweis` erkannt und weiter angenommen, und die Meldung sagt das. Fassungen bis 2.0.4 hatten keine Sicherung.
  - Eine Einstellung, die diese Fassung nicht kennt, wird nicht übernommen und mit ihrem Namen gemeldet, nie mit
    ihrem Wert; das Aktionstoken wird trotzdem zurückgespielt. Bis 2.0.16 wies ein unbekannter Name die ganze Datei
    ab. Einträge der geltenden Einstellungen, die diese Fassung nicht kennt (etwa aus einer Bearbeitung von Hand),
    fallen beim Zurückspielen weg und werden ebenfalls mit Namen genannt.
  - Ein leeres Aktionstoken in der Sicherung überschreibt das geltende nicht; es bleibt stehen, und die Meldung nennt
    den Namen. Bis 2.0.16 wurde eine solche Datei abgewiesen. Fehlt das Aktionstoken ganz oder ist es ungültig, wird
    die Datei wie bisher abgewiesen und es ändert sich nichts.
  - Eine Sicherungsdatei darf jetzt bis 256 KB groß sein (bisher 64 KB), wie in allen Plugins dieser Reihe; eine
    Datei mit einer unsichtbaren Markierung am Anfang (UTF-8-BOM) wird gelesen wie ohne sie.
- **Verhalten geändert – Zurückspielen nur mit Haken:** Zwischen dem Feld für die Sicherungsdatei und dem Knopf
  „Einstellungen zurückspielen“ steht ein Haken „Ja, die geltenden Einstellungen durch die Sicherung ersetzen“, ab
  Werk aus. Ohne ihn wird die Datei nicht gelesen und nichts geändert, und die Meldung sagt es. Haken, Text und die
  Prüfung der hochgeladenen Datei kommen aus dem gemeinsamen Sicherungsmodul und sind in allen Plugins dieser Reihe
  gleich.
- **Meldung nach dem Zurückspielen:** Sie nennt die Zahl der übernommenen Werte. Die Zweitschrift neben dem
  Konfigordner wird danach nachgemessen; weicht sie ab, sagt die Meldung es.
- **Knopf „Dokumentation“:** `plugin.cfg` nennt jetzt `WEBSITE=` mit diesem Repository; LoxBerry übernimmt die
  Adresse bei der Installation und zeigt sie in der Plugin-Verwaltung als Knopf.
- Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, der über einen Webserver die echten
  Knöpfe drückt und die Sicherungen von 2.0.16, 2.0.10 und 2.0.5 zurückspielt; am Gerät nicht gemessen.
- **Sicherungsmodul 1.2.11:** Wandelt ein Plugin beim Zurückspielen eine Sicherung aus einer Textdatei um, sagt die Meldung das jetzt mit einem gemeinsamen Satz, und Mängel darin werden in allen Plugins mit denselben Bezeichnungen genannt. Dieses Plugin wandelt keine Textdateien um; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4. Am Gerät nicht gemessen.

## Neu in 2.0.16

- **Archiv:** Scheitert das Packen des Archivs (oder fehlen 7z und zip), bleibt das bisherige
  `loxone_icons.zip` zum Herunterladen stehen. Bis 2.0.15 wurde es ohne „Alles neu laden“ schon vor dem
  Packen gelöscht. Während des Packens liegt es als `loxone_icons.zip.alt` neben dem Ordner; ein Rest
  davon aus einem abgebrochenen Lauf kommt beim nächsten Lauf zurück.
- **Webordner:** `/plugins/loxoneicons/` antwortet mit HTTP 403 statt mit einer Verzeichnisliste.
- Gemessen am Prüfstand (Abschnitt des Skripts mit einem 7z, das scheitert) und unter PHP 7.4, 8.4 und 8.5;
  nicht am Gerät.

## Neu in 2.0.15

- **Update:** Scheitert die Sicherung oder die Marke, bricht das Update ab und die bisherige Fassung bleibt.

## Neu in 2.0.14

- Vor einem Download wird jeder offene Ausgabepuffer geleert: PHP-Warnungen oder Reste landen nicht mehr in der heruntergeladenen Datei.

## Neu in 2.0.13

Kopf wie alle Hausplugins: Statusübersicht über den Reitern, Zusammenfassung oben im ersten Reiter.

* **Statusübersicht über den Reitern** als Tabelle: Dienst (das Plugin hat keinen), Abruf (läuft mit
  Prozessnummer / ruht), Zahl der vorhandenen SVG-Dateien und Ende des letzten Laufs. Sie ersetzt die drei
  Kacheln, die bisher im Reiter Einstellungen unter „Abruf von Loxone“ standen; die Fortschrittsanzeige
  während eines Abrufs schreibt jetzt in diese Tabelle.
* **Zusammenfassung** des Plugins in einem grünen Kasten oben im Reiter Einstellungen.
* Nur Oberfläche; gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Was das Plugin tut

* Es lädt alle Symbole von `configurator.loxone.com`, gefüllt und umrissen,
  als SVG.
* Es wandelt jedes Symbol in ein PNG mit 96 × 96 Pixeln in Weiß um.
* Es packt alles in `loxone_icons.zip`.
* Es liefert zwei Sammlungen aus dem ursprünglichen Werk mit: 21 Wettersymbole
  (SVG, dazu PNG in sieben Farbvarianten) und zehn gemischte Symbole
  (Mülltonnen, Rasenroboter, Saugroboter, Pool).

Das Plugin liefert keine Werte an den Miniserver und verändert weder die
Projektdatei noch den Miniserver.

## Was es nicht mehr tut

Bis Fassung 1.0.1 baute das Plugin zusätzlich eine vollständige
`IconLibrary.zip` mit dem Skript [loxicon](https://github.com/strobejb/loxicon/)
von James Brown und spielte sie per FTP auf den Miniserver. Nach der
Beschreibung von Fassung 2.0.0 trägt dieser Weg ab Loxone Config 17 nicht mehr;
er wurde samt Dateimanager, Python-Abhängigkeit und FTP-Übertragung entfernt.

## Voraussetzungen

* LoxBerry 3.0.0 oder neuer (`libs/bashlib/loxberry_log.sh`)
* `librsvg2-bin` (für `rsvg-convert`) und `p7zip-full` — beide installiert
  LoxBerry mit dem Plugin
* Internetzugang des LoxBerry

## Oberfläche

| Reiter | Inhalt |
|---|---|
| Einstellungen | die drei Archive mit Größe und Stand, Abruf starten („Fehlendes nachladen“ oder „Alles löschen und neu laden“ mit Bestätigungshaken), Einstellungen sichern und zurückspielen |
| Symbole | alle Symbole zum Durchsuchen (deutsch oder englisch), mit Vorschau; ein einzelnes Symbol als PNG in Wunschfarbe und -größe oder als SVG laden |
| Einbindung in Loxone | was in den Archiven liegt, und was dieses Plugin in Loxone Config nicht tut |
| Test | Selbstprüfung: Reiter und Formulare, Konfiguration und Zweitschrift, Abrufskript und Programme, Symbolzahl gegen die Liste, Ergebnis des letzten Laufs, Reste abgebrochener Abrufe, Archiv, Erreichbarkeit der Loxone-Seite |
| Logdateien | die Protokolle des Plugins |

Im Reiter Symbole entsteht das PNG im Browser aus den Dateien auf dem LoxBerry;
die Seite von Loxone wird dafür nicht gefragt. Die Wetter- und die gemischten
Symbole liest das Plugin direkt aus ihrem ZIP-Archiv. Fehlt PHP dafür die
Erweiterung `zip`, bleiben diese beiden Sammlungen im Reiter weg, die Archive
sind weiterhin da.

Jedes Formular trägt ein Merkmal gegen fremde Absender; es wird aus einem
Aktionstoken abgeleitet, das beim ersten Aufruf entsteht und neben dem
Konfigurationsordner eine Zweitschrift hat.

## Den Symbolsatz erneuern

Von der Kommandozeile geht dasselbe wie mit den Knöpfen:

```
<LoxBerry-Wurzel>/bin/plugins/loxoneicons/download_icons.sh [--force]
```

Ohne `--force` wird nur geholt, was fehlt oder unvollständig ist. Mit
`--force` entsteht der ganze Satz neu neben dem bisherigen; der bisherige
Satz und sein Archiv werden erst ersetzt, wenn der neue Abruf gelungen ist
(vollständig oder mit mindestens so vielen Symbolen und PNG wie bisher),
sonst bleiben sie unverändert. Das Ergebnis
jedes Laufs steht in `data/plugins/loxoneicons/letzter_lauf.json`; der Reiter
Test liest es.

Die Symbolliste steht im Skript. Sie lässt sich nicht mehr automatisch
erneuern: Die Verzeichnisseite bei Loxone antwortet seit spätestens September
2026 mit „403 Forbidden“, während die einzelnen Dateien weiter ausgeliefert
werden. Neue Symbole müssen mit Namen in die Liste. Sieben Symbole (`awning-*`)
gibt es bei Loxone nur gefüllt, nicht umrissen.

## Urheberrecht der Symbole

Alle Loxone-Symbole sind © Loxone. Keines liegt im Paket; sie werden auf dem
LoxBerry von der öffentlichen Loxone-Seite geholt. Ihre Verwendung richtet sich
nach den Bedingungen von Loxone.

## Fassung 2.0.1 — Prüfbericht und Härtung

### Der gemeldete „Blocker" ist keiner

Ein Prüfer meldete, `$LBPDATA`, `$LBPHTMLAUTH` und `$LBPBIN` seien in
`postinstall.sh` leer, weil LoxBerry sie nicht exportiere und `/etc/environment`
nicht eingebunden sei; `mkdir -p $LBPDATA/$pluginname` werde daher zu
`mkdir -p /loxoneicons` und scheitere.

**Nachgeprüft — die Variablen sind gesetzt.** Zwei Belege:

1. `plugininstall.pl` ruft das Skript so auf:
   `sudo -n -u loxberry "$script" ...`. Auf Debian enthält `/etc/pam.d/sudo`
   die Zeile `session required pam_env.so readenv=1` — **sudo liest
   `/etc/environment`**, dort legt LoxBerry die Pfade ab.
2. LoxBerry liefert `system/sudoers/lbdefaults` mit:

       Defaults env_keep += "LBHOMEDIR LBPCGI LBPHTML LBPTEMPL LBPDATA
                             LBPLOG LBPCONFIG LBPBIN ... LBPHTMLAUTH ..."

   Diese Zeile existiert genau dafür, die Variablen über `sudo` zu retten.

Dass es so ist, zeigt auch die Gegenprobe: sämtliche mitgelieferten
LoxBerry-Beispielskripte benutzen `$LBPCONFIG`, `$LBPDATA` und so weiter ohne
jedes `source` — wären sie leer, wäre jedes zweite Plugin im Ökosystem kaputt.

### Abgesichert wurde trotzdem — aus einem anderen Grund

Die Kritik trifft einen anderen, realen Punkt: **wenn** eine der Variablen
einmal ausfällt (von Hand angefasste `sudoers`, Aufruf aus einer anderen
Umgebung, ein künftiger Umbau), dann greift das Skript still im
Wurzelverzeichnis daneben, läuft weiter und meldet am Ende Erfolg. Genau diese
Sorte Fehler bemerkt man erst Monate später.

`postinstall.sh` nimmt jetzt die Umgebung, wenn sie da ist, leitet sonst aus
`$5` ab, bricht mit benannter Meldung ab, wenn selbst das nicht trägt, und
setzt alle Pfade in Anführungszeichen. In drei Durchläufen gegengeprüft: ohne
die Variablen, mit ihnen, und ohne `$5`.

### Der Hinweis zum Perl-Backend war richtig

`system("... &")` gefolgt von `if ($?)` prüft nichts: durch das `&` endet die
Shell sofort, `$?` trägt nur, ob sie sich starten ließ. Die Prüfung meldete
immer Erfolg — auch dann, wenn `download_icons.sh` gar nicht vorhanden war.
Geprüft wird jetzt, was sich hier überhaupt prüfen lässt: ob das Skript da und
ausführbar ist. Wie der Lauf ausgeht, holt die Oberfläche ohnehin über
`status()` und die Sperrdatei `download.running` ab — der richtige Weg für
einen Vorgang, der Minuten dauert.

### Weitere Funde

- **`uninstall/uninstall` fehlte.** Beim Deinstallieren blieben
  `data/plugins/<ordner>.upgrade_sicherung` (je nach Bestand einige Megabyte,
  liegt absichtlich *neben* dem Datenordner) und ein noch laufender Download
  liegen. Das neue Skript beendet den Download über die PID aus der
  Sperrdatei — nicht über `pkill -f`, das auch einen Editor mit offener Datei
  träfe.
- **`plugin.cfg` trug noch Platzhalter** `<IHR-KONTO>/<IHR-REPOSITORY>` in
  beiden Update-Adressen, dazu `ARCHITECTURE=""` (die Anführungszeichen
  gehören nicht zum Wert) und `LB_MINIMUM=2.2.0`, obwohl das Plugin
  `libs/bashlib/loxberry_log.sh` benutzt — das trägt erst ab LoxBerry 3.
- **Autorkennung** auf die Abspaltung umgestellt; Michael Schlenstedt steht
  weiterhin unten unter *Herkunft*.

### Offen: die Oberfläche

Der Hausstandard verlangt fünf Reiter, `sm-`-Klassen, `data-role="none"` und
die Knopf-Farbregel. Diese Oberfläche ist eine **Perl-CGI mit
HTML::Template** und zwei Reitern. Sie funktioniert einwandfrei — `index.cgi`
füllt das Template über `readlanguage()`, beide Sprachdateien sind
deckungsgleich (21 Schlüssel), keiner fehlt, keiner ist unbenutzt (die drei
`ARCHIVE_*` werden dynamisch über `$L{"DOWNLOAD.$a->{label}"}` gebildet).

Sie auf den Hausstandard zu bringen heißt: Neuschreiben in PHP. Das ist ein
eigener Umbau, kein Aufräumen — und er ist hier bewusst **nicht** miterledigt
worden.

## Aufgeräumt

### Jedes Bild lag doppelt im Paket

`data/weather_icons/` enthielt die **169 Wettersymbole** sowohl in
`weather_icons.zip` als auch daneben entpackt unter `png/Color`, `png/Dark`,
`png/Flat`, `png/Green`, `png/Light`, `png/Realistic`, `png/Silver` und `svg/`.
Dasselbe bei `data/mixed_icons/`: die zehn SVG lagen im ZIP **und** in `svg/`.

Nachgeprüft, bevor gelöscht wurde: die 169 Wettersymbole aus dem ZIP sind mit
den daneben liegenden **bytegleich**, Dateiliste identisch. Und die Oberfläche
bietet ausschließlich die drei ZIP-Archive zum Herunterladen an
(`index.cgi`, `./files/<archiv>.zip`) — auf die entpackten Ordner greift keine
Zeile Code zu.

**179 Dateien entfernt, das Paket schrumpft von 2,9 MB auf 1,4 MB.**

### Dabei aufgefallen: ein Dateiname im mixed-Archiv

Der Ordner `svg/` enthielt `tonne_gruen.svg`, das ZIP dagegen
`tonne_grünb.svg` — **bytegleicher Inhalt**, aber mit Umlaut und einem
überzähligen „b". Offenbar war der Name schon einmal korrigiert worden, ohne
das Archiv neu zu bauen; ausgeliefert wurde weiter die alte Fassung.

`mixed_icons.zip` ist deshalb neu erzeugt worden — mit dem korrigierten,
rein aus ASCII bestehenden Namen. Umlaute in ZIP-Einträgen hängen für ihre
Darstellung vom Packprogramm ab und landen hier am Ende in Loxone Config.
Geprüft: zehn Bilder vorher wie nachher, Inhalte unverändert, alle Namen ASCII,
Archiv fehlerfrei.

### Sicherung beim Update

`preupgrade.sh` kopierte den heruntergeladenen Iconsatz nach
`/tmp/$ARGV1\_upgrade` — das ist auf dem LoxBerry eine **Ramdisk**. Der Satz von
Loxone umfasst mehrere tausend Dateien; ihn in den Arbeitsspeicher zu kopieren
kann auf einem kleinen Raspberry Pi den Speicher füllen, und bei einem Neustart
mitten im Update wäre er weg (das erneute Herunterladen dauert Minuten und
belastet die Server von Loxone).

Jetzt wird er unter `data/plugins/<Ordner>.upgrade_sicherung` beiseitegelegt,
und zwar per `mv` statt `cp`: innerhalb desselben Dateisystems ist das ein
Umbenennen — augenblicklich und ohne zusätzlichen Platzbedarf. Schlägt das fehl
(anderes Dateisystem), wird ersatzweise kopiert. Der alte Ort wird beim Update
von 2.0.0 noch mitgelesen. Nebenbei `${ARGV1}_upgrade` statt `$ARGV1\_upgrade`.

### Kleinigkeiten

- `data/loxone_icons/.dummy` (0 Byte, kommentarlos) heißt jetzt `.gitkeep` und
  erklärt, wozu es da ist: den sonst leeren Ordner im Paket zu halten, in den
  `download_icons.sh` die Icons von Loxone lädt.
- `.gitignore` ergänzt — sie schließt den heruntergeladenen Iconsatz aus (die
  Icons gehören Loxone, das Plugin besorgt sie auf dem Zielsystem) und die
  entpackten Zweitfassungen, damit sie nicht zurückkommen.

### Nachgetragen

- **`icons/icon.svg`** ergänzt — es lagen nur die vier PNG vor. Nach Hausstandard:
  runde Scheibe in LoxBerry-Grün, weißes Motiv, ein 3×3-Raster mit
  hervorgehobener Mittelkachel als Sinnbild einer Symbolsammlung. Bewusst **kein**
  nachgezeichnetes Loxone-Symbol und keine fremde Wortmarke — die Icons selbst
  gehören Loxone, das Plugin holt sie nur ab.
- **Die Update-Adressen zeigten auf `mschlenstedt`**, also auf das Repository des
  ursprünglichen Autors. Da dieses Plugin als Abspaltung unter eigenem Namen
  erscheinen soll, ist das eine Falle: LoxBerry vergleicht Fassungen als **Zahl**
  und lädt jede höhere Nummer nach — eine dort veröffentlichte 2.0.1 oder gar
  eine Datumsnummer wie `2021.05.14` würde diese Fassung samt aller Änderungen
  stillschweigend ersetzen.

  `plugin.cfg`, `release.cfg` und `prerelease.cfg` zeigen deshalb auf das
  Repository dieser Abspaltung. Die fehlende `prerelease.cfg` ist ergänzt.
  Erledigt in 2.0.2 — siehe unten.

## Fassung 2.0.2 — Auto-Update eingeschaltet

Das eigene Repository existiert jetzt, damit fallen die letzten offenen Punkte
aus 2.0.1 weg:

- **`AUTOMATIC_UPDATES` steht wieder auf `true`**, die Adressen zeigen auf
  `timanders22/LoxBerry-Plugin-LoxoneIcons`. Die Falle, vor der der Kommentar
  in `plugin.cfg` warnte — Adressen auf ein fremdes Repository —, besteht nicht
  mehr.
- **`LICENSE` und `NOTICE` nachgereicht.** Die Quelldateien tragen
  Apache-Kopfzeilen, am Wurzelpunkt lag aber keine Lizenzdatei — auch im
  Original nicht. Abschnitt 4 a der Apache-Lizenz verlangt, dass Empfänger eine
  Kopie erhalten; Abschnitt 4 b die Kennzeichnung der Änderungen, die jetzt in
  `NOTICE` steht.

### Kein neuer Plugin-Name

Die Frage stand offen, ob die Abspaltung einen eigenen Namen braucht. Sie
braucht keinen:

- **Die Kennung ist schon eigenständig.** Unter `[AUTHOR]` steht seit 2.0.0
  eine Projektkennung, nicht mehr der Originalautor. LoxBerry bildet die
  Kennzahl eines Plugins aus `[AUTHOR] NAME`, `EMAIL` und `[PLUGIN] NAME` —
  beide Fassungen sind dadurch bereits unterscheidbar und ließen sich
  nebeneinander installieren.
- **Es gibt nichts Geteiltes.** Alle Pfade leiten sich aus dem Ordner ab
  (`data/`, `log/`, `bin/` unter `plugins/<Ordner>`). Kein Systemdienst, keine
  Regeldatei in `/etc`, kein fester Port, kein Endpunkt für Loxone. Ein eigener
  Ordnername brächte hier nichts, was die Kennung nicht schon leistet — er
  würde nur einen bestehenden Bestand zur Neuinstallation zwingen.

`NAME` und `FOLDER` bleiben deshalb `loxoneicons`.

## Fassung 2.0.5 — LoxoneIcons NG: Hausstandard, abgebrochene Downloads

- **Titel „LoxoneIcons NG“.** Der Abschnitt zu 2.0.2 oben begründet, warum
  kein neuer *Plugin-Name* nötig ist — das gilt weiter: `NAME`, `FOLDER` und
  die Kennung unter `[AUTHOR]` bleiben. Geändert ist nur der angezeigte Titel
  (`TITLE`), damit die Abspaltung in der Plugin-Verwaltung vom Original zu
  unterscheiden ist.
- **Neue Oberfläche in PHP statt Perl.** `index.cgi` und
  `templates/settings.html` sind ersetzt durch `index.php` und `li_lib.php`:
  vier Reiter (Einstellungen, Einbindung in Loxone, Test, Logdateien),
  Formularmerkmal gegen fremde Absender, Einstellungen sichern und
  zurückspielen, Selbstprüfung. Nach dem Quelltext von `index.cgi` 2.0.4
  (gelesen, nicht am Gerät ausgelöst) genügte dort eine Anfrage mit
  `ajax=refresh&force=1` ohne jedes Merkmal, um den ganzen Symbolsatz zu
  löschen und neu zu laden — auch von einer fremden Seite im Browser eines
  angemeldeten Bedieners. Jetzt
  weist der Wachposten solche Anfragen ab, und „Alles löschen“ verlangt
  zusätzlich einen Haken.
- **Ergebnis jedes Laufs** in `letzter_lauf.json` (Zeitpunkt, Rückgabewert,
  Zahl der vollständigen Dateien, fehlende Symbole mit Namen).
- **Hilfetext berichtigt:** „das Format, das der Touch Pure Flex erwartet“
  und „das Protokoll nennt die Adresse“ waren nicht belegt bzw. falsch.

- **Eine leere oder abgeschnittene SVG-Datei blieb für immer liegen.**
  `download_icons.sh` rief `wget -P` auf, und `wget -P` überschreibt keine
  vorhandene Datei: der neue Abruf landete als `8-ball.svg.1` daneben, beim
  nächsten Lauf als `.svg.2`, und diese Dateien gingen mit ins ZIP-Archiv.
  Eine abgeschnittene Datei galt außerdem als vorhanden, weil nur „größer als
  null" geprüft wurde. Am LoxBerry nachgestellt (wget 1.25.0): 2.0.4 ließ beide
  Schäden stehen und legte zwei Zusatzdateien ins Archiv, 2.0.5 stellt beide
  Dateien byte-gleich wieder her.
  Jetzt gilt eine SVG-Datei nur als vorhanden, wenn sie mit `</svg>` endet;
  jeder Abruf schreibt zuerst nach `<name>.teil` und benennt erst bei Erfolg
  um; Reste der alten Form (`*.svg.1`, `*.svg.2` …) werden entfernt und das
  Archiv neu gebaut.
- **Deinstallation: der Rückfallpfad zeigte eine Ebene zu hoch.** LoxBerry legt
  das Skript unter `data/system/uninstall/` ab, nicht unter
  `data/plugins/<Ordner>/uninstall/`. Der Rückfall greift nur, wenn LoxBerry
  kein Basisverzeichnis übergibt — dann fand er die Upgrade-Sicherung nicht.
- **Die Liste der Symbole lässt sich nicht mehr automatisch erneuern.** Die
  Verzeichnisseite bei Loxone antwortet mit 403; der Hinweis darauf ist
  berichtigt. Sieben Symbole (`awning-*`) gibt es bei Loxone nur gefüllt, nicht
  umrissen — die Warnungen dazu sind erwartet.

## Fassung 2.0.7 — eine Prozessnummer ist kein Ausweis

Anlass ist eine Bestandsmessung vom 18.09.2026
(`Bestand-2026-09-18/klasse-F-nachmessung`). Gemessen wurde in WSL Ubuntu an
einem nachgebauten LoxBerry-Baum; die Prüfstände, Protokolle und Eichungen
liegen unter `Pruefung-LoxoneIcons-2.0.7/`. Ins Netz ging dabei nichts.

- **Beim Deinstallieren wurde ein fremder Prozess beendet.** `uninstall`
  schickte das Signal an die Nummer aus der Sperrdatei `download.running`,
  sobald diese Nummer überhaupt lebte — ohne die Befehlszeile anzusehen. Eine
  Sperrdatei bleibt aber liegen, wenn ein Lauf hart abbricht, und das System
  vergibt Prozessnummern wieder. Gemessen mit einem Köder `sleep 900`, dessen
  Nummer in der Sperrdatei stand:
  `<OK> Laufenden Download beendet (PID 666810, aus der Sperrdatei).` — der
  Köder war danach tot. Jetzt geht **jede** Nummer, auch die aus der
  Sperrdatei, durch dieselbe argumentweise Prüfung, und zwar vor jedem Signal
  erneut — auch vor `kill -9`, denn zwischen den beiden Signalen kann ein
  Prozess enden und seine Nummer neu vergeben werden.

- **Der Rückfall über `/proc` hat nie getroffen.** Er verglich `argv[0]` mit
  dem Pfad von `download_icons.sh`. `argv[0]` ist bei einem über seine
  Shebang-Zeile gestarteten Skript aber **der Interpreter**; der eigene Pfad
  steht in `argv[1]`. Gemessen an einem laufenden `download_icons.sh`:
  `/bin/bash`, `<pfad>/download_icons.sh`, `--force`. Ein laufender Download
  **ohne** Sperrdatei überlebte die Deinstallation deshalb bisher unbemerkt
  und schrieb weiter in Ordner, die es nicht mehr gab. Jetzt wird `argv[0]`
  gegen den Interpreter, `argv[1]` gegen den eigenen Pfad (Symlinks aufgelöst,
  relativer Start über `/proc/<pid>/cwd`) und der Prozessbenutzer gegen den
  LoxBerry-Benutzer geprüft; als weiteres Argument gilt nur `--force`.

- **Ein zweiter Lauf blieb stehen.** Behandelt wurde nur die Nummer aus der
  Sperrdatei. Jetzt werden alle eigenen Läufe eingesammelt und beendet, und
  am Ende wird nachgesehen, ob wirklich keiner mehr läuft; bleibt einer übrig,
  sagt das `uninstall` als `<WARNING>` und endet mit Rückgabewert 1.

- **Eine veraltete Sperrdatei konnte das Plugin dauerhaft aussperren.**
  `download_icons.sh` lehnte jeden neuen Lauf ab, sobald *irgendein* Prozess
  mit der Nummer aus der Sperrdatei lebte:
  `Another run is already in progress (PID 672641). Giving up.` — dabei war
  das der Köder `sleep 900`. Symbole ließen sich dann weder ergänzen noch neu
  holen. Die Nummer geht jetzt durch dieselbe Prüfung; ein echter zweiter Lauf
  wird weiterhin abgewiesen (nachgemessen).

- **Die Oberfläche meldete „läuft schon" für einen Fremden.** `li_lauf()`
  entschied mit `strpos()` über die ganze Befehlszeile und hielt einen Köder,
  der den Dateinamen nur erwähnte, für einen Download — und verweigerte damit
  den Start. Auch diese Stelle prüft jetzt argumentweise.

Die Sperrdatei wird beim Deinstallieren in jedem Fall entfernt, auch eine
veraltete.

## Fassung 2.0.8 — die Sicherung überlebt ein abgebrochenes Update

Anlass ist die Bestandsmessung vom 18.09.2026 (`Bestand-2026-09-18`, Klassen
D und H). Gemessen wurde in WSL Ubuntu an einem nachgebauten LoxBerry-Baum,
18 Fälle, vorher 9 rot, nachher 0; jede Korrektur wurde einzeln
zurückgebaut und macht genau ihren Fall wieder rot. Prüfstand, Protokolle und
Eichung liegen unter `Pruefung-LoxoneIcons-2.0.8/`. Ins Netz ging nichts:
`wget` war in jedem Fall eine Attrappe.

- **Ein zweiter Update-Versuch löschte die Sicherung.** `preupgrade.sh`
  begann mit `rm -rf` auf die Sicherung neben dem Datenordner. Beim Update
  löscht LoxBerry aber den Datenordner selbst (`purge_installation`); bricht
  das Update danach ab und wird erneut angestoßen, ist die Sicherung die
  einzige Abschrift des Iconsatzes — und der zweite Lauf warf sie weg.
  Gemessen: 0 von 5 Probedateien übrig, gleich ob der Datenordner fehlte oder
  der Installer schon `loxone_icons/.gitkeep` aus dem Archiv kopiert hatte.
  Jetzt zählt das Skript die vollständigen Symbole des laufenden Satzes; trägt
  er keine, bleibt die Sicherung, wie sie ist (mit einer Warnung). Sonst
  entsteht die neue Sicherung neben der alten, wird gezählt und tauscht erst
  dann per Umbenennen den Platz. Scheitert das Sichern, bleibt die alte
  unangetastet (nachgestellt mit schreibgeschütztem Datenordner und
  `ulimit -f 0` an Stelle einer vollen Karte: vorher 0 von 2, nachher 2 von 2).

- **`postupgrade.sh` löschte die Sicherung auch nach gescheitertem
  Zurückstellen.** Das `rm -rf` stand unbedingt hinter dem Block. Gemessen
  mit schreibgeschütztem Datenordner: Sicherung weg, Datenordner leer, keine
  Zeile im Protokoll. Jetzt fällt die Sicherung nur, wenn im Datenordner
  mindestens so viele vollständige Symbole liegen wie in ihr; sonst bleibt
  sie mit einer `<WARNING>` liegen.

- **`download_icons.sh` riet die LoxBerry-Wurzel.** Es rechnete sie aus dem
  eigenen Ablageort (drei Ebenen hoch) und überschrieb dabei ein gesetztes
  `$LBHOMEDIR`; der Ordnername kam ebenfalls aus dem Ablageort. Aus einem
  Prüfarchiv unter `<LoxBerry-Wurzel>/pruefung/loxoneicons/bin/` gestartet,
  legte es in der laufenden Anlage `data/plugins/bin` und `log/plugins/bin`
  an. Jetzt gilt `$LBHOMEDIR`, sonst wird aufwärts nach
  `config/system/general.json` gesucht, und geschrieben wird nur, wenn das
  Skript wirklich unter `<Wurzel>/bin/plugins/<ordner>/` liegt.

- **Die Wurzelsuche in `uninstall` und in der Oberfläche prüfte nur
  `data/plugins`.** In einem fremden Baum ohne `config/system/general.json`
  löschte `uninstall` Upgrade-Sicherung und Zweitschrift, und ein einziger
  Seitenaufruf legte dort Konfiguration und Zweitschrift an. Beide verlangen
  jetzt `config/plugins`, `data/plugins` und `config/system/general.json`.
  `uninstall` räumt außerdem die Nebenablagen eines abgebrochenen
  `preupgrade.sh` (`…upgrade_sicherung.neu.<nummer>`, `.alt.<nummer>`) weg.

- **„All icons downloaded." ohne ein einziges Symbol.** `postinstall.sh`
  meldete Erfolg, sobald `download_icons.sh` mit 0 endete — das tut es auch,
  wenn kein Abruf gelang. Gemessen bei gescheitertem Abruf: 0 von 1102
  Symbolen und trotzdem `<OK> All icons downloaded.` Jetzt steht dort die
  Zahl aus `letzter_lauf.json`, bei 0 eine `<WARNING>`.

Gemessen und **kein** Befund: Der Ordner `data/loxone_icons/` samt `.gitkeep`
kommt bei der Installation an. Der Installer kopiert `data/*` rekursiv; der
Stern lässt nur Punktdateien auf der obersten Ebene von `data/` aus, nicht in
den Unterordnern. `download_icons.sh` legt die Ordner ohnehin selbst an.

## Fassung 2.0.10 — ein Lauf ohne Symbole ist kein fertiger Lauf

Durchsicht vom 29.09.2026 mit vier Prüfern. Jeder Punkt ist gemessen und hat
eine Gegenprobe, die an 2.0.9 rot und an 2.0.10 grün ist (WSL, ohne Netz, mit
Attrappen für `wget`, `rsvg-convert` und den Packer; am Gerät nicht gemessen).

**Der Abruf sagt, was er geschafft hat.** Ohne Netz meldete `download_icons.sh`
bisher „Finished“ und bot ein Archiv aus null Symbolen an; scheiterte die
PNG-Umwandlung, lagen 1095 leere PNG im Archiv. Jetzt:

* `download_icons.sh` endet mit 0, wenn alles vollständig ist. Es endet mit 1,
  wenn der Lauf abgebrochen ist oder kein einziges Symbol ankam, und mit 2,
  wenn Symbole oder PNG fehlen. Die Zahlen stehen im Protokoll und in
  `letzter_lauf.json`.
* Leere PNG kommen nie ins Archiv. Ein Archiv ohne Symbole ersetzt kein
  vorhandenes.
* Die sieben umrissenen `awning-*`, die Loxone nicht ausliefert, gelten
  weiter als erwartet fehlend und machen keinen Lauf rot.
* Der Reiter Test zählt die PNG selbst und zeigt ein Kreuz, wenn eine fehlt
  oder der letzte Lauf nicht sauber endete.

**Eine stumme Gegenstelle hält die Installation nicht mehr auf.** Nach 20
Abrufen in Folge ohne Antwort bricht der Abruf ab. Je Datei gelten
höchstens 120 s, für den ganzen Abruf 30 Minuten; bisher lief er unbegrenzt.

**Nie zwei Abrufe zugleich.** Zwei gleichzeitige Starts konnten sich
überlappen, dann wurde jedes Symbol doppelt geholt. Die Sperre ist jetzt
unteilbar, und ein Lauf löscht nie mehr die Sperre eines anderen.

**Einstellungen und Sicherung:**

* Bei voller Speicherkarte gingen Konfiguration, Zweitschrift und Token
  verloren; jetzt ist erst geschrieben, was ganz geschrieben ist.
* Ist die Konfiguration nicht schreibbar, erfindet die Seite kein Token mehr,
  und der Reiter Test zeigt ein Kreuz mit Pfad statt „neu angelegt“.
* Eine gekürzte Zweitschrift wird als `.kaputt.<Zeit>` beiseitegelegt und
  gemeldet, nicht still überschrieben.
* Nach jedem Absenden wird umgeleitet; F5 wiederholt nichts mehr.
* Feste deutsche Texte auf der englischen Seite sind übersetzt.
* Die Netzprobe zeigt das Alter ihres Ergebnisses.

**Installation.** Ein Update legt eine Marke an, und nur mit dieser Marke
spielt `postinstall.sh` die Zweitschrift zurück. Eine Neuinstallation legt
Einstellungen und Symbolsicherung einer früheren Installation als `.alt`
beiseite und sagt es einmal. Bisher übernahm sie das alte Token und hielt
sich für ein Update, ohne Symbole zu holen. Die Deinstallation räumt `.alt`,
`.kaputt`, Schreibreste und die Marke ab und prüft danach, ob wirklich
nichts liegen geblieben ist.

## Fassung 2.0.11 — Sammelnachzug curl_close

Sammelnachzug vom 30.09.2026, sonst keine Änderung: `curl_close()` wird nur
noch unter PHP 7 aufgerufen. Ab PHP 8.0 wirkt der Aufruf nicht mehr, und
PHP 8.5 meldet ihn zur Laufzeit als veraltet. Bei eingeschalteter
Fehleranzeige konnte diese Meldung vor einer Antwort an Loxone landen. Am
LoxBerry mit PHP 7.4 ändert sich nichts.

## Fassung 2.0.12

Welle 4 der Verbesserungsliste (`Pruefung-Durchgang-2026-09-29/VERBESSERUNGEN_OFFEN.md`).
Gemessen mit Attrappen unter PHP 7.4, 8.3 und 8.5; nicht am Gerät.

* **Symbolzahl nach jeder Installation:** `postinstall.sh` nennt nach dem Abruf
  die Zahl der geholten Symbole, auch bei Abbruch oder Lücke (z. B. „1000 von
  1102“, „kein einziges Symbol“); ein Stand aus einem früheren Lauf gilt nicht.
* **„Alles neu laden“ (`--force`) ist sicher:** Satz und Archiv werden erst nach
  einem gelungenen Neuabruf ersetzt. Ohne Netz, bei einer Lücke oder wenn das
  Packen scheitert, bleibt alles, wie es war.
* Bei nicht schreibbarer Konfiguration steht höchstens eine Protokollzeile je
  Stunde im Protokoll.
* **Neuinstallation:** Neues `preinstall.sh`; ein Seitenaufruf während der
  Installation holt kein altes Token mehr zurück und löst keine falsche Warnung
  „frühere Installation“ mehr aus.
* Beanstandete Felder sind markiert; „Einstellungen sichern“ warnt, wenn die
  Sicherung beim Zurückspielen abgewiesen würde.

## Herkunft und Lizenz

Grundlage ist [LoxBerry-Plugin-LoxoneIcons von **Michael Schlenstedt**](https://github.com/mschlenstedt/LoxBerry-Plugin-LoxoneIcons),
Apache-Lizenz 2.0. Die Copyright-Vermerke stehen unverändert in den
übernommenen Dateien; die Liste der Änderungen in `NOTICE`.

Die Loxone-Symbole gehören Loxone und liegen **nicht** im Paket —
`bin/download_icons.sh` holt sie zur Laufzeit ab. Im Paket liegen nur die
beiden Zusatzsammlungen aus dem ursprünglichen Werk.

