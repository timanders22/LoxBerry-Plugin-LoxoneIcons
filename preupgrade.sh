#!/bin/sh
# Loxone Icons - preupgrade (laeuft als Benutzer loxberry)

# [upgrade_daten] Argumente des Installers festhalten - unten sichert der gemeinsame Baustein
# [upgrade_daten] upgrade_daten.sh (neben diesem Skript) den ganzen Datenordner.
UPGD_ORDNER="$3"; UPGD_WURZEL="$5"
[ -f "$(dirname "$0")/upgrade_daten.sh" ] || { echo "<FAIL> Der Baustein upgrade_daten.sh fehlt neben $(basename "$0") - das Paket ist unvollstaendig, nichts angefasst."; exit 2; }

ARGV3=$3   # Installationsordner des Plugins
ARGV5=$5   # Wurzelverzeichnis des LoxBerry

BASE="${ARGV5:-$LBHOMEDIR}"
PDIR="${ARGV3:-loxoneicons}"
# 05.11.2026: ein Ordnername mit "/" oder "." waere ein Pfad hinaus (dieselbe Formel wie MGiSmart und Govee).
case "$PDIR" in
    ''|.|..|*/*) echo "<FAIL> Unbrauchbarer Ordnername '$PDIR' - nichts angefasst."; exit 2 ;;
esac

# ---------- Zuerst die Marke "Aktualisierung laeuft" (I1) ----------
#
# Entscheidung des Hausherrn vom 29.09.2026, Nr. 1: postinstall.sh spielt die
# Zweitschrift der Konfiguration nur zurueck, wenn diese Marke VORHANDEN ist
# (kein Altersvergleich); ohne sie gilt der Vorgang als Neuinstallation, und
# Liegengebliebenes wird nach <name>.alt verschoben. Die Marke liegt NEBEN dem
# Datenordner - purge_installation loescht den Ordner selbst. postinstall.sh
# entfernt sie beim Beenden, uninstall ebenfalls.
MARKE="$BASE/data/plugins/$PDIR.upgrade_laeuft"
if [ -n "$BASE" ] && mkdir -p "$BASE/data/plugins" 2>/dev/null \
   && date +%s > "$MARKE" 2>/dev/null && [ -s "$MARKE" ]; then
    echo "<OK> Aktualisierung angemeldet ($MARKE)."
else
    [ -n "$BASE" ] && rm -f "$MARKE" 2>/dev/null
    # 05.11.2026: ohne Marke haelt die Installation das Update fuer eine Neuinstallation und legt die Einstellungen beiseite; bis hierher nur eine Warnung.
    echo "<FAIL> Die Marke $MARKE liess sich nicht anlegen - die Aktualisierung wird abgebrochen,"
    echo "<FAIL> die bisherige Fassung bleibt unveraendert installiert."
    exit 2
fi

# Der heruntergeladene Iconsatz wird VERSCHOBEN, nicht nach /tmp kopiert.
#
# Bis 2.0.0 stand hier
#     cp -p -r $ARGV5/data/plugins/$ARGV3/loxone_icons /tmp/$ARGV1\_upgrade/data
# Das ist gleich dreifach unguenstig:
#
#   1. /tmp ist auf dem LoxBerry eine RAMDISK. Der Iconsatz von Loxone
#      umfasst mehrere tausend Dateien; ihn in den Arbeitsspeicher zu
#      kopieren kann auf einem kleinen Raspberry Pi den Speicher fuellen.
#   2. Bei einem Neustart mitten im Update waere er weg - und das erneute
#      Herunterladen dauert Minuten und belastet die Server von Loxone.
#   3. $ARGV1\_upgrade verlaesst sich auf den Rueckstrich als Ende des
#      Variablennamens. ${ARGV1}_upgrade waere eindeutig.
#
# mv innerhalb desselben Dateisystems ist ein Umbenennen: augenblicklich,
# ohne zusaetzlichen Platzbedarf, und es liegt auf der Karte.
SICHER="$BASE/data/plugins/${PDIR}.upgrade_sicherung"
LAUFEND="$BASE/data/plugins/$PDIR/loxone_icons"
# Die Nebenablagen tragen die Nummer DIESES Laufs. Ein Rest eines frueheren,
# abgebrochenen Laufs kann die einzige Abschrift sein; er wird hier nie
# geloescht, sondern bleibt liegen, bis uninstall/uninstall ihn wegraeumt.
NEU="$SICHER.neu.$$"
ALT="$SICHER.alt.$$"

# Wie viele vollstaendige SVG traegt ein Satz? Dieselbe Regel wie
# vorhanden() in bin/download_icons.sh: nicht leer und mit </svg>.
li_satz_zahl() {
    find "$1/svg/filled" "$1/svg/outlined" -maxdepth 1 -type f -name '*.svg' -size +0 \
        -exec grep -l '</svg>' {} + 2>/dev/null | wc -l
}

# Bis 2.0.8 stand hier als Erstes "rm -rf $SICHER" - die vorhandene Sicherung
# fiel, bevor feststand, ob es etwas Neues zu sichern gab. Nach
# purge_installation ist sie aber die EINZIGE Abschrift des Satzes: bricht
# das Upgrade danach ab und wird erneut angestossen, loeschte dieser zweite
# Lauf sie. In WSL gemessen (18.09.2026, Pruefung-LoxoneIcons-2.0.8, Faelle
# D1 und D2): 0 von 5 Merkdateien uebrig - ob der Datenordner fehlte (D1)
# oder der Installer schon loxone_icons/.gitkeep aus dem Archiv kopiert hatte
# (D2, plugininstall.pl:1013).
#
# Deshalb, in dieser Reihenfolge:
#   1. Traegt der laufende Satz nichts, bleibt eine liegende Sicherung, wie
#      sie ist.
#   2. Sonst entsteht die neue Sicherung NEBEN der alten (.neu), wird
#      gezaehlt, und erst dann tauscht sie per Umbenennen den Platz mit der
#      alten (Bauart GardenaSmartSystem 1.2.10, preupgrade.sh).
#   3. Scheitert etwas, bleibt die alte Sicherung unangetastet, und es kommt
#      eine Warnung statt eines stillen Endes.

# 25.11.2026: der Iconteil als Funktion - seine Fruehausgaenge enden mit return statt exit, damit der
# gemeinsame Baustein vor dem letzten "exit 0" den Datenordner in jedem Fall sichert.
li_sichern() {
N_LAUFEND=0
[ -d "$LAUFEND" ] && N_LAUFEND=$(li_satz_zahl "$LAUFEND")

# --- 1. Nichts zu sichern: die liegende Sicherung bleibt ---
if [ "$N_LAUFEND" -eq 0 ]; then
    if [ -d "$SICHER/loxone_icons" ]; then
        echo "<WARNING> Eine Sicherung aus einem nicht abgeschlossenen Update liegt noch"
        echo "<WARNING> ($(li_satz_zahl "$SICHER/loxone_icons") Symbole). Sie bleibt unangetastet und wird"
        echo "<WARNING> nach dem Update zurueckgestellt."
    else
        echo "<INFO> Noch kein heruntergeladener Iconsatz vorhanden."
    fi
    return 0
fi

# --- 2. Neue Sicherung neben der alten, gezaehlt, dann getauscht ---
mkdir -p "$NEU" 2>/dev/null
WIE=""
if mv "$LAUFEND" "$NEU/loxone_icons" 2>/dev/null; then
    WIE="verschoben"
elif cp -a "$LAUFEND" "$NEU/loxone_icons" 2>/dev/null; then
    # Anderes Dateisystem: dann bleibt nur das Kopieren.
    WIE="kopiert"
fi
N_NEU=0
[ -d "$NEU/loxone_icons" ] && N_NEU=$(li_satz_zahl "$NEU/loxone_icons")

# Gibt den Satz an seinen Ort zurueck, wenn er verschoben war, und raeumt
# die Nebenablage nur dann weg, wenn sie keine einzige Abschrift mehr ist.
li_neu_zurueck() {
    if [ "$WIE" = "verschoben" ]; then
        mv "$NEU/loxone_icons" "$LAUFEND" 2>/dev/null || return 1
    fi
    rm -rf "$NEU" 2>/dev/null
    return 0
}

if [ "$N_NEU" -ne "$N_LAUFEND" ]; then
    li_neu_zurueck
    echo "<WARNING> Der Iconsatz liess sich nicht sichern ($N_NEU von $N_LAUFEND Symbolen)."
    if [ -d "$SICHER/loxone_icons" ]; then
        echo "<WARNING> Die bisherige Sicherung unter $SICHER bleibt unangetastet."
    fi
    echo "<WARNING> Nach dem Update fehlende Symbole laedt postupgrade.sh nach."
    return 0
fi

if [ -d "$SICHER" ] && ! mv "$SICHER" "$ALT" 2>/dev/null; then
    li_neu_zurueck || echo "<WARNING> Der Satz liegt unter $NEU."
    echo "<WARNING> Die bisherige Sicherung liess sich nicht beiseitelegen; sie bleibt unangetastet."
    return 0
fi
if mv "$NEU" "$SICHER" 2>/dev/null; then
    rm -rf "$ALT" 2>/dev/null
    echo "<OK> Heruntergeladene Icons beiseitegelegt ($N_NEU Symbole, $WIE)."
else
    [ -d "$ALT" ] && mv "$ALT" "$SICHER" 2>/dev/null
    li_neu_zurueck || echo "<WARNING> Der Satz liegt unter $NEU."
    echo "<WARNING> Die neue Sicherung liess sich nicht an ihren Platz bringen."
fi
}
li_sichern

# Fehlerweg fuer den gemeinsamen Baustein (unten): misslingt das Sichern des Datenordners, bricht das Update
# mit Rueckgabe 2 ab und die bisherige Fassung bleibt. Den Iconsatz hat li_sichern dann schon nach
# $SICHER verschoben - er kommt an seinen Platz zurueck.
upgd_bei_fehler() {
    [ "${WIE:-}" = "verschoben" ] && [ -d "$SICHER/loxone_icons" ] && [ ! -e "$LAUFEND" ] || return 0
    if mv "$SICHER/loxone_icons" "$LAUFEND" 2>/dev/null; then
        rmdir "$SICHER" 2>/dev/null
        echo "<INFO> Der heruntergeladene Iconsatz liegt wieder an seinem Platz."
        return 0
    fi
    echo "<WARNING> Der Iconsatz liegt weiter unter $SICHER - das naechste Update stellt ihn zurueck."
    return 1
}
# [upgrade_daten] Gemeinsamer Baustein (Werkzeuge/gemeinsam/upgrade_daten.sh): den ganzen Datenordner
# [upgrade_daten] neben den Ordner sichern; misslingt das, bricht die Aktualisierung mit Rueckgabe 2 ab.
if [ -f "$(dirname "$0")/upgrade_daten.sh" ] && . "$(dirname "$0")/upgrade_daten.sh"; then
    upgrade_daten_sichern "$UPGD_ORDNER" "$UPGD_WURZEL" || exit 2
else
    echo "<FAIL> Der Baustein upgrade_daten.sh fehlt neben $(basename "$0") - die Aktualisierung wird abgebrochen,"
    echo "<FAIL> die bisherige Fassung bleibt installiert."
    exit 2
fi
exit 0
