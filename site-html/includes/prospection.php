<?php
/**
 * Prospection - Pertec.fr
 *
 * Fiches prospects (entreprises), étapes de suivi, e-mails envoyés depuis l'admin,
 * ouvertures (image de suivi) et clics (lien personnel ?r=code vers pertec.fr).
 *
 * Données : pertec-data/prospection/prospects.json (hors du dossier public).
 * Les clics sont retrouvés dans le journal des visites (includes/suivi.php) :
 * seules les visites classées « humain » comptent (JavaScript exécuté, pas de robot),
 * ce qui écarte les antivirus de messagerie qui ouvrent les liens tout seuls.
 */

require_once __DIR__ . '/data.php';

const PROSPECTION_ETAPES = [
    'todo' => 'À contacter',
    'contact' => 'Contacté',
    'relance' => 'Relance',
    'devis' => 'Devis envoyé',
    'gagne' => 'Gagné',
    'perdu' => 'Perdu',
];

const PROSPECTION_SITES = [
    'inconnu' => 'à vérifier',
    'aucun' => 'aucun',
    'vieux' => 'ancien ou non mobile',
    'correct' => 'correct',
];

/** Codes NAF proposés dans la recherche (secteurs où Pertec a des références en premier). */
const PROSPECTION_NAF = [
    '80.10Z' => 'Sécurité privée',
    '80.20Z' => 'Systèmes de sécurité (alarme, vidéo, télésurveillance)',
    '80.30Z' => 'Détectives privés (recherches privées)',
    '85.59A' => 'Formation continue d\'adultes',
    '85.59B' => 'Autres enseignements',
    '43.32B' => 'Serrurerie, métallerie',
    '43.21A' => 'Électricité',
    '43.22A' => 'Plomberie',
    '43.32A' => 'Menuiserie',
    '43.34Z' => 'Peinture',
    '96.02A' => 'Coiffure',
    '96.02B' => 'Soins de beauté',
    '56.10A' => 'Restauration traditionnelle',
    '56.10C' => 'Restauration rapide',
    '86.90E' => 'Paramédical (infirmiers, kinés…)',
    '45.20A' => 'Garages',
];

/** Métiers de la sécurité (et de sa formation) : le cœur de cible de Pertec. */
const PROSPECTION_REFERENCES = ['80.10Z', '80.20Z', '80.30Z', '85.59A', '85.59B'];

/**
 * Le prospect fait-il partie des métiers de la sécurité ? Par son code NAF, par
 * le métier indiqué dans la liste importée, ou, pour les installateurs d'alarme
 * et de vidéo souvent classés en électricité ou en serrurerie, par son nom.
 */
function prospection_metier_securite(array $p): bool {
    $naf = $p['naf'] ?? '';
    if (in_array($naf, PROSPECTION_REFERENCES, true)) return true;
    $mots = '/alarm|vid[ée]o|surveillance|s[ée]curit|protection|contr[ôo]le d.acc[èe]s|d[ée]tective|investigation/iu';
    if (($p['metier'] ?? '') !== '' && preg_match($mots, $p['metier'])) return true;
    return in_array($naf, ['43.21A', '43.29B', '43.32B'], true)
        && preg_match($mots, ($p['nom'] ?? '') . ' ' . ($p['enseigne'] ?? ''));
}

/** Grandes familles de métiers, pour filtrer la liste d'un coup d'œil. */
const PROSPECTION_FAMILLES = [
    'securite' => 'Sécurité privée',
    'formation' => 'Formation sécurité',
    'installateur' => 'Installateur alarme/vidéo',
    'incendie' => 'Sécurité incendie',
    'detective' => 'Détective privé',
    'autre' => 'Autre métier',
];

function prospection_famille(array $p): string {
    $naf = $p['naf'] ?? '';
    $m = $p['metier'] ?? '';
    return match (true) {
        $naf === '80.30Z' || preg_match('/d[ée]tective|investigation/iu', $m) => 'detective',
        in_array($naf, ['85.59A', '85.59B'], true) || preg_match('/formation/iu', $m) => 'formation',
        // Société de gardiennage déclarée en 80.20Z (ex. TBS) : son nom la trahit
        $m === '' && preg_match('/s[ée]curit[ée] priv[ée]e|gardiennage/iu', $p['nom'] ?? '') => 'securite',
        (bool) preg_match('/incendie|extincteur|d[ée]senfumage/iu', $m) => 'incendie',
        $naf === '80.20Z' || preg_match('/install|alarm|vid[ée]o/iu', $m) => 'installateur',
        $naf === '80.10Z' => 'securite',
        prospection_metier_securite($p) => 'installateur',
        default => 'autre',
    };
}

function prospection_fichier(): string {
    return pertec_data_subdir('prospection') . '/prospects.json';
}

function prospection_charger(): array {
    $d = json_decode((string) @file_get_contents(prospection_fichier()), true);
    return is_array($d) ? $d + ['prospects' => [], 'synchro' => null] : ['prospects' => [], 'synchro' => null];
}

/** JSON du fichier ; un texte mal encodé est remplacé plutôt que de faire échouer l'encodage (et vider le fichier). */
function prospection_json(array $d): string {
    return (string) json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
}

function prospection_enregistrer(array $d): bool {
    $json = prospection_json($d);
    if ($json === '') return false;
    return @file_put_contents(prospection_fichier(), $json, LOCK_EX) !== false;
}

/**
 * Modifie les données sous verrou (l'image de suivi peut écrire en même temps que l'admin).
 */
function prospection_modifier(callable $fn) {
    $fichier = prospection_fichier();
    $h = @fopen($fichier, 'c+');
    if (!$h) return null;
    flock($h, LOCK_EX);
    $d = json_decode((string) stream_get_contents($h), true);
    $d = is_array($d) ? $d + ['prospects' => [], 'synchro' => null] : ['prospects' => [], 'synchro' => null];
    $resultat = $fn($d);
    $json = prospection_json($d);
    if ($json !== '') {   // jamais de fichier vidé si l'encodage échoue
        ftruncate($h, 0);
        rewind($h);
        fwrite($h, $json);
        fflush($h);
    }
    flock($h, LOCK_UN);
    fclose($h);
    return $resultat;
}

function prospection_nouveau_code(array $prospects): string {
    $pris = array_column($prospects, 'code');
    do {
        $code = 'p' . substr(str_shuffle('abcdefghijkmnpqrstuvwxyz23456789'), 0, 6);
    } while (in_array($code, $pris, true));
    return $code;
}

function prospection_code_valide(string $code): bool {
    return (bool) preg_match('/^p[a-z0-9]{6}$/', $code);
}

/** Fiche vide complétée par $champs. */
function prospection_fiche(array $champs, array $prospects): array {
    return $champs + [
        'id' => bin2hex(random_bytes(4)),
        'code' => prospection_nouveau_code($prospects),
        'siren' => '', 'nom' => '', 'enseigne' => '', 'adresse' => '', 'commune' => '', 'cp' => '', 'km' => 0, 'naf' => '', 'metier' => '', 'creation' => '', 'effectif' => '',
        'email' => '', 'telephone' => '', 'site_url' => '', 'site' => 'inconnu', 'potentiel' => '',
        'etape' => 'todo', 'action' => date('Y-m-d'), 'offre' => 'vitrine', 'notes' => '',
        'historique' => [], 'envois' => [], 'ouvertures' => [], 'clics' => [],
        'desabonne' => false, 'cree' => time(),
    ];
}

/**
 * Score de priorité sur 100 et son détail.
 */
function prospection_score(array $p): array {
    $detail = [];
    $detail['Site web'] = ['aucun' => 35, 'vieux' => 25, 'inconnu' => 10, 'correct' => 0][$p['site'] ?? 'inconnu'] ?? 0;
    $detail['Métier de la sécurité'] = prospection_metier_securite($p) ? 20 : 0;
    $cp = (string) ($p['cp'] ?? '');
    if (str_starts_with($cp, '27')) $detail['Dans l\'Eure'] = 15;
    elseif (preg_match('/^(76|14|28|78|95|61|50)/', $cp)) $detail['Département voisin'] = 5;
    if (!empty($p['potentiel'])) $detail['Potentiel (audit)'] = ['fort' => 10, 'moyen' => 0, 'faible' => -25][$p['potentiel']] ?? 0;
    $detail['Intérêt pour l\'e-mail'] = !empty($p['clics']) ? 15 : (prospection_ouvertures_reelles($p) ? 5 : 0);
    return [max(0, min(100, 15 + array_sum($detail))), $detail];
}

/**
 * Import d'une liste (JSON : tableau d'objets, ou CSV avec une ligne d'en-tête).
 * Colonnes reconnues : nom, siren, commune, cp, naf, metier, creation, email, telephone,
 * site_url, site_etat (aucun|vieux|correct), audit (liste ou texte), potentiel,
 * justification, accroche, adresse. Les doublons (même SIREN ou même nom) sont ignorés.
 */
function prospection_lire_import(string $contenu): array {
    $contenu = preg_replace('/^\xEF\xBB\xBF/', '', trim($contenu));
    $json = json_decode($contenu, true);
    if (is_array($json)) return array_values(array_filter($json, 'is_array'));
    $lignes = preg_split('/\r\n|\n|\r/', $contenu);
    if (count($lignes) < 2) return [];
    $sep = substr_count($lignes[0], ';') >= substr_count($lignes[0], ',') ? ';' : ',';
    $entetes = array_map(fn($h) => strtolower(trim($h)), str_getcsv(array_shift($lignes), $sep));
    $resultat = [];
    foreach ($lignes as $l) {
        if (trim($l) === '') continue;
        $valeurs = str_getcsv($l, $sep);
        $resultat[] = array_combine($entetes, array_pad(array_slice($valeurs, 0, count($entetes)), count($entetes), ''));
    }
    return $resultat;
}

function prospection_importer(array $lignes, bool $valider = false): array {
    $txt = fn($v, $n) => mb_substr(trim(is_array($v) ? implode(' · ', $v) : (string) $v), 0, $n);
    return prospection_modifier(function (array &$d) use ($lignes, $txt, $valider) {
        $bilan = ['ajoutes' => 0, 'mis_a_jour' => 0, 'doublons' => 0, 'ignores' => 0, 'programmes' => 0];
        foreach ($lignes as $l) {
            $nom = $txt($l['nom'] ?? '', 120);
            if ($nom === '' || in_array(strtolower((string) ($l['statut'] ?? '')), ['fermé', 'ferme', 'radié', 'radie'], true)) { $bilan['ignores']++; continue; }
            $siren = preg_replace('/\D/', '', (string) ($l['siren'] ?? ''));
            $siren = strlen($siren) === 9 ? $siren : '';
            $existant = null;
            foreach ($d['prospects'] as $i => $p) {
                if (($siren !== '' && $p['siren'] === $siren) || mb_strtolower($p['nom']) === mb_strtolower($nom)) { $existant = $i; break; }
            }
            $email = filter_var(trim((string) ($l['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
            $url = $txt($l['site_url'] ?? '', 200);
            if (!preg_match('#^(https?://)?[a-z0-9.-]+\.[a-z]{2,}#i', $url)) $url = '';
            $etat = (string) ($l['site_etat'] ?? $l['site'] ?? '');
            $audit = $l['audit'] ?? [];
            $audit = is_array($audit) ? array_map(fn($a) => $txt($a, 200), $audit) : array_filter(array_map('trim', preg_split('/\s*[|·]\s*/u', (string) $audit)));
            $metier = $txt($l['metier'] ?? $l['theme'] ?? '', 60);
            $notes = trim(implode("\n", array_filter([
                ($l['potentiel'] ?? '') !== '' ? 'Potentiel : ' . $txt($l['potentiel'], 20) . (($l['justification'] ?? '') !== '' ? ' — ' . $txt($l['justification'], 400) : '') : '',
                ($l['accroche'] ?? '') !== '' ? 'Accroche : ' . $txt($l['accroche'], 400) : '',
                ($l['email_source'] ?? '') !== '' ? 'Source e-mail : ' . $txt($l['email_source'], 200) : '',
            ])));
            $f = prospection_fiche([
                'siren' => $siren, 'nom' => $nom, 'commune' => $txt($l['commune'] ?? '', 80), 'cp' => preg_replace('/\D/', '', substr((string) ($l['cp'] ?? ''), 0, 5)),
                'km' => max(0, min(999, (int) ($l['km'] ?? $l['distance_km_evreux'] ?? 0))),
                'naf' => $txt($l['naf'] ?? '', 6), 'metier' => $metier, 'creation' => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($l['creation'] ?? '')) ? $l['creation'] : '',
                'adresse' => $txt($l['adresse'] ?? '', 160), 'email' => $email, 'telephone' => $txt($l['telephone'] ?? '', 30),
                'site_url' => $url, 'site' => array_key_exists($etat, PROSPECTION_SITES) ? $etat : ($url === '' ? 'aucun' : 'inconnu'),
                'potentiel' => in_array($l['potentiel'] ?? '', ['fort', 'moyen', 'faible'], true) ? $l['potentiel'] : '',
                'notes' => $notes,
                // E-mail déjà rédigé pour ce prospect (prérempli dans « Écrire au prospect »)
                'mail_objet' => $txt($l['mail_objet'] ?? '', 150),
                'mail_texte' => mb_substr(trim(str_replace("\r\n", "\n", (string) ($l['mail_texte'] ?? ''))), 0, 6000),
            ], $d['prospects']);
            if ($audit) $f['analyse'] = ['t' => time(), 'url' => $url, 'devine' => false, 'emails' => $email ? [$email] : [], 'etat' => $f['site'], 'constats' => array_values($audit), 'essais' => []];
            if ($existant !== null) {
                // Déjà dans le pipeline : on complète la fiche sans écraser ce qui a été saisi
                $p = &$d['prospects'][$existant];
                $avant = $p;
                foreach (['email', 'telephone', 'siren', 'commune', 'cp', 'naf', 'metier', 'adresse'] as $c) {
                    if (($p[$c] ?? '') === '' && $f[$c] !== '') $p[$c] = $f[$c];
                }
                if (empty($p['km']) && $f['km']) $p['km'] = $f['km'];
                if (($p['site_url'] ?? '') === '' && $f['site_url'] !== '') { $p['site_url'] = $f['site_url']; $p['site'] = $f['site']; }
                if (empty($p['envois'])) {
                    if ($f['potentiel'] !== '') $p['potentiel'] = $f['potentiel'];
                    if (isset($f['analyse'])) $p['analyse'] = $f['analyse'];
                    if ($f['mail_texte'] !== '') { $p['mail_objet'] = $f['mail_objet']; $p['mail_texte'] = $f['mail_texte']; }
                    if ($f['notes'] !== '') {
                        $p['notes'] = ($p['notes'] === '' || str_starts_with($p['notes'], 'Potentiel :')) ? $f['notes']
                            : (str_contains($p['notes'], $f['notes']) ? $p['notes'] : $p['notes'] . "\n\n" . $f['notes']);
                    }
                }
                if ($p != $avant) {
                    $p['historique'][] = ['t' => time(), 'x' => 'Complétée par import (liste)'];
                    $bilan['mis_a_jour']++;
                } else {
                    $bilan['doublons']++;
                }
                unset($p);
                continue;
            }
            $f['historique'][] = ['t' => time(), 'x' => 'Importé (liste)'];
            // Premier e-mail prêt avec sa date d'envoi : programmé dans la foulée (à valider, ou validé si demandé)
            $quand = prospection_lire_date((string) ($l['envoyer_le'] ?? ''));
            if ($quand && $f['mail_texte'] !== '' && $f['mail_objet'] !== '' && $f['email'] !== '') {
                $f['programmes'][] = [
                    'id' => bin2hex(random_bytes(5)), 't' => max(time(), $quand), 'objet' => $f['mail_objet'], 'texte' => $f['mail_texte'],
                    'relance' => false, 'pixel' => true, 'statut' => $valider ? 'valide' : 'a_valider', 'cree' => time(), 'maj' => time(),
                    'source' => 'import', 'raison' => '', 'note' => $txt($l['pourquoi'] ?? '', 400),
                ];
                $f['historique'][] = ['t' => time(), 'x' => 'Premier e-mail ' . ($valider ? 'programmé' : 'préparé, à valider') . ' : « ' . $f['mail_objet'] . ' »'];
                $bilan['programmes']++;
            }
            $d['prospects'][] = $f;
            $bilan['ajoutes']++;
        }
        if ($bilan['programmes']) prospection_prochain_maj($d);
        return $bilan;
    });
}

/** Ouverture d'un e-mail (appelé par /ouvert.php). */
function prospection_noter_ouverture(string $code, string $envoi): void {
    if (!prospection_code_valide($code)) return;
    prospection_modifier(function (array &$d) use ($code, $envoi) {
        foreach ($d['prospects'] as &$p) {
            if (($p['code'] ?? '') !== $code) continue;
            // Antivirus et préchargements : on ignore une 2e ouverture du même e-mail dans la minute
            foreach (array_reverse($p['ouvertures']) as $o) {
                if (($o['envoi'] ?? '') === $envoi && time() - $o['t'] < 60) return;
            }
            $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
            $p['ouvertures'][] = ['t' => time(), 'envoi' => $envoi, 'via' => match (true) {
                stripos($ua, 'GoogleImageProxy') !== false => 'Gmail',
                stripos($ua, 'YahooMailProxy') !== false => 'Yahoo',
                default => 'messagerie',
            }];
            $p['ouvertures'] = array_slice($p['ouvertures'], -50);
            return;
        }
    });
}

/**
 * Retrouve dans le journal des visites les clics sur les liens personnels (?r=code)
 * et les rattache aux fiches, avec les pages vues pendant la visite.
 * Le journal n'est gardé que 90 jours : les clics sont recopiés dans les fiches.
 */
function prospection_synchroniser(): int {
    require_once __DIR__ . '/suivi.php';
    $d = prospection_charger();
    if (!$d['prospects']) return 0;

    $debut = new DateTimeImmutable($d['synchro'] ? date('Y-m-d', strtotime($d['synchro'] . ' -1 day')) : '-89 days');
    $fin = new DateTimeImmutable('today');
    $visites = suivi_visites(suivi_charger($debut, $fin));

    $trouves = [];
    foreach ($visites as $v) {
        if ($v['type'] !== 'humain') continue;
        $vus = [];
        foreach ($v['pages'] as $page) {
            parse_str((string) ($page['q'] ?? ''), $q);
            $code = (string) ($q['r'] ?? '');
            if (!prospection_code_valide($code) || isset($vus[$code])) continue;
            $vus[$code] = true;
            $trouves[$code][] = [
                't' => $page['t'],
                'page' => $page['u'],
                'pages' => array_values(array_unique(array_map(fn($pg) => $pg['u'], $v['pages']))),
                'duree' => max(0, $v['fin'] - $v['debut']),
                'appareil' => $v['appareil'],
                'demande' => (bool) $v['conversions'],
            ];
        }
    }

    return (int) prospection_modifier(function (array &$d) use ($trouves) {
        $ajouts = 0;
        foreach ($d['prospects'] as &$p) {
            foreach ($trouves[$p['code']] ?? [] as $clic) {
                $existe = false;
                foreach ($p['clics'] as &$c) {
                    if (abs($c['t'] - $clic['t']) < 1800) { $c = $clic + $c; $existe = true; break; }
                }
                unset($c);
                if (!$existe) { $p['clics'][] = $clic; $ajouts++; }
            }
            usort($p['clics'], fn($a, $b) => $a['t'] <=> $b['t']);
        }
        unset($p);
        $d['synchro'] = date('Y-m-d');
        return $ajouts;
    });
}

/**
 * Recherche d'entreprises dans l'annuaire public (recherche-entreprises.api.gouv.fr,
 * gratuit, sans clé). Seules les données de l'entreprise sont gardées, pas les dirigeants.
 */
function prospection_rechercher(string $naf, string $departement, string $texte = '', int $page = 1): array {
    $params = array_filter([
        'q' => $texte,
        'activite_principale' => $naf,
        'departement' => $departement,
        'etat_administratif' => 'A',
        'per_page' => 25,
        'page' => max(1, $page),
    ], fn($v) => $v !== '' && $v !== null);
    $url = 'https://recherche-entreprises.api.gouv.fr/search?' . http_build_query($params);

    $ctx = stream_context_create(['http' => ['timeout' => 12, 'ignore_errors' => true, 'header' => "Accept: application/json\r\nUser-Agent: Pertec-admin\r\n"]]);
    $brut = @file_get_contents($url, false, $ctx);
    if ($brut === false) return ['erreur' => 'L\'annuaire des entreprises ne répond pas. Réessayez dans un moment.', 'resultats' => [], 'total' => 0, 'pages' => 0];
    $json = json_decode($brut, true);
    if (!is_array($json) || !isset($json['results'])) {
        return ['erreur' => 'Réponse inattendue de l\'annuaire' . (is_array($json) && !empty($json['erreur']) ? ' : ' . $json['erreur'] : '.'), 'resultats' => [], 'total' => 0, 'pages' => 0];
    }

    $resultats = [];
    foreach ($json['results'] as $r) {
        $siege = $r['siege'] ?? [];
        $nom = trim((string) ($r['nom_complet'] ?? $r['nom_raison_sociale'] ?? ''));
        // Noms officiels en capitales : plus lisibles (et moins criards dans un e-mail) en casse normale
        if ($nom === mb_strtoupper($nom, 'UTF-8')) $nom = mb_convert_case(mb_strtolower($nom, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        $resultats[] = [
            'siren' => (string) ($r['siren'] ?? ''),
            'nom' => $nom,
            'commune' => mb_convert_case((string) ($siege['libelle_commune'] ?? ''), MB_CASE_TITLE, 'UTF-8'),
            'cp' => (string) ($siege['code_postal'] ?? ''),
            'naf' => (string) ($r['activite_principale'] ?? $siege['activite_principale'] ?? $naf),
            'creation' => (string) ($r['date_creation'] ?? $siege['date_creation'] ?? ''),
            'effectif' => prospection_effectif((string) ($r['tranche_effectif_salarie'] ?? '')),
            'enseigne' => mb_substr((string) (($siege['liste_enseignes'] ?? [])[0] ?? $siege['nom_commercial'] ?? ''), 0, 80),
            'adresse' => mb_substr((string) ($siege['adresse'] ?? ''), 0, 160),
        ];
    }
    return ['erreur' => null, 'resultats' => $resultats, 'total' => (int) ($json['total_results'] ?? count($resultats)), 'pages' => (int) ($json['total_pages'] ?? 1)];
}

/** Tranche d'effectif INSEE en clair. */
function prospection_effectif(string $code): string {
    return [
        'NN' => '', '00' => '0 salarié', '01' => '1-2 salariés', '02' => '3-5 salariés', '03' => '6-9 salariés',
        '11' => '10-19 salariés', '12' => '20-49 salariés', '21' => '50-99 salariés', '22' => '100-199 salariés',
        '31' => '200-249 salariés', '32' => '250-499 salariés', '41' => '500-999 salariés', '42' => '1000-1999 salariés',
    ][$code] ?? '';
}

/**
 * Chemin d'une page démo ou proposition liée à la fiche (ex. /demos/saint-clair/).
 * Accepte un chemin ou une adresse pertec.fr complète ; renvoie '' si invalide.
 */
function prospection_chemin_demo(string $saisie): string {
    $saisie = trim($saisie);
    if ($saisie === '') return '';
    if (preg_match('#^(?:https?://)?(?:www\.)?pertec\.fr(/.*)?$#i', $saisie, $m)) $saisie = $m[1] ?? '/';
    elseif (preg_match('#^[a-z]+://|^[a-z0-9-]+\.[a-z]{2,}(/|$)#i', $saisie)) return ''; // autre site
    $chemin = '/' . ltrim((string) parse_url($saisie, PHP_URL_PATH), '/');
    return preg_match('#^/[a-z0-9/_.-]*$#', $chemin) && $chemin !== '/' ? substr($chemin, 0, 150) : '';
}

/** Délai après l'envoi en dessous duquel une ouverture est sans doute automatique (antivirus, préchargement). */
const PROSPECTION_DELAI_AUTO = 120;

/** Ouverture probablement automatique : arrivée moins de 2 minutes après l'envoi de l'e-mail. */
function prospection_ouverture_auto(array $o, array $p): bool {
    foreach ($p['envois'] ?? [] as $e) {
        if ($e['id'] === ($o['envoi'] ?? '')) return $o['t'] - $e['t'] < PROSPECTION_DELAI_AUTO;
    }
    return false;
}

/** Ouvertures sans les ouvertures automatiques probables. */
function prospection_ouvertures_reelles(array $p): array {
    return array_values(array_filter($p['ouvertures'] ?? [], fn($o) => !prospection_ouverture_auto($o, $p)));
}

/**
 * Prospect à appeler : il a cliqué, ou il a ouvert au moins 3 fois sur au moins
 * 2 jours différents. Hors prospects gagnés, perdus ou qui ne veulent plus être contactés.
 */
function prospection_a_appeler(array $p): bool {
    if (in_array($p['etape'] ?? '', ['gagne', 'perdu'], true) || !empty($p['desabonne'])) return false;
    if (!empty($p['clics'])) return true;
    $ouv = prospection_ouvertures_reelles($p);
    return count($ouv) >= 3 && count(array_unique(array_map(fn($o) => date('Y-m-d', $o['t']), $ouv))) >= 2;
}

/**
 * Fil d'activité d'un prospect, du plus récent au plus ancien : historique
 * (envois, étapes, notes) + ouvertures (« relu » à partir de la 2e ouverture
 * du même e-mail) + clics. Chaque entrée : t, type, texte, detail.
 * Types : envoi, ouverture, relu, auto, clic, demande, note.
 * Avec $reactions = true, seules les vraies ouvertures et les clics sont gardés.
 */
function prospection_activites(array $p, bool $reactions = false): array {
    $objets = [];
    foreach ($p['envois'] ?? [] as $e) $objets[$e['id']] = $e['objet'] ?: 'votre e-mail';
    $a = [];
    if (!$reactions) {
        foreach ($p['historique'] ?? [] as $h) {
            $a[] = ['t' => $h['t'], 'type' => str_starts_with($h['x'], 'E-mail envoyé') ? 'envoi' : 'note', 'texte' => $h['x'], 'detail' => ''];
        }
    }
    $rang = [];
    $ouvertures = $p['ouvertures'] ?? [];
    usort($ouvertures, fn($x, $y) => $x['t'] <=> $y['t']);
    foreach ($ouvertures as $o) {
        $id = (string) ($o['envoi'] ?? '');
        if (prospection_ouverture_auto($o, $p)) {
            if (!$reactions) $a[] = ['t' => $o['t'], 'type' => 'auto', 'texte' => 'Ouverture automatique probable', 'detail' => 'moins de 2 min après l\'envoi (antivirus ou messagerie) : pas comptée'];
            continue;
        }
        $n = $rang[$id] = ($rang[$id] ?? 0) + 1;
        $objet = $objets[$id] ?? 'votre e-mail';
        $a[] = [
            't' => $o['t'], 'type' => $n > 1 ? 'relu' : 'ouverture',
            'texte' => ($n > 1 ? 'A relu' : 'A ouvert') . ' « ' . $objet . ' »',
            'detail' => ($n > 1 ? $n . 'e ouverture' : '1re ouverture') . (($o['via'] ?? '') !== '' ? ' · ' . $o['via'] : ''),
        ];
    }
    foreach ($p['clics'] ?? [] as $c) {
        $duree = (int) ($c['duree'] ?? 0);
        $a[] = [
            't' => $c['t'], 'type' => !empty($c['demande']) ? 'demande' : 'clic',
            'texte' => (!empty($c['demande'])
                ? (array_filter($c['pages'] ?? [], fn($pg) => str_starts_with((string) $pg, '/devis')) ? 'A fait un devis en ligne' : 'A visité votre site et envoyé une demande')
                : 'A visité votre site') . ' : ' . ($c['page'] ?? '/'),
            'detail' => count($c['pages'] ?? []) . ' page(s) en ' . ($duree >= 60 ? floor($duree / 60) . ' min' : $duree . ' s')
                . (($c['appareil'] ?? '') !== '' ? ' · ' . $c['appareil'] : ''),
        ];
    }
    usort($a, fn($x, $y) => $y['t'] <=> $x['t']);
    return $a;
}

/** Visites du prospect sur sa page démo (d'après les clics rattachés à la fiche). */
function prospection_vues_demo(array $p): array {
    $demo = rtrim((string) ($p['demo'] ?? ''), '/');
    if ($demo === '') return [];
    return array_values(array_filter($p['clics'] ?? [], function ($c) use ($demo) {
        foreach ($c['pages'] ?? [$c['page'] ?? ''] as $pg) {
            if (rtrim((string) $pg, '/') === $demo || str_starts_with((string) $pg, $demo . '/')) return true;
        }
        return false;
    }));
}

/** Adresse du site, aussi hors de l'admin (envois programmés lancés par une visite ou une tâche planifiée). */
function prospection_site_url(): string {
    return rtrim(defined('SITE_URL') ? SITE_URL : (pertec_settings()['site_url'] ?? 'https://pertec.fr'), '/');
}

/**
 * Lien personnel vers pertec.fr pour un prospect.
 */
function prospection_lien(array $p, string $chemin): string {
    return prospection_site_url() . $chemin . (str_contains($chemin, '?') ? '&' : '?') . 'r=' . $p['code'];
}

/**
 * Prospect à relancer : pas encore relancé, dernier e-mail envoyé il y a au moins 5 jours, une vraie
 * réaction (ouverture ou clic), pas de réponse (étape Contacté ou Relance).
 */
function prospection_a_relancer(array $p): bool {
    if (!empty($p['desabonne']) || ($p['email'] ?? '') === '' || !in_array($p['etape'] ?? '', ['contact', 'relance'], true)) return false;
    $envois = $p['envois'] ?? [];
    if (!$envois || prospection_nb_relances($p) > 0 || end($envois)['t'] > strtotime('-5 days')) return false;
    return !empty($p['clics']) || prospection_ouvertures_reelles($p);
}

/** Relances déjà faites (envois marqués « relance », ou objet en « Re: » pour les anciens envois). */
function prospection_nb_relances(array $p): int {
    return count(array_filter($p['envois'] ?? [], fn($e) => !empty($e['relance']) || preg_match('/^re\s*:/i', (string) ($e['objet'] ?? ''))));
}

/**
 * E-mail de relance : court, dans le fil du premier message (« Re: »), avec un
 * lien vers le devis en ligne, formule de la fiche présélectionnée.
 */
function prospection_relance(array $p, array $tarifs): array {
    $envois = $p['envois'] ?? [];
    $initiaux = array_values(array_filter($envois, fn($e) => empty($e['relance']) && !preg_match('/^re\s*:/i', (string) $e['objet'])));
    $premier = $initiaux ? end($initiaux) : ($envois ? end($envois) : null);
    $objet = $premier ? preg_replace('/^(re\s*:\s*)+/i', '', $premier['objet']) : 'Votre site';
    $offre = isset($tarifs['formule']['options'][$p['offre'] ?? '']) ? $p['offre'] : 'vitrine';
    $pack = prospection_pack_creation($p, $tarifs);
    $lien = 'pertec.fr/devis-detaille?f=' . $offre . ($pack ? '&creation=1' : '');
    $date = $premier ? ' du ' . date('d/m', $premier['t']) : '';

    // Page de proposition préparée pour ce prospect : on la remet en avant si elle n'a pas encore été vue
    $demo = (string) ($p['demo'] ?? '');
    $propo = $demo !== '' && !prospection_vues_demo($p)
        ? "Je vous remets le lien de la proposition que j'ai préparée pour {$p['nom']} : pertec.fr" . rtrim($demo, '/') . "/\nElle montre à quoi pourrait ressembler votre nouveau site, avec le détail de la formule.\n\n"
        : '';

    $texte = "Bonjour,\n\nJe me permets de revenir vers vous au sujet de mon message{$date}.\n\n"
        . $propo
        . ($propo !== '' ? "Si vous préférez ajuster les options vous-même, le devis détaillé se fait en 2 minutes ici : {$lien}\n"
            : "Si vous voulez vous faire une idée du budget, sans engagement, vous pouvez obtenir un devis détaillé en 2 minutes ici : {$lien}\n")
        . "Vous choisissez les options qui vous intéressent et vous recevez le devis en PDF par e-mail."
        . ($pack ? " Le Pack Création (logo et fiche Google offerts) y est déjà appliqué." : '') . "\n\n"
        . "Et si ce n'est pas le moment, aucun souci : dites-le-moi simplement et je ne vous relancerai pas.\n\n"
        . "Bien cordialement,\n\nFabien Perrin\nPertec · développeur web à Évreux\n" . PERTEC_TEL . " · pertec.fr";
    return ['objet' => 'Re: ' . $objet, 'texte' => $texte];
}

/** Page de réalisations la plus parlante selon le secteur. */
function prospection_page_secteur(array $p): string {
    if (prospection_metier_securite($p) && !in_array($p['naf'] ?? '', ['85.59A', '85.59B'], true)) {
        return '/secteurs/securite-privee';
    }
    return match ($p['naf'] ?? '') {
        '85.59A', '85.59B' => '/secteurs/centre-formation-securite',
        '43.22A' => '/secteurs/plombier',
        '43.21A', '43.32A', '43.32B', '43.34Z', '45.20A' => '/secteurs/artisan',
        '86.90E' => '/secteurs/professions-liberales',
        '96.02A', '96.02B' => '/secteurs/coiffeur',
        '56.10A', '56.10C' => '/secteurs/restaurant',
        default => '/realisations',
    };
}

/** Entreprise assez récente pour le Pack Création (date de création connue). */
function prospection_pack_creation(array $p, array $tarifs): bool {
    $mois = $tarifs['pack_creation']['age_max_mois'] ?? 0;
    return $mois && !empty($p['creation']) && strtotime($p['creation']) > strtotime('-' . $mois . ' months');
}

/**
 * Modèle d'e-mail adapté au secteur (texte modifiable avant l'envoi).
 */
function prospection_modele(array $p, array $tarifs): array {
    // E-mail rédigé sur mesure (import) : utilisé tant qu'aucun e-mail n'a été envoyé
    if (!empty($p['mail_texte']) && empty($p['envois'])) {
        return ['objet' => $p['mail_objet'] ?: 'Votre site', 'texte' => $p['mail_texte']];
    }
    $naf = $p['naf'] ?? '';
    $prix = $tarifs['formule']['options'][$p['offre'] ?? 'vitrine']['mensuel'] ?? 59;
    $nom = $p['nom'] ?: 'votre entreprise';

    $releves = implode(' ', $p['analyse']['constats'] ?? []);
    $mobileOk = !str_contains($releves, 'Pas adapté au téléphone');
    // Domaine réservé avec page d'attente de l'hébergeur : le site est « en projet »
    $domaineReserve = str_contains($releves, 'Nom de domaine réservé') && ($p['site_url'] ?? '') !== ''
        ? preg_replace('#^(https?://)?(www\.)?([^/]+).*$#i', '$3', $p['site_url']) : '';
    $constat = match (true) {
        ($p['site'] ?? '') === 'vieux' && $mobileOk && preg_match('/© (\d{4})/', $releves, $a) => "En visitant votre site, j'ai remarqué qu'il ne semble plus avoir été mis à jour depuis {$a[1]}.",
        ($p['site'] ?? '') === 'vieux' && $mobileOk && str_contains($releves, 'http, sans cadenas') => "En visitant votre site, j'ai remarqué qu'il n'est pas sécurisé : les navigateurs affichent « Non sécurisé » à vos visiteurs.",
        default => null,
    } ?? match (true) {
        $domaineReserve !== '' => "J'ai vu que le nom de domaine {$domaineReserve} est réservé, mais que le site n'est pas encore en ligne.",
        default => null,
    } ?? match ($p['site'] ?? 'inconnu') {
        'aucun' => "Je n'ai pas trouvé de site internet pour {$nom}.",
        'vieux' => "En visitant votre site, j'ai remarqué qu'il s'affiche mal sur téléphone, alors que la plupart des recherches se font aujourd'hui sur mobile.",
        default => "Je me permets de vous écrire au sujet de la présence en ligne de {$nom}.",
    };
    $accroche = match (true) {
        $naf === '80.10Z' => "Je suis développeur web à Évreux et j'ai réalisé plusieurs sites pour des sociétés de sécurité privée. J'ai aussi développé des outils gratuits pour le métier : planning d'agents, rapport de ronde et main courante.",
        $naf === '80.30Z' => "Je suis développeur web à Évreux et je travaille avec des professionnels de la sécurité privée. Pour une agence de recherches privées, le site fait souvent tout : il doit rassurer, être discret et afficher clairement vos autorisations CNAPS.",
        prospection_metier_securite($p) => "Je suis développeur web à Évreux et je travaille avec plusieurs sociétés de sécurité de la région. Pour un installateur, ce qui convainc en ligne, ce sont les réalisations en photos, les certifications et une demande de devis simple.",
        in_array($naf, ['85.59A', '85.59B'], true) => "Je suis développeur web à Évreux et je travaille avec un centre de formation SSIAP : catalogue, calendrier des sessions et demandes d'inscription en ligne.",
        default => "Je suis développeur web à Évreux et je conçois des sites professionnels pour les entreprises locales : visibles sur Google, lisibles sur mobile, avec un formulaire de demande de devis.",
    };
    // Entreprise récente : on la félicite et on propose le Pack Création
    $pack = prospection_pack_creation($p, $tarifs);
    if ($pack && ($p['site'] ?? '') !== 'vieux') {
        $constat = "Félicitations pour la création de {$nom} !" . match (true) {
            $domaineReserve !== '' => " J'ai vu que vous avez réservé {$domaineReserve}, mais que le site n'est pas encore en ligne.",
            ($p['site'] ?? '') === 'aucun' => " Je n'ai pas encore trouvé de site internet à votre nom.",
            default => '',
        };
    }
    $formule = ($p['offre'] ?? 'vitrine') === 'vitrine' ? 'vitrine' : (($p['offre'] ?? '') === 'complet' ? 'complet' : 'e-commerce');

    $objet = $p['site'] === 'aucun' ? "Site internet pour {$nom}" : "Le site de {$nom}";
    $texte = "Bonjour,\n\n{$constat}\n\n{$accroche}\n\n"
        . "Quelques exemples de mes réalisations : pertec.fr" . prospection_page_secteur($p) . "\n\n"
        . "Un site {$formule} est proposé à partir de {$prix} € par mois, hébergement et maintenance compris.\n\n"
        . ($pack ? "Comme votre entreprise a moins d'un an, vous pouvez profiter du Pack Création : logo et fiche Google offerts, rien à avancer au démarrage. Le détail : pertec.fr/pack-creation\n\n" : '')
        . "Seriez-vous disponible pour un échange de 15 minutes ?\n\n"
        . "Bien cordialement,\n\nFabien Perrin\nPertec · développeur web à Évreux\n" . PERTEC_TEL . " · pertec.fr\n\n"
        . "Pour ne plus recevoir de message de ma part, répondez simplement « stop ».";
    return ['objet' => $objet, 'texte' => $texte];
}

/**
 * Version HTML de l'e-mail : liens cliquables (avec le code du prospect) et,
 * si demandé, l'image de suivi d'ouverture.
 */
function prospection_html(string $texte, array $p, ?string $pixel): string {
    $html = htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    // Toute adresse pertec.fr du texte devient un lien personnel
    $html = preg_replace_callback('#(?:https?://)?pertec\.fr(/[^\s<,;)]*[^\s<,;).:!?])?#', function ($m) use ($p) {
        $chemin = $m[1] ?? '';
        $chemin = preg_replace('/[?&]r=p[a-z0-9]{6}/', '', html_entity_decode($chemin, ENT_QUOTES, 'UTF-8'));
        $url = prospection_lien($p, $chemin === '' ? '/' : $chemin);
        return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">pertec.fr' . htmlspecialchars(rtrim($chemin, '/'), ENT_QUOTES, 'UTF-8') . '</a>';
    }, $html);
    $html = nl2br($html, false);
    $img = $pixel ? '<img src="' . htmlspecialchars($pixel, ENT_QUOTES, 'UTF-8') . '" width="1" height="1" alt="" style="display:block;border:0;width:1px;height:1px">' : '';
    return '<!DOCTYPE html><html lang="fr"><body style="margin:0;padding:16px;font:15px/1.6 Arial,sans-serif;color:#1d1d2b">'
        . '<div style="max-width:620px">' . $html . '</div>' . $img . '</body></html>';
}

/** Version texte : même contenu, liens pertec.fr personnalisés en clair. */
function prospection_texte(string $texte, array $p): string {
    return preg_replace_callback('#(?:https?://)?pertec\.fr(/[^\s,;)]*[^\s,;).:!?])?#', function ($m) use ($p) {
        $chemin = preg_replace('/[?&]r=p[a-z0-9]{6}/', '', $m[1] ?? '');
        return prospection_lien($p, $chemin === '' ? '/' : $chemin);
    }, $texte);
}


// ---------------------------------------------------------------------------
// Recherche automatique du site et de l'e-mail
// ---------------------------------------------------------------------------

/** Adresses locales refusées (l'outil ne doit lire que des sites publics). */
if (!defined('PROSPECTION_SITES_LOCAUX')) define('PROSPECTION_SITES_LOCAUX', false);

function prospection_url_publique(string $url): bool {
    $p = parse_url($url);
    if (!in_array($p['scheme'] ?? '', ['http', 'https'], true) || empty($p['host'])) return false;
    if (PROSPECTION_SITES_LOCAUX) return true;
    $ip = gethostbyname($p['host']);
    if ($ip === $p['host'] && !filter_var($ip, FILTER_VALIDATE_IP)) return false; // nom introuvable
    return (bool) filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
}

/**
 * Télécharge une page (6 s maxi, 1,5 Mo maxi). Renvoie [url finale, html] ou null.
 */
function prospection_lire(string $url): ?array {
    if (!prospection_url_publique($url)) return null;
    if (function_exists('curl_init')) {
        $c = curl_init($url);
        $html = '';
        curl_setopt_array($c, [
            CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 4, CURLOPT_TIMEOUT => 6, CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS, CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; Pertec-prospection; +https://pertec.fr)',
            CURLOPT_HTTPHEADER => ['Accept: text/html', 'Accept-Language: fr'],
            CURLOPT_ENCODING => '',
            CURLOPT_WRITEFUNCTION => function ($c, $bloc) use (&$html) {
                $html .= $bloc;
                return strlen($html) > 1500000 ? 0 : strlen($bloc);
            },
        ]);
        curl_exec($c);
        $code = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
        $finale = (string) curl_getinfo($c, CURLINFO_EFFECTIVE_URL);
        curl_close($c);
        if ($code < 200 || $code >= 400 || $html === '') return null;
        return [$finale ?: $url, $html];
    }
    $ctx = stream_context_create(['http' => ['timeout' => 6, 'follow_location' => 1, 'user_agent' => 'Mozilla/5.0 (compatible; Pertec-prospection)']]);
    $html = @file_get_contents($url, false, $ctx, 0, 1500000);
    return $html ? [$url, $html] : null;
}

/** Adresses possibles du site d'après le nom (ou l'enseigne) : nom.fr, nom.com… */
function prospection_domaines_probables(array $p): array {
    $noms = array_filter([$p['enseigne'] ?? '', $p['nom'] ?? '']);
    $domaines = [];
    foreach ($noms as $nom) {
        $n = mb_strtolower($nom, 'UTF-8');
        $n = preg_replace('/\((.*?)\)/', ' $1 ', $n);
        $n = preg_replace('/\b(sarl|sas|sasu|eurl|sa|sci|snc|selarl|eirl|ei|entreprise|ets|etablissements|societe|ste)\b/u', ' ', $n);
        $n = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $n) ?: $n;
        $mots = array_values(array_filter(preg_split('/[^a-z0-9]+/', $n), fn($m) => $m !== '' && !in_array($m, ['de', 'la', 'le', 'les', 'du', 'des', 'et', 'l', 'd'], true)));
        if (!$mots) continue;
        foreach ([implode('', $mots), implode('-', $mots)] as $base) {
            if (strlen($base) < 3 || strlen($base) > 40) continue;
            foreach (['fr', 'com'] as $ext) $domaines[] = $base . '.' . $ext;
        }
    }
    return array_slice(array_values(array_unique($domaines)), 0, 8);
}

/** E-mails trouvés dans une page (liens mailto, texte, adresses masquées « [at] »). */
function prospection_extraire_emails(string $html): array {
    $texte = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $texte = preg_replace('/\s*[\[\(\{]\s*(at|arobase)\s*[\]\)\}]\s*/i', '@', $texte);
    $texte = preg_replace('/\s*[\[\(\{]\s*(dot|point)\s*[\]\)\}]\s*/i', '.', $texte);
    $texte = rawurldecode(str_ireplace('mailto:', ' ', $texte));
    preg_match_all('/[a-z0-9][a-z0-9._%+-]{0,63}@[a-z0-9-]+(?:\.[a-z0-9-]+)*\.[a-z]{2,10}/i', $texte, $m);
    $emails = [];
    foreach ($m[0] as $e) {
        $e = strtolower(trim($e, '.'));
        if (preg_match('/\.(png|jpe?g|gif|webp|svg|css|js)$/', $e)) continue;
        if (preg_match('/@(example\.|exemple\.|domain\.|domaine\.|email\.|sentry|wixpress|.*\.wix|mysite\.|votre-?site|monsite\.)/', $e)) continue;
        if (preg_match('/^(nom|prenom|votre|your|name|user|email|exemple|example)[._@]/', $e)) continue;
        $emails[$e] = true;
    }
    return array_keys($emails);
}

/**
 * Cherche le site (adresse connue ou devinée), le lit avec ses pages contact et
 * mentions légales, et renvoie les e-mails trouvés et un diagnostic du site.
 */
function prospection_analyser(array $p): array {
    $res = ['t' => time(), 'url' => '', 'devine' => false, 'emails' => [], 'etat' => null, 'constats' => [], 'essais' => []];

    $depart = null;
    $url = trim((string) ($p['site_url'] ?? ''));
    if ($url !== '') {
        if (!preg_match('#^https?://#i', $url)) $url = 'https://' . $url;
        $depart = prospection_lire($url) ?? prospection_lire(preg_replace('#^https://#i', 'http://', $url));
        if (!$depart) $res['constats'][] = 'Le site indiqué ne répond pas.';
    } else {
        foreach (prospection_domaines_probables($p) as $domaine) {
            $res['essais'][] = $domaine;
            if (!PROSPECTION_SITES_LOCAUX && !checkdnsrr($domaine, 'A') && !checkdnsrr('www.' . $domaine, 'A')) continue;
            $depart = prospection_lire('https://' . $domaine) ?? prospection_lire('https://www.' . $domaine) ?? prospection_lire('http://' . $domaine);
            if ($depart) {
                // Le site trouvé doit parler de l'entreprise (nom ou commune dans la page)
                $mots = array_filter(preg_split('/\s+/', mb_strtolower(($p['enseigne'] ?: $p['nom']) . ' ' . $p['commune'], 'UTF-8')), fn($m) => mb_strlen($m) >= 4);
                $page = mb_strtolower(strip_tags($depart[1]), 'UTF-8');
                if ($mots && !array_filter($mots, fn($m) => str_contains($page, $m))) { $depart = null; continue; }
                $res['devine'] = true;
                break;
            }
        }
        if (!$depart) {
            $res['etat'] = 'aucun';
            $res['constats'][] = 'Aucun site trouvé à une adresse évidente (' . implode(', ', array_slice($res['essais'], 0, 4)) . ($res['essais'] ? '…' : '') . '). À confirmer d\'une recherche Google.';
            return $res;
        }
    }
    if (!$depart) return $res;

    [$finale, $html] = $depart;
    $res['url'] = $finale;

    // Page d'attente de l'hébergeur (OVH « Site en construction », domaine parqué…) : pas de site en réalité
    if (preg_match('#<title[^>]*>\s*(site en construction|under construction|coming soon|bient[oô]t en ligne|domaine? (r[ée]serv[ée]|parqu[ée])|parked domain)#iu', $html)
        || preg_match('#name=["\']copyright["\'] content=["\']OVHcloud#i', $html)) {
        $res['etat'] = 'aucun';
        $res['constats'][] = 'Nom de domaine réservé mais pas encore de site : page d\'attente de l\'hébergeur.';
        return $res;
    }

    $emails = prospection_extraire_emails($html);

    // Pages où l'e-mail est le plus souvent : contact, mentions légales, à propos
    preg_match_all('/<a\s[^>]*href=["\']([^"\'#]+)["\'][^>]*>(.*?)<\/a>/is', $html, $liens, PREG_SET_ORDER);
    $hote = parse_url($finale, PHP_URL_HOST);
    $aLire = [];
    foreach ($liens as [, $href, $texte]) {
        if (!preg_match('/contact|mention|legal|l[eé]gal|propos|qui-sommes|coordonn/i', $href . ' ' . strip_tags($texte))) continue;
        if (preg_match('/^(mailto|tel|javascript):/i', $href)) continue;
        $abs = preg_match('#^https?://#i', $href) ? $href : (str_starts_with($href, '/') ? preg_replace('#^(https?://[^/]+).*$#i', '$1', $finale) . $href : rtrim(preg_replace('#[^/]*$#', '', $finale), '/') . '/' . $href);
        if (parse_url($abs, PHP_URL_HOST) !== $hote) continue;
        $aLire[$abs] = true;
        if (count($aLire) >= 3) break;
    }
    foreach (array_keys($aLire) as $page) {
        if ($lu = prospection_lire($page)) $emails = array_merge($emails, prospection_extraire_emails($lu[1]));
    }

    // Les adresses du domaine du site d'abord, puis contact@ / info@…
    $domaine = preg_replace('/^www\./', '', (string) $hote);
    $emails = array_values(array_unique($emails));
    usort($emails, function ($a, $b) use ($domaine) {
        $sa = (str_ends_with($a, '@' . $domaine) ? 0 : 2) + (preg_match('/^(contact|info|accueil|bonjour|hello)@/', $a) ? 0 : 1);
        $sb = (str_ends_with($b, '@' . $domaine) ? 0 : 2) + (preg_match('/^(contact|info|accueil|bonjour|hello)@/', $b) ? 0 : 1);
        return $sa <=> $sb;
    });
    $res['emails'] = array_slice($emails, 0, 6);
    if (!$res['emails']) $res['constats'][] = 'Aucune adresse e-mail affichée sur le site (formulaire de contact seulement ?).';

    // Diagnostic rapide : de quoi personnaliser le message
    $points = 0;
    if (!preg_match('/<meta[^>]+name=["\']viewport["\']/i', $html)) { $res['constats'][] = 'Pas adapté au téléphone (aucune balise viewport).'; $points += 2; }
    if (str_starts_with($finale, 'http://')) { $res['constats'][] = 'Pas de connexion sécurisée (http, sans cadenas).'; $points++; }
    if (preg_match_all('/(?:©|&copy;|copyright)\s*(?:\d{4}\s*[-–]\s*)?(\d{4})/i', $html, $annees) && ($annee = max(array_map('intval', $annees[1]))) && $annee <= (int) date('Y') - 3) {
        $res['constats'][] = 'Mention © ' . $annee . ' : site probablement pas mis à jour depuis.'; $points++;
    }
    if (preg_match('/<meta[^>]+name=["\']generator["\'][^>]+content=["\']([^"\']+)/i', $html, $g)) $res['constats'][] = 'Réalisé avec ' . mb_substr($g[1], 0, 40) . '.';
    if (!preg_match('/<title>\s*\S/i', $html)) { $res['constats'][] = 'Pas de titre de page (mauvais pour Google).'; $points++; }
    $res['etat'] = $points >= 2 ? 'vieux' : 'correct';
    return $res;
}


// ---------------------------------------------------------------------------
// Export pour préparer les relances, envois préparés et programmés
// ---------------------------------------------------------------------------
// 1. L'admin exporte un fichier JSON (sans e-mails ni téléphones) pour Claude.
// 2. Claude prépare un e-mail par prospect (objet, texte, date d'envoi) dans un fichier JSON.
// 3. L'admin importe ce fichier : les envois arrivent « à valider », rien ne part sans validation.
// 4. Les envois validés partent à leur date, en semaine de 8 h à 19 h, par lots de 5 :
//    déclenchés par la tâche planifiée de l'hébergeur (cron-prospection.php) et, à défaut,
//    par les visites du site (suivi.php), au plus une fois toutes les 5 minutes.

const PROSPECTION_PROGRAMMES = [
    'a_valider' => 'À valider',
    'valide' => 'Programmé',
    'envoi' => 'Envoi en cours',
    'envoye' => 'Envoyé',
    'annule' => 'Annulé',
    'echec' => 'Échec',
];
const PROSPECTION_ENVOI_LOT = 5;

/** Les e-mails programmés ne partent qu'en semaine, de 8 h à 19 h (heure de Paris). */
function prospection_fenetre_envoi(int $t): bool {
    $h = (int) date('G', $t);
    return (int) date('N', $t) <= 5 && $h >= 8 && $h < 19;
}

/** Heure de départ réelle d'un envoi prévu à $t : la prochaine heure ouvrée si $t tombe en dehors. */
function prospection_depart_effectif(int $t): int {
    for ($i = 0; $i < 8 && !prospection_fenetre_envoi($t); $i++) {
        $t = (int) date('G', $t) < 8 && (int) date('N', $t) <= 5 ? strtotime(date('Y-m-d 08:00', $t)) : strtotime(date('Y-m-d 08:00', $t) . ' +1 day');
    }
    return $t;
}

/** Peut-on encore écrire à ce prospect ? Chaîne vide si oui, sinon la raison. */
function prospection_envoi_bloque(array $p): string {
    if (!empty($p['desabonne'])) return 'a demandé à ne plus être contacté';
    if (!filter_var($p['email'] ?? '', FILTER_VALIDATE_EMAIL)) return 'pas d\'adresse e-mail valide';
    if (!empty($p['archive'])) return 'fiche archivée';
    if (!in_array($p['etape'] ?? '', ['todo', 'contact', 'relance'], true)) return 'étape « ' . (PROSPECTION_ETAPES[$p['etape'] ?? ''] ?? '?') . ' »';
    return '';
}

/** Note un e-mail parti dans la fiche (envoi depuis l'admin ou programmé) et fait avancer l'étape. */
function prospection_noter_envoi(array &$p, string $id, string $objet, string $texte, bool $pixel, string $via, bool $relance): void {
    $p['envois'][] = ['t' => time(), 'id' => $id, 'objet' => $objet, 'texte' => $texte, 'pixel' => $pixel, 'via' => $via, 'relance' => $relance, 'mid' => prospection_message_id($id)];
    $p['historique'][] = ['t' => time(), 'x' => ($via === 'programme' ? 'E-mail programmé envoyé' : 'E-mail envoyé') . ' : « ' . $objet . ' »'];
    if ($p['etape'] === 'todo') $p['etape'] = 'contact';
    elseif ($p['etape'] === 'contact') $p['etape'] = 'relance';
    $p['action'] = date('Y-m-d', strtotime($relance ? '+14 days' : '+7 days'));
}

/** Identifiant de message d'un envoi : une relance peut ainsi se ranger sous le premier e-mail. */
function prospection_message_id(string $envoi): string {
    return '<prospection-' . $envoi . '@' . (parse_url(prospection_site_url(), PHP_URL_HOST) ?: 'pertec.fr') . '>';
}

/**
 * En-têtes d'un e-mail de prospection : désinscription proposée par la messagerie (elle envoie
 * « stop » à Fabien) et, pour une relance « Re: », rattachement au message précédent.
 */
function prospection_entetes(array $p, string $envoi, string $objet, string $contact): array {
    $h = ['Message-ID' => prospection_message_id($envoi), 'List-Unsubscribe' => '<mailto:' . $contact . '?subject=stop>'];
    $dernier = $p['envois'] ? end($p['envois']) : null;
    if (!empty($dernier['mid']) && preg_match('/^re\s*:/i', $objet)) {
        $h['In-Reply-To'] = $h['References'] = $dernier['mid'];
    }
    return $h;
}

/**
 * Envoie l'e-mail (liens personnels, image de suivi si demandée). Renvoie le n° d'envoi, ou null en
 * cas d'échec ($erreur dit pourquoi). Pas de second canal si le serveur SMTP refuse : l'envoi serait
 * noté « envoyé » sans arriver.
 */
function prospection_envoyer_mail(array $p, string $objet, string $texte, bool $pixel, array $settings, ?string &$erreur = null): ?string {
    require_once dirname(__DIR__) . '/admin/mailer.php';
    $envoi = substr(bin2hex(random_bytes(4)), 0, 8);
    $image = $pixel ? prospection_site_url() . '/ouvert.php?c=' . $p['code'] . '&e=' . $envoi : null;
    $contact = ($settings['contact_email'] ?? '') ?: 'contact@pertec.fr';
    $mailer = new PertecMailer($settings);
    $ok = $mailer->send($p['email'], $objet, prospection_texte($texte, $p), $contact, prospection_html($texte, $p, $image), [],
        ['entetes' => prospection_entetes($p, $envoi, $objet, $contact), 'sans_repli' => true]);
    $erreur = $ok ? '' : mb_substr(mb_scrub($mailer->erreur, 'UTF-8'), 0, 200);
    return $ok ? $envoi : null;
}

/** Envois programmés en attente (à valider, programmés, en cours, en échec) d'une fiche. */
function prospection_programmes_en_attente(array $p): array {
    return array_values(array_filter($p['programmes'] ?? [], fn($g) => in_array($g['statut'], ['a_valider', 'valide', 'envoi', 'echec'], true)));
}

function prospection_fichier_prochain(): string {
    return pertec_data_subdir('prospection') . '/prochain-envoi.txt';
}

/** Retient la date du prochain envoi validé : une visite du site sait sans rien charger s'il y a du travail. */
function prospection_prochain_maj(array $d): void {
    $t = [];
    foreach ($d['prospects'] as $p) foreach ($p['programmes'] ?? [] as $g) if ($g['statut'] === 'valide') $t[] = $g['t'];
    $t ? @file_put_contents(prospection_fichier_prochain(), (string) min($t), LOCK_EX) : @unlink(prospection_fichier_prochain());
}

/**
 * Envoie les e-mails programmés arrivés à échéance (ou un seul, $seul = son id, « Envoyer maintenant »).
 * Chaque envoi est marqué « en cours » sous verrou avant de partir : deux passages simultanés
 * ne peuvent pas envoyer deux fois le même e-mail. Renvoie le bilan.
 */
function prospection_envoyer_programmes(?string $seul = null): array {
    $bilan = ['envoyes' => 0, 'echecs' => 0, 'annules' => 0];
    $maintenant = time();
    if ($seul === null && !prospection_fenetre_envoi($maintenant)) return $bilan;

    $lot = prospection_modifier(function (array &$d) use ($seul, $maintenant, &$bilan) {
        $lot = [];
        foreach ($d['prospects'] as &$p) {
            foreach ($p['programmes'] ?? [] as $k => $g) {
                // Envoi resté « en cours » (coupure) : on ne renvoie pas à l'aveugle
                if ($g['statut'] === 'envoi' && $g['maj'] < $maintenant - 900) {
                    $p['programmes'][$k] = ['statut' => 'echec', 'raison' => 'Envoi interrompu : vérifiez dans votre messagerie avant de renvoyer.', 'maj' => $maintenant] + $g;
                    continue;
                }
                $vise = $seul !== null
                    ? $g['id'] === $seul && in_array($g['statut'], ['a_valider', 'valide', 'echec'], true)
                    : $g['statut'] === 'valide' && $g['t'] <= $maintenant;
                if (!$vise || count($lot) >= PROSPECTION_ENVOI_LOT) continue;
                $raison = prospection_envoi_bloque($p);
                if ($raison === '') {
                    foreach ($p['clics'] ?? [] as $c) if (!empty($c['demande']) && $c['t'] > $g['cree']) $raison = 'a envoyé une demande depuis le site, à recontacter à la main';
                }
                if ($raison !== '') {
                    $p['programmes'][$k] = ['statut' => 'annule', 'raison' => 'Annulé automatiquement : ' . $raison . '.', 'maj' => $maintenant] + $g;
                    $p['historique'][] = ['t' => $maintenant, 'x' => 'Envoi programmé annulé (' . $raison . ')'];
                    $bilan['annules']++;
                    continue;
                }
                $p['programmes'][$k] = ['statut' => 'envoi', 'maj' => $maintenant] + $g;
                $lot[] = ['p' => $p, 'g' => $g];
            }
        }
        unset($p);
        prospection_prochain_maj($d);
        return $lot;
    }) ?? [];
    if (!$lot) return $bilan;

    @set_time_limit(120);
    $settings = pertec_settings();
    $resultats = $erreurs = [];
    foreach ($lot as $x) {
        $resultats[$x['g']['id']] = prospection_envoyer_mail($x['p'], $x['g']['objet'], $x['g']['texte'], !empty($x['g']['pixel']), $settings, $erreur);
        $erreurs[$x['g']['id']] = $erreur;
    }

    prospection_modifier(function (array &$d) use ($resultats, $erreurs, &$bilan) {
        foreach ($d['prospects'] as &$p) {
            foreach ($p['programmes'] ?? [] as $k => $g) {
                if (!array_key_exists($g['id'], $resultats) || $g['statut'] !== 'envoi') continue;
                $envoi = $resultats[$g['id']];
                if ($envoi) {
                    $p['programmes'][$k] = ['statut' => 'envoye', 'envoi' => $envoi, 'maj' => time()] + $g;
                    prospection_noter_envoi($p, $envoi, $g['objet'], $g['texte'], !empty($g['pixel']), 'programme', !empty($g['relance']));
                    $bilan['envoyes']++;
                } else {
                    $p['programmes'][$k] = ['statut' => 'echec', 'raison' => 'L\'envoi a échoué : ' . ($erreurs[$g['id']] ?: 'vérifiez les réglages SMTP dans Paramètres.'), 'maj' => time()] + $g;
                    $bilan['echecs']++;
                }
            }
        }
        unset($p);
        prospection_prochain_maj($d);
    });
    return $bilan;
}

/** Une visite du site peut-elle déclencher les envois ? (lecture d'un petit fichier seulement) */
function prospection_envois_dus(): bool {
    $t = (int) @file_get_contents(prospection_fichier_prochain());
    if (!$t || $t > time() || !prospection_fenetre_envoi(time())) return false;
    $passage = pertec_data_subdir('prospection') . '/dernier-passage.txt';
    if (is_file($passage) && filemtime($passage) > time() - 300) return false;
    @touch($passage);
    return true;
}

/** Clé secrète de l'adresse appelée par la tâche planifiée (créée à la première demande). */
function prospection_cle_cron(): string {
    $f = pertec_data_subdir('prospection') . '/cle-cron.txt';
    $cle = trim((string) @file_get_contents($f));
    if (!preg_match('/^[a-f0-9]{32}$/', $cle)) {
        $cle = bin2hex(random_bytes(16));
        @file_put_contents($f, $cle, LOCK_EX);
    }
    return $cle;
}

/** Date lue dans un fichier préparé (« 2026-12-21 09:15 », ISO…), heure de Paris. Null si absente ou illisible. */
function prospection_lire_date(string $s): ?int {
    $s = trim($s);
    if ($s === '') return null;
    try {
        return (new DateTimeImmutable(str_replace('T', ' ', $s), new DateTimeZone('Europe/Paris')))->getTimestamp();
    } catch (Exception) {
        return null;
    }
}

/**
 * Import des e-mails préparés (JSON) : { "envois": [ { "ref", "objet", "texte", "envoyer_le", "relance", "suivi_ouverture" } ] }.
 * Chaque e-mail arrive « à valider » dans la fiche (ou directement programmé avec $valider, sauf date
 * illisible) ; un envoi déjà en attente pour la même fiche est remplacé.
 */
function prospection_importer_envois(string $contenu, bool $valider = false): array {
    $json = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $contenu), true);
    $lignes = is_array($json) ? ($json['envois'] ?? (array_is_list($json) ? $json : null)) : null;
    if (!is_array($lignes)) return ['ajoutes' => 0, 'remplaces' => 0, 'valides' => 0, 'erreurs' => ['Fichier illisible : un JSON avec une liste « envois » est attendu.']];

    return prospection_modifier(function (array &$d) use ($lignes, $valider) {
        $b = ['ajoutes' => 0, 'remplaces' => 0, 'valides' => 0, 'erreurs' => []];
        $index = [];
        foreach ($d['prospects'] as $i => $p) $index[$p['id']] = $i;
        foreach (array_slice($lignes, 0, 300) as $n => $l) {
            $ligne = 'Envoi ' . ($n + 1);
            if (!is_array($l)) { $b['erreurs'][] = $ligne . ' : format inattendu.'; continue; }
            $ref = preg_replace('/[^a-f0-9]/', '', (string) ($l['ref'] ?? ''));
            if (!isset($index[$ref])) { $b['erreurs'][] = $ligne . ' : fiche « ' . $ref . ' » introuvable.'; continue; }
            $p = &$d['prospects'][$index[$ref]];
            $ligne .= ' (' . $p['nom'] . ')';
            $objet = mb_substr(trim(preg_replace('/[\r\n]+/', ' ', (string) ($l['objet'] ?? ''))), 0, 150);
            $texte = mb_substr(trim(str_replace("\r\n", "\n", (string) ($l['texte'] ?? ''))), 0, 8000);
            if ($objet === '' || $texte === '') { $b['erreurs'][] = $ligne . ' : objet ou texte manquant.'; unset($p); continue; }
            if ($raison = prospection_envoi_bloque($p)) { $b['erreurs'][] = $ligne . ' : ignoré, ' . $raison . '.'; unset($p); continue; }
            $t = prospection_lire_date((string) ($l['envoyer_le'] ?? ''));
            if (($l['envoyer_le'] ?? '') !== '' && $t === null) { $b['erreurs'][] = $ligne . ' : date « ' . $l['envoyer_le'] . ' » illisible, à corriger avant validation.'; }
            $ok = $valider && !(($l['envoyer_le'] ?? '') !== '' && $t === null);
            $remplace = false;
            foreach ($p['programmes'] ?? [] as $k => $g) {
                if (in_array($g['statut'], ['a_valider', 'valide', 'echec'], true)) {
                    $p['programmes'][$k] = ['statut' => 'annule', 'raison' => 'Remplacé par un nouvel import.', 'maj' => time()] + $g;
                    $remplace = true;
                }
            }
            $p['programmes'][] = [
                'id' => bin2hex(random_bytes(5)), 't' => max(time(), $t ?? time()), 'objet' => $objet, 'texte' => $texte,
                'relance' => array_key_exists('relance', $l) ? (bool) $l['relance'] : !empty($p['envois']),
                'pixel' => array_key_exists('suivi_ouverture', $l) ? (bool) $l['suivi_ouverture'] : true,
                'statut' => $ok ? 'valide' : 'a_valider', 'cree' => time(), 'maj' => time(), 'source' => 'import', 'raison' => '',
                'note' => mb_substr(trim((string) ($l['pourquoi'] ?? '')), 0, 400),
            ];
            $p['historique'][] = ['t' => time(), 'x' => 'E-mail préparé importé, ' . ($ok ? 'programmé' : 'à valider') . ' : « ' . $objet . ' »'];
            $remplace ? $b['remplaces']++ : $b['ajoutes']++;
            if ($ok) $b['valides']++;
            unset($p);
        }
        prospection_prochain_maj($d);
        return $b;
    }) ?? ['ajoutes' => 0, 'remplaces' => 0, 'valides' => 0, 'erreurs' => ['Fichier des prospects inaccessible.']];
}

/**
 * Export pour préparer les relances avec Claude : tout ce qui aide à écrire un message juste
 * (activité, site, constats, notes, e-mails déjà envoyés), sans e-mail ni téléphone.
 */
function prospection_export_relances(array $prospects, array $tarifs): array {
    $d = fn(int $t) => date('Y-m-d H:i', $t);
    $f = $tarifs['formule']['options'];
    $lignes = [];
    foreach ($prospects as $p) {
        if (!empty($p['archive']) || in_array($p['etape'], ['gagne', 'perdu'], true)) continue;
        [$score] = prospection_score($p);
        $p += ['mail_texte' => '', 'mail_objet' => ''];
        $relanceModele = $p['envois'] ? prospection_relance($p, $tarifs) : prospection_modele($p, $tarifs);
        $lignes[] = [
            'ref' => $p['id'], 'nom' => $p['nom'], 'enseigne' => $p['enseigne'] ?? '',
            'famille' => PROSPECTION_FAMILLES[prospection_famille($p)] ?? '', 'metier' => ($p['metier'] ?? '') ?: (PROSPECTION_NAF[$p['naf']] ?? ''), 'naf' => $p['naf'],
            'commune' => $p['commune'], 'cp' => $p['cp'], 'km' => $p['km'] ?? 0,
            'creation' => $p['creation'], 'pack_creation_possible' => prospection_pack_creation($p, $tarifs),
            'site_url' => $p['site_url'], 'etat_site' => PROSPECTION_SITES[$p['site']] ?? $p['site'], 'constats_site' => $p['analyse']['constats'] ?? [],
            'potentiel' => $p['potentiel'] ?? '', 'justification' => $p['justification'] ?? '', 'accroche' => $p['accroche'] ?? '',
            'notes' => $p['notes'], 'premier_email_prepare' => ($p['mail_texte'] ?? '') !== '' ? ['objet' => $p['mail_objet'] ?? '', 'texte' => $p['mail_texte']] : null, 'offre_visee' => $p['offre'], 'demo' => $p['demo'] ?? '', 'demo_vue' => (bool) prospection_vues_demo($p),
            'page_realisations' => prospection_page_secteur($p),
            'etape' => PROSPECTION_ETAPES[$p['etape']] ?? $p['etape'], 'score' => $score,
            'peut_recevoir_un_email' => prospection_envoi_bloque($p) === '', 'blocage' => prospection_envoi_bloque($p),
            'a_relancer' => prospection_a_relancer($p), 'a_appeler' => prospection_a_appeler($p), 'relances_deja_faites' => prospection_nb_relances($p),
            // Texte envoyé : gardé dans l'envoi depuis décembre 2026 ; avant, celui rédigé à l'import (même objet)
            'envois' => array_map(fn($e) => ['date' => $d($e['t']), 'objet' => $e['objet'],
                'texte' => $e['texte'] ?? ((!empty($p['mail_texte']) && trim((string) ($p['mail_objet'] ?? '')) === trim((string) $e['objet'])) ? $p['mail_texte'] : null),
                'via' => $e['via'] ?? '', 'relance' => !empty($e['relance']),
                'ouvertures_reelles' => count(array_filter(prospection_ouvertures_reelles($p), fn($o) => ($o['envoi'] ?? '') === $e['id']))], $p['envois']),
            'clics' => array_map(fn($c) => ['date' => $d($c['t']), 'pages' => $c['pages'], 'duree_s' => $c['duree'], 'appareil' => $c['appareil'], 'demande' => (bool) $c['demande']], $p['clics']),
            'historique' => array_map(fn($h) => $d($h['t']) . ' · ' . $h['x'], array_slice($p['historique'], -15)),
            'envoi_deja_prevu' => array_map(fn($g) => ['statut' => PROSPECTION_PROGRAMMES[$g['statut']], 'date' => $d($g['t']), 'objet' => $g['objet']], prospection_programmes_en_attente($p)),
            'modele_actuel' => $relanceModele,
        ];
    }
    usort($lignes, fn($a, $b) => [$b['a_relancer'], $b['score']] <=> [$a['a_relancer'], $a['score']]);
    return [
        'export' => 'Pertec · prospection · préparation des relances',
        'date' => $d(time()), 'fuseau' => 'Europe/Paris',
        'consignes' => [
            'but' => 'Préparer un e-mail par prospect à recontacter, puis rendre un fichier JSON à importer dans l\'admin (Prospection › Envois programmés).',
            'format_retour' => ['envois' => [['ref' => 'identifiant « ref » du prospect', 'objet' => 'objet de l\'e-mail ; « Re: objet précédent » pour une relance dans le même fil', 'texte' => 'texte brut, signé Fabien Perrin', 'envoyer_le' => 'AAAA-MM-JJ HH:MM, heure de Paris', 'relance' => true, 'suivi_ouverture' => true, 'pourquoi' => 'une phrase pour Fabien : pourquoi ce message et ce moment']]],
            'regles' => [
                'N\'inventer aucun fait : pas de faux client, de faux témoignage ni de chiffre non sourcé. S\'appuyer seulement sur ce fichier et sur pertec.fr.',
                'Écrire « pertec.fr/... » pour les liens : ils deviennent automatiquement des liens personnels suivis.',
                'Pas d\'e-mail pour un prospect où « peut_recevoir_un_email » vaut false. Au plus une relance sans réponse : au-delà, proposer plutôt un appel.',
                'Envois en semaine de 8 h à 19 h ; une date en dehors part à la prochaine heure ouvrée. Étaler les envois.',
                'Garder la phrase de désinscription des premiers messages : « Pour ne plus recevoir de message de ma part, répondez simplement « stop ». »',
                'Chaque e-mail importé arrive « à valider » : Fabien relit, corrige et valide avant tout départ.',
            ],
        ],
        'offre' => [
            'formules' => array_map(fn($o) => ['nom' => $o['label'], 'location_mois' => $o['mensuel'], 'achat' => $o['achat'], 'description' => $o['description']], $f),
            'engagement_location_mois' => $tarifs['formule']['engagement'],
            'garantie_pagespeed' => $tarifs['garantie_pagespeed']['court'] ?? '',
            'liens_utiles' => ['pertec.fr/devis' => 'devis guidé en 5 questions', 'pertec.fr/devis-detaille?f=vitrine' => 'devis détaillé, formule présélectionnée (f = vitrine, pro, complet, ecommerce)', 'pertec.fr/pack-creation' => 'Pack Création pour les entreprises de moins de ' . ($tarifs['pack_creation']['age_max_mois'] ?? 12) . ' mois', 'pertec.fr/realisations' => 'réalisations'],
        ],
        'prospects' => $lignes,
    ];
}
