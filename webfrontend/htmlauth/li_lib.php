<?php
/**
 * LoxoneIcons NG - Unterbau der Oberflaeche
 *
 * Bis 2.0.4 war die Oberflaeche ein Perl-Programm (index.cgi mit
 * HTML::Template). Mit 2.0.5 folgt sie dem Hausstandard: fuenf Reiter-Regel
 * (hier vier - MQTT entfaellt, das Plugin liefert nichts an den Miniserver),
 * Formularmerkmal gegen fremde Absender, Einstellungen sichern und
 * zurueckspielen, Reiter "Test" als Selbstpruefung.
 *
 * Es gibt keinen unangemeldeten Endpunkt. Die Bibliothek liegt deshalb neben
 * der Oberflaeche in htmlauth/ und nicht in html/.
 *
 * Copyright 2023 Michael Schlenstedt (urspruengliches Werk, Apache-2.0);
 * Aenderungen: LoxoneIcons Plugin Authors, siehe NOTICE.
 */

/* 2.0.17: Gemeinsames Sicherungsmodul (Abschrift von Werkzeuge/gemeinsam/sicherung.php, Regeln/05).
 * Liegt neben dieser Datei und schuetzt sich gegen doppeltes Laden. */
require_once __DIR__ . '/sicherung.php';
require_once __DIR__ . '/schaubild.php';

/* ------------------------------------------------------------------ */
/* Pfade                                                               */
/* ------------------------------------------------------------------ */

/**
 * Die Pfade des Plugins.
 *
 * Reihenfolge der Quellen: die Konstanten aus loxberry_system.php, die
 * Umgebung, zuletzt die Lage dieser Datei. Installiert liegt sie unter
 * <home>/webfrontend/htmlauth/plugins/<ordner>/ - vier Stufen bis <home>.
 * Im ausgepackten Archiv liegt sie unter <plugin>/webfrontend/htmlauth/.
 * Welche Lage vorliegt, entscheidet ein Blick auf data/plugins; ohne diese
 * Pruefung liefe die Ableitung auf einem fremden Baum ins Leere (Regeln/03,
 * harte Systempfade: Tiefengrenze).
 *
 * $neu = true verwirft den Zwischenspeicher - noetig, nachdem
 * loxberry_system.php eingebunden wurde und die Konstanten da sind.
 */
function li_paths($neu = false)
{
    static $p = null;
    if ($p !== null && !$neu) {
        return $p;
    }
    $quelle = function ($konstante, $umgebung) {
        if (defined($konstante)) {
            $w = (string) constant($konstante);
            if ($w !== '') {
                return rtrim($w, '/\\');
            }
        }
        $w = getenv($umgebung);
        return ($w === false || $w === '') ? '' : rtrim($w, '/\\');
    };

    $home = $quelle('LBHOMEDIR', 'LBHOMEDIR');
    $ordner = $quelle('LBPPLUGINDIR', 'LBPPLUGINDIR');
    $installiert = dirname(dirname(dirname(dirname(__DIR__))));
    /* Wurzel ist, was config/plugins, data/plugins UND
       config/system/general.json traegt (Regeln/06). Bis 2.0.8 genuegte
       data/plugins; in WSL gemessen (18.09.2026, Pruefung-LoxoneIcons-2.0.8,
       Fall U1): in einem fremden Baum mit data/plugins legte ein einziger
       Seitenaufruf dort Konfiguration und Zweitschrift an. */
    if ($home === '' && is_dir($installiert . '/data/plugins')
        && is_dir($installiert . '/config/plugins')
        && is_file($installiert . '/config/system/general.json')
        && basename(dirname(__DIR__)) === 'plugins') {
        $home = $installiert;
    }
    if ($ordner === '') {
        $ordner = (basename(dirname(__DIR__)) === 'plugins') ? basename(__DIR__) : 'loxoneicons';
    }

    $archiv = dirname(dirname(__DIR__));     // <plugin>/webfrontend/htmlauth -> <plugin>
    $p = array('home' => $home, 'plugin' => $ordner);
    if ($home !== '') {
        $p['config']    = $quelle('LBPCONFIGDIR', 'LBPCONFIG');
        $p['data']      = $quelle('LBPDATADIR', 'LBPDATA');
        $p['log']       = $quelle('LBPLOGDIR', 'LBPLOG');
        $p['bin']       = $quelle('LBPBINDIR', 'LBPBIN');
        $p['templates'] = $quelle('LBPTEMPLATEDIR', 'LBPTEMPL');
        $vorgabe = array(
            'config'    => $home . '/config/plugins/' . $ordner,
            'data'      => $home . '/data/plugins/' . $ordner,
            'log'       => $home . '/log/plugins/' . $ordner,
            'bin'       => $home . '/bin/plugins/' . $ordner,
            'templates' => $home . '/templates/plugins/' . $ordner,
        );
        foreach ($vorgabe as $k => $v) {
            if ($p[$k] === '') {
                $p[$k] = $v;
            }
        }
        /* Im ausgepackten Archiv gibt es templates/ und bin/ nur dort. */
        if (!is_dir($p['templates'] . '/lang') && is_dir($archiv . '/templates/lang')) {
            $p['templates'] = $archiv . '/templates';
        }
        if (!is_dir($p['bin']) && is_dir($archiv . '/bin')) {
            $p['bin'] = $archiv . '/bin';
        }
        $p['zweitschrift'] = $home . '/config/plugins/' . $ordner . '.backup.json';
    } else {
        $p['config']       = '';
        $p['data']         = $archiv . '/data';
        $p['log']          = '';
        $p['bin']          = $archiv . '/bin';
        $p['templates']    = $archiv . '/templates';
        $p['zweitschrift'] = '';
    }
    $p['cfgdatei'] = $p['config'] === '' ? '' : $p['config'] . '/loxoneicons.json';
    $p['skript']   = $p['bin'] . '/download_icons.sh';
    return $p;
}

/* ------------------------------------------------------------------ */
/* Sprache und Ausgabe                                                 */
/* ------------------------------------------------------------------ */

function li_sprache()
{
    $p = li_paths();
    if ($p['home'] !== '') {
        $g = $p['home'] . '/config/system/general.json';
        if (is_file($g)) {
            $d = json_decode((string) @file_get_contents($g), true);
            if (is_array($d) && isset($d['Base']['Lang']) && $d['Base']['Lang'] === 'en') {
                return 'en';
            }
        }
    }
    return 'de';
}

/** Uebersetzung. Englisch ist die Rueckfallebene, danach der Schluessel. */
function li_t($schluessel)
{
    static $tab = null;
    if ($tab === null) {
        $tab = array();
        $verz = li_paths()['templates'] . '/lang/';
        foreach (array('en', li_sprache()) as $l) {
            $d = @parse_ini_file($verz . 'language_' . $l . '.ini', true);
            if (is_array($d)) {
                foreach ($d as $abschnitt => $werte) {
                    if (!is_array($werte)) {
                        continue;
                    }
                    foreach ($werte as $k => $v) {
                        $tab[$abschnitt . '.' . $k] = (string) $v;
                    }
                }
            }
        }
    }
    return isset($tab[$schluessel]) ? $tab[$schluessel] : $schluessel;
}

function li_e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Protokoll der Oberflaeche. Kurz gehalten; log/plugins liegt auf einer Ramdisk. */
function li_log($text)
{
    $p = li_paths();
    if ($p['log'] === '') {
        return;
    }
    if (!is_dir($p['log'])) {
        @mkdir($p['log'], 0775, true);
    }
    $f = $p['log'] . '/oberflaeche.log';
    clearstatcache(true, $f);
    if (is_file($f) && filesize($f) > 131072) {
        $z = @file($f, FILE_IGNORE_NEW_LINES);
        @file_put_contents($f, implode("\n", array_slice(is_array($z) ? $z : array(), -400)) . "\n");
    }
    @file_put_contents($f, date('Y-m-d H:i:s') . ' ' . $text . "\n", FILE_APPEND);
}

/**
 * b1 (Verbesserungsbau 01.10.2026): "Konfiguration liess sich nicht
 * schreiben" hoechstens einmal je Stunde. Bis 2.0.12 schrieb jeder
 * Seitenaufruf - auch jede Zustandsabfrage der Fortschrittsanzeige - eine
 * Zeile. Der Merker <log>/oberflaeche.schreibfehler traegt "<zeit>
 * <unterdrueckt>"; innerhalb einer Stunde wird nur gezaehlt, und die naechste
 * Zeile nennt die Zahl. Ein Merker aus der Zukunft (Uhrsprung) zaehlt nicht.
 */
function li_schreibfehler_melden($datei)
{
    $p = li_paths();
    if ($p['log'] === '') {
        return;
    }
    $m = $p['log'] . '/oberflaeche.schreibfehler';
    $jetzt = time();
    $zeit = 0;
    $still = 0;
    $roh = @file_get_contents($m);
    if (is_string($roh) && preg_match('/^([0-9]+) ([0-9]+)\s*\z/', $roh, $t) === 1) {
        $zeit = (int) $t[1];
        $still = (int) $t[2];
    }
    if ($zeit > 0 && $jetzt >= $zeit && $jetzt - $zeit < 3600) {
        @file_put_contents($m, $zeit . ' ' . ($still + 1) . "\n", LOCK_EX);
        return;
    }
    li_log('Konfiguration liess sich nicht schreiben: ' . $datei
        . ($still > 0 ? ' (dazu ' . $still . ' weitere Seitenaufrufe seit der letzten Zeile)' : '')
        . ' - die naechste Zeile fruehestens in einer Stunde.');
    @file_put_contents($m, $jetzt . " 0\n", LOCK_EX);
}

/** b1: die Konfiguration ist wieder geschrieben - ein neuer Fehler wird sofort gemeldet. */
function li_schreibfehler_vorbei()
{
    $p = li_paths();
    if ($p['log'] !== '' && is_file($p['log'] . '/oberflaeche.schreibfehler')) {
        @unlink($p['log'] . '/oberflaeche.schreibfehler');
    }
}

/* ------------------------------------------------------------------ */
/* Konfiguration                                                       */
/* ------------------------------------------------------------------ */

/**
 * Die Vorgaben - die einzige Stelle.
 *
 * Das Plugin hat genau eine Einstellung: das Aktionstoken. Aus ihm wird das
 * Formularmerkmal abgeleitet (li_formtoken). Weitere Einstellungen gibt es
 * nicht; ein Feld fuer "spaeter" wird nicht gebaut.
 */
function li_vorgaben()
{
    return array(
        'aktionstoken' => '',
        'schaubild' => schaubild_vorgaben(),
    );
}

/** Taugt ein Wert fuer seinen Schluessel? Eine Positivliste je Schluessel. */
function li_wert_pruefen($schluessel, $wert)
{
    if ($schluessel === 'schaubild') {
        return schaubild_block_ok($wert);
    }
    if (!is_string($wert)) {
        return false;
    }
    if ($schluessel === 'aktionstoken') {
        /* Leer ist erlaubt (dann wird eines erzeugt), sonst Hex, 32 bis 128
           Zeichen - so weit gefasst, wie Token dieses Plugins aussehen.
           \z statt $: $ passt auch vor einem Zeilenumbruch am Ende, und bis
           2.0.8 nahm das Zurueckspielen ein Token mit angehaengtem \n an
           (gemessen 24.09.2026 unter PHP 7.4 und 8.4). */
        return $wert === '' || preg_match('/^[0-9a-f]{32,128}\z/', $wert) === 1;
    }
    return false;
}

function li_token_erzeugen()
{
    try {
        return bin2hex(random_bytes(24));
    } catch (Exception $e) {
        return substr(hash('sha256', uniqid((string) mt_rand(), true) . microtime(true)), 0, 48);
    }
}

/**
 * Zustand der Konfiguration in dieser Anfrage: ok, neu, zweitschrift, kaputt,
 * zweitschrift_kaputt, nicht_schreibbar, ohne_ablage. Die Seite liest die Konfiguration mehrfach; nach einer Heilung
 * waere jede weitere Lesung "ok". Behalten wird deshalb der ERSTE Zustand, der
 * nicht "ok" ist - sonst saehe der Reiter Test die Heilung nie.
 */
function li_config_zustand($setzen = null)
{
    static $z = null;
    if ($setzen !== null && ($z === null || $z === 'ok')) {
        $z = $setzen;
    }
    return $z === null ? 'ok' : $z;
}

/** Liest eine JSON-Datei; Rueckgabe Feld oder null. */
function li_json_lesen($datei)
{
    if ($datei === '' || !is_file($datei)) {
        return null;
    }
    $d = json_decode((string) @file_get_contents($datei), true);
    return is_array($d) ? $d : null;
}

/**
 * Konfiguration lesen, vervollstaendigen, bei Bedarf aus der Zweitschrift
 * heilen und das Aktionstoken einmal erzeugen.
 *
 * Die Zweitschrift liegt NEBEN dem Konfigurationsordner
 * (config/plugins/<ordner>.backup.json). Den Ordner selbst raeumt LoxBerry
 * bei jedem Upgrade ab; die Zweitschrift daneben ueberlebt, und das Token
 * kommt beim ersten Seitenaufruf zurueck.
 *
 * Geheilt wird nach INHALT: nur eine Zweitschrift, die das Token in gueltiger
 * Form traegt, wird zurueckgestellt - einmal, mit Protokollzeile.
 */
function li_config()
{
    $p = li_paths();
    $vorg = li_vorgaben();
    if ($p['cfgdatei'] === '') {
        li_config_zustand('ohne_ablage');
        return $vorg;
    }
    static $schreibfehler_gemeldet = false;
    $roh_da = is_file($p['cfgdatei']);
    $d = li_json_lesen($p['cfgdatei']);
    $zustand = 'ok';
    if ($d === null) {
        $zweit = li_json_lesen($p['zweitschrift']);
        if (is_array($zweit) && isset($zweit['aktionstoken'])
            && is_string($zweit['aktionstoken'])
            && preg_match('/^[0-9a-f]{32,128}\z/', $zweit['aktionstoken']) === 1) {
            $d = $zweit;
            $zustand = 'zweitschrift';
            li_log('Konfiguration ' . ($roh_da ? 'unlesbar' : 'fehlte')
                   . ' - aus der Zweitschrift zurueckgestellt.');
        } else {
            $d = array();
            $zustand = $roh_da ? 'kaputt' : 'neu';
            /* U5/I3 (Pruefung 29.09.2026): eine Zweitschrift, die da ist, aber
               nichts taugt (gekuerzt), wurde bis 2.0.10 still ueberschrieben,
               und der Tokenverlust hiess im Reiter Test "neu angelegt". Sie
               wird wie eine kaputte Konfiguration beiseitegelegt. */
            if ($p['zweitschrift'] !== '' && is_file($p['zweitschrift'])) {
                $weg = $p['zweitschrift'] . '.kaputt.' . date('Ymd_His');
                li_log(@rename($p['zweitschrift'], $weg)
                    ? 'Zweitschrift unbrauchbar - beiseitegelegt als ' . basename($weg) . '.'
                    : 'Zweitschrift unbrauchbar - liess sich nicht beiseitelegen.');
                if ($zustand === 'neu') {
                    $zustand = 'zweitschrift_kaputt';
                }
            }
        }
    }
    $cfg = $d;
    $fehlten = array();
    foreach ($vorg as $k => $v) {
        if (!array_key_exists($k, $cfg)) {
            $cfg[$k] = $v;
            $fehlten[] = $k;
        }
    }
    $schreiben = ($zustand !== 'ok') || (bool) $fehlten;
    $erfunden = false;
    /* 2.0.19 (Lade-Beanstandungen, Regeln/05): ein vorhandenes Token, das kein Text ist (von Hand als Zahl eingetragen),
     * bleibt als Text stehen und wird gemeldet (li_lade_beanstandungen()). Bis 2.0.18 wuerfelte die Oberflaeche dann
     * ein neues und schrieb es in die Datei: jede Adresse im Miniserver bekam 403. Leer bleibt wie bisher: dann
     * entsteht eines (das Formularmerkmal haengt am Token, ohne Token liesse sich nichts absenden). */
    if (is_scalar($cfg['aktionstoken']) && !is_bool($cfg['aktionstoken']) && (string) $cfg['aktionstoken'] !== '') {
        $cfg['aktionstoken'] = (string) $cfg['aktionstoken'];
    }
    if (!is_string($cfg['aktionstoken']) || $cfg['aktionstoken'] === '') {
        $cfg['aktionstoken'] = li_token_erzeugen();
        $schreiben = true;
        $erfunden = true;
    }
    if ($schreiben) {
        if ($zustand === 'kaputt') {
            /* Eine kaputte Datei wird nicht still ueberschrieben: sie bleibt
               daneben liegen, damit man sie ansehen kann. */
            @rename($p['cfgdatei'], $p['cfgdatei'] . '.kaputt.' . date('Ymd_His'));
            li_log('Konfiguration war unlesbar und ohne brauchbare Zweitschrift - neu angelegt, alte Datei beiseitegelegt.');
        }
        if ($fehlten && $zustand === 'ok') {
            li_log('Konfiguration ergaenzt: ' . implode(', ', $fehlten));
        }
        $erg = li_config_schreiben($cfg);
        if ($erg === false) {
            /* U2 (Pruefung 29.09.2026): bis 2.0.10 blieb ein erfundenes Token
               stehen, obwohl nichts geschrieben war - jeder Aufruf wuerfelte
               ein neues, jedes Formular wurde mit falscher Begruendung
               abgewiesen, und der Reiter Test zeigte "neu angelegt". Jetzt
               kein Token (die Wache weist mit WACHE.KEIN_TOKEN ab). */
            if ($erfunden) {
                $cfg['aktionstoken'] = '';
            }
            $zustand = 'nicht_schreibbar';
            if (!$schreibfehler_gemeldet) {
                $schreibfehler_gemeldet = true;
                li_schreibfehler_melden($p['cfgdatei']);
            }
        } elseif ($erg === 'nur_konfig') {
            li_log('Zweitschrift liess sich nicht schreiben: ' . $p['zweitschrift']);
        }
    }
    li_config_zustand($zustand);
    return $cfg;
}

/**
 * Schreibt $inhalt vollstaendig in eine Nebendatei <ziel>.tmp.<pid> (0600
 * schon beim Anlegen) und liest sie zurueck. Rueckgabe der Pfad der
 * Nebendatei oder false (dann ist sie weg).
 *
 * C1 (Pruefung 29.09.2026): bis 2.0.10 galt fwrite() !== false als Erfolg;
 * bei einer Grenze mitten im Inhalt liefert fwrite() eine kleinere Zahl, und
 * die gekuerzte Datei ersetzte das Original (gemessen unter PHP 8.3 mit
 * ulimit -f 1: Konfiguration und Zweitschrift je 1024 Byte, unlesbar).
 */
function li_neben_schreiben($ziel, $inhalt)
{
    $tmp = $ziel . '.tmp.' . getmypid();
    $fh = @fopen($tmp, 'c');
    if ($fh === false) {
        return false;
    }
    @chmod($tmp, 0600);
    $n = ftruncate($fh, 0) ? @fwrite($fh, $inhalt) : false;
    $ok = ($n === strlen($inhalt));
    $ok = @fflush($fh) && $ok;
    $ok = @fclose($fh) && $ok;
    if ($ok) {
        clearstatcache(true, $tmp);
        $ok = (@file_get_contents($tmp) === $inhalt);
    }
    if (!$ok) {
        @unlink($tmp);
        return false;
    }
    return $tmp;
}

/**
 * Schreibt Konfiguration und Zweitschrift; Rechte 0600 schon beim Anlegen.
 *
 * Rueckgabe: true (beide geschrieben), 'nur_konfig' (Konfiguration
 * geschrieben, Zweitschrift nicht) oder false (nichts geschrieben).
 * Erst entstehen beide Nebendateien vollstaendig und zurueckgelesen, dann
 * wird umbenannt - die Zweitschrift erst, wenn die Konfiguration an ihrem
 * Platz ist (C1/U3, Pruefung 29.09.2026: bis 2.0.10 war die Konfiguration
 * schon umbenannt, wenn die Zweitschrift scheiterte, und die Oberflaeche
 * meldete "liessen sich nicht schreiben").
 */
function li_config_schreiben(array $cfg)
{
    $p = li_paths();
    if ($p['cfgdatei'] === '') {
        return false;
    }
    /* Geprueft werden die bekannten Schluessel. Fremde bleiben stehen, wie sie
       gelesen wurden - sie werden im Reiter Test genannt, nicht geloescht. */
    foreach (array_keys(li_vorgaben()) as $k) {
        if (!array_key_exists($k, $cfg) || ($k !== 'schaubild' && !li_wert_pruefen($k, $cfg[$k]))) {
            return false;                       // fail closed: gar nichts schreiben
        }
    }
    if (!is_dir($p['config'])) {
        @mkdir($p['config'], 0775, true);
    }
    $json = json_encode($cfg, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    $inhalt = $json . "\n";
    $tmp_cfg = li_neben_schreiben($p['cfgdatei'], $inhalt);
    if ($tmp_cfg === false) {
        return false;
    }
    $tmp_zweit = ($p['zweitschrift'] === '') ? '' : li_neben_schreiben($p['zweitschrift'], $inhalt);
    if (!@rename($tmp_cfg, $p['cfgdatei'])) {
        @unlink($tmp_cfg);
        if (is_string($tmp_zweit) && $tmp_zweit !== '') {
            @unlink($tmp_zweit);
        }
        return false;
    }
    li_schreibfehler_vorbei();
    if ($p['zweitschrift'] === '') {
        return true;
    }
    if ($tmp_zweit === false || !@rename($tmp_zweit, $p['zweitschrift'])) {
        if (is_string($tmp_zweit)) {
            @unlink($tmp_zweit);
        }
        return 'nur_konfig';
    }
    return true;
}

/** Fehlende und fremde Schluessel der Datei. Fremdes wird genannt, nicht geloescht. */
function li_cfg_lage()
{
    $vorg = li_vorgaben();
    $datei = li_json_lesen(li_paths()['cfgdatei']);
    if (!is_array($datei)) {
        $datei = array();
    }
    $fehlend = array_values(array_diff(array_keys($vorg), array_keys($datei)));
    $fremd = array_values(array_diff(array_keys($datei), array_keys($vorg)));
    sort($fehlend);
    sort($fremd);
    return array('fehlend' => $fehlend, 'fremd' => $fremd, 'anzahl' => count($vorg));
}

/* ------------------------------------------------------------------ */
/* Formularmerkmal und Wachposten                                      */
/* ------------------------------------------------------------------ */

/* ==================================================================
 * Lade-Beanstandungen (2.0.19; Regeln/05, Sicherungsmodul 1.3.0) - die einzige Einstellung ist das Aktionstoken.
 * ================================================================== */

/** Die rohen Werte der Konfigurationsdatei, null = keine lesbare Datei. Schreibt nichts. */
function li_lade_roh()
{
    $p = li_paths();
    if ($p['cfgdatei'] === '') { return null; }
    clearstatcache(true, $p['cfgdatei']);
    return li_json_lesen($p['cfgdatei']);
}

/** Die Beschreibung fuer die Lade-Beanstandungen; $maskiert = false fuer Tabelle und Meldungen (die Seite maskiert). */
function li_lade_b($maskiert = true)
{
    $b = li_sicherung_beschreibung();
    if (!$maskiert) { $b['e'] = function ($s) { return (string) $s; }; }
    return $b;
}

/** Die Lade-Beanstandungen: rohe Dateiwerte gegen den verwendeten Stand ($cfg, sonst li_config()). */
function li_lade_beanstandungen($cfg = null, $maskiert = true)
{
    $d = li_lade_roh();
    if ($d === null) { return array(); }
    return sicherung_lade_beanstandungen(li_lade_b($maskiert), $d, is_array($cfg) ? $cfg : li_config());
}

/** Einmal je Aenderung ins Protokoll (nur Namen und Gruende, nie Werte). */
function li_lade_melden(array $beanst)
{
    $d = li_paths()['data'];
    if ($d === '' || !is_dir($d)) { return; }
    if (sicherung_lade_melden_faellig($beanst, $d . '/lade_beanstandungen.merk')) {
        li_log(sicherung_lade_protokollzeile($beanst));
    }
}

function li_formtoken()
{
    $t = (string) li_config()['aktionstoken'];
    if ($t === '') {
        return '';                              // fail closed
    }
    return hash_hmac('sha256', 'formular-v1', $t);
}

function li_fmt()
{
    return '<input data-role="none" type="hidden" name="fmt" value="'
         . htmlspecialchars(li_formtoken(), ENT_QUOTES, 'UTF-8') . '">';
}

/** '' wenn die Anfrage durchgelassen wird, sonst der Grund. */
function li_wachposten()
{
    if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
        return '';
    }
    $soll = li_formtoken();
    $ist = isset($_POST['fmt']) ? $_POST['fmt'] : null;
    if ($soll === '') {
        return li_t('WACHE.KEIN_TOKEN');
    }
    if (!is_string($ist) || $ist === '') {
        return li_t('WACHE.FEHLT');
    }
    if (!hash_equals($soll, $ist)) {
        li_log('Ein Formular ohne gueltiges Merkmal wurde abgewiesen.');
        return li_t('WACHE.FALSCH');
    }
    return '';
}

/* ------------------------------------------------------------------ */
/* Einmalmeldung nach dem POST                                         */
/* ------------------------------------------------------------------ */

/**
 * U1 (Pruefung 29.09.2026): jeder POST endet mit 303 (Regeln/04); was die
 * Seite danach zeigen soll, reist in data/plugins/<ordner>/einmalmeldung.json
 * (0600), wird beim naechsten GET gelesen und geloescht, aelter als 120 s
 * verworfen. Bauform ak_einmal_*() aus AnkerSolix 0.9.22. Rueckgabe false,
 * wenn nicht geschrieben - dann zeigt die Seite die Meldung wie bisher direkt.
 */
function li_einmal_schreiben(array $meldungen, array $fehler, $gestartet, $eingaben = null)
{
    $p = li_paths();
    if ($p['home'] === '' || !is_dir($p['data'])) {
        return false;
    }
    $f = $p['data'] . '/einmalmeldung.json';
    $json = json_encode(array(
        'zeit'       => time(),
        'meldungen'  => array_values(array_map('strval', $meldungen)),
        'fehler'     => array_values(array_map('strval', $fehler)),
        'gestartet'  => $gestartet ? 1 : 0,
        'eingaben'   => li_eingaben_lesen($eingaben),
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }
    $tmp = li_neben_schreiben($f, $json);
    if ($tmp === false) {
        return false;
    }
    if (!@rename($tmp, $f)) {
        @unlink($tmp);
        return false;
    }
    return true;
}

/** Liest und loescht die Einmalmeldung; null, wenn keine oder zu alt. */
function li_einmal_lesen()
{
    $p = li_paths();
    if ($p['home'] === '') {
        return null;
    }
    $f = $p['data'] . '/einmalmeldung.json';
    if (!is_file($f)) {
        return null;
    }
    $d = json_decode((string) @file_get_contents($f), true);
    @unlink($f);
    if (!is_array($d) || !isset($d['zeit']) || abs(time() - (int) $d['zeit']) > 120) {
        return null;
    }
    $liste = function ($x) {
        return is_array($x) ? array_values(array_map('strval', array_filter($x, 'is_scalar'))) : array();
    };
    return array(
        'meldungen' => $liste(isset($d['meldungen']) ? $d['meldungen'] : null),
        'fehler'    => $liste(isset($d['fehler']) ? $d['fehler'] : null),
        'gestartet' => !empty($d['gestartet']),
        'eingaben'  => li_eingaben_lesen(isset($d['eingaben']) ? $d['eingaben'] : null),
    );
}

/* ------------------------------------------------------------------ */
/* Eingaben nach einer Beanstandung (X-2)                              */
/* ------------------------------------------------------------------ */

/**
 * X-2 (Verbesserungsbau 01.10.2026, Regeln/04 "Nach einer Beanstandung
 * stehen die eingetippten Werte wieder im Formular"): die Felder je Formular.
 * 'werte' = Felder, deren Eingabe zurueckreist; 'marken' = Felder, die
 * markiert werden koennen. Das Dateifeld der Sicherung wird nur markiert:
 * ein Browser laesst es nicht vorbelegen, und die Datei traegt das
 * Aktionstoken (nie Geheimnisse).
 */
function li_eingaben_felder($formular)
{
    $felder = array(
        'alles_neu' => array('werte' => array('bestaetigt'), 'marken' => array('bestaetigt')),
        'laden'     => array('werte' => array(),             'marken' => array('sicherung')),
    );
    return isset($felder[$formular]) ? $felder[$formular] : null;
}

/** Die Eingaben eines beanstandeten Formulars fuer die Einmalmeldung.
 *  Ein Wert, der keine Zeichenkette ist (etwa bestaetigt[]=1), reist leer. */
function li_eingaben_merken($formular, array $werte, array $falsch)
{
    $f = li_eingaben_felder($formular);
    if ($f === null) {
        return null;
    }
    $aus = array();
    foreach ($f['werte'] as $k) {
        $aus[$k] = (isset($werte[$k]) && is_string($werte[$k])) ? $werte[$k] : '';
    }
    return array('formular' => $formular, 'werte' => $aus,
                 'falsch'   => array_values(array_intersect($f['marken'], $falsch)));
}

/** Die Eingaben aus der Einmalmeldung - nur bekannte Formulare und Felder,
 *  nur Zeichenketten. null, wenn nichts Brauchbares darin steht. */
function li_eingaben_lesen($e)
{
    if (!is_array($e) || !isset($e['formular']) || !is_string($e['formular'])) {
        return null;
    }
    $f = li_eingaben_felder($e['formular']);
    if ($f === null) {
        return null;
    }
    $werte = array();
    foreach ($f['werte'] as $k) {
        if (isset($e['werte'][$k]) && is_string($e['werte'][$k])) {
            $werte[$k] = $e['werte'][$k];
        }
    }
    $falsch = array();
    if (isset($e['falsch']) && is_array($e['falsch'])) {
        foreach ($e['falsch'] as $k) {
            if (is_string($k) && in_array($k, $f['marken'], true)) {
                $falsch[] = $k;
            }
        }
    }
    return array('formular' => $e['formular'], 'werte' => $werte, 'falsch' => $falsch);
}

/* ------------------------------------------------------------------ */
/* Sichern und zurueckspielen                                          */
/* ------------------------------------------------------------------ */

/*
 * 2.0.17: Sichern und Zurueckspielen laufen ueber das gemeinsame
 * Sicherungsmodul (Abschrift von Werkzeuge/gemeinsam/sicherung.php neben
 * dieser Datei, Regeln/05; Auftrag des Hausherrn 18.11.2026). Diese Linie
 * uebergibt nur ihre Beschreibung (li_sicherung_beschreibung()). Bis 2.0.16
 * stand hier ein eigener Weg (li_sicherung_lesen()): ein unbekannter
 * Schluessel und ein leeres Aktionstoken wiesen die ganze Datei ab, ein
 * Kennzeichen gab es nicht.
 */

/**
 * Die Beschreibung dieser Linie fuer das gemeinsame Sicherungsmodul. Die
 * Linie hat genau eine Einstellung, das Aktionstoken; jede Sicherung seit
 * 2.0.5 traegt es (gemessen 18.11.2026 an li_sicherung_bauen() der Archive
 * 2.0.5 bis 2.0.16), es bleibt deshalb Pflicht.
 */
function li_sicherung_beschreibung()
{
    $p = li_paths();
    return array(
        'kennzeichen' => 'LoxBerry-Plugin-LoxoneIcons',
        'hinweis'     => 'Sicherung des LoxBerry-Plugins LoxoneIcons NG. Enthaelt das Aktionstoken der Anlage - '
                       . 'wie ein Passwort behandeln.',
        /* Die Fassung im Kopf kommt aus der Plugin-Datenbank bzw. der plugin.cfg, nie als Zahl im Code. */
        'home'        => (string) $p['home'],
        'ordner'      => (string) $p['plugin'],
        'plugin_cfg'  => dirname(dirname(__DIR__)) . '/plugin.cfg',
        'vorgaben'    => li_vorgaben(),
        'schluessel'  => array('schaubild' => schaubild_sicherung_knoten(array('t' => 'li_t'))),
        'pruefen'     => function ($k, $w) {
            return li_wert_pruefen($k, $w) ? '' : sprintf(li_t('SICHERUNG.K_WERT'), $k);
        },
        'warnung'     => 'li_sicherung_warnung',
        'uebersetzer' => 'li_sicherung_alt_erkennen',
        't'           => 'li_t',
        'e'           => 'li_e',
    );
}

/**
 * Eine Sicherung dieser Linie aus der Zeit vor dem Kennzeichen _plugin (2.0.5
 * bis 2.0.16) traegt den lesbaren Kopf _hinweis, den nur der Sichern-Knopf
 * dieser Linie schrieb: "LoxoneIcons NG - Einstellungen. ..." (gemessen
 * 18.11.2026 an allen Archiven 2.0.5 bis 2.0.16; 2.0.4 und frueher hatten
 * keine Sicherung). Daran wird sie erkannt; sonst null.
 */
function li_sicherung_alt_erkennen($d)
{
    return (is_array($d) && isset($d['_hinweis']) && is_string($d['_hinweis'])
            && strpos($d['_hinweis'], 'LoxoneIcons NG - Einstellungen.') === 0) ? $d : null;
}

/**
 * X-3 (seit 01.10.2026): Ein leeres Aktionstoken bringt beim Zurueckspielen
 * keines mit - das Modul laesst dann das geltende stehen. Der Kopf sagt es,
 * nur mit dem Namen, nie mit einem Wert.
 */
function li_sicherung_warnung($cfg)
{
    $t = (is_array($cfg) && isset($cfg['aktionstoken'])) ? $cfg['aktionstoken'] : '';
    return (is_string($t) && $t !== '') ? array() : array(sprintf(li_t('SICH.KOPF_LEER'), 'aktionstoken'));
}

/** Die Sicherung als Feld: Kopf und Inhalt baut das gemeinsame Modul. */
function li_sicherung_bauen()
{
    return sicherung_bauen(li_sicherung_beschreibung(), li_config());
}

/**
 * X-3: Waere die eigene Sicherung beim Zurueckspielen abgewiesen oder
 * wertlos? Geprueft mit derselben Funktion wie beim Zurueckspielen
 * (sicherung_selbstpruefung()); dazu ein leeres Aktionstoken. Rueckgabe:
 * die Namen, leer = in Ordnung. $cfg null = die aktuelle Konfiguration.
 */
function li_sicherung_eigene_maengel($cfg = null)
{
    if (!is_array($cfg)) {
        $cfg = li_config();
    }
    $b = li_sicherung_beschreibung();
    $namen = sicherung_selbstpruefung($b, sicherung_bauen($b, $cfg), $cfg);
    if (li_sicherung_warnung($cfg)) {
        $namen[] = 'aktionstoken';
    }
    return sicherung_einmal($namen);
}

/* ------------------------------------------------------------------ */
/* Symbole, Archive, Download                                          */
/* ------------------------------------------------------------------ */

/** Die drei Archive mit Groesse und Stand. */
function li_archive()
{
    $d = li_paths()['data'];
    $liste = array(
        array('datei' => 'loxone_icons/loxone_icons.zip',   'name' => 'ARCHIV.LOXONE'),
        array('datei' => 'weather_icons/weather_icons.zip', 'name' => 'ARCHIV.WETTER'),
        array('datei' => 'mixed_icons/mixed_icons.zip',     'name' => 'ARCHIV.GEMISCHT'),
    );
    foreach ($liste as $i => $a) {
        $pfad = $d . '/' . $a['datei'];
        clearstatcache(true, $pfad);
        $liste[$i]['da'] = is_file($pfad) && filesize($pfad) > 0;
        $liste[$i]['groesse'] = $liste[$i]['da'] ? filesize($pfad) : 0;
        $liste[$i]['zeit'] = $liste[$i]['da'] ? filemtime($pfad) : 0;
        $liste[$i]['url'] = 'files/' . $a['datei'];
    }
    return $liste;
}

/**
 * Gehoert die Prozessnummer einem Lauf von download_icons.sh?
 *
 * Argumentweise, nicht ueber eine Teilzeichenkette. Bis 2.0.7 stand in
 * li_lauf() ein strpos() ueber die GANZE Befehlszeile; das trifft auch einen
 * Editor mit der Datei im Aufruf oder ein Sicherungsskript. Gemessen am
 * 18.09.2026 (Pruefung-LoxoneIcons-2.0.7, Fall 10): der Koeder
 * "bash -c 'sleep 900; : <skriptpfad>'", seine Nummer in der Sperrdatei -
 * li_lauf() meldete WAHR, und die Oberflaeche verweigerte damit jeden Start.
 *
 * Erwartet wird genau die Befehlszeile, die ein Shebang-Start erzeugt
 * (gemessen ebenda): argv[0] der Interpreter, argv[1] der eigene Pfad,
 * hoechstens noch "--force". Dieselbe Pruefung steht in bin/download_icons.sh
 * und in uninstall/uninstall.
 */
function li_ist_download($pid)
{
    $pid = (int) $pid;
    if ($pid <= 0) {
        return false;
    }
    $roh = @file_get_contents('/proc/' . $pid . '/cmdline');
    if (!is_string($roh) || $roh === '') {
        return false;
    }
    $args = explode("\0", rtrim($roh, "\0"));
    if (count($args) < 2 || count($args) > 3) {
        return false;
    }
    $a0 = basename($args[0]);
    if ($a0 !== 'bash' && $a0 !== 'sh') {
        return false;
    }
    if (count($args) === 3 && $args[2] !== '--force') {
        return false;
    }

    $p = li_paths();
    $skript = $p['skript'];
    $skript_r = @realpath($skript);
    if ($skript_r === false) {
        $skript_r = $skript;
    }
    $a1 = $args[1];
    if ($a1 !== $skript && $a1 !== $skript_r) {
        if (substr($a1, 0, 1) !== '/') {
            $cwd = @readlink('/proc/' . $pid . '/cwd');
            if (!is_string($cwd) || $cwd === '') {
                return false;
            }
            $a1 = $cwd . '/' . $a1;
        }
        $a1r = @realpath($a1);
        if ($a1r === false || $a1r !== $skript_r) {
            return false;
        }
    }

    // Der Download laeuft als der Benutzer, dem der LoxBerry gehoert. Laesst
    // sich der Eigentuemer nicht bestimmen, entfaellt nur diese eine
    // Verschaerfung - die Befehlszeile ist bereits geprueft.
    $soll = ($p['home'] !== '') ? @fileowner($p['home']) : false;
    if ($soll === false) {
        $soll = @fileowner($skript);
    }
    $ist = @fileowner('/proc/' . $pid);
    if ($soll !== false && $ist !== false && $soll !== $ist) {
        return false;
    }
    return true;
}

/**
 * Laeuft ein Download? Beurteilt wird der Prozess, nicht die Sperrdatei:
 * eine Sperrdatei ohne passenden Prozess ist ein Rest (download_icons.sh
 * uebergeht ihn selbst). Rueckgabe array(laeuft, pid).
 */
function li_lauf()
{
    $sperre = li_paths()['data'] . '/download.running';
    if (!is_file($sperre)) {
        return array(false, 0);
    }
    $pid = (int) trim((string) @file_get_contents($sperre));
    if ($pid <= 0) {
        return array(false, 0);
    }
    return array(li_ist_download($pid), $pid);
}

/** Startet download_icons.sh abgekoppelt. Rueckgabe '' oder der Grund. */
function li_starten($alles)
{
    $skript = li_paths()['skript'];
    if (!is_file($skript) || !is_executable($skript)) {
        return sprintf(li_t('START.KEIN_SKRIPT'), $skript);
    }
    list($laeuft, $pid) = li_lauf();
    if ($laeuft) {
        return sprintf(li_t('START.LAEUFT_SCHON'), $pid);
    }
    if (!function_exists('exec')) {
        return li_t('START.KEIN_EXEC');
    }
    $befehl = escapeshellarg($skript) . ($alles ? ' --force' : '') . ' > /dev/null 2>&1 &';
    $aus = array();
    $rc = 0;
    @exec($befehl, $aus, $rc);
    li_log('Download gestartet' . ($alles ? ' (alles neu)' : '') . ', Rueckgabe der Schale ' . $rc . '.');
    return $rc === 0 ? '' : sprintf(li_t('START.RC'), $rc);
}

/** Das Ergebnis des letzten Laufs aus letzter_lauf.json, oder null. */
function li_letzter_lauf()
{
    $d = li_json_lesen(li_paths()['data'] . '/letzter_lauf.json');
    if (!is_array($d) || !isset($d['ende'], $d['rc'], $d['soll'], $d['vorhanden'])) {
        return null;
    }
    if (!isset($d['fehlend']) || !is_array($d['fehlend'])) {
        $d['fehlend'] = array();
    }
    return $d;
}

/**
 * Schnelle Zaehlung fuer die Fortschrittsanzeige - nur Dateien, kein Inhalt.
 * a2 (Verbesserungsbau 01.10.2026): waehrend eines Laufs mit --force entsteht
 * der neue Satz neben dem bisherigen (loxone_icons.force_neu); gezaehlt wird
 * dann dort, sonst stuende die Kachel bis zum Tausch auf der alten Zahl.
 */
function li_svg_zahl($laeuft = false)
{
    $d = li_paths()['data'];
    $b = ($laeuft && is_dir($d . '/loxone_icons.force_neu/svg'))
        ? $d . '/loxone_icons.force_neu/svg/' : $d . '/loxone_icons/svg/';
    $n = 0;
    foreach (array('filled', 'outlined') as $art) {
        $g = glob($b . $art . '/*.svg');
        $n += is_array($g) ? count($g) : 0;
    }
    return $n;
}

/**
 * PNG zu den vorhandenen SVG zaehlen - nur Dateien, kein Inhalt (C3,
 * Pruefung 29.09.2026: bis 2.0.10 mass keine Zeile des Reiters Test die PNG;
 * bei scheiterndem rsvg-convert lagen 1102 PNG mit 0 Byte im Archiv, und
 * alle Zeilen zeigten einen Haken). Rueckgabe array(SVG, davon ohne PNG
 * oder mit 0 Byte).
 */
function li_png_lage()
{
    $b = li_paths()['data'] . '/loxone_icons/';
    $svg = 0;
    $fehlt = 0;
    foreach (array('filled', 'outlined') as $art) {
        $g = glob($b . 'svg/' . $art . '/*.svg');
        foreach (is_array($g) ? $g : array() as $s) {
            $svg++;
            $png = $b . 'png/' . $art . '/' . basename($s, '.svg') . '.png';
            clearstatcache(true, $png);
            if (!is_file($png) || filesize($png) === 0) {
                $fehlt++;
            }
        }
    }
    return array($svg, $fehlt);
}

/** Dateigroesse zum Lesen: unter 0,1 MB in KB, sonst stuende dort "0,0 MB". */
function li_groesse($bytes)
{
    return $bytes < 104858 ? max(1, (int) round($bytes / 1024)) . ' KB'
        : number_format($bytes / 1048576, 1, ',', '.') . ' MB';
}

/** Die einzelnen Symbole fuer den Reiter Symbole. Loxone-Symbole: Name =>
 *  1 (gefuellt) | 2 (umrissen); Wetter- und gemischte Symbole liegen nur im
 *  ZIP-Archiv, deshalb kommt ihre Liste von dort. 'stand' haengt an den
 *  Adressen, damit der Browser nach einem neuen Abruf nichts Altes zeigt. */
function li_symbole()
{
    $b = li_paths()['data'] . '/loxone_icons/svg/';
    $alle = array('loxone' => array(), 'wetter' => array(), 'gemischt' => array(), 'stand' => 0);
    foreach (array('filled' => 1, 'outlined' => 2) as $art => $bit) {
        foreach (is_dir($b . $art) ? (array) @scandir($b . $art) : array() as $s) {
            if (!is_string($s) || $s[0] === '.' || substr($s, -4) !== '.svg') {
                continue;
            }
            $n = substr($s, 0, -4);
            $alle['loxone'][$n] = (isset($alle['loxone'][$n]) ? $alle['loxone'][$n] : 0) | $bit;
        }
        $alle['stand'] = max($alle['stand'], (int) @filemtime($b . $art));
    }
    ksort($alle['loxone'], SORT_NATURAL);
    foreach (array('wetter', 'gemischt') as $satz) {
        list($zip, $ordner) = li_symbol_archiv($satz);
        if ($zip === null) {
            continue;
        }
        for ($i = 0; $i < $zip->numFiles; $i++) {
            if (preg_match('~^' . $ordner . '([A-Za-z0-9_\-]+)\.svg\z~', (string) $zip->getNameIndex($i), $m)) {
                $alle[$satz][] = $m[1];
            }
        }
        $zip->close();
        sort($alle[$satz], SORT_NATURAL);
    }
    return $alle;
}

/** Das geoeffnete Archiv einer Zusatzsammlung und der Ordner darin; ohne
 *  ZipArchive oder ohne Datei array(null, ''). */
function li_symbol_archiv($satz)
{
    $orte = array(
        'wetter'   => array('weather_icons/weather_icons.zip', 'weather_icons/svg/'),
        'gemischt' => array('mixed_icons/mixed_icons.zip', 'diverse_icons/'),
    );
    if (!isset($orte[$satz]) || !class_exists('ZipArchive')) {
        return array(null, '');
    }
    $zip = new ZipArchive();
    $datei = li_paths()['data'] . '/' . $orte[$satz][0];
    if (!is_file($datei) || $zip->open($datei) !== true) {
        return array(null, '');
    }
    return array($zip, $orte[$satz][1]);
}

/** Ein Symbol aus einer Zusatzsammlung, '' wenn es das nicht gibt. */
function li_symbol_lesen($satz, $name)
{
    if (!is_string($satz) || !is_string($name) || !preg_match('/^[A-Za-z0-9_\-]+\z/', $name)) {
        return '';
    }
    list($zip, $ordner) = li_symbol_archiv($satz);
    if ($zip === null) {
        return '';
    }
    $s = $zip->getFromName($ordner . $name . '.svg', 1048576);
    $zip->close();
    return is_string($s) ? $s : '';
}

/** Die Symbolliste aus download_icons.sh: array(Anzahl je Ausfuehrung, erste Adresse). */
function li_symbolliste()
{
    $s = (string) @file_get_contents(li_paths()['skript']);
    $anzahl = 0;
    if (preg_match('/^icons=\((.*?)^\)/ms', $s, $m)) {
        $anzahl = preg_match_all('/^[a-z0-9][a-z0-9.\-]*\.svg$/m', $m[1], $x);
    }
    $url = '';
    $erstes = isset($x[0][0]) ? $x[0][0] : '';
    if ($erstes !== '' && preg_match('/^URLFILLED="(https:\/\/[^"]+)"/m', $s, $u)) {
        $url = $u[1] . '/' . $erstes;
    }
    return array((int) $anzahl, $url);
}

/** Reste frueherer Fassungen und abgebrochener Abrufe. */
function li_reste()
{
    $b = li_paths()['data'] . '/loxone_icons/svg/';
    $n = 0;
    foreach (array('filled', 'outlined') as $art) {
        foreach (array('/*.svg.[0-9]*', '/*.teil') as $muster) {
            $g = glob($b . $art . $muster);
            $n += is_array($g) ? count($g) : 0;
        }
    }
    return $n;
}

/** Ein Programm im Suchpfad finden - ohne einen Prozess zu starten. */
function li_programm($name)
{
    $pfad = getenv('PATH');
    if ($pfad === false || $pfad === '') {
        $pfad = '/usr/local/bin:/usr/bin:/bin';
    }
    foreach (explode(PATH_SEPARATOR, $pfad) as $verz) {
        $k = rtrim($verz, '/\\') . '/' . $name;
        if ($verz !== '' && is_file($k) && is_executable($k)) {
            return $k;
        }
    }
    return '';
}

/**
 * Ist die Loxone-Seite erreichbar? Ein HEAD auf das erste Symbol der Liste,
 * drei Sekunden, 300 Sekunden zwischengespeichert. Rueckgabe
 * array(1|0|null, Text): null heisst "nicht feststellbar", kein Kreuz.
 */
function li_netzprobe($url)
{
    if ($url === '') {
        return array(null, li_t('TEST.NETZ_KEINE_ADRESSE'));
    }
    $cache = li_paths()['data'] . '/netzprobe.json';
    $c = li_json_lesen($cache);
    if (is_array($c) && isset($c['zeit'], $c['code']) && time() - (int) $c['zeit'] < 300) {
        $code = (int) $c['code'];
        $alter = time() - (int) $c['zeit'];
    } else {
        if (!function_exists('curl_init')) {
            return array(null, li_t('TEST.NETZ_KEIN_CURL'));
        }
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'LoxBerry LoxoneIcons NG');
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (PHP_VERSION_ID < 80000) { curl_close($ch); }
        $alter = 0;
        @file_put_contents($cache, json_encode(array('zeit' => time(), 'code' => $code)));
    }
    if ($code === 0) {
        /* C5 (Pruefung 29.09.2026): das zwischengespeicherte "keine Antwort"
           stand bis 2.0.10 ohne sein Alter da. */
        return array(null, li_t('TEST.NETZ_KEINE_ANTWORT') . ' ' . sprintf(li_t('TEST.NETZ_ALTER'), $alter));
    }
    return array($code === 200 ? 1 : 0, sprintf(li_t('TEST.NETZ_CODE'), $code, $url, $alter));
}

/* ------------------------------------------------------------------ */
/* Pruefzeilen, die die eigene Datei lesen                             */
/* ------------------------------------------------------------------ */

/** Reiterliste gegen Leiste und Bereiche - Mengen, nicht Anzahlen. */
function li_reiterprobe(array $reiter, $datei)
{
    $s = (string) @file_get_contents($datei);
    if ($s === '') {
        return array(null, sprintf(li_t('TEST.DATEI_NICHT_LESBAR'), basename($datei)));
    }
    preg_match_all('/data-ziel="(tab-[a-z0-9]+)"/', $s, $a);
    preg_match_all('/class="sm-seite[^"]*"[^>]*id="(tab-[a-z0-9]+)"/', $s, $b);
    $leiste = array_values(array_unique($a[1]));
    $bereiche = array_values(array_unique($b[1]));
    $soll = array_values($reiter);
    sort($leiste);
    sort($bereiche);
    sort($soll);
    if (!$soll) {
        return array(0, li_t('TEST.REITER_LEER'));
    }
    if ($leiste !== $soll || $bereiche !== $soll) {
        return array(0, sprintf(li_t('TEST.REITER_ABWEICHUNG'), implode(',', $soll),
                      implode(',', $leiste), implode(',', $bereiche)));
    }
    $ohne = array();
    foreach ($soll as $id) {
        $q = preg_quote($id, '/');
        if (!preg_match('/class="sm-tab<\?= \$li_tab === \'' . $q . '\' \? \' sm-active\'/', $s)
            || !preg_match('/class="sm-seite<\?= \$li_tab === \'' . $q . '\' \? \' sm-active\'/', $s)) {
            $ohne[] = $id;
        }
    }
    if ($ohne) {
        return array(0, sprintf(li_t('TEST.REITER_OHNE_AUSWAHL'), implode(', ', $ohne)));
    }
    return array(1, sprintf(li_t('TEST.REITER_JA'), count($soll)));
}

/** Traegt jedes Formular das Merkmal? */
function li_formularprobe($datei)
{
    $s = (string) @file_get_contents($datei);
    if ($s === '') {
        return array(null, sprintf(li_t('TEST.DATEI_NICHT_LESBAR'), basename($datei)));
    }
    $gesamt = 0;
    $ohne = 0;
    if (preg_match_all('/<form\s/', $s, $y, PREG_OFFSET_CAPTURE)) {
        foreach ($y[0] as $f) {
            $gesamt++;
            $ende = strpos($s, '</form>', $f[1]);
            $blk = substr($s, $f[1], ($ende === false ? 400 : $ende - $f[1]));
            if (strpos($blk, 'li_fmt()') === false) {
                $ohne++;
            }
        }
    }
    if ($gesamt === 0) {
        return array(0, li_t('TEST.FORMULARE_KEINS'));
    }
    if ($ohne > 0) {
        return array(0, sprintf(li_t('TEST.FORMULARE_OHNE'), $ohne, $gesamt));
    }
    return array(1, sprintf(li_t('TEST.FORMULARE_JA'), $gesamt));
}
