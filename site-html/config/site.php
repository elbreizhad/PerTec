<?php
require_once dirname(__DIR__) . '/includes/base.php';
/**
 * Informations publiques de l'entreprise - Pertec.fr
 */
define('GOOGLE_BUSINESS_URL', 'https://share.google/1zmYXb6xcFvamXHV8');

// Lien proposé aux utilisateurs des outils gratuits pour laisser un avis.
// Idéalement le lien direct « Demander des avis » de la fiche Google Business Profile
// (forme https://g.page/r/.../review) : il ouvre directement la fenêtre de notation.
define('GOOGLE_AVIS_URL', GOOGLE_BUSINESS_URL);

// Code de vérification Google Search Console (méthode « balise HTML »).
// Inutile si le domaine est vérifié par DNS. Exemple : 'AbC123...'
define('GOOGLE_SITE_VERIFICATION', '');

/**
 * Avis clients affichés sur l'accueil.
 * Uniquement de vrais avis, recopiés tels quels (ex. depuis la fiche Google).
 * La section reste masquée tant que la liste est vide.
 * Format : ['nom' => 'Prénom N.', 'entreprise' => 'Société', 'texte' => '...', 'note' => 5]
 */
$avisClients = [
    ['nom' => 'Khaled', 'entreprise' => 'Vigi Prestance', 'note' => 5, 'texte' => 'Vraiment satisfait du travail de Fabien, très professionnel, réactif, à l\'écoute du besoin client, je recommande.'],
    ['nom' => 'Charaf', 'entreprise' => 'Solution Sécurité', 'note' => 5, 'texte' => 'Je recommande la société PerTec ! Un travail de grande qualité, un résultat professionnel et moderne […]'],
];

// Adresse stable de la fiche Google (identifiant Knowledge Graph), pour les données structurées
define('GOOGLE_BUSINESS_KG', 'https://www.google.com/search?kgmid=/g/11gbxc2zk6');

/**
 * Fiche entreprise Schema.org : une seule adresse, à Évreux.
 * Les pages villes y font référence au lieu de déclarer de fausses adresses.
 */
function schema_entreprise(): array {
    return [
        '@type' => 'ProfessionalService',
        '@id' => 'https://pertec.fr/#entreprise',
        'name' => 'Pertec',
        'alternateName' => 'Pertec - Création de sites internet',
        'description' => 'Création de sites internet clé en main à Évreux et dans l\'Eure, et sites pour les entreprises de sécurité privée partout en France.',
        'url' => 'https://pertec.fr',
        'image' => 'https://pertec.fr/images/logo-pertec.svg',
        'email' => 'contact@pertec.fr',
        'telephone' => PERTEC_TEL_INTL,
        'priceRange' => 'À partir de {{vitrine}} €/mois',
        'openingHours' => 'Mo-Fr 09:00-18:00',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Évreux',
            'postalCode' => '27000',
            'addressRegion' => 'Normandie',
            'addressCountry' => 'FR',
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 49.0247, 'longitude' => 1.1508],
        'areaServed' => [
            [
                '@type' => 'GeoCircle',
                'geoMidpoint' => ['@type' => 'GeoCoordinates', 'latitude' => 49.0247, 'longitude' => 1.1508],
                'geoRadius' => '80000',
            ],
            ['@type' => 'Country', 'name' => 'France'],
        ],
        'serviceType' => ['Création site internet', 'Site vitrine', 'Site e-commerce', 'Référencement local', 'Site internet pour entreprise de sécurité privée'],
        'founder' => ['@id' => 'https://pertec.fr/a-propos#fabien-perrin'],
        'sameAs' => [GOOGLE_BUSINESS_KG],
    ];
}

/**
 * JSON-LD de l'entreprise (page d'accueil).
 */
function schema_entreprise_json(): string {
    return json_encode(['@context' => 'https://schema.org'] + schema_entreprise(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

/**
 * JSON-LD d'une page ville : le service proposé dans cette ville,
 * fourni par l'entreprise basée à Évreux.
 */
function schema_service_ville(string $ville, string $slug): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Création de site internet à ' . $ville,
        'serviceType' => 'Création de site internet',
        'url' => 'https://pertec.fr/creation-site-internet/' . $slug,
        'areaServed' => ['@type' => 'City', 'name' => $ville],
        'offers' => [
            '@type' => 'Offer',
            'price' => '{{vitrine}}',
            'priceCurrency' => 'EUR',
            'description' => 'Site internet à partir de {{vitrine}} €/mois (engagement {{engagement}} mois)',
            'priceSpecification' => [
                '@type' => 'UnitPriceSpecification',
                'price' => '{{vitrine}}',
                'priceCurrency' => 'EUR',
                'unitCode' => 'MON',
                'billingDuration' => 'P24M'
            ]
        ],
        'provider' => schema_entreprise(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

/**
 * JSON-LD d'une page métier ou secteur : le service proposé à ce métier.
 */
function schema_service_metier(string $metier, string $chemin, string $zone = 'Normandie'): string {
    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Création de site internet pour ' . $metier,
        'serviceType' => 'Création de site internet',
        'url' => 'https://pertec.fr' . $chemin,
        'areaServed' => $zone === 'France' ? ['@type' => 'Country', 'name' => 'France'] : ['@type' => 'AdministrativeArea', 'name' => $zone],
        'offers' => [
            '@type' => 'Offer',
            'price' => '{{vitrine}}',
            'priceCurrency' => 'EUR',
            'description' => 'Site internet à partir de {{vitrine}} €/mois (engagement {{engagement}} mois)',
            'priceSpecification' => [
                '@type' => 'UnitPriceSpecification',
                'price' => '{{vitrine}}',
                'priceCurrency' => 'EUR',
                'unitCode' => 'MON',
                'billingDuration' => 'P24M'
            ]
        ],
        'provider' => schema_entreprise(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

/**
 * URL d'un fichier statique avec sa date de modification (ex. /css/style.css?v=1760280000).
 * Après chaque déploiement, les navigateurs voient une nouvelle adresse et
 * rechargent le fichier : plus besoin de vider le cache.
 */
/**
 * Versions allégées d'une capture de réalisation (images/portfolio/x-480.webp et x-800.webp) :
 * attributs srcset/sizes à placer dans la balise <img>. Le navigateur choisit la plus petite suffisante.
 */
function portfolio_srcset(string $image, string $sizes = '(max-width: 760px) 260px, 400px'): string {
    // Sur mobile l'image fait ~340 px ; « 260px » fait choisir la version 800 px même sur un écran x3.
    $base = '/images/portfolio/' . preg_replace('/\.webp$/', '', basename($image));
    $racine = dirname(__DIR__);
    if (!is_file($racine . $base . '-480.webp') || !is_file($racine . $base . '-800.webp')) return '';
    return ' srcset="' . $base . '-480.webp 480w, ' . $base . '-800.webp 800w, ' . $base . '.webp 1280w" sizes="' . $sizes . '"';
}

function asset(string $chemin): string {
    $fichier = dirname(__DIR__) . $chemin;
    return $chemin . (is_file($fichier) ? '?v=' . filemtime($fichier) : '');
}
