<?php
require_once __DIR__ . '/coordonnees.php';
// Heures affichées et dates des statistiques à l'heure de Paris (le serveur est en UTC).
date_default_timezone_set('Europe/Paris');
/**
 * Emplacement du site - Pertec.fr
 *
 * SITE_BASE = '/V2' tant que cette version est en aperçu à pertec.fr/V2/ :
 *  - les liens internes (/contact, /images/...) sont réécrits en /V2/... à l'affichage ;
 *  - les pages sont marquées noindex (Google indexe seulement le site actuel) ;
 *  - les visites ne sont pas comptées dans les statistiques ;
 *  - les données (messages, réglages) restent celles du site actuel (../../pertec-data).
 * Pour mettre la V2 en ligne à la racine : copier son contenu à la racine, SITE_BASE devient '' tout seul.
 */
if (!defined('SITE_BASE')) {
    // Détecté automatiquement : '/V2' seulement si le site est dans un dossier « V2 ».
    // Copié à la racine lors de la bascule, il devient '' sans rien modifier :
    // impossible de mettre en ligne un site marqué noindex par oubli.
    define('SITE_BASE', basename(dirname(__DIR__)) === 'V2' ? '/V2' : '');
}

/**
 * Réécrit les liens absolus internes de la page vers SITE_BASE.
 * Les liens complets (https://pertec.fr/...) ne changent pas : canonical et
 * données structurées désignent toujours les adresses définitives.
 */
function site_base_reecrire(string $html): string {
    if (SITE_BASE === '') {
        return $html;
    }
    $exclus = '(?!/|V2/|admin/|demos/|padel-sporting-club-demo/)';
    $html = preg_replace('#\b(href|src|action|poster|data-src)="/' . $exclus . '#', '$1="' . SITE_BASE . '/', $html);
    $html = preg_replace("#url\\((['\"]?)/" . $exclus . "#", 'url($1' . SITE_BASE . '/', $html);
    return $html;
}

/**
 * Ajoute les données structurées FAQPage à partir des blocs .faq-item de la page,
 * pour que Google et les assistants IA repèrent les questions-réponses.
 */
function faq_schema_injecter(string $html): string {
    if (strpos($html, 'faq-question') === false || strpos($html, '"FAQPage"') !== false) {
        return $html;
    }
    preg_match_all('#class="faq-question"[^>]*>\s*<span>(.*?)</span>.*?class="faq-answer"[^>]*>(.*?)</div>#s', $html, $m, PREG_SET_ORDER);
    $questions = [];
    foreach ($m as [, $q, $r]) {
        $q = trim(html_entity_decode(strip_tags($q), ENT_QUOTES, 'UTF-8'));
        $r = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($r), ENT_QUOTES, 'UTF-8')));
        if ($q !== '' && $r !== '') {
            $questions[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $r]];
        }
    }
    if (!$questions) {
        return $html;
    }
    $json = json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $questions], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return preg_replace('#</body>#', '<script type="application/ld+json">' . $json . "</script>\n</body>", $html, 1);
}

/**
 * Fil d'Ariane (BreadcrumbList) des pages de 2e niveau : secteurs, villes, conseils, outils.
 * Le nom de la page vient de son <title>, sans la marque ni le prix.
 */
function fil_ariane_injecter(string $html): string {
    $parents = [
        'secteurs' => ['Secteurs', '/secteurs/'],
        'creation-site-internet' => ['Zone d\'intervention', '/zone-intervention'],
        'conseils' => ['Conseils', '/conseils/'],
        'outils' => ['Outils gratuits', '/outils/'],
    ];
    if (strpos($html, '"BreadcrumbList"') !== false
        || !preg_match('#<link rel="canonical" href="https://pertec\.fr/([a-z0-9-]+)/([a-z0-9-]+)"#', $html, $c)
        || !isset($parents[$c[1]])
        || !preg_match('#<title>(.*?)</title>#s', $html, $t)) {
        return $html;
    }
    $nom = html_entity_decode($t[1], ENT_QUOTES, 'UTF-8');
    $nom = trim(preg_replace('/\s*(\| Pertec|·.*)$/u', '', $nom));
    [$parentNom, $parentUrl] = $parents[$c[1]];
    $json = json_encode(schema_fil_ariane([[$parentNom, $parentUrl], [$nom, '/' . $c[1] . '/' . $c[2]]]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return preg_replace('#</head>#', '<script type="application/ld+json">' . $json . "</script>\n</head>", $html, 1);
}

/**
 * BreadcrumbList à partir de [[nom, chemin], ...] (l'accueil est ajouté en tête).
 */
function schema_fil_ariane(array $etapes): array {
    $items = [];
    foreach (array_merge([['Accueil', '/']], $etapes) as $i => [$nom, $chemin]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $nom, 'item' => 'https://pertec.fr' . $chemin];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

/**
 * Page de liste (CollectionPage + ItemList) à partir de [[nom, url absolue ou chemin], ...].
 */
function schema_collection(string $nom, string $chemin, array $elements): string {
    $items = [];
    foreach ($elements as $i => [$n, $u]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $n, 'url' => strpos($u, 'http') === 0 ? $u : 'https://pertec.fr' . $u];
    }
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $nom,
        'url' => 'https://pertec.fr' . $chemin,
        'inLanguage' => 'fr-FR',
        'isPartOf' => ['@type' => 'WebSite', 'name' => 'Pertec', 'url' => 'https://pertec.fr/'],
        'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($items), 'itemListElement' => $items],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

/**
 * Traitement final de chaque page (appelé par includes/header.php).
 */
function page_finaliser(string $html): string {
    return site_base_reecrire(fil_ariane_injecter(faq_schema_injecter(tarifs_jetons($html))));
}

/**
 * Remplace les jetons de prix ({{vitrine}}, {{pro}}, {{complet}}, {{ecommerce}},
 * {{maintenance}}, {{maintenance_min}}, {{engagement}}) par les valeurs de config/tarifs.php.
 * Permet d'écrire un prix dans un titre, une meta ou une FAQ sans le recopier :
 * changer la grille met tout le site à jour.
 */
function tarifs_jetons(string $html): string {
    if (strpos($html, '{{') === false) {
        return $html;
    }
    static $jetons = null;
    if ($jetons === null) {
        $t = require dirname(__DIR__) . '/config/tarifs.php';
        $jetons = [
            '{{maintenance}}' => (string) $t['maintenance']['mensuel'],
            '{{maintenance_min}}' => (string) $t['maintenance']['minimum'],
            '{{engagement}}' => (string) $t['formule']['engagement'],
        ];
        foreach ($t['formule']['options'] as $id => $f) {
            $jetons['{{' . $id . '}}'] = (string) $f['mensuel'];
        }
    }
    return strtr($html, $jetons);
}
