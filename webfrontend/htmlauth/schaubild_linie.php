<?php
/** Schaubild der Linie: der Bestand an Symbolen. Die Linie schaltet nichts, deshalb gibt es keine Regler. */
if (!function_exists('li_config')) { require_once __DIR__ . '/li_lib.php'; }
if (PHP_SAPI !== 'cli' && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(403); exit; }

if (!function_exists('li_schaubild')) {

function li_schaubild_wann($ts) { return $ts >= strtotime('today') ? sprintf(li_t('BILD.UM'), date('H:i', $ts)) : date('d.m.Y', $ts); }

function li_schaubild()
{
    $s = li_symbole();
    $archive = li_archive();
    list($soll, ) = li_symbolliste();
    $lauf = li_letzter_lauf();
    list($laeuft, ) = li_lauf();
    $lesbar = class_exists('ZipArchive');
    $zahl = array('gefuellt' => 0, 'umrissen' => 0, 'wetter' => $lesbar ? count($s['wetter']) : null, 'gemischt' => $lesbar ? count($s['gemischt']) : null);
    foreach ($s['loxone'] as $bits) {
        $zahl['gefuellt'] += $bits & 1 ? 1 : 0;
        $zahl['umrissen'] += $bits & 2 ? 1 : 0;
    }
    $balken = array();
    foreach (array('gefuellt' => 'GAL.GEFUELLT', 'umrissen' => 'GAL.UMRISSEN', 'wetter' => 'GAL.S_WETTER', 'gemischt' => 'GAL.S_GEMISCHT') as $k => $n) {
        $original = $k === 'gefuellt' || $k === 'umrissen';
        $balken[] = array('name' => li_t($n), 'text' => ($original ? li_t('GAL.S_LOXONE') . ' – ' : '') . li_t($n), 'wert' => $zahl[$k], 'art' => $original ? 0 : 1);
    }

    $karten = array();
    $mengen = array(array('GAL.S_LOXONE', $zahl['gefuellt'] + $zahl['umrissen'], 'BILD.ORIGINALE'), array('GAL.S_WETTER', $zahl['wetter'], 'BILD.EIGENE'), array('GAL.S_GEMISCHT', $zahl['gemischt'], 'BILD.EIGENE'));
    foreach ($mengen as $i => $m) {
        $a = $archive[$i];
        $karten[] = array('name' => li_t($m[0]), 'lage' => $a['da'] ? 'an' : 'warn', 'text' => $a['da'] ? li_t($m[2]) : li_t('EINST.NOCH_NICHT'),
            'werte' => array(array(li_t('BILD.SYMBOLE'), $m[1] === null ? '–' : $m[1]), array(li_t('BILD.ZIP'), $a['da'] ? li_groesse($a['groesse']) : '–'), array(li_t('BILD.STAND'), $a['da'] ? li_schaubild_wann($a['zeit']) : '–')));
    }
    if ($laeuft || $lauf !== null) {
        $fehlt = $lauf === null ? 0 : max(0, (int) $lauf['soll'] - (int) $lauf['vorhanden']);
        $karten[] = array('name' => li_t('BILD.ABRUF'), 'lage' => $laeuft ? 'an' : ((int) $lauf['rc'] === 0 && $fehlt === 0 ? 'an' : 'warn'), 'text' => $laeuft ? li_t('EINST.LAEUFT') : li_schaubild_wann((int) $lauf['ende']),
            'werte' => $lauf === null ? array() : array(array(li_t('BILD.GEHOLT'), (int) $lauf['vorhanden'] . ' / ' . (int) $lauf['soll']), array(li_t('BILD.FEHLT'), $fehlt)));
    }
    return array('stand' => time(), 'alt_ab' => 3600, 'hinweis' => $lesbar ? '' : li_t('BILD.OHNE_ZIP'), 'teile' => array(
        array('art' => 'balken', 'id' => 'bestand', 'titel' => li_t('BILD.T_BESTAND'), 'text' => $soll > 0 ? sprintf(li_t('BILD.X_BESTAND'), $soll) : '', 'einheit' => '', 'stellen' => 0, 'balken' => $balken,
            'legende' => array(0 => li_t('BILD.ORIGINALE'), 1 => li_t('BILD.EIGENE')), 'linien' => $soll > 0 ? array(array('wert' => $soll, 'name' => li_t('BILD.LISTE'))) : array()),
        array('art' => 'karten', 'id' => 'sammlungen', 'titel' => li_t('BILD.T_SAMMLUNGEN'), 'karten' => $karten)));
}

function li_schaubild_linie()
{
    static $L = null;
    if ($L !== null) { return $L; }
    $L = array(
        't' => 'li_t',
        'titel' => 'LoxoneIcons',
        'bild' => 'li_schaubild',
        'cfg' => 'li_config',
        'speichern' => function ($block) {
            $c = li_config();
            $c['schaubild'] = $block;
            return li_config_schreiben($c) !== false ? true : li_t('SICH.SCHREIBFEHLER');
        },
    );
    return $L;
}

}
return li_schaubild_linie();
