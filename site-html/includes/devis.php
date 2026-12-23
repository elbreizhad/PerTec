<?php
/**
 * Devis en ligne - Pertec.fr
 * Calcul (toujours refait côté serveur à partir de config/tarifs.php), enregistrement,
 * recherche et rendu du document. Utilisé par /devis-handler.php, /devis-voir et l'admin.
 */
require_once __DIR__ . '/data.php';

const DEVIS_VALIDITE_JOURS = 30;
const DEVIS_FICHIER = 'devis.json';
const DEVIS_NUMERO_PLANCHER = 1240;

/** Identité du prestataire imprimée sur le devis (mentions obligatoires). */
function devis_prestataire(): array {
    return [
        'nom' => 'Pertec — Fabien Perrin',
        'activite' => 'Création de sites internet',
        'adresse' => 'Évreux (27000), France',
        'email' => 'contact@pertec.fr',
        'telephone' => PERTEC_TEL,
        'site' => 'pertec.fr',
        'siret' => '831 395 736 00018',
        'statut' => 'Micro-entreprise',
    ];
}

function devis_tarifs(): array {
    static $t = null;
    return $t ??= require dirname(__DIR__) . '/config/tarifs.php';
}


/** Données du simulateur (#simu-data) : formules et options, lues dans config/tarifs.php. */
function devis_simulation(): array {
    $tarifs = devis_tarifs();
    $formules = $tarifs['formule']['options'];
    $maintenance = $tarifs['maintenance'];
    $opts = fn(array $liste, array $champs) => array_map(
        fn($o) => array_filter([
            'label' => $o['label'],
            'd' => $o['description'],
            'm' => in_array('m', $champs, true) ? $o['mensuel'] : null,
            'a' => in_array('a', $champs, true) ? $o['achat'] : null,
            'p' => in_array('p', $champs, true) ? $o['prix'] : null,
            'v' => $o['villes'] ?? null,
            'in' => $o['inclus'] ?? null, // formules qui comprennent déjà l'option
        ], fn($v) => $v !== null),
        $liste
    );

    $simulation = [
        'engagement' => $tarifs['formule']['engagement'],
        'acompte' => $tarifs['achat']['acompte'],
        'maintMin' => $maintenance['minimum'],
        'heure' => $maintenance['heure'],
        'sansHeb' => $maintenance['sans_hebergement'],
        'maint' => array_map(fn($n) => [
            'label' => $n['label'], 'd' => $n['description'], 'dP' => $n['description_sans_hebergement'],
            'm' => $n['mensuel'], 'mE' => $n['ecommerce'],
        ], $maintenance['niveaux']),
        'formules' => array_map(fn($f) => array_filter([
            'label' => $f['label'], 'd' => $f['description'], 'm' => $f['mensuel'], 'a' => $f['achat'], 'badge' => $f['badge'], 'v' => $f['villes'] ?? 0,
        ], fn($v) => $v !== null), $formules),
        'montee' => array_map(fn($g) => [
            'vers' => $g['vers'], 'opts' => $opts($g['options'], ['m', 'a']),
        ], $tarifs['options_montee']['groupes']),
        'plus' => $opts($tarifs['options_plus']['options'], ['m', 'a']),
        'rec' => $opts($tarifs['options_recurrentes']['options'], ['m']),
        'uni' => $opts($tarifs['options_uniques']['options'], ['p']),
        'creation' => isset($tarifs['pack_creation']) ? [
            'label' => $tarifs['pack_creation']['label'],
            'age' => $tarifs['pack_creation']['age_max_mois'],
            'offerts' => $tarifs['pack_creation']['offerts'],
        ] : null,
    ];
    return $simulation;
}
function devis_euros(int|float $n): string {
    return number_format($n, 0, ',', ' ') . ' €';
}

/**
 * Calcule un devis à partir de la sélection du simulateur.
 * $sel : mode, f, maint, hebPerso, montee[], plus[], rec[], uni[] (clés de config/tarifs.php).
 * Retourne ['erreur' => '...'] si la sélection est invalide.
 */
function devis_calculer(array $sel): array {
    $t = devis_tarifs();
    $formules = $t['formule']['options'];
    $mode = ($sel['mode'] ?? '') === 'achat' ? 'achat' : 'location';
    $f = (string) ($sel['f'] ?? '');
    if (!isset($formules[$f])) {
        return ['erreur' => 'Formule inconnue'];
    }
    $liste = function ($cle) use ($sel): array {
        $v = $sel[$cle] ?? [];
        return is_array($v) ? array_values(array_unique(array_filter($v, 'is_string'))) : [];
    };
    $groupe = $t['options_montee']['groupes'][$f] ?? null;
    $montee = $groupe ? array_values(array_intersect($liste('montee'), array_keys($groupe['options']))) : [];
    $plus = array_values(array_intersect($liste('plus'), array_keys($t['options_plus']['options'])));
    $rec = array_values(array_intersect($liste('rec'), array_keys($t['options_recurrentes']['options'])));
    $uni = array_values(array_intersect($liste('uni'), array_keys($t['options_uniques']['options'])));
    // Pack Création : les prestations offertes sont ajoutées d'office, à 0 €
    $creation = !empty($sel['creation']) && isset($t['pack_creation']);
    $offerts = $creation ? array_values(array_intersect($t['pack_creation']['offerts'], array_keys($t['options_uniques']['options']))) : [];
    $uni = array_values(array_unique(array_merge($uni, $offerts)));

    $maint = $t['maintenance'];
    $niveau = isset($maint['niveaux'][$sel['maint'] ?? '']) ? $sel['maint'] : 'essentielle';
    $hebPerso = $mode === 'achat' && !empty($sel['hebPerso']);

    $lignes = [];
    $ajoute = function (string $libelle, string $detail, string $type, int $montant) use (&$lignes) {
        $lignes[] = compact('libelle', 'detail', 'type', 'montant');
    };
    $formule = $formules[$f];

    if ($mode === 'location') {
        $ajoute($formule['label'] . ' (location)', $formule['description'], 'mensuel', $formule['mensuel']);
        foreach ($montee as $k) { $o = $groupe['options'][$k]; $ajoute($o['label'], $o['description'], 'mensuel', $o['mensuel']); }
        foreach ($plus as $k) { $o = $t['options_plus']['options'][$k]; $ajoute($o['label'], devis_detail_option($o, $formule, $groupe, $montee), 'mensuel', $o['mensuel']); }
    } else {
        $ajoute($formule['label'] . ' (achat)', $formule['description'], 'unique', $formule['achat']);
        foreach ($montee as $k) { $o = $groupe['options'][$k]; $ajoute($o['label'], $o['description'], 'unique', $o['achat']); }
        foreach ($plus as $k) { $o = $t['options_plus']['options'][$k]; $ajoute($o['label'], devis_detail_option($o, $formule, $groupe, $montee), 'unique', $o['achat']); }
        $n = $maint['niveaux'][$niveau];
        $prix = ($f === 'ecommerce' ? $n['ecommerce'] : $n['mensuel']) - ($hebPerso ? $maint['sans_hebergement'] : 0);
        $ajoute('Maintenance ' . $n['label'] . ($hebPerso ? ' (sur votre hébergement)' : ''),
            $hebPerso ? $n['description_sans_hebergement'] : $n['description'], 'mensuel', $prix);
    }
    foreach ($rec as $k) {
        $o = $t['options_recurrentes']['options'][$k];
        $inclus = in_array($f, $o['inclus'] ?? [], true);
        $ajoute($o['label'], $o['description'] . ($inclus ? ' Inclus dans le ' . $formule['label'] . '.' : ''), 'mensuel', $inclus ? 0 : $o['mensuel']);
    }
    foreach ($uni as $k) {
        $o = $t['options_uniques']['options'][$k];
        $offert = in_array($k, $offerts, true);
        $ajoute($o['label'], $o['description'] . ($offert ? ' Offert avec le ' . $t['pack_creation']['label'] . ' (valeur ' . devis_euros($o['prix']) . ').' : ''), 'unique', $offert ? 0 : $o['prix']);
    }

    $unique = array_sum(array_map(fn($l) => $l['type'] === 'unique' ? $l['montant'] : 0, $lignes));
    $mensuel = array_sum(array_map(fn($l) => $l['type'] === 'mensuel' ? $l['montant'] : 0, $lignes));
    $acompte = $mode === 'achat' ? (int) round($unique * $t['achat']['acompte'] / 100) : 0;

    return [
        'mode' => $mode,
        'formule' => $f,
        'formule_label' => $formule['label'],
        'selection' => ['mode' => $mode, 'f' => $f, 'maint' => $niveau, 'hebPerso' => $hebPerso,
            'montee' => $montee, 'plus' => $plus, 'rec' => $rec, 'uni' => $uni, 'creation' => $creation],
        'lignes' => $lignes,
        'totaux' => ['unique' => $unique, 'mensuel' => $mensuel, 'acompte' => $acompte],
        'conditions' => array_merge(devis_conditions($mode, $hebPerso, $unique, $acompte), [$formule['label'] . ' : jusqu\'à ' . $formule['pages'] . ' pages' . (($formule['villes'] ?? 0) ? ' + ' . $formule['villes'] . ' pages villes' : '') . '. ' . $t['config']['pages_hors']], $creation
            ? [$t['pack_creation']['label'] . ' : réservé aux entreprises créées depuis moins de ' . $t['pack_creation']['age_max_mois'] . ' mois à la signature (date vérifiée avec le numéro SIRET).']
            : []),
    ];
}

/** Description d'une option « pour aller plus loin », avec le nombre de pages villes obtenu. */
function devis_detail_option(array $o, array $formule, ?array $groupe, array $montee): string {
    if (empty($o['villes'])) {
        return $o['description'];
    }
    $base = $formule['villes'] ?? 0;
    foreach ($montee as $k) {
        $base += $groupe['options'][$k]['villes'] ?? 0;
    }
    return $o['description'] . ' ' . ($base
        ? 'Vous en avez déjà ' . $base . ' avec le ' . $formule['label'] . ' : ' . ($base + $o['villes']) . ' pages villes au total.'
        : 'Le ' . $formule['label'] . ' n\'en comprend pas : vous aurez ' . $o['villes'] . ' pages villes.');
}

/** Prix d'une ligne pour l'affichage : « Offert », « 59 € » ou « 59 € / mois » (sans HTML). */
function devis_prix_ligne(array $l): string {
    if ($l['montant'] === 0 && $l['type'] === 'unique') {
        return 'Offert';
    }
    if ($l['montant'] === 0) {
        return 'Inclus'; // option mensuelle comprise dans la formule
    }
    return devis_euros($l['montant']) . ($l['type'] === 'mensuel' ? ' / mois' : '');
}

/** Conditions imprimées sous le tableau, selon le mode. */
function devis_conditions(string $mode, bool $hebPerso, int $unique, int $acompte): array {
    $t = devis_tarifs();
    $c = [];
    if ($mode === 'location') {
        $c[] = 'Location : abonnement mensuel, engagement de ' . $t['formule']['engagement'] . ' mois à compter de la mise en ligne. ' . $t['location']['apres'];
        $c[] = 'Compris dans l\'abonnement : nom de domaine, hébergement, HTTPS, sauvegardes, mises à jour et modifications illimitées (faites sous 48 h ouvrées).';
        if ($unique > 0) {
            $c[] = 'Prestations ponctuelles : payables à la livraison de la prestation.';
        }
    } else {
        $c[] = 'Achat : acompte de ' . $t['achat']['acompte'] . ' % à la commande (' . devis_euros($acompte) . '), solde à la mise en ligne. Le site vous appartient dès le paiement complet.';
        $c[] = 'Maintenance : obligatoire pendant ' . $t['maintenance']['minimum'] . ' mois à compter de la mise en ligne, puis sans engagement (résiliable avec un mois de préavis). Modifications hors forfait : ' . $t['maintenance']['heure'] . ' € de l\'heure.';
        if ($hebPerso) {
            $c[] = 'Hébergement et nom de domaine restent à votre charge chez votre prestataire ; vous me donnez un accès pour intervenir.';
        }
    }
    $c[] = 'Délai indicatif de mise en ligne : 3 à 4 semaines après réception de vos contenus et validation de la maquette.';
    $c[] = 'Devis établi à partir des informations saisies en ligne. Il est confirmé après un échange sur votre projet ; si le besoin réel diffère (nombre de pages, fonctionnalités), un devis mis à jour vous est proposé avant toute commande.';
    return $c;
}

/** Lit et modifie la liste des devis sous verrou. $fn reçoit la liste et la retourne modifiée. */
function devis_modifier(callable $fn): mixed {
    $fichier = pertec_data_file(DEVIS_FICHIER);
    $h = fopen($fichier, 'c+');
    if (!$h) {
        throw new RuntimeException('Fichier des devis inaccessible');
    }
    flock($h, LOCK_EX);
    $contenu = stream_get_contents($h);
    $liste = $contenu ? (json_decode($contenu, true) ?: []) : [];
    $resultat = null;
    $liste = $fn($liste, $resultat);
    $json = json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json !== false) { // jamais de fichier vidé si l'encodage échoue
        ftruncate($h, 0);
        rewind($h);
        fwrite($h, $json);
        fflush($h);
    }
    flock($h, LOCK_UN);
    fclose($h);
    return $resultat;
}

function devis_tous(): array {
    $fichier = pertec_data_file(DEVIS_FICHIER);
    return is_file($fichier) ? (json_decode(file_get_contents($fichier), true) ?: []) : [];
}

/** Enregistre un devis calculé avec les coordonnées du client ; retourne le devis complet (numéro, jeton). */
function devis_enregistrer(array $calcul, array $client, string $ip = ''): array {
    return devis_modifier(function (array $liste, &$devis) use ($calcul, $client, $ip) {
        $annee = date('Y');
        // Numéro toujours croissant (jamais réutilisé), mais avec un écart aléatoire
        // et un départ à partir de DEVIS_NUMERO_PLANCHER : pas de « D2026-0001 »
        $max = 0;
        foreach ($liste as $d) {
            if (preg_match('/^D' . $annee . '-(\d+)$/', $d['numero'] ?? '', $m)) {
                $max = max($max, (int) $m[1]);
            }
        }
        $n = max($max, DEVIS_NUMERO_PLANCHER) + random_int(3, 19);
        $devis = $calcul + [
            'numero' => sprintf('D%s-%04d', $annee, $n),
            'jeton' => bin2hex(random_bytes(16)),
            'date' => date('c'),
            'validite' => date('Y-m-d', strtotime('+' . DEVIS_VALIDITE_JOURS . ' days')),
            'client' => $client,
            'lu' => false,
            'statut' => 'envoye',
            'ip' => $ip,
        ];
        $liste[] = $devis;
        return $liste;
    });
}

function devis_par_jeton(string $jeton): ?array {
    if (!preg_match('/^[a-f0-9]{32}$/', $jeton)) {
        return null;
    }
    foreach (devis_tous() as $d) {
        if (hash_equals($d['jeton'] ?? '', $jeton)) {
            return $d;
        }
    }
    return null;
}

function devis_date_fr(string $date): string {
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $ts = strtotime($date);
    return (int) date('j', $ts) . ' ' . $mois[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

/** Lien public vers le document (à envoyer au client). */
function devis_lien(array $d, string $base = 'https://pertec.fr'): string {
    return rtrim($base, '/') . '/devis-voir?t=' . $d['jeton'];
}

/** Version texte (corps d'e-mail sans HTML). */
function devis_texte(array $d): string {
    $p = devis_prestataire();
    $tva = devis_tarifs()['config']['tva_mention'];
    $l = ["DEVIS n° {$d['numero']} du " . devis_date_fr($d['date']), "Valable jusqu'au " . devis_date_fr($d['validite']), ''];
    foreach ($d['lignes'] as $ligne) {
        $l[] = '- ' . $ligne['libelle'] . ' : ' . devis_prix_ligne($ligne);
    }
    $l[] = '';
    if ($d['totaux']['unique']) {
        $l[] = 'Total à payer une fois : ' . devis_euros($d['totaux']['unique']);
    }
    if ($d['totaux']['mensuel']) {
        $l[] = 'Total mensuel : ' . devis_euros($d['totaux']['mensuel']) . ' / mois';
    }
    if ($d['totaux']['acompte']) {
        $l[] = 'Acompte à la commande : ' . devis_euros($d['totaux']['acompte']);
    }
    $l[] = $tva;
    $l[] = '';
    foreach ($d['conditions'] as $c) {
        $l[] = '• ' . $c;
    }
    $l[] = '';
    $l[] = $p['nom'] . ' · ' . $p['activite'] . ' · ' . $p['adresse'] . ' · SIRET ' . $p['siret'];
    return implode("\n", $l);
}

/**
 * Document HTML du devis (page /devis-voir et e-mail). Styles en ligne pour les messageries.
 */
function devis_document(array $d): string {
    $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    $p = devis_prestataire();
    $c = $d['client'];
    $tva = devis_tarifs()['config']['tva_mention'];
    $td = 'padding:10px 12px;border-bottom:1px solid #e6e4de;vertical-align:top;';
    $h = '<div class="devis-doc" style="font-family:Inter,Arial,sans-serif;color:#0e0e16;max-width:760px;margin:0 auto;font-size:14px;line-height:1.5;">';
    $h .= '<table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:24px;"><tr>'
        . '<td style="vertical-align:top;"><div style="font-size:22px;font-weight:800;letter-spacing:-0.02em;">Per<span style="color:#7c3aed;">tec</span></div>'
        . '<div style="color:#565b6b;font-size:13px;">' . $e($p['nom']) . '<br>' . $e($p['activite']) . '<br>' . $e($p['adresse']) . '<br>' . $e($p['telephone']) . ' · ' . $e($p['email']) . ' · ' . $e($p['site']) . '<br>SIRET ' . $e($p['siret']) . ' · ' . $e($p['statut']) . '</div></td>'
        . '<td style="vertical-align:top;text-align:right;"><div style="font-size:24px;font-weight:800;">DEVIS</div>'
        . '<div style="font-size:13px;color:#565b6b;">N° <strong style="color:#0e0e16;">' . $e($d['numero']) . '</strong><br>Du ' . $e(devis_date_fr($d['date'])) . '<br>Valable jusqu\'au ' . $e(devis_date_fr($d['validite'])) . '</div></td>'
        . '</tr></table>';
    $h .= '<div style="background:#f6f5f1;border-radius:12px;padding:14px 16px;margin-bottom:24px;"><div style="font-size:12px;color:#565b6b;">Pour</div><strong>' . $e($c['entreprise'] ?: $c['nom']) . '</strong><br>'
        . ($c['entreprise'] ? $e($c['nom']) . '<br>' : '') . $e($c['email']) . ($c['telephone'] ? ' · ' . $e($c['telephone']) : '') . ($c['ville'] ? '<br>' . $e($c['ville']) : '') . '</div>';
    $h .= '<table style="width:100%;border-collapse:collapse;margin-bottom:16px;"><thead><tr>'
        . '<th style="' . $td . 'text-align:left;font-size:12px;color:#565b6b;font-weight:600;border-bottom:2px solid #0e0e16;">Désignation</th>'
        . '<th style="' . $td . 'text-align:right;font-size:12px;color:#565b6b;font-weight:600;border-bottom:2px solid #0e0e16;white-space:nowrap;">Prix HT</th></tr></thead><tbody>';
    foreach ($d['lignes'] as $l) {
        $h .= '<tr><td style="' . $td . '"><strong>' . $e($l['libelle']) . '</strong><br><span style="color:#565b6b;font-size:13px;">' . $e($l['detail']) . '</span></td>'
            . '<td style="' . $td . 'text-align:right;white-space:nowrap;font-weight:600;">' . ($l['type'] === 'mensuel' && $l['montant'] > 0 ? $e(devis_euros($l['montant'])) . '<span style="font-weight:400;color:#565b6b;"> / mois</span>' : $e(devis_prix_ligne($l))) . '</td></tr>';
    }
    $h .= '</tbody></table>';
    $tot = $d['totaux'];
    $h .= '<table style="margin-left:auto;border-collapse:collapse;min-width:280px;margin-bottom:8px;">';
    if ($tot['unique']) {
        $h .= '<tr><td style="padding:6px 12px;">Total à payer une fois</td><td style="padding:6px 12px;text-align:right;font-weight:800;font-size:16px;white-space:nowrap;">' . $e(devis_euros($tot['unique'])) . '</td></tr>';
    }
    if ($tot['mensuel']) {
        $h .= '<tr><td style="padding:6px 12px;">Total mensuel</td><td style="padding:6px 12px;text-align:right;font-weight:800;font-size:16px;white-space:nowrap;">' . $e(devis_euros($tot['mensuel'])) . ' / mois</td></tr>';
    }
    if ($tot['acompte']) {
        $h .= '<tr><td style="padding:6px 12px;color:#565b6b;">dont acompte à la commande</td><td style="padding:6px 12px;text-align:right;color:#565b6b;white-space:nowrap;">' . $e(devis_euros($tot['acompte'])) . '</td></tr>';
    }
    $h .= '</table><p style="text-align:right;font-size:12px;color:#565b6b;margin:0 0 24px;">' . $e($tva) . '</p>';
    $h .= '<div style="font-size:13px;color:#2a2b36;"><strong>Conditions</strong><ul style="padding-left:18px;margin:6px 0 24px;">';
    foreach ($d['conditions'] as $cond) {
        $h .= '<li style="margin-bottom:4px;">' . $e($cond) . '</li>';
    }
    $h .= '</ul></div>';
    $h .= '<table role="presentation" style="width:100%;border-collapse:collapse;font-size:13px;"><tr>'
        . '<td style="width:50%;vertical-align:top;padding-right:12px;color:#565b6b;">Pour accepter ce devis : répondez simplement à l\'e-mail qui vous l\'a envoyé, ou renvoyez-le daté et signé avec la mention « Bon pour accord ».</td>'
        . '<td style="width:50%;vertical-align:top;border:1px dashed #b9b6ad;border-radius:10px;padding:12px;height:90px;">Date, signature et « Bon pour accord » :</td>'
        . '</tr></table>';
    $h .= '</div>';
    return $h;
}
