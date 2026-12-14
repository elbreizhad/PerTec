<?php
require_once __DIR__ . '/config.php';
require_once dirname(__DIR__) . '/includes/stats.php';
require_login();

// Reconnaissance de vos propres visites (formulaires de l'encadré « Vos visites »)
$_SESSION['jeton_admin'] ??= bin2hex(random_bytes(16));
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && hash_equals($_SESSION['jeton_admin'], (string) ($_POST['jeton'] ?? ''))) {
    $ipActuelle = $_SERVER['REMOTE_ADDR'] ?? '';
    $ips = suivi_ips_admin();
    $cookie = ['path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax'];
    switch ($_POST['action'] ?? '') {
        case 'appareil_oui': setcookie(STATS_NOSTATS_COOKIE, '1', $cookie + ['expires' => time() + 365 * 86400]); break;
        case 'appareil_non': setcookie(STATS_NOSTATS_COOKIE, '', $cookie + ['expires' => time() - 3600]); break;
        case 'ip_ajouter': if ($ipActuelle !== '') { $ips[] = $ipActuelle; suivi_ips_admin_enregistrer($ips); } break;
        case 'ip_retirer': suivi_ips_admin_enregistrer(array_diff($ips, [(string) ($_POST['ip'] ?? '')])); break;
    }
    header('Location: visiteurs.php?' . http_build_query(array_intersect_key($_GET, array_flip(['jours', 'vue', 'type']))) . '#vos-visites');
    exit;
}

// ---------- Export pour analyse (JSON) ----------
// Parcours des personnes, erreurs (404, JavaScript, clics sans effet), robots et compteurs.
// Sans adresse IP ni navigateur complet ; les codes de prospection (?r=) sont remplacés par « prospect ».
if (isset($_GET['export'])) {
    $nbJours = in_array((int) $_GET['export'], [7, 30, 90], true) ? (int) $_GET['export'] : 30;
    $finE = new DateTimeImmutable('today');
    $debutE = $finE->modify('-' . ($nbJours - 1) . ' days');
    $lignesE = suivi_charger($debutE, $finE);
    $visitesE = suivi_visites($lignesE);
    $d = fn(int $t) => date('Y-m-d H:i:s', $t);
    $requete = fn(string $q) => $q === '' ? '' : preg_replace('/(^|&)r=p[a-z0-9]{6}/', '$1r=prospect', $q);

    // Parcours des personnes
    $parcours = [];
    $humainsE = array_values(array_filter($visitesE, fn($v) => $v['type'] === 'humain'));
    foreach ($humainsE as $v) {
        $parcours[] = [
            'debut' => $d($v['debut']), 'duree_s' => $v['fin'] - $v['debut'], 'source' => $v['source'],
            'appareil' => $v['appareil'], 'navigateur' => $v['navigateur'], 'largeur_ecran' => $v['largeur'],
            'via_prospection' => (bool) array_filter($v['pages'], fn($p) => preg_match('/(^|&)r=p[a-z0-9]{6}/', $p['q'])),
            'demandes' => $v['conversions'],
            'pages' => array_map(fn($p) => array_filter([
                'heure' => date('H:i:s', $p['t']), 'page' => $p['u'], 'parametres' => $requete($p['q']), 'statut' => $p['s'],
                'temps_actif_s' => $p['du'], 'defilement_pct' => $p['sc'], 'derniere_section' => $p['se'], 'chargement_ms' => $p['ch'],
                'clics' => array_map(fn($c) => ['texte' => $c['x'], 'lien' => $c['h']], $p['clics']),
                'formulaires_commences' => array_values(array_unique(array_map(fn($s) => $s['x'], $p['saisies']))),
                'actions' => array_map(fn($a) => trim($a['x'] . ' ' . $a['y']), $p['actions']),
                'erreurs_js' => array_map(fn($e) => ['message' => $e['x'], 'ou' => $e['y']], $p['erreurs']),
                'clics_sans_effet' => array_map(fn($r) => ['element' => $r['x'], 'detail' => $r['y']], $p['rages']),
            ], fn($x) => $x !== null && $x !== [] && $x !== ''), $v['pages']),
        ];
    }

    // Erreurs
    // Classement d'après le type de la visite entière (un « robot suspect » qui ne lance pas
    // JavaScript n'est pas un visiteur), et provenance d'après les lignes du journal.
    $provenances = [];
    foreach ($lignesE as $l) {
        if (($l['k'] ?? '') === 'page' && (int) ($l['s'] ?? 200) >= 400 && !empty($l['ref'])) $provenances[$l['u']][$l['ref']] = ($provenances[$l['u']][$l['ref']] ?? 0) + 1;
    }
    $libelles = ['humain' => 'personne', 'admin' => 'vous', 'robot' => 'robot déclaré', 'suspect' => 'robot suspect'];
    $e404 = [];
    foreach ($visitesE as $v) {
        foreach ($v['pages'] as $p) {
            if ((int) $p['s'] < 400) continue;
            $type = preg_match(SUIVI_MOTIF_SCAN, $p['u']) ? 'recherche de failles' : $libelles[$v['type']];
            $e404[$p['u']] ??= ['page' => $p['u'], 'statut' => (int) $p['s'], 'fois' => 0, 'par' => [], 'venant_de' => $provenances[$p['u']] ?? [], 'derniere' => ''];
            $e404[$p['u']]['fois']++;
            $e404[$p['u']]['par'][$type] = ($e404[$p['u']]['par'][$type] ?? 0) + 1;
            $e404[$p['u']]['derniere'] = max($e404[$p['u']]['derniere'], $d($p['t']));
        }
    }
    usort($e404, fn($a, $b) => [isset($b['par']['personne']), $b['fois']] <=> [isset($a['par']['personne']), $a['fois']]);
    $js = []; $rages = []; $lents = [];
    foreach ($visitesE as $v) {
        if (!in_array($v['type'], ['humain', 'suspect'], true)) continue;
        foreach ($v['pages'] as $p) {
            foreach ($p['erreurs'] as $e) {
                $k = $p['u'] . ' | ' . $e['x'];
                $js[$k] ??= ['page' => $p['u'], 'message' => $e['x'], 'ou' => $e['y'], 'fois' => 0, 'navigateurs' => [], 'derniere' => ''];
                $js[$k]['fois']++; $js[$k]['navigateurs'][$v['navigateur'] . ' ' . $v['appareil']] = true; $js[$k]['derniere'] = $d($e['t']);
            }
            foreach ($p['rages'] as $r) {
                $k = $p['u'] . ' | ' . $r['x'];
                $rages[$k] ??= ['page' => $p['u'], 'element' => $r['x'], 'detail' => $r['y'], 'fois' => 0, 'appareils' => []];
                $rages[$k]['fois']++; $rages[$k]['appareils'][$v['appareil']] = true;
            }
            if ($v['type'] === 'humain' && ($p['ch'] ?? 0) > 0) $lents[$p['u']][] = $p['ch'];
        }
    }
    $js = array_map(fn($x) => ['navigateurs' => array_keys($x['navigateurs'])] + $x, array_values($js));
    $rages = array_map(fn($x) => ['appareils' => array_keys($x['appareils'])] + $x, array_values($rages));
    usort($js, fn($a, $b) => $b['fois'] <=> $a['fois']);
    usort($rages, fn($a, $b) => $b['fois'] <=> $a['fois']);
    $chargement = [];
    foreach ($lents as $u => $ms) {
        sort($ms);
        $chargement[] = ['page' => $u, 'mesures' => count($ms), 'median_ms' => $ms[intdiv(count($ms), 2)], 'max_ms' => end($ms)];
    }
    usort($chargement, fn($a, $b) => $b['median_ms'] <=> $a['median_ms']);

    // Robots et visites suspectes
    $robots = []; $suspects = [];
    foreach ($visitesE as $v) {
        if ($v['type'] === 'robot') {
            $robots[$v['robot']] ??= ['categorie' => $v['categorie'], 'visites' => 0, 'pages' => 0];
            $robots[$v['robot']]['visites']++; $robots[$v['robot']]['pages'] += count($v['pages']);
        } elseif ($v['type'] === 'suspect') {
            $k = implode(' + ', $v['raisons']);
            $suspects[$k] ??= ['raisons' => $v['raisons'], 'visites' => 0, 'exemples_de_pages' => []];
            $suspects[$k]['visites']++;
            foreach (array_slice($v['pages'], 0, 3) as $p) if (count($suspects[$k]['exemples_de_pages']) < 8) $suspects[$k]['exemples_de_pages'][] = $p['u'];
        }
    }
    uasort($robots, fn($a, $b) => $b['visites'] <=> $a['visites']);

    // Compteurs jour par jour (statistiques agrégées, hors robots)
    $compteurs = [];
    foreach (stats_load($debutE, $finE) as $jour => $s) {
        foreach (['pages', 'sources', 'entrees'] as $c) { $s[$c] = (array) ($s[$c] ?? []); arsort($s[$c]); }
        $compteurs[$jour] = ['pages_vues' => $s['vues'] ?? 0, 'visites' => $s['visites'] ?? 0, 'devis' => $s['devis'] ?? 0, 'estimations' => $s['estimations'] ?? 0,
            'sources' => $s['sources'] ?? [], 'pages_d_entree' => array_slice($s['entrees'] ?? [], 0, 15, true), 'pages' => array_slice($s['pages'] ?? [], 0, 25, true)];
    }
    $nbType = array_count_values(array_column($visitesE, 'type'));

    $export = [
        'export' => 'Pertec · site et visiteurs', 'date' => $d(time()), 'fuseau' => date_default_timezone_get(),
        'periode' => ['du' => $debutE->format('Y-m-d'), 'au' => $finE->format('Y-m-d'), 'jours' => $nbJours],
        'notes' => [
            'visites' => 'une visite = même visiteur, moins de 30 min entre deux actions ; empreinte anonyme qui change chaque jour',
            'types' => 'humain, admin (vous), robot (déclaré), suspect (comportement de robot)',
            'temps_actif_s' => 'temps où l\'onglet était au premier plan',
            'clics_sans_effet' => 'clics répétés rapidement sur un élément qui ne réagit pas (frustration)',
            'journal' => 'le journal détaillé est gardé ' . SUIVI_JOURS_CONSERVES . ' jours',
        ],
        'resume' => [
            'visites' => $nbType, 'demandes_recues' => array_sum(array_map(fn($v) => count($v['conversions']), $humainsE)),
            'visites_via_prospection' => count(array_filter($parcours, fn($p) => $p['via_prospection'])),
            'entonnoirs' => suivi_entonnoirs_compter($humainsE),
        ],
        'erreurs' => [
            'pages_introuvables' => array_values($e404),
            'erreurs_javascript' => $js, 'clics_sans_effet' => $rages, 'temps_de_chargement' => $chargement,
        ],
        'parcours_des_personnes' => $parcours,
        'robots' => $robots, 'visites_suspectes' => array_values($suspects),
        'compteurs_par_jour' => (object) $compteurs,
    ];
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="site-visiteurs-' . $nbJours . 'j-' . date('Y-m-d') . '.json"');
    header('Cache-Control: no-store');
    echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
    exit;
}

$periodes = [1 => 'Aujourd\'hui', 7 => '7 jours', 30 => '30 jours'];
$jours = (int) ($_GET['jours'] ?? 7);
if (!isset($periodes[$jours])) $jours = 7;
$vues = ['diagnostic' => 'Ce qui marche ou pas', 'parcours' => 'Parcours', 'entonnoirs' => 'Étapes vers le devis', 'interets' => 'Ce qui intéresse', 'robots' => 'Robots'];
$vue = $_GET['vue'] ?? 'diagnostic';
if (!isset($vues[$vue])) $vue = 'diagnostic';
$filtre = in_array($_GET['type'] ?? '', ['suspect', 'admin'], true) ? $_GET['type'] : 'humain';
// Filtres d'analyse des parcours
$fSource = (string) ($_GET['source'] ?? '');
$fEntree = trim((string) ($_GET['entree'] ?? ''));
$fContact = !empty($_GET['contact']);
$fDemande = !empty($_GET['demande']);

$fin = new DateTimeImmutable('today');
$debut = $fin->modify('-' . ($jours - 1) . ' days');
$visites = suivi_visites(suivi_charger($debut, $fin));

$parType = ['humain' => [], 'admin' => [], 'robot' => [], 'suspect' => []];
foreach ($visites as $v) $parType[$v['type']][] = $v;
$humains = $parType['humain'];
$nbDemandes = array_sum(array_map(fn($v) => count($v['conversions']), $humains));
$entonnoirs = suivi_entonnoirs_compter($humains);

// Temps pour remplir le formulaire de contact (médiane) : début de saisie -> demande reçue
$tempsSaisie = [];
foreach ($humains as $v) {
    if (!$v['tConversion']) continue;
    foreach ($v['pages'] as $p) {
        if ($p['u'] === '/contact' && $p['saisies']) { $tempsSaisie[] = $v['tConversion'] - $p['saisies'][0]['t']; break; }
    }
}
sort($tempsSaisie);
$medianeSaisie = $tempsSaisie ? $tempsSaisie[intdiv(count($tempsSaisie), 2)] : null;

function lien(array $params): string {
    return '?' . http_build_query(array_merge(['jours' => $GLOBALS['jours'], 'vue' => $GLOBALS['vue']], $params));
}
function duree(int $s): string {
    if ($s < 60) return $s . ' s';
    if ($s < 3600) return floor($s / 60) . ' min ' . str_pad((string) ($s % 60), 2, '0', STR_PAD_LEFT);
    return floor($s / 3600) . ' h ' . str_pad((string) floor($s % 3600 / 60), 2, '0', STR_PAD_LEFT);
}
function duree_visite(array $v): int {
    $actif = array_sum(array_map(fn($p) => $p['du'] ?? 0, $v['pages']));
    return max($actif, $v['fin'] - $v['debut']);
}
function quand(int $t, int $jours): string {
    $jf = ['dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.'];
    return ($jours > 1 ? $jf[(int) date('w', $t)] . ' ' . date('j/m', $t) . ' · ' : '') . date('H:i', $t);
}
function destination(string $h): string {
    return match (true) {
        $h === 'tel:' => '📞 Appel',
        $h === 'mailto:' => '✉️ E-mail',
        $h === 'formulaire' => '📨 Envoi du formulaire',
        $h === 'outil' => '⚙ Lancement d\'un outil',
        $h === '' => '',
        default => $h,
    };
}
function nb($n): string {
    return number_format($n, 0, ',', ' ');
}

// Ce qui intéresse (visiteurs humains)
$pagesStats = [];
$clics = [];
$entrees = [];
$sorties = [];
foreach ($humains as $v) {
    $entrees[$v['pages'][0]['u']] = ($entrees[$v['pages'][0]['u']] ?? 0) + 1;
    $derniere = end($v['pages'])['u'];
    $sorties[$derniere] = ($sorties[$derniere] ?? 0) + 1;
    foreach ($v['pages'] as $p) {
        $s = &$pagesStats[$p['u']];
        $s['vues'] = ($s['vues'] ?? 0) + 1;
        if ($p['du'] !== null) { $s['duree'] = ($s['duree'] ?? 0) + $p['du']; $s['mesures'] = ($s['mesures'] ?? 0) + 1; }
        if ($p['sc'] !== null) { $s['scroll'] = ($s['scroll'] ?? 0) + $p['sc']; $s['nbScroll'] = ($s['nbScroll'] ?? 0) + 1; $s['lus'] = ($s['lus'] ?? 0) + ($p['sc'] >= 90 ? 1 : 0); }
        unset($s);
        foreach ($p['clics'] as $c) {
            $cle = $c['x'] . '|' . $c['h'];
            $clics[$cle] ??= ['x' => $c['x'], 'h' => $c['h'], 'n' => 0, 'pages' => []];
            $clics[$cle]['n']++;
            $clics[$cle]['pages'][$p['u']] = true;
        }
    }
}
uasort($pagesStats, fn($a, $b) => $b['vues'] <=> $a['vues']);
uasort($clics, fn($a, $b) => $b['n'] <=> $a['n']);
arsort($entrees);
arsort($sorties);
$contacts = array_sum(array_map(fn($c) => in_array($c['h'], ['tel:', 'mailto:', '/contact', 'formulaire'], true) ? $c['n'] : 0, $clics));

// Ce qui marche ou pas (visiteurs humains)
$aContacteV = fn($v) => (bool) array_filter($v['pages'], fn($p) => array_filter($p['clics'], fn($c) => in_array($c['h'], ['tel:', 'mailto:', 'formulaire'], true) || str_starts_with($c['h'], '/contact')));
$rebond = fn($v) => count($v['pages']) === 1 && !$v['pages'][0]['clics'] && !$v['actions'] && ($v['pages'][0]['du'] ?? 0) < 30;
$segment = function (array $groupes) use ($aContacteV, $rebond) {
    $res = [];
    foreach ($groupes as $cle => $liste) {
        $n = count($liste);
        $res[$cle] = [
            'n' => $n,
            'rebond' => count(array_filter($liste, $rebond)),
            'pages' => $n ? array_sum(array_map(fn($v) => count($v['pages']), $liste)) / $n : 0,
            'contact' => count(array_filter($liste, $aContacteV)),
            'demandes' => count(array_filter($liste, fn($v) => (bool) $v['conversions'])),
        ];
    }
    uasort($res, fn($a, $b) => $b['n'] <=> $a['n']);
    return $res;
};
$grouper = function (callable $cle) use ($humains) {
    $g = [];
    foreach ($humains as $v) $g[$cle($v)][] = $v;
    return $g;
};
$parEntree = $segment($grouper(fn($v) => $v['pages'][0]['u']));
$parSource = $segment($grouper(fn($v) => $v['source'] ?? 'Navigation interne'));
$parAppareil = $segment($grouper(fn($v) => $v['appareil'] ?: 'Inconnu'));

$actionsOutils = [];
$erreursJs = [];
$rages = [];
$chargements = [];
$decrochages = [];
$formCommences = 0;
$formEchecs = 0;
foreach ($humains as $v) {
    $vuesAction = [];
    $derniere = end($v['pages']);
    if ($derniere && !empty($derniere['se']) && !$v['conversions']) {
        $decrochages[$derniere['u']][$derniere['se']] = ($decrochages[$derniere['u']][$derniere['se']] ?? 0) + 1;
    }
    foreach ($v['pages'] as $p) {
        if (array_filter($p['saisies'], fn($sa) => suivi_saisie_contact($sa['x']))) $formCommences++;
        foreach ($p['actions'] as $a) {
            if ($a['x'] === 'Formulaire contact : échec') $formEchecs++;
            $actionsOutils[$a['x']] ??= ['n' => 0, 'visites' => 0, 'pages' => [], 'details' => []];
            $actionsOutils[$a['x']]['n']++;
            $actionsOutils[$a['x']]['pages'][$p['u']] = true;
            if ($a['y'] !== '') $actionsOutils[$a['x']]['details'][$a['y']] = ($actionsOutils[$a['x']]['details'][$a['y']] ?? 0) + 1;
            if (empty($vuesAction[$a['x']])) { $actionsOutils[$a['x']]['visites']++; $vuesAction[$a['x']] = true; }
        }
        foreach ($p['erreurs'] as $er) {
            $cle = $er['x'] . '|' . $er['y'];
            $erreursJs[$cle] ??= ['x' => $er['x'], 'y' => $er['y'], 'n' => 0, 'pages' => [], 'navigateurs' => []];
            $erreursJs[$cle]['n']++;
            $erreursJs[$cle]['pages'][$p['u']] = true;
            $erreursJs[$cle]['navigateurs'][$v['navigateur'] . ' ' . $v['appareil']] = true;
        }
        foreach ($p['rages'] as $r) {
            $cle = $p['u'] . '|' . $r['x'];
            $rages[$cle] ??= ['page' => $p['u'], 'x' => $r['x'], 'n' => 0];
            $rages[$cle]['n']++;
        }
        if (!empty($p['ch'])) $chargements[$p['u']][] = $p['ch'];
    }
}
uasort($actionsOutils, fn($a, $b) => $b['n'] <=> $a['n']);
uasort($erreursJs, fn($a, $b) => $b['n'] <=> $a['n']);
uasort($rages, fn($a, $b) => $b['n'] <=> $a['n']);
$mediane = function (array $t) { sort($t); return $t ? $t[intdiv(count($t), 2)] : 0; };
$lentes = [];
foreach ($chargements as $u => $t) {
    if (count($t) >= 3) $lentes[$u] = ['ms' => $mediane($t), 'n' => count($t)];
}
uasort($lentes, fn($a, $b) => $b['ms'] <=> $a['ms']);
foreach ($decrochages as $u => &$secs) arsort($secs);
unset($secs);
uksort($decrochages, fn($a, $b) => array_sum($decrochages[$b]) <=> array_sum($decrochages[$a]));

// Constats automatiques : ce qui marche (✓) et ce qui ne marche pas (!)
$constats = [];
$pct = fn($a, $b) => $b ? round($a / $b * 100) : 0;
$totalH = count($humains);
$tauxContactGlobal = $pct(count(array_filter($humains, $aContacteV)), $totalH);
foreach ($parEntree as $u => $e) {
    if ($e['n'] < 5) continue;
    if ($pct($e['rebond'], $e['n']) >= 70) $constats[] = ['!', "Arrivée sur {$u} : {$pct($e['rebond'], $e['n'])} % repartent sans rien faire ({$e['n']} visites). Le haut de page ne répond pas à ce qu'ils cherchaient."];
    elseif ($e['contact'] === 0 && $e['n'] >= 10) $constats[] = ['!', "{$u} amène {$e['n']} visites mais aucun clic pour vous contacter. Ajoutez un appel à l'action visible."];
    elseif ($e['n'] >= 5 && $pct($e['contact'], $e['n']) >= max(10, $tauxContactGlobal * 2)) $constats[] = ['✓', "{$u} marche bien : {$pct($e['contact'], $e['n'])} % des visiteurs qui arrivent là cliquent pour vous contacter."];
}
foreach ($parSource as $src => $e) {
    if ($e['n'] >= 5 && $e['demandes'] > 0) $constats[] = ['✓', "{$src} vous a apporté {$e['demandes']} demande(s) sur {$e['n']} visites."];
}
if (isset($parAppareil['Mobile'], $parAppareil['Ordinateur']) && $parAppareil['Mobile']['n'] >= 10 && $parAppareil['Ordinateur']['n'] >= 10) {
    $tm = $pct($parAppareil['Mobile']['contact'], $parAppareil['Mobile']['n']);
    $to = $pct($parAppareil['Ordinateur']['contact'], $parAppareil['Ordinateur']['n']);
    if ($to >= 2 * max(1, $tm)) $constats[] = ['!', "Sur mobile, {$tm} % des visiteurs cliquent pour contacter, contre {$to} % sur ordinateur : vérifiez le site sur téléphone."];
}
if ($erreursJs) $constats[] = ['!', count($erreursJs) . ' erreur(s) JavaScript différente(s) rencontrée(s) par des visiteurs : une fonction du site a peut-être planté pour eux (détail plus bas).'];
if ($rages) $constats[] = ['!', count($rages) . ' endroit(s) où des visiteurs cliquent plusieurs fois de suite sans effet : un élément qui a l\'air cliquable et ne l\'est pas (détail plus bas).'];
foreach ($lentes as $u => $l) if ($l['ms'] > 3000) $constats[] = ['!', "{$u} met " . round($l['ms'] / 1000, 1) . " s à charger (médiane). Au-delà de 3 s, beaucoup de visiteurs partent."];
if ($formEchecs) $constats[] = ['!', "{$formEchecs} envoi(s) du formulaire de contact ont échoué : des demandes perdues."];
if ($formCommences >= 3 && $pct($nbDemandes, $formCommences) < 50) $constats[] = ['!', "{$formCommences} personnes ont commencé le formulaire de contact, {$nbDemandes} l'ont envoyé. Le formulaire est peut-être trop long."];
$avisProp = $actionsOutils['Avis Google : proposé']['n'] ?? 0;
$avisClic = $actionsOutils['Avis Google : clic']['n'] ?? 0;
if ($avisProp) $constats[] = [$avisClic ? '✓' : '·', "Avis Google proposé {$avisProp} fois après un téléchargement, {$avisClic} clic(s) vers la fiche."];
$telechargements = array_sum(array_map(fn($a) => $a['n'], array_filter($actionsOutils, fn($a, $k) => str_starts_with($k, 'Téléchargement'), ARRAY_FILTER_USE_BOTH)));
if ($telechargements) $constats[] = ['✓', "Les outils gratuits ont servi : {$telechargements} fichier(s) téléchargé(s)."];

// Robots
$robots = [];
$categories = [];
$scans = [];
foreach ($parType['robot'] as $v) {
    $r = &$robots[$v['robot']];
    $r['categorie'] = $v['categorie'];
    $r['requetes'] = ($r['requetes'] ?? 0) + count($v['pages']);
    $r['derniere'] = max($r['derniere'] ?? 0, $v['fin']);
    foreach ($v['pages'] as $p) $r['pages'][$p['u']] = true;
    unset($r);
    $categories[$v['categorie']] = ($categories[$v['categorie']] ?? 0) + count($v['pages']);
}
uasort($robots, fn($a, $b) => $b['requetes'] <=> $a['requetes']);
arsort($categories);
$introuvables = [];
foreach ($visites as $v) {
    foreach ($v['pages'] as $p) {
        if (preg_match(SUIVI_MOTIF_SCAN, $p['u'])) {
            $scans[$p['u']] = ($scans[$p['u']] ?? 0) + 1;
        } elseif ($p['s'] === 404) {
            $introuvables[$p['u']] ??= ['n' => 0, 'personnes' => 0];
            $introuvables[$p['u']]['n']++;
            if ($v['type'] === 'humain') $introuvables[$p['u']]['personnes']++;
        }
    }
}
arsort($scans);
uasort($introuvables, fn($a, $b) => [$b['personnes'], $b['n']] <=> [$a['personnes'], $a['n']]);
$suspects = array_reverse($parType['suspect']);
// Liste des parcours selon le type et les filtres
$aContacte = fn($v) => (bool) array_filter($v['pages'], fn($p) => array_filter($p['clics'], fn($c) => in_array($c['h'], ['tel:', 'mailto:', 'formulaire'], true) || str_starts_with($c['h'], '/contact')));
$sourcesDispo = array_values(array_unique(array_map(fn($v) => $v['source'] ?? 'Navigation interne', $parType[$filtre])));
sort($sourcesDispo);
$selection = array_values(array_filter($parType[$filtre], function ($v) use ($fSource, $fEntree, $fContact, $fDemande, $aContacte) {
    if ($fSource !== '' && ($v['source'] ?? 'Navigation interne') !== $fSource) return false;
    if ($fEntree !== '' && stripos($v['pages'][0]['u'], $fEntree) === false) return false;
    if ($fContact && !$aContacte($v)) return false;
    if ($fDemande && !$v['conversions']) return false;
    return true;
}));
$liste = array_slice(array_reverse($selection), 0, 150);

// Chemins les plus fréquents (3 premières pages) parmi la sélection
$chemins = [];
foreach ($selection as $v) {
    $etapes = [];
    foreach ($v['pages'] as $p) {
        if (end($etapes) !== $p['u']) $etapes[] = $p['u'];
        if (count($etapes) === 3) break;
    }
    $cle = implode(' → ', $etapes);
    $chemins[$cle] ??= ['n' => 0, 'contact' => 0, 'demande' => 0];
    $chemins[$cle]['n']++;
    if ($aContacte($v)) $chemins[$cle]['contact']++;
    if ($v['conversions']) $chemins[$cle]['demande']++;
}
uasort($chemins, fn($a, $b) => $b['n'] <=> $a['n']);
$chemins = array_slice($chemins, 0, 8, true);
$ipActuelle = $_SERVER['REMOTE_ADDR'] ?? '';
$ipsAdmin = suivi_ips_admin();
$appareilMarque = !empty($_COOKIE[STATS_NOSTATS_COOKIE]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visiteurs - Admin Pertec</title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Visiteurs</h1>
                <nav class="header-actions periode-switch" aria-label="Période">
                    <?php foreach ($periodes as $n => $label): ?>
                        <a href="<?= e(lien(['jours' => $n])) ?>" class="btn btn-small <?= $n === $jours ? 'btn-primary' : 'btn-secondary' ?>"<?= $n === $jours ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                    <?php endforeach; ?>
                    <a href="visiteurs.php?export=30" class="btn btn-small btn-secondary" download title="Parcours, erreurs, robots et compteurs des 30 derniers jours (JSON, à donner à Claude)">⬇ Exporter 30 j</a>
                    <a href="visiteurs.php?export=90" class="btn btn-small btn-secondary" download title="Idem sur 90 jours (fichier plus lourd)">90 j</a>
                </nav>
            </header>

            <div class="dashboard-grid">
                <a class="stat-card stat-link" href="<?= e(lien(['vue' => 'parcours', 'type' => null])) ?>">
                    <div class="stat-content">
                        <span class="stat-value"><?= nb(count($humains)) ?></span>
                        <span class="stat-label">Visites de personnes</span>
                    </div>
                </a>
                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-value"><?= nb($contacts) ?> · <?= nb($nbDemandes) ?></span>
                        <span class="stat-label">Clics pour contacter · demandes envoyées</span>
                    </div>
                </div>
                <a class="stat-card stat-link" href="<?= e(lien(['vue' => 'robots'])) ?>">
                    <div class="stat-content">
                        <span class="stat-value"><?= nb(count($parType['robot'])) ?></span>
                        <span class="stat-label">Passages de robots connus</span>
                    </div>
                </a>
                <a class="stat-card stat-link" href="<?= e(lien(['vue' => 'parcours', 'type' => 'suspect'])) ?>">
                    <div class="stat-content">
                        <span class="stat-value"><?= nb(count($parType['suspect'])) ?></span>
                        <span class="stat-label">Visites suspectes (robots probables)</span>
                    </div>
                </a>
                <a class="stat-card stat-link" href="<?= e(lien(['vue' => 'parcours', 'type' => 'admin'])) ?>">
                    <div class="stat-content">
                        <span class="stat-value"><?= nb(count($parType['admin'])) ?></span>
                        <span class="stat-label">Mes visites (mises à part)</span>
                    </div>
                </a>
            </div>
            <p class="stats-note" style="margin: -1rem 0 1.5rem;">Les chiffres, étapes et intérêts ne comptent que les personnes : vos visites et les robots sont toujours mis à part.</p>

            <nav class="vue-tabs" aria-label="Affichage">
                <?php foreach ($vues as $cle => $label): ?>
                    <a href="<?= e(lien(['vue' => $cle, 'type' => null])) ?>" class="<?= $cle === $vue ? 'active' : '' ?>"<?= $cle === $vue ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                <?php endforeach; ?>
            </nav>

<?php if ($vue === 'diagnostic'): ?>
            <div class="card">
                <h2>Constats</h2>
                <p class="trend-sub">Repérés automatiquement sur les <?= nb($totalH) ?> visites de personnes de la période. Les constats ne portent que sur les pages et provenances qui ont assez de visites pour être fiables.</p>
                <?php if (!$constats): ?><p class="empty-state">Rien de marquant pour l'instant : il faut quelques dizaines de visites pour tirer des conclusions.</p><?php else: ?>
                <ul class="constats">
                    <?php foreach ($constats as [$signe, $texte]): ?>
                        <li class="constat constat-<?= $signe === '!' ? 'ko' : ($signe === '✓' ? 'ok' : 'neutre') ?>"><span><?= $signe ?></span><?= e($texte) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>

            <?php
            $tableSegments = function (string $titre, string $col, array $lignes, string $note = '') use ($pct) { ?>
                <div class="card">
                    <h2><?= e($titre) ?></h2>
                    <?php if (!$lignes): ?><p class="empty-state">Pas encore de données.</p><?php else: ?>
                    <div class="articles-table-wrap">
                    <table class="data-table">
                        <thead><tr><th><?= e($col) ?></th><th class="num">Visites</th><th class="num">Repartent aussitôt</th><th class="num">Pages / visite</th><th class="num">Cliquent pour contacter</th><th class="num">Demandes</th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($lignes, 0, 25, true) as $cle => $l): ?>
                            <tr>
                                <td><?= e((string) $cle) ?></td>
                                <td class="num"><?= nb($l['n']) ?></td>
                                <td class="num<?= $l['n'] >= 5 && $pct($l['rebond'], $l['n']) >= 70 ? ' cellule-ko' : '' ?>"><?= $pct($l['rebond'], $l['n']) ?> %</td>
                                <td class="num"><?= number_format($l['pages'], 1, ',', ' ') ?></td>
                                <td class="num<?= $l['contact'] ? ' cellule-ok' : '' ?>"><?= $l['contact'] ? nb($l['contact']) . ' (' . $pct($l['contact'], $l['n']) . ' %)' : '-' ?></td>
                                <td class="num<?= $l['demandes'] ? ' cellule-ok' : '' ?>"><?= $l['demandes'] ? nb($l['demandes']) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                    <?php if ($note): ?><p class="stats-note"><?= e($note) ?></p><?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php };
            $tableSegments('Pages d\'arrivée : lesquelles font contacter', 'Page d\'arrivée', $parEntree, '« Repartent aussitôt » : une seule page vue, aucun clic, moins de 30 secondes.');
            $tableSegments('Provenances : d\'où viennent les bons visiteurs', 'Provenance', $parSource, 'Pour suivre un flyer, un e-mail ou une publication, ajoutez ?utm_source=nom à la fin du lien (ex. pertec.fr/?utm_source=flyer).');
            $tableSegments('Appareils', 'Appareil', $parAppareil);
            ?>

            <div class="card">
                <h2>Outils gratuits et actions</h2>
                <?php if (!$actionsOutils): ?><p class="empty-state">Aucune action enregistrée sur la période.</p><?php else: ?>
                <div class="articles-table-wrap">
                <table class="data-table">
                    <thead><tr><th>Action</th><th class="num">Fois</th><th class="num">Visites</th><th>Détails les plus fréquents</th></tr></thead>
                    <tbody>
                    <?php foreach ($actionsOutils as $nom => $a): arsort($a['details']); ?>
                        <tr>
                            <td><?= e($nom) ?><span class="clic-pages"><?= e(implode(', ', array_slice(array_keys($a['pages']), 0, 3))) ?></span></td>
                            <td class="num"><?= nb($a['n']) ?></td>
                            <td class="num"><?= nb($a['visites']) ?></td>
                            <td><?= e(implode(' · ', array_map(fn($d, $n) => $d . ' (' . $n . ')', array_slice(array_keys($a['details']), 0, 3), array_slice($a['details'], 0, 3)))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2>Ce qui ne marche pas</h2>
                <h3>Erreurs rencontrées par les visiteurs</h3>
                <?php if (!$erreursJs): ?><p class="empty-state">Aucune erreur JavaScript remontée. ✓</p><?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Erreur</th><th>Pages · navigateurs</th><th class="num">Fois</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($erreursJs, 0, 20) as $er): ?>
                        <tr><td><?= e($er['x']) ?><span class="clic-pages"><?= e($er['y']) ?></span></td><td><?= e(implode(', ', array_slice(array_keys($er['pages']), 0, 3))) ?><span class="clic-pages"><?= e(implode(', ', array_slice(array_keys($er['navigateurs']), 0, 3))) ?></span></td><td class="num"><?= nb($er['n']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>

                <h3>Clics répétés sans effet</h3>
                <?php if (!$rages): ?><p class="empty-state">Aucun clic répété détecté. ✓</p><?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Élément cliqué plusieurs fois de suite</th><th>Page</th><th class="num">Fois</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($rages, 0, 20) as $r): ?>
                        <tr><td><?= e($r['x']) ?></td><td><?= e($r['page']) ?></td><td class="num"><?= nb($r['n']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>

                <h3>Temps de chargement</h3>
                <?php if (!$lentes): ?><p class="empty-state">Pas encore assez de mesures (3 par page minimum).</p><?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Page</th><th class="num">Chargement (médiane)</th><th class="num">Mesures</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($lentes, 0, 15, true) as $u => $l): ?>
                        <tr><td><?= e($u) ?></td><td class="num<?= $l['ms'] > 3000 ? ' cellule-ko' : ($l['ms'] < 1500 ? ' cellule-ok' : '') ?>"><?= number_format($l['ms'] / 1000, 1, ',', ' ') ?> s</td><td class="num"><?= nb($l['n']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>

                <h3>Où ils décrochent</h3>
                <p class="trend-sub">Pour les visites terminées sans demande : la dernière page vue, et le dernier titre de section atteint avant de partir.</p>
                <?php if (!$decrochages): ?><p class="empty-state">Pas encore de données.</p><?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Dernière page</th><th>Dernière section lue</th><th class="num">Visites</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($decrochages, 0, 12, true) as $u => $secs): $premiere = array_key_first($secs); ?>
                        <tr><td><?= e($u) ?></td><td><?= e($premiere) ?><?php if (count($secs) > 1): ?><span class="clic-pages">puis <?= e(implode(', ', array_slice(array_keys($secs), 1, 2))) ?></span><?php endif; ?></td><td class="num"><?= nb(array_sum($secs)) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

<?php elseif ($vue === 'parcours'): ?>
            <div class="card">
                <div class="trend-head">
                    <div>
                        <h2><?= ['humain' => 'Parcours des visiteurs', 'suspect' => 'Visites suspectes', 'admin' => 'Mes visites'][$filtre] ?></h2>
                        <p class="trend-sub">
                            <?= ['humain' => 'Une ligne par visite, la plus récente en haut. Cliquez pour voir les pages et les clics dans l\'ordre.', 'suspect' => 'Navigateurs qui se font passer pour des personnes : à vérifier, mais très probablement des robots.', 'admin' => 'Vos propres passages sur le site, reconnus par votre appareil ou votre adresse IP. Ils ne comptent dans aucun chiffre.'][$filtre] ?>
                        </p>
                    </div>
                    <div class="periode-switch">
                        <a href="<?= e(lien(['type' => null])) ?>" class="btn btn-small <?= $filtre === 'humain' ? 'btn-primary' : 'btn-secondary' ?>">Personnes (<?= count($humains) ?>)</a>
                        <a href="<?= e(lien(['type' => 'suspect'])) ?>" class="btn btn-small <?= $filtre === 'suspect' ? 'btn-primary' : 'btn-secondary' ?>">Suspects (<?= count($parType['suspect']) ?>)</a>
                        <a href="<?= e(lien(['type' => 'admin'])) ?>" class="btn btn-small <?= $filtre === 'admin' ? 'btn-primary' : 'btn-secondary' ?>">Mes visites (<?= count($parType['admin']) ?>)</a>
                    </div>
                </div>

                <form method="get" class="filtres-parcours">
                    <input type="hidden" name="jours" value="<?= $jours ?>"><input type="hidden" name="vue" value="parcours"><input type="hidden" name="type" value="<?= e($filtre) ?>">
                    <label>Provenance
                        <select name="source" onchange="this.form.submit()">
                            <option value="">Toutes</option>
                            <?php foreach ($sourcesDispo as $src): ?><option value="<?= e($src) ?>"<?= $src === $fSource ? ' selected' : '' ?>><?= e($src) ?></option><?php endforeach; ?>
                        </select>
                    </label>
                    <label>Page d'arrivée contient
                        <input type="search" name="entree" value="<?= e($fEntree) ?>" placeholder="ex. vernon, conseils">
                    </label>
                    <label class="filtre-case"><input type="checkbox" name="contact" value="1"<?= $fContact ? ' checked' : '' ?> onchange="this.form.submit()"> A cliqué pour contacter</label>
                    <label class="filtre-case"><input type="checkbox" name="demande" value="1"<?= $fDemande ? ' checked' : '' ?> onchange="this.form.submit()"> A envoyé une demande</label>
                    <button type="submit" class="btn btn-small btn-secondary">Filtrer</button>
                    <?php if ($fSource !== '' || $fEntree !== '' || $fContact || $fDemande): ?><a href="<?= e(lien(['type' => $filtre === 'humain' ? null : $filtre])) ?>" class="btn btn-small btn-link">Effacer les filtres</a><?php endif; ?>
                    <span class="filtres-total"><?= nb(count($selection)) ?> visite<?= count($selection) > 1 ? 's' : '' ?></span>
                </form>

                <?php if ($chemins && $filtre !== 'suspect'): ?>
                <div class="chemins">
                    <h3>Chemins les plus fréquents</h3>
                    <table class="data-table">
                        <thead><tr><th>Pages vues dans l'ordre (3 premières)</th><th class="num">Visites</th><th class="num">Ont cliqué pour contacter</th><th class="num">Demandes</th></tr></thead>
                        <tbody>
                        <?php foreach ($chemins as $chemin => $c): ?>
                            <tr><td class="chemin"><?= e($chemin) ?></td><td class="num"><?= nb($c['n']) ?></td><td class="num"><?= $c['contact'] ? nb($c['contact']) . ' (' . round($c['contact'] / $c['n'] * 100) . ' %)' : '-' ?></td><td class="num"><?= $c['demande'] ? nb($c['demande']) : '-' ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <?php if (!$liste): ?>
                    <p class="empty-state">Aucune visite sur cette période pour le moment.</p>
                <?php endif; ?>

                <div class="parcours-liste">
                <?php foreach ($liste as $v):
                    $nbClics = array_sum(array_map(fn($p) => count($p['clics']), $v['pages']));
                ?>
                    <details class="parcours">
                        <summary>
                            <span class="parcours-heure"><?= quand($v['debut'], $jours) ?></span>
                            <span class="parcours-source"><?= e($v['source'] ?? 'Navigation interne') ?></span>
                            <span class="parcours-entree"><?= e($v['pages'][0]['u']) ?></span>
                            <span class="parcours-chiffres"><?= count($v['pages']) ?> page<?= count($v['pages']) > 1 ? 's' : '' ?> · <?= duree(duree_visite($v)) ?><?= $nbClics ? ' · ' . $nbClics . ' clic' . ($nbClics > 1 ? 's' : '') : '' ?></span>
                            <span class="parcours-appareil"><?= e($v['appareil']) ?> · <?= e($v['navigateur']) ?></span>
                            <?php foreach ($v['conversions'] as $c): ?>
                                <span class="status status-live"><?= $c === 'devis' ? 'Demande de devis' : 'Estimation envoyée' ?></span>
                            <?php endforeach; ?>
                            <?php foreach ($v['raisons'] as $r): ?>
                                <span class="status status-scheduled"><?= e($r) ?></span>
                            <?php endforeach; ?>
                        </summary>
                        <ol class="parcours-etapes">
                            <?php foreach ($v['pages'] as $p): ?>
                            <li>
                                <div class="etape-page">
                                    <span class="etape-heure"><?= date('H:i:s', $p['t']) ?></span>
                                    <a href="<?= e($p['u']) ?>" target="_blank" rel="noopener"><?= e($p['u']) ?></a>
                                    <?php if ($p['s'] !== 200): ?><span class="status status-scheduled"><?= (int) $p['s'] ?></span><?php endif; ?>
                                    <span class="etape-mesures">
                                        <?= $p['du'] !== null ? duree($p['du']) : '' ?>
                                        <?php if ($p['sc'] !== null): ?>
                                            <span class="etape-scroll" title="Défilement maximal"><span style="width: <?= (int) $p['sc'] ?>%"></span></span> <?= (int) $p['sc'] ?> %
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <?php foreach ($p['saisies'] as $sa): ?>
                                    <div class="etape-clic etape-saisie">✎ <?= date('H:i:s', $sa['t']) ?> <?= suivi_saisie_contact($sa['x']) ? 'commence à remplir le formulaire de contact' : 'remplit le formulaire « ' . e($sa['x']) . ' »' ?></div>
                                <?php endforeach; ?>
                                <?php foreach ($p['clics'] as $c): ?>
                                    <div class="etape-clic">↳ <?= date('H:i:s', $c['t']) ?> clic sur « <?= e($c['x'] ?: '(sans texte)') ?> »<?= $c['h'] !== '' ? ' → ' . e(destination($c['h'])) : '' ?></div>
                                <?php endforeach; ?>
                                <?php foreach ($p['actions'] ?? [] as $a): ?>
                                    <div class="etape-clic etape-action">⚙ <?= date('H:i:s', $a['t']) ?> <?= e($a['x']) ?><?= $a['y'] !== '' ? ' · ' . e($a['y']) : '' ?></div>
                                <?php endforeach; ?>
                                <?php foreach ($p['rages'] ?? [] as $r): ?>
                                    <div class="etape-clic etape-ko">⚠ <?= date('H:i:s', $r['t']) ?> clique plusieurs fois sur « <?= e($r['x']) ?> » sans effet</div>
                                <?php endforeach; ?>
                                <?php foreach ($p['erreurs'] ?? [] as $er): ?>
                                    <div class="etape-clic etape-ko">⚠ <?= date('H:i:s', $er['t']) ?> erreur : <?= e($er['x']) ?> (<?= e($er['y']) ?>)</div>
                                <?php endforeach; ?>
                                <?php if (!empty($p['se'])): ?>
                                    <div class="etape-clic etape-section">Dernière section lue : « <?= e($p['se']) ?> »<?= !empty($p['ch']) ? ' · chargée en ' . number_format($p['ch'] / 1000, 1, ',', ' ') . ' s' : '' ?></div>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; ?>
                        </ol>
                        <?php if ($filtre === 'suspect'): ?>
                            <p class="parcours-ua"><?= e($v['ua'] ?: '(navigateur non indiqué)') ?></p>
                        <?php endif; ?>
                    </details>
                <?php endforeach; ?>
                </div>
            </div>

<?php elseif ($vue === 'entonnoirs'): ?>
            <div class="card">
                <p class="trend-sub entonnoir-intro"><?= nb(count($humains)) ?> visite(s) de personnes sur la période. Chaque étape ne compte que les visites qui ont franchi toutes les précédentes ; le pourcentage rouge, c'est la part perdue depuis l'étape d'avant.</p>
                <?php foreach ($entonnoirs as $nom => $etapes):
                    $premier = max(1, reset($etapes));
                    $avant = null;
                ?>
                    <h2 class="entonnoir-titre"><?= e($nom) ?></h2>
                    <div class="entonnoir">
                    <?php foreach ($etapes as $etape => $n):
                        $perte = $avant ? round(($avant - $n) / $avant * 100) : 0;
                    ?>
                        <div class="entonnoir-etape">
                            <div class="entonnoir-ligne">
                                <span><?= e($etape) ?></span>
                                <span><strong><?= nb($n) ?></strong><?php if ($avant !== null && $perte > 0): ?> <span class="entonnoir-perte">−<?= $perte ?> %</span><?php endif; ?></span>
                            </div>
                            <div class="entonnoir-barre"><span style="width: <?= round($n / $premier * 100, 1) ?>%"></span></div>
                        </div>
                    <?php $avant = $n; endforeach; ?>
                    </div>
                    <?php if ($nom === 'Demande de devis' && $medianeSaisie !== null): ?>
                        <p class="stats-note">Temps pour remplir le formulaire de contact (médiane, <?= count($tempsSaisie) ?> demande(s)) : <strong><?= duree($medianeSaisie) ?></strong></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

<?php elseif ($vue === 'interets'): ?>
                <div class="card">
                    <h2>Pages consultées</h2>
                    <?php if (!$pagesStats): ?><p class="empty-state">Pas encore de données.</p><?php else: ?>
                    <div class="articles-table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Page</th><th class="num">Vues</th><th class="num">Temps moyen</th><th class="num">Défilement</th><th class="num">Lue en entier</th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($pagesStats, 0, 40, true) as $page => $s): ?>
                            <tr>
                                <td><?= e($page) ?></td>
                                <td class="num"><?= nb($s['vues']) ?></td>
                                <td class="num"><?= !empty($s['mesures']) ? duree((int) round($s['duree'] / $s['mesures'])) : '-' ?></td>
                                <td class="num"><?= !empty($s['nbScroll']) ? round($s['scroll'] / $s['nbScroll']) . ' %' : '-' ?></td>
                                <td class="num"><?= !empty($s['nbScroll']) ? round($s['lus'] / $s['nbScroll'] * 100) . ' %' : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card">
                    <h2>Ce sur quoi ils cliquent</h2>
                    <?php if (!$clics): ?><p class="empty-state">Pas encore de clic enregistré.</p><?php else: ?>
                    <div class="articles-table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Élément cliqué</th><th>Vers</th><th class="num">Clics</th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($clics, 0, 40) as $c): ?>
                            <tr>
                                <td><?= e($c['x'] ?: '(sans texte)') ?><span class="clic-pages"><?= e(implode(', ', array_slice(array_keys($c['pages']), 0, 3))) ?></span></td>
                                <td><?= e(destination($c['h'])) ?></td>
                                <td class="num"><?= nb($c['n']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                    <?php endif; ?>
                </div>

            <div class="stats-columns">
                <div class="card">
                    <h2>Pages d'arrivée</h2>
                    <table class="data-table">
                        <?php foreach (array_slice($entrees, 0, 10, true) as $page => $n): ?>
                            <tr><td><?= e($page) ?></td><td class="num"><?= nb($n) ?></td></tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <div class="card">
                    <h2>Pages de départ</h2>
                    <table class="data-table">
                        <?php foreach (array_slice($sorties, 0, 10, true) as $page => $n): ?>
                            <tr><td><?= e($page) ?></td><td class="num"><?= nb($n) ?></td></tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
            <p class="stats-note">« Lue en entier » : visites qui ont fait défiler la page jusqu'à au moins 90 %. Une page de départ souvent quittée sans clic mérite un appel à l'action plus visible.</p>

<?php else: ?>
                <div class="card">
                    <h2>Robots connus</h2>
                    <?php if (!$robots): ?><p class="empty-state">Aucun robot sur cette période.</p><?php else: ?>
                    <div class="robot-categories">
                        <?php foreach ($categories as $cat => $n): ?>
                            <span class="badge-info"><?= e($cat) ?> : <?= nb($n) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="articles-table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Robot</th><th>Catégorie</th><th class="num">Requêtes</th><th class="num">Pages</th><th>Dernier passage</th></tr></thead>
                        <tbody>
                        <?php foreach ($robots as $nom => $r): ?>
                            <tr>
                                <td><strong><?= e($nom) ?></strong></td>
                                <td><?= e($r['categorie']) ?></td>
                                <td class="num"><?= nb($r['requetes']) ?></td>
                                <td class="num"><?= nb(count($r['pages'])) ?></td>
                                <td class="nowrap"><?= quand($r['derniere'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                    <?php endif; ?>
                </div>

            <div class="stats-columns">
                <div class="card">
                    <h2>Adresses visées par les scanners</h2>
                    <?php if (!$scans): ?><p class="empty-state">Rien de suspect.</p><?php else: ?>
                    <table class="data-table">
                        <thead><tr><th>Adresse demandée</th><th class="num">Fois</th></tr></thead>
                        <tbody>
                        <?php foreach (array_slice($scans, 0, 20, true) as $u => $n): ?>
                            <tr><td><code><?= e($u) ?></code></td><td class="num"><?= nb($n) ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="stats-note">Des programmes testent des adresses de WordPress ou de fichiers sensibles qui n'existent pas sur votre site : c'est courant et sans danger ici, ils reçoivent une page 404.</p>
                    <?php endif; ?>
                </div>

            <div class="card">
                <h2>Pages ou fichiers introuvables</h2>
                <?php if (!$introuvables): ?><p class="empty-state">Aucun lien cassé repéré.</p><?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Adresse demandée</th><th class="num">Fois</th><th class="num">Dont personnes</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($introuvables, 0, 20, true) as $u => $i): ?>
                        <tr><td><code><?= e($u) ?></code></td><td class="num"><?= nb($i['n']) ?></td><td class="num"><?= nb($i['personnes']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="stats-note">Une adresse demandée par des personnes est probablement un lien ou une image cassée sur le site, ou un ancien lien encore présent ailleurs : à corriger ou à rediriger.</p>
                <?php endif; ?>
            </div>
            </div>

            <div class="card">
                <h2>Visites suspectes</h2>
                <?php if (!$suspects): ?><p class="empty-state">Aucune visite suspecte.</p><?php else: ?>
                <div class="articles-table-wrap">
                <table class="data-table articles-table">
                    <thead><tr><th>Quand</th><th>Pourquoi</th><th class="num">Pages</th><th>Navigateur annoncé</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($suspects, 0, 100) as $v): ?>
                        <tr>
                            <td class="nowrap"><?= quand($v['debut'], $jours) ?></td>
                            <td><?php foreach ($v['raisons'] as $r): ?><span class="status status-scheduled"><?= e($r) ?></span> <?php endforeach; ?>
                                <span class="clic-pages"><?= e(implode(', ', array_slice(array_unique(array_column($v['pages'], 'u')), 0, 4))) ?></span></td>
                            <td class="num"><?= count($v['pages']) ?></td>
                            <td class="ua-cell"><?= e($v['ua'] ?: '(non indiqué)') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>
<?php endif; ?>

            <div class="card" id="vos-visites">
                <h2>Vos visites</h2>
                <p class="trend-sub" style="margin-bottom: 1rem;">Pour que vos passages sur le site ne faussent pas les chiffres, ils sont reconnus et mis à part (filtre « Mes visites »). Un appareil est reconnu dès que vous vous connectez à l'admin depuis lui ; une adresse IP enregistrée reconnaît tous les appareils de cet endroit, par exemple votre téléphone sur le Wi-Fi de la maison.</p>
                <div class="vos-visites">
                    <form method="post">
                        <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton_admin']) ?>">
                        <p><strong>Cet appareil</strong> : <?= $appareilMarque ? '<span class="status status-live">reconnu comme le vôtre</span>' : '<span class="status status-scheduled">non reconnu</span>' ?></p>
                        <button type="submit" name="action" value="<?= $appareilMarque ? 'appareil_non' : 'appareil_oui' ?>" class="btn btn-small btn-secondary"><?= $appareilMarque ? 'Ne plus le reconnaître' : 'Le reconnaître comme le mien' ?></button>
                    </form>
                    <form method="post">
                        <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton_admin']) ?>">
                        <p><strong>Votre adresse IP actuelle</strong> : <code><?= e($ipActuelle) ?></code> <?= in_array($ipActuelle, $ipsAdmin, true) ? '<span class="status status-live">enregistrée</span>' : '' ?></p>
                        <?php if (!in_array($ipActuelle, $ipsAdmin, true)): ?><button type="submit" name="action" value="ip_ajouter" class="btn btn-small btn-secondary">Enregistrer cette adresse comme la mienne</button><?php endif; ?>
                    </form>
                    <?php if ($ipsAdmin): ?>
                    <div>
                        <p><strong>Adresses enregistrées</strong></p>
                        <?php foreach ($ipsAdmin as $ip): ?>
                        <form method="post" class="ip-ligne">
                            <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton_admin']) ?>"><input type="hidden" name="ip" value="<?= e($ip) ?>">
                            <code><?= e($ip) ?></code> <button type="submit" name="action" value="ip_retirer" class="btn btn-small btn-link">Retirer</button>
                        </form>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <p class="stats-note">Une box internet change parfois d'adresse : si vos visites réapparaissent parmi les personnes, enregistrez la nouvelle adresse.</p>
            </div>

            <p class="stats-note">Sans cookie de mesure et sans adresse IP de visiteur enregistrée : une visite est reconnue le temps d'une journée par une empreinte chiffrée qui change chaque jour. Les visiteurs qui ont activé « Ne pas me suivre » ne sont pas suivis. Vos propres visites sont mises à part (seules vos adresses IP, si vous les enregistrez, sont conservées). Journal conservé <?= SUIVI_JOURS_CONSERVES ?> jours.</p>
        </main>
    </div>
</body>
</html>
