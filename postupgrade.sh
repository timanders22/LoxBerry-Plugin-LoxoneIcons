#!/bin/sh
# Loxone Icons - postupgrade (laeuft als Benutzer loxberry)

# [upgrade_daten] Argumente des Installers festhalten und den Baustein laden; am Ende raeumt er den Stand
# [upgrade_daten] fuer den Abbruchfall ab.
UPGD_ORDNER="$3"; UPGD_WURZEL="$5"
[ -f "$(dirname "$0")/upgrade_daten.sh" ] && . "$(dirname "$0")/upgrade_daten.sh"

ARGV1=$1
ARGV3=$3
ARGV5=$5

BASE="${ARGV5:-$LBHOMEDIR}"
PDIR="${ARGV3:-loxoneicons}"
SICHER="$BASE/data/plugins/${PDIR}.upgrade_sicherung"
LAUFEND="$BASE/data/plugins/$PDIR/loxone_icons"

# Dieselbe Zaehlung wie in preupgrade.sh (und vorhanden() in
# bin/download_icons.sh): vollstaendige SVG, nicht leer und mit </svg>.
li_satz_zahl() {
    find "$1/svg/filled" "$1/svg/outlined" -maxdepth 1 -type f -name '*.svg' -size +0 \
        -exec grep -l '</svg>' {} + 2>/dev/null | wc -l
}

mkdir -p "$BASE/data/plugins/$PDIR" 2>/dev/null

# Wer von 2.0.0 oder frueher kommt, hat die Sicherung noch in der Ramdisk.
if [ ! -d "$SICHER/loxone_icons" ] && [ -d "/tmp/${ARGV1}_upgrade/data/loxone_icons" ]; then
    mkdir -p "$SICHER" 2>/dev/null
    cp -a "/tmp/${ARGV1}_upgrade/data/loxone_icons" "$SICHER/loxone_icons" 2>/dev/null
    echo "<INFO> Sicherung am alten Ort (/tmp) gefunden und uebernommen."
fi

# Die Sicherung faellt nur, wenn das Zurueckstellen nachweislich gelungen ist.
#
# Bis 2.0.8 stand das "rm -rf $SICHER" unbedingt hinter diesem Block - auch
# dann, wenn weder mv noch cp -a gelungen waren. In WSL gemessen (18.09.2026,
# Pruefung-LoxoneIcons-2.0.8, Fall P1: Datenordner nicht beschreibbar):
# Sicherung 0 von 5, der Datenordner leer, und keine einzige Zeile im
# Protokoll sagte, dass etwas fehlte.
ZURUECK=1
if [ -d "$SICHER/loxone_icons" ]; then
    N_SICHER=$(li_satz_zahl "$SICHER/loxone_icons")
    rm -rf "$LAUFEND" 2>/dev/null
    if mv "$SICHER/loxone_icons" "$LAUFEND" 2>/dev/null; then
        WIE=""
    else
        cp -a "$SICHER/loxone_icons" "$LAUFEND" 2>/dev/null
        WIE=" (kopiert)"
    fi
    N_LAUFEND=0
    [ -d "$LAUFEND" ] && N_LAUFEND=$(li_satz_zahl "$LAUFEND")
    if [ "$N_LAUFEND" -ge "$N_SICHER" ]; then
        echo "<OK> Heruntergeladene Icons zurueckgestellt$WIE ($N_LAUFEND Symbole)."
    else
        ZURUECK=0
        echo "<WARNING> Die heruntergeladenen Icons liessen sich nicht zurueckstellen"
        echo "<WARNING> ($N_LAUFEND von $N_SICHER Symbolen). Die Sicherung bleibt unter"
        echo "<WARNING> $SICHER liegen; Platz und Rechte unter data/plugins pruefen."
    fi
fi

if [ "$ZURUECK" -eq 1 ]; then
    rm -rf "$SICHER" 2>/dev/null
fi
rm -rf "/tmp/${ARGV1}_upgrade" 2>/dev/null

# Ergaenzen, was nach dem Zurueckstellen fehlt. Ist alles da, ist das Skript
# in einer Sekunde fertig - es laedt nur, was noch nicht vorhanden ist.
echo "<INFO> Pruefe den Iconsatz auf Vollstaendigkeit"
"$BASE/bin/plugins/$PDIR/download_icons.sh"
LI_RC=$?
if [ "$LI_RC" -eq 2 ]; then
    # 2 heisst: durchgelaufen, aber einzelne Symbole oder PNG fehlen. Das ist kein
    # Fehler des Updates, und ein neuer Versuch hilft nicht, wenn Loxone ein Symbol
    # nicht mehr ausliefert (29.12.2026: 1093 von 1102, pool-2 mit 404).
    LI_STAND=$(cat "$BASE/data/plugins/$PDIR/letzter_lauf.json" 2>/dev/null)
    LI_DA=$(printf '%s' "$LI_STAND" | sed -n 's/.*"vorhanden":\([0-9][0-9]*\).*/\1/p')
    LI_SOLL=$(printf '%s' "$LI_STAND" | sed -n 's/.*"soll":\([0-9][0-9]*\).*/\1/p')
    echo "<INFO> Die Pruefung ist durchgelaufen: ${LI_DA:-?} von ${LI_SOLL:-?} Symbolen sind da."
    echo "<INFO> Was fehlt, zeigt der Reiter Test in der Plugin-Oberflaeche."
elif [ "$LI_RC" -ne 0 ]; then
    echo "<WARNING> Die Pruefung des Iconsatzes lief nicht sauber durch. Sie laesst"
    echo "<WARNING> sich jederzeit ueber die Schaltflaeche in der Plugin-Oberflaeche"
    echo "<WARNING> erneut anstossen."
fi

# [upgrade_daten] Alles ist zurueckgespielt: den Stand fuer den Abbruchfall abraeumen.
if command -v upgrade_daten_fertig >/dev/null 2>&1; then upgrade_daten_fertig "$UPGD_ORDNER" "$UPGD_WURZEL"; fi
exit 0
