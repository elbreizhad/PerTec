<?php
/**
 * Prospection › Recherche automatique de prospects dans un rayon autour d'Évreux.
 *
 * 1. L'annuaire public des entreprises (recherche-entreprises.api.gouv.fr) donne les entreprises
 *    en activité par code NAF et département, avec la position du siège : on garde celles du rayon.
 * 2. Pour chacune, on cherche le site et l'e-mail (prospection_analyser) : site absent ou ancien,
 *    e-mail trouvé sur le site = prospect à proposer.
 * 3. Les prospects retenus sont ajoutés au pipeline d'un clic.
 *
 * Le travail est découpé en petites étapes (quelques requêtes chacune) appelées l'une après
 * l'autre par la page, pour ne jamais dépasser le temps d'exécution du serveur.
 */
require_once __DIR__ . '/prospection.php';

const CHASSE_ORIGINE = [49.0241, 1.1508]; // Évreux

/** Départements touchés par un rayon de 100 km autour d'Évreux. */
const CHASSE_DEPARTEMENTS = [
    '27' => 'Eure', '76' => 'Seine-Maritime', '78' => 'Yvelines', '28' => 'Eure-et-Loir', '95' => 'Val-d\'Oise',
    '14' => 'Calvados', '61' => 'Orne', '60' => 'Oise', '92' => 'Hauts-de-Seine', '75' => 'Paris',
    '91' => 'Essonne', '93' => 'Seine-Saint-Denis', '94' => 'Val-de-Marne', '80' => 'Somme', '72' => 'Sarthe', '45' => 'Loiret',
];
const CHASSE_DEPARTEMENTS_DEFAUT = ['27', '76', '78', '28', '95', '14', '61', '60'];

/** Codes NAF proposés, par famille ; [code => [libellé, coché par défaut]]. */
const CHASSE_NAF = [
    'Bâtiment' => [
        '43.22A' => ['Plomberie, chauffage', true], '43.21A' => ['Électricité', true], '43.32A' => ['Menuiserie', true],
        '43.34Z' => ['Peinture, vitrerie', true], '43.31Z' => ['Plâtrerie', true], '43.33Z' => ['Carrelage, sols', true],
        '43.91B' => ['Couverture', true], '43.29A' => ['Isolation', true], '43.99C' => ['Maçonnerie', true],
        '43.32B' => ['Serrurerie, métallerie', false], '41.20A' => ['Construction de maisons', false],
    ],
    'Services' => [
        '81.30Z' => ['Paysagistes', true], '81.21Z' => ['Nettoyage de bâtiments', true], '81.22Z' => ['Autres nettoyages', false],
        '45.20A' => ['Garages', false], '96.02A' => ['Coiffure', false], '96.02B' => ['Soins de beauté', false],
        '86.90E' => ['Paramédical', false],
    ],
    'Commerce et restauration' => [
        '47.71Z' => ['Habillement', false], '47.76Z' => ['Fleuristes', false], '56.10A' => ['Restauration traditionnelle', false],
    ],
    'Sécurité' => [
        '80.10Z' => ['Sécurité privée', false], '80.20Z' => ['Alarme, vidéo', false], '80.30Z' => ['Détectives', false], '85.59A' => ['Formation d\'adultes', false],
    ],
];

function chasse_naf_libelle(string $naf): string {
    foreach (CHASSE_NAF as $codes) if (isset($codes[$naf])) return $codes[$naf][0];
    return PROSPECTION_NAF[$naf] ?? $naf;
}

function chasse_fichier(): string {
    return pertec_data_subdir('prospection') . '/chasse.json';
}

function chasse_vide(): array {
    return ['params' => null, 'debut' => 0, 'taches' => [], 'candidats' => [], 'requetes' => 0, 'erreur' => ''];
}

function chasse_charger(): array {
    $d = json_decode((string) @file_get_contents(chasse_fichier()), true);
    return is_array($d) ? $d + chasse_vide() : chasse_vide();
}

function chasse_modifier(callable $fn) {
    $h = @fopen(chasse_fichier(), 'c+');
    if (!$h) return null;
    flock($h, LOCK_EX);
    $d = json_decode((string) stream_get_contents($h), true);
    $d = is_array($d) ? $d + chasse_vide() : chasse_vide();
    $r = $fn($d);
    $json = prospection_json($d);
    if ($json !== '') { ftruncate($h, 0); rewind($h); fwrite($h, $json); fflush($h); }
    flock($h, LOCK_UN);
    fclose($h);
    return $r;
}

/** Distance à vol d'oiseau depuis Évreux, en km. */
function chasse_km(float $lat, float $lon): int {
    [$la, $lo] = CHASSE_ORIGINE;
    $r = M_PI / 180;
    $a = sin(($lat - $la) * $r / 2) ** 2 + cos($la * $r) * cos($lat * $r) * sin(($lon - $lo) * $r / 2) ** 2;
    return (int) round(6371 * 2 * asin(min(1, sqrt($a))));
}

/** Démarre une nouvelle recherche (remplace la précédente). */
function chasse_lancer(array $nafs, array $deps, int $rayon, bool $employeurs, int $ans): void {
    $nafs = array_values(array_filter($nafs, fn($n) => chasse_naf_libelle($n) !== $n));
    $deps = array_values(array_intersect($deps, array_keys(CHASSE_DEPARTEMENTS)));
    chasse_modifier(function (array &$d) use ($nafs, $deps, $rayon, $employeurs, $ans) {
        $d = chasse_vide();
        $d['params'] = ['naf' => $nafs, 'dep' => $deps, 'rayon' => max(5, min(200, $rayon)), 'employeurs' => $employeurs, 'ans' => max(0, min(30, $ans))];
        $d['debut'] = time();
        foreach ($deps as $dep) foreach ($nafs as $naf) $d['taches'][] = ['naf' => $naf, 'dep' => $dep, 'page' => 1, 'pages' => null];
    });
}

/** Une page de l'annuaire (25 entreprises). */
function chasse_api(string $naf, string $dep, int $page, bool $employeurs): ?array {
    $params = ['activite_principale' => $naf, 'departement' => $dep, 'etat_administratif' => 'A', 'per_page' => 25, 'page' => $page];
    // Tranches INSEE : 01 = 1 ou 2 salariés … 53 = 10 000 et plus
    if ($employeurs) $params['tranche_effectif_salarie'] = '01,02,03,11,12,21,22';
    $url = 'https://recherche-entreprises.api.gouv.fr/search?' . http_build_query($params);
    if (($mock = getenv('PERTEC_CHASSE_MOCK')) !== false && $mock !== '') {
        $brut = @file_get_contents($mock . '/' . $naf . '-' . $dep . '-' . $page . '.json');
        if ($brut === false) $brut = '{"results":[],"total_pages":1}';
    } else {
        $ctx = stream_context_create(['http' => ['timeout' => 12, 'ignore_errors' => true, 'header' => "Accept: application/json\r\nUser-Agent: Pertec-admin\r\n"]]);
        $brut = @file_get_contents($url, false, $ctx);
    }
    $json = $brut === false ? null : json_decode($brut, true);
    return is_array($json) && isset($json['results']) ? $json : null;
}

/** Fiche candidate à partir d'un résultat de l'annuaire, ou null si hors critères. */
function chasse_candidat(array $r, array $params): ?array {
    $s = $r['siege'] ?? [];
    if (!isset($s['latitude'], $s['longitude']) || $s['latitude'] === '' || $s['longitude'] === null) return null;
    if (in_array($r['categorie_entreprise'] ?? '', ['GE', 'ETI'], true)) return null;
    $km = chasse_km((float) $s['latitude'], (float) $s['longitude']);
    if ($km > $params['rayon']) return null;
    $creation = (string) ($r['date_creation'] ?? '');
    if ($params['ans'] && $creation !== '' && $creation > date('Y-m-d', strtotime('-' . $params['ans'] . ' years'))) return null;
    $nom = trim((string) ($r['nom_complet'] ?? $r['nom_raison_sociale'] ?? ''));
    if ($nom === '') return null;
    if ($nom === mb_strtoupper($nom, 'UTF-8')) $nom = mb_convert_case(mb_strtolower($nom, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    return [
        'siren' => (string) ($r['siren'] ?? ''), 'nom' => mb_substr($nom, 0, 120),
        'enseigne' => mb_substr((string) (($s['liste_enseignes'] ?? [])[0] ?? $s['nom_commercial'] ?? ''), 0, 80),
        'commune' => mb_convert_case((string) ($s['libelle_commune'] ?? ''), MB_CASE_TITLE, 'UTF-8'), 'cp' => (string) ($s['code_postal'] ?? ''),
        'adresse' => mb_substr((string) ($s['adresse'] ?? ''), 0, 160), 'km' => $km,
        'naf' => (string) ($r['activite_principale'] ?? ''), 'creation' => $creation,
        'effectif' => prospection_effectif((string) ($r['tranche_effectif_salarie'] ?? '')),
        'statut' => 'a_analyser',
    ];
}

/**
 * Domaine qui reçoit des e-mails mais n'a pas de site : l'entreprise a une adresse à son nom.
 * On propose contact@ ce domaine, signalé comme deviné (à vérifier avant d'écrire).
 */
function chasse_domaine_mail(array $p): string {
    if (getenv('PERTEC_CHASSE_MOCK')) return '';
    foreach (prospection_domaines_probables($p) as $dom) {
        if (checkdnsrr($dom, 'MX')) {
            // Le nom de domaine générique peut appartenir à une autre entreprise : on ne garde que les noms longs
            if (strlen(explode('.', $dom)[0]) >= 8) return $dom;
        }
    }
    return '';
}

/** Analyse d'un candidat : site, état, e-mails. */
function chasse_analyser(array $c): array {
    $a = prospection_analyser($c + ['site_url' => '']);
    $c['analyse'] = $a;
    $c['site_url'] = $a['url'];
    $c['site'] = $a['etat'] ?: 'inconnu';
    $c['email'] = $a['emails'][0] ?? '';
    $c['email_devine'] = false;
    if ($c['email'] === '' && $c['site'] === 'aucun' && ($dom = chasse_domaine_mail($c)) !== '') {
        $c['email'] = 'contact@' . $dom;
        $c['email_devine'] = true;
        $c['analyse']['constats'][] = 'Le domaine ' . $dom . ' reçoit des e-mails mais n\'a pas de site : adresse contact@ devinée, à vérifier.';
    }
    $c['statut'] = ($c['email'] !== '' && in_array($c['site'], ['aucun', 'vieux'], true)) ? 'cible' : 'ecarte';
    $c['analyse_t'] = time();
    return $c;
}

/**
 * Une étape : d'abord la lecture de l'annuaire (3 pages), puis l'analyse des sites
 * (2 entreprises, les plus proches d'abord). Renvoie l'avancement.
 */
function chasse_etape(): array {
    @set_time_limit(150);
    $d = chasse_charger();
    if (!$d['params']) return chasse_avancement($d);

    if (array_filter($d['taches'], fn($t) => $t['pages'] === null || $t['page'] <= $t['pages'])) {
        $pris = array_flip(array_filter(array_column(prospection_charger()['prospects'], 'siren')));
        $faites = 0;
        foreach ($d['taches'] as $i => $t) {
            if ($faites >= 3) break;
            if ($t['pages'] !== null && $t['page'] > $t['pages']) continue;
            $json = chasse_api($t['naf'], $t['dep'], $t['page'], $d['params']['employeurs']);
            $faites++;
            if ($json === null) {
                return chasse_modifier(function (array &$x) {
                    $x['erreur'] = 'L\'annuaire des entreprises ne répond pas pour le moment : relancez dans quelques minutes.';
                    return chasse_avancement($x);
                });
            }
            $nouveaux = [];
            foreach ($json['results'] as $r) {
                $c = chasse_candidat($r, $d['params']);
                if ($c && $c['siren'] !== '' && !isset($pris[$c['siren']])) $nouveaux[$c['siren']] = $c;
            }
            // L'annuaire ne sert pas plus de 10 000 résultats (400 pages) par recherche
            $pages = min(400, max(1, (int) ($json['total_pages'] ?? 1)));
            chasse_modifier(function (array &$x) use ($i, $pages, $nouveaux) {
                if (!isset($x['taches'][$i])) return;
                $x['taches'][$i]['pages'] = $pages;
                $x['taches'][$i]['page']++;
                $x['requetes']++;
                $x['erreur'] = '';
                foreach ($nouveaux as $s => $c) $x['candidats'][$s] ??= $c;
            });
            usleep(200000); // l'annuaire limite à 7 requêtes par seconde
        }
        return chasse_avancement(chasse_charger());
    }

    $file = array_filter($d['candidats'], fn($c) => $c['statut'] === 'a_analyser');
    uasort($file, fn($a, $b) => $a['km'] <=> $b['km']);
    $resultats = [];
    foreach (array_slice($file, 0, 2, true) as $s => $c) $resultats[$s] = chasse_analyser($c);
    return chasse_modifier(function (array &$x) use ($resultats) {
        foreach ($resultats as $s => $c) if (isset($x['candidats'][$s])) $x['candidats'][$s] = $c;
        return chasse_avancement($x);
    });
}

function chasse_avancement(array $d): array {
    $taches = $d['taches'];
    $lues = 0; $total = 0; $connues = 0;
    foreach ($taches as $t) {
        if ($t['pages'] === null) continue;
        $connues++;
        $total += $t['pages'];
        $lues += min($t['pages'], $t['page'] - 1);
    }
    // Estimation des pages restantes pour les recherches pas encore commencées
    $estime = $connues ? (int) round($total / $connues * (count($taches) - $connues)) : count($taches);
    $statuts = array_count_values(array_column($d['candidats'], 'statut'));
    $annuaireFini = $taches && $connues === count($taches) && $lues >= $total;
    return [
        'lancee' => (bool) $d['params'],
        'annuaire' => ['lues' => $lues, 'total' => $total + $estime, 'fini' => $annuaireFini],
        'candidats' => count($d['candidats']),
        'a_analyser' => $statuts['a_analyser'] ?? 0,
        'cibles' => $statuts['cible'] ?? 0,
        'ecartes' => $statuts['ecarte'] ?? 0,
        'ajoutes' => $statuts['ajoute'] ?? 0,
        'fini' => $annuaireFini && empty($statuts['a_analyser']),
        'erreur' => $d['erreur'],
    ];
}

/** Ajoute au pipeline les candidats choisis (sirens). */
function chasse_ajouter(array $sirens): int {
    $sirens = array_flip(array_filter(array_map(fn($s) => preg_replace('/\D/', '', (string) $s), $sirens)));
    $choisis = array_filter(chasse_charger()['candidats'], fn($c) => isset($sirens[$c['siren']]) && $c['statut'] === 'cible');
    if (!$choisis) return 0;
    $ajoutes = prospection_modifier(function (array &$d) use ($choisis) {
        $pris = array_flip(array_filter(array_column($d['prospects'], 'siren')));
        $n = [];
        foreach ($choisis as $c) {
            if (isset($pris[$c['siren']])) continue;
            $notes = $c['email_devine'] ? 'E-mail deviné (contact@ du domaine de l\'entreprise, sans site) : à vérifier avant d\'écrire.' : '';
            $f = prospection_fiche([
                'siren' => $c['siren'], 'nom' => $c['nom'], 'enseigne' => $c['enseigne'], 'adresse' => $c['adresse'],
                'commune' => $c['commune'], 'cp' => $c['cp'], 'km' => $c['km'], 'naf' => $c['naf'], 'metier' => chasse_naf_libelle($c['naf']),
                'creation' => $c['creation'], 'effectif' => $c['effectif'], 'email' => $c['email'],
                'site_url' => $c['site_url'], 'site' => $c['site'], 'notes' => $notes,
            ], $d['prospects']);
            $f['analyse'] = $c['analyse'];
            $f['historique'][] = ['t' => time(), 'x' => 'Ajouté par la recherche automatique (' . $c['km'] . ' km, site ' . (PROSPECTION_SITES[$c['site']] ?? $c['site']) . ')'];
            $d['prospects'][] = $f;
            $n[] = $c['siren'];
        }
        return $n;
    }) ?? [];
    $fait = array_flip($ajoutes);
    chasse_modifier(function (array &$x) use ($fait) {
        foreach ($x['candidats'] as $s => &$c) if (isset($fait[$s])) $c['statut'] = 'ajoute';
    });
    return count($ajoutes);
}
