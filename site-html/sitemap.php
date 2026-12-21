<?php
/**
 * Sitemap généré à chaque appel - Pertec.fr (servi à l'adresse /sitemap.xml)
 * Pages fixes ci-dessous ; les articles de la rubrique Conseils sont ajoutés
 * automatiquement dès leur date de publication (includes/articles.php).
 */
require_once __DIR__ . '/includes/conseils.php';

$pages = [
    // [chemin, fréquence de mise à jour, priorité]
    ['/', 'weekly', '1.0'],
    ['/services', 'monthly', '0.9'],
    ['/referencement', 'monthly', '0.9'],
    ['/assistant-ia', 'monthly', '0.8'],
    ['/tarifs', 'monthly', '0.9'],
    ['/devis', 'monthly', '0.9'],
    ['/devis-detaille', 'monthly', '0.8'],
    ['/pack-creation', 'monthly', '0.8'],
    ['/realisations', 'monthly', '0.8'],
    ['/a-propos', 'monthly', '0.7'],
    ['/contact', 'monthly', '0.8'],
    ['/zone-intervention', 'monthly', '0.7'],
    ['/secteurs/', 'weekly', '0.8'],
    ['/sur-mesure', 'monthly', '0.6'],
    ['/developpeur-full-stack-ia', 'monthly', '0.7'],
    ['/creation-site-internet/evreux', 'monthly', '0.8'],
    ['/creation-site-internet/louviers', 'monthly', '0.7'],
    ['/creation-site-internet/vernon', 'monthly', '0.7'],
    ['/creation-site-internet/bernay', 'monthly', '0.7'],
    ['/creation-site-internet/dreux', 'monthly', '0.7'],
    ['/creation-site-internet/chartres', 'monthly', '0.7'],
    ['/creation-site-internet/pont-audemer', 'monthly', '0.7'],
    ['/creation-site-internet/val-de-reuil', 'monthly', '0.7'],
    ['/creation-site-internet/gisors', 'monthly', '0.7'],
    ['/creation-site-internet/les-andelys', 'monthly', '0.7'],
    ['/creation-site-internet/rouen', 'monthly', '0.7'],
    ['/creation-site-internet/le-havre', 'monthly', '0.7'],
    ['/secteurs/artisan', 'monthly', '0.8'],
    ['/secteurs/restaurant', 'monthly', '0.8'],
    ['/secteurs/commerces', 'monthly', '0.8'],
    ['/secteurs/professions-liberales', 'monthly', '0.8'],
    ['/secteurs/securite-privee', 'monthly', '0.9'],
    ['/secteurs/societe-gardiennage', 'monthly', '0.8'],
    ['/secteurs/centre-formation-securite', 'monthly', '0.8'],
    ['/outils/', 'monthly', '0.7'],
    ['/outils/planning-agent-securite', 'monthly', '0.9'],
    ['/outils/rapport-de-ronde', 'monthly', '0.8'],
    ['/outils/main-courante', 'monthly', '0.8'],
    ['/secteurs/vtc-taxi', 'monthly', '0.8'],
    ['/secteurs/eglise', 'monthly', '0.8'],
    ['/secteurs/pompes-funebres', 'monthly', '0.8'],
    ['/secteurs/auto-ecole', 'monthly', '0.8'],
    ['/secteurs/gite', 'monthly', '0.8'],
    ['/secteurs/agriculteur', 'monthly', '0.8'],
    ['/secteurs/club-sportif', 'monthly', '0.8'],
    ['/secteurs/artiste', 'monthly', '0.8'],
    ['/secteurs/therapeute', 'monthly', '0.8'],
    ['/secteurs/traiteur', 'monthly', '0.8'],
    ['/secteurs/assistante-maternelle', 'monthly', '0.8'],
    ['/secteurs/plombier', 'monthly', '0.8'],
    ['/secteurs/coiffeur', 'monthly', '0.8'],
    ['/mentions-legales', 'yearly', '0.3'],
    ['/politique-confidentialite', 'yearly', '0.3'],
    ['/conseils/', 'weekly', '0.7'],
];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
/**
 * Date de dernière modification d'une page fixe : celle de son fichier, ou du gabarit
 * qui porte son contenu (pages secteurs et villes) s'il est plus récent.
 */
function sitemap_lastmod(string $chemin): ?string {
    $fichier = __DIR__ . ($chemin === '/' ? '/index.php' : (substr($chemin, -1) === '/' ? $chemin . 'index.php' : $chemin . '.php'));
    if (!is_file($fichier)) {
        return null;
    }
    $dates = [filemtime($fichier)];
    if (strpos($chemin, '/secteurs/') === 0 && $chemin !== '/secteurs/') {
        $dates[] = filemtime(__DIR__ . '/includes/secteur-details.php');
    }
    if (strpos($chemin, '/creation-site-internet/') === 0) {
        $dates[] = filemtime(__DIR__ . '/includes/ville-details.php');
    }
    return date('Y-m-d', max($dates));
}

$articles = conseils_publies();
foreach ($pages as [$chemin, $frequence, $priorite]) {
    $maj = $chemin === '/conseils/' && $articles
        ? max(array_map(fn($a) => $a['modifie'] ?? $a['date'], $articles))
        : sitemap_lastmod($chemin);
    $lastmod = $maj ? "\n    <lastmod>$maj</lastmod>" : '';
    echo "  <url>\n    <loc>https://pertec.fr$chemin</loc>$lastmod\n    <changefreq>$frequence</changefreq>\n    <priority>$priorite</priority>\n  </url>\n";
}
foreach ($articles as $slug => $article) {
    $maj = $article['modifie'] ?? $article['date'];
    echo "  <url>\n    <loc>https://pertec.fr/conseils/$slug</loc>\n    <lastmod>$maj</lastmod>\n    <changefreq>monthly</changefreq>\n    <priority>0.8</priority>\n  </url>\n";
}
echo "</urlset>\n";
