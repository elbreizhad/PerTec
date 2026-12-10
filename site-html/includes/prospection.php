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
    '85.59A' => 'Formation continue d\'adultes',
    '85.59B' => 'Autres enseignements',
    '80.20Z' => 'Systèmes de sécurité (télésurveillance)',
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

const PROSPECTION_REFERENCES = ['80.10Z', '80.20Z', '85.59A'];

function prospection_fichier(): string {
    return pertec_data_subdir('prospection') . '/prospects.json';
}

function prospection_charger(): array {
    $d = json_decode((string) @file_get_contents(prospection_fichier()), true);
    return is_array($d) ? $d + ['prospects' => [], 'synchro' => null] : ['prospects' => [], 'synchro' => null];
}

function prospection_enregistrer(array $d): bool {
    return @file_put_contents(prospection_fichier(), json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false;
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
    ftruncate($h, 0);
    rewind($h);
    fwrite($h, json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($h);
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
        'siren' => '', 'nom' => '', 'commune' => '', 'cp' => '', 'naf' => '', 'creation' => '', 'effectif' => '',
        'email' => '', 'site_url' => '', 'site' => 'inconnu',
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
    $detail['Secteur où j\'ai des références'] = in_array($p['naf'] ?? '', PROSPECTION_REFERENCES, true) ? 20 : 0;
    $detail['Dans l\'Eure'] = str_starts_with((string) ($p['cp'] ?? ''), '27') ? 15 : (preg_match('/^(76|14|28|78|95|61|50)/', (string) ($p['cp'] ?? '')) ? 5 : 0);
    $detail['Intérêt pour l\'e-mail'] = !empty($p['clics']) ? 15 : (!empty($p['ouvertures']) ? 5 : 0);
    return [min(100, 15 + array_sum($detail)), $detail];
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
 * Lien personnel vers pertec.fr pour un prospect.
 */
function prospection_lien(array $p, string $chemin): string {
    return rtrim(SITE_URL, '/') . $chemin . '?r=' . $p['code'];
}

/** Page de réalisations la plus parlante selon le secteur. */
function prospection_page_secteur(array $p): string {
    return match ($p['naf'] ?? '') {
        '80.10Z', '80.20Z' => '/secteurs/securite-privee',
        '85.59A', '85.59B' => '/secteurs/centre-formation-securite',
        '43.22A' => '/secteurs/plombier',
        '43.21A', '43.32A', '43.34Z', '45.20A' => '/secteurs/artisan',
        '86.90E' => '/secteurs/professions-liberales',
        '96.02A', '96.02B' => '/secteurs/coiffeur',
        '56.10A', '56.10C' => '/secteurs/restaurant',
        default => '/realisations',
    };
}

/**
 * Modèle d'e-mail adapté au secteur (texte modifiable avant l'envoi).
 */
function prospection_modele(array $p, array $tarifs): array {
    $naf = $p['naf'] ?? '';
    $prix = $tarifs['formule']['options'][$p['offre'] ?? 'vitrine']['mensuel'] ?? 59;
    $nom = $p['nom'] ?: 'votre entreprise';

    $constat = match ($p['site'] ?? 'inconnu') {
        'aucun' => "Je n'ai pas trouvé de site internet pour {$nom}.",
        'vieux' => "En visitant votre site, j'ai remarqué qu'il s'affiche mal sur téléphone, alors que la plupart des recherches se font aujourd'hui sur mobile.",
        default => "Je me permets de vous écrire au sujet de la présence en ligne de {$nom}.",
    };
    $accroche = match (true) {
        in_array($naf, ['80.10Z', '80.20Z'], true) => "Je suis développeur web à Évreux et j'ai réalisé plusieurs sites pour des sociétés de sécurité privée. J'ai aussi développé des outils gratuits pour le métier : planning d'agents, rapport de ronde et main courante.",
        in_array($naf, ['85.59A', '85.59B'], true) => "Je suis développeur web à Évreux et je travaille avec un centre de formation SSIAP : catalogue, calendrier des sessions et demandes d'inscription en ligne.",
        default => "Je suis développeur web à Évreux et je conçois des sites professionnels pour les entreprises locales : visibles sur Google, lisibles sur mobile, avec un formulaire de demande de devis.",
    };
    $formule = ($p['offre'] ?? 'vitrine') === 'vitrine' ? 'vitrine' : (($p['offre'] ?? '') === 'complet' ? 'complet' : 'e-commerce');

    $objet = $p['site'] === 'aucun' ? "Site internet pour {$nom}" : "Le site de {$nom}";
    $texte = "Bonjour,\n\n{$constat}\n\n{$accroche}\n\n"
        . "Quelques exemples de mes réalisations : pertec.fr" . prospection_page_secteur($p) . "\n\n"
        . "Un site {$formule} est proposé à partir de {$prix} € par mois, hébergement et maintenance compris.\n\n"
        . "Seriez-vous disponible pour un échange de 15 minutes ?\n\n"
        . "Bien cordialement,\n\nFabien Perrin\nPertec · développeur web à Évreux\npertec.fr\n\n"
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
    $html = preg_replace_callback('#(?:https?://)?pertec\.fr(/[^\s<,;)]*)?#', function ($m) use ($p) {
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
    return preg_replace_callback('#(?:https?://)?pertec\.fr(/[^\s,;)]*)?#', function ($m) use ($p) {
        $chemin = preg_replace('/[?&]r=p[a-z0-9]{6}/', '', $m[1] ?? '');
        return prospection_lien($p, $chemin === '' ? '/' : $chemin);
    }, $texte);
}
