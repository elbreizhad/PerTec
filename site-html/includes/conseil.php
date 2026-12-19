<?php
/**
 * Devis guidé (/devis) : cinq questions simples -> une formule conseillée.
 * Les prix et les règles viennent de config/tarifs.php. La même logique existe en JS
 * (js/devis-guide.js) pour l'affichage instantané ; ce fichier sert au serveur (e-mails, admin)
 * et fournit à la page les questions et les textes des raisons (source unique des textes).
 */

/** Questions et réponses possibles (clé => [libellé, précision]). */
function conseil_questions(array $tarifs): array {
    $pc = $tarifs['pack_creation'] ?? null;
    return [
        ['k' => 'but', 'multi' => true, 'q' => 'Qu\'attendez-vous de votre site ?', 'h' => 'Cochez tout ce qui compte pour vous. Il n\'y a pas de mauvaise réponse.', 'o' => [
            'trouve' => ['search', 'Qu\'on me trouve sur Google', 'Les gens qui cherchent mon métier près de chez eux'],
            'devis' => ['doc', 'Recevoir des demandes de devis', 'Avec les bonnes infos dès le premier message'],
            'rdv' => ['cal', 'Qu\'on prenne rendez-vous seul', 'Sans m\'appeler, à n\'importe quelle heure'],
            'vente' => ['cart', 'Vendre en ligne', 'Les clients paient directement sur le site'],
            'ia' => ['chat', 'Répondre le soir et le week-end', 'Un assistant répond aux questions à ma place'],
            'nsp' => ['q', 'Je ne sais pas encore', 'Pas de souci, je vous guide'],
        ]],
        ['k' => 'services', 'q' => 'Combien de services différents proposez-vous ?', 'h' => 'Par exemple pour un plombier : dépannage, chauffe-eau, salle de bain… Chacun peut avoir sa page.', 'o' => [
            'peu' => ['one', '1 à 3', 'Un métier, quelques prestations'],
            'moyen' => ['few', '4 à 8', 'Plusieurs prestations bien distinctes'],
            'beaucoup' => ['many', 'Plus de 8', 'Une offre large ou plusieurs métiers'],
        ]],
        ['k' => 'zone', 'q' => 'Où sont vos clients ?', 'h' => 'Cela décide si on crée une page pour chaque ville que vous couvrez.', 'o' => [
            'ville' => ['pin', 'Surtout dans ma ville', 'Évreux, Vernon, Louviers…'],
            'villes' => ['map', 'Dans plusieurs villes autour', 'Je me déplace dans un secteur'],
            'france' => ['globe', 'Partout en France', 'Je travaille à distance ou je livre'],
        ]],
        ['k' => 'existant', 'q' => 'Avez-vous déjà un site ?', 'h' => '', 'o' => array_filter([
            'non' => ['plus', 'Non, ce sera le premier', ''],
            'creation' => $pc ? ['plus', 'Non, et mon entreprise a moins de ' . $pc['age_max_mois'] . ' mois', conseil_pack_offerts($tarifs) . ' offerts'] : null,
            'oui' => ['redo', 'Oui, mais il ne m\'apporte rien', 'On repart sur de bonnes bases'],
        ])],
        ['k' => 'paie', 'q' => 'Comment préférez-vous payer ?', 'h' => 'Même site, même qualité : seule la façon de payer change.', 'o' => [
            'mois' => ['month', 'Un petit montant chaque mois', 'Rien à avancer, tout est compris'],
            'achat' => ['euro', 'Une fois, et le site est à moi', 'Puis une maintenance mensuelle'],
            'nsp' => ['q', 'Je ne sais pas, conseillez-moi', 'Je vous chiffre les deux'],
        ]],
    ];
}

/** « Création de logo et fiche Google » (prestations offertes du Pack Création). */
function conseil_pack_offerts(array $tarifs): string {
    $pc = $tarifs['pack_creation'] ?? null;
    if (!$pc) return '';
    $noms = array_map(fn($k) => $k === 'gmb' ? 'fiche Google' : lcfirst($tarifs['options_uniques']['options'][$k]['label']), $pc['offerts']);
    return ucfirst(implode(' et ', $noms));
}

/** Textes des raisons, avec les chiffres de la grille. */
function conseil_raisons(array $tarifs): array {
    $f = $tarifs['formule']['options'];
    $ia = $tarifs['options_recurrentes']['options']['assistant'];
    $pc = $tarifs['pack_creation'] ?? null;
    $valeurPack = $pc ? array_sum(array_map(fn($k) => $tarifs['options_uniques']['options'][$k]['prix'], $pc['offerts'])) : 0;
    return [
        'vente' => 'Vous voulez vendre en ligne : il faut la boutique, avec paiement sécurisé et gestion des stocks.',
        'rdv' => 'Vous voulez que vos clients réservent seuls : la réservation en ligne est comprise dans le Site Complet.',
        'rdv_ecom' => 'La réservation en ligne n\'est pas dans la formule E-commerce : on regarde ensemble la meilleure solution pour vos rendez-vous.',
        'villes' => 'Vous travaillez dans plusieurs villes : le Site Complet crée ' . $f['complet']['villes'] . ' pages, une par ville, pour ressortir quand on cherche votre métier là-bas.',
        'beaucoup' => 'Avec plus de 8 services, chacun a sa page : il faut jusqu\'à ' . $f['complet']['pages'] . ' pages.',
        'devis' => 'Vous voulez des demandes de devis : le formulaire de devis détaillé est compris dès le Site Pro.',
        'moyen' => 'Avec 4 à 8 services, une page par service vous fait ressortir sur chacun : il faut jusqu\'à ' . $f['pro']['pages'] . ' pages.',
        'trouve' => 'Pour être trouvé dans votre ville, le Site Vitrine suffit : ' . $f['vitrine']['pages'] . ' pages bien construites et le référencement de base.',
        'ia_inclus' => 'L\'assistant qui répond le soir et le week-end est déjà compris dans cette formule.',
        'ia_complet' => 'Vous voulez l\'assistant 24 h/24 : en option sur le Site Pro (' . $f['pro']['mensuel'] . ' + ' . $ia['mensuel'] . ' €), il revient plus cher que le Site Complet (' . $f['complet']['mensuel'] . ' €) qui le contient déjà.',
        'ia_option' => 'L\'assistant 24 h/24 s\'ajoute en option, ' . $ia['mensuel'] . ' €/mois.',
        'defaut' => 'Vous ne savez pas encore : on part sur l\'essentiel, et le site pourra grandir plus tard sans tout refaire.',
        'creation' => $pc ? 'Votre entreprise a moins de ' . $pc['age_max_mois'] . ' mois : ' . lcfirst(conseil_pack_offerts($tarifs)) . ' sont offerts (' . $pc['label'] . ', ' . $valeurPack . ' € de valeur).' : '',
        'existant' => 'Vous avez déjà un site : je l\'analyse gratuitement avant, pour garder ce qui marche.',
        'paie_nsp' => 'Pour le paiement, je vous chiffre les deux : la location ne demande rien à avancer, l\'achat peut revenir moins cher si vous gardez le site plusieurs années.',
    ];
}

/**
 * Formule conseillée d'après les réponses.
 * Retourne ['f' => clé formule, 'ia' => assistant en option ?, 'raisons' => [clés], 'alt' => formule moins chère ou null].
 */
function conseil_calculer(array $r, array $tarifs): array {
    $f = $tarifs['formule']['options'];
    $ia = $tarifs['options_recurrentes']['options']['assistant'];
    $but = array_values(array_intersect((array) ($r['but'] ?? []), ['trouve', 'devis', 'rdv', 'vente', 'ia', 'nsp']));
    $ordre = ['vitrine', 'pro', 'complet', 'ecommerce'];
    $niveau = 0;
    $raisons = [];
    $monte = function (string $formule, string $raison) use (&$niveau, &$raisons, $ordre) {
        $niveau = max($niveau, array_search($formule, $ordre, true));
        $raisons[] = $raison;
    };
    $a = fn(string $k) => in_array($k, $but, true);

    if ($a('vente')) $monte('ecommerce', 'vente');
    if ($a('rdv')) $monte('complet', $a('vente') ? 'rdv_ecom' : 'rdv');
    if (($r['zone'] ?? '') === 'villes') $monte('complet', 'villes');
    if (($r['services'] ?? '') === 'beaucoup') $monte('complet', 'beaucoup');
    if ($a('devis')) $monte('pro', 'devis');
    if (($r['services'] ?? '') === 'moyen') $monte('pro', 'moyen');
    if ($a('trouve') && !$raisons) $raisons[] = 'trouve';
    $formule = $ordre[$niveau];

    $iaOption = false;
    if ($a('ia')) {
        if (in_array($formule, $ia['inclus'], true)) {
            $raisons[] = 'ia_inclus';
        } elseif ($f[$formule]['mensuel'] + $ia['mensuel'] > $f['complet']['mensuel']) {
            $formule = 'complet';
            $raisons[] = 'ia_complet';
        } else {
            $iaOption = true;
            $raisons[] = 'ia_option';
        }
    }
    if (!$raisons) $raisons[] = 'defaut';
    if (($r['existant'] ?? '') === 'creation' && isset($tarifs['pack_creation'])) $raisons[] = 'creation';
    if (($r['existant'] ?? '') === 'oui') $raisons[] = 'existant';
    if (($r['paie'] ?? '') === 'nsp') $raisons[] = 'paie_nsp';

    // Formule moins chère proposée seulement si aucun besoin exprimé ne l'exclut
    $alt = null;
    if ($formule === 'complet' && !$a('rdv') && !$a('ia') && ($r['zone'] ?? '') !== 'villes' && ($r['services'] ?? '') !== 'beaucoup') $alt = 'pro';
    if ($formule === 'pro' && !$a('devis') && !$a('ia')) $alt = 'vitrine';

    return ['f' => $formule, 'ia' => $iaOption, 'raisons' => $raisons, 'alt' => $alt];
}

/** Réponses en clair, pour l'e-mail et l'admin. */
function conseil_reponses_texte(array $r, array $tarifs): string {
    $lignes = [];
    foreach (conseil_questions($tarifs) as $q) {
        $v = $r[$q['k']] ?? null;
        $vals = array_filter((array) $v, fn($x) => is_string($x) && isset($q['o'][$x]));
        $lignes[] = '- ' . $q['q'] . ' ' . ($vals ? implode(', ', array_map(fn($x) => $q['o'][$x][1], $vals)) : '(pas de réponse)');
    }
    return implode("\n", $lignes);
}

/** Prix en clair de la formule conseillée, selon le mode de paiement choisi. */
function conseil_prix_texte(array $c, array $r, array $tarifs): string {
    $f = $tarifs['formule']['options'][$c['f']];
    $ia = $tarifs['options_recurrentes']['options']['assistant']['mensuel'];
    if (($r['paie'] ?? '') === 'achat') {
        $m = $tarifs['maintenance'];
        $maint = min(array_map(fn($n) => $c['f'] === 'ecommerce' ? $n['ecommerce'] : $n['mensuel'], $m['niveaux']));
        return number_format($f['achat'], 0, ',', ' ') . ' € à l\'achat, puis maintenance dès ' . $maint . ' €/mois (' . $m['minimum'] . ' mois minimum)' . ($c['ia'] ? ', + assistant IA ' . $ia . ' €/mois' : '');
    }
    return ($f['mensuel'] + ($c['ia'] ? $ia : 0)) . ' €/mois tout compris en location (engagement ' . $tarifs['formule']['engagement'] . ' mois)';
}
