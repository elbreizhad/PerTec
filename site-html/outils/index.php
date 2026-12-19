<?php
require_once dirname(__DIR__) . '/config/site.php';
$pageTitle = 'Outils gratuits pour entreprises de sécurité privée | Pertec';
$pageDescription = 'Outils en ligne gratuits pour les sociétés de sécurité : générateur de planning d\'agents, modèle de rapport de ronde, main courante. Sans inscription.';
$canonicalUrl = '/outils/';
$activeMenu = 'outils';
$outils = [
    ['/outils/planning-agent-securite', '📅', 'Générateur de planning d\'agents de sécurité', 'Planning 2×12 h, 3×8 h ou 24 h/24 en quelques secondes. Congés en un clic, heures de nuit, dimanche et fériés pour la paie, envoi à chaque agent par SMS ou dans son agenda.'],
    ['/outils/rapport-de-ronde', '🔦', 'Modèle de rapport de ronde', 'À remplir sur téléphone pendant la ronde : heure en un toucher, photos des anomalies, parcours enregistré par site, envoi par e-mail ou PDF.'],
    ['/outils/main-courante', '📒', 'Modèle de main courante', 'Le journal de vacation du poste : événement horodaté en un bouton, alarmes et incidents mis en évidence, sauvegarde continue, envoi en fin de vacation.'],
];
$items = [];
foreach ($outils as $i => $o) {
    $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $o[2], 'url' => 'https://pertec.fr' . $o[0]];
}
$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'CollectionPage', 'name' => 'Outils gratuits pour la sécurité privée', 'url' => 'https://pertec.fr/outils/', 'inLanguage' => 'fr-FR', 'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://pertec.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Outils', 'item' => 'https://pertec.fr/outils/'],
        ]],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

require_once dirname(__DIR__) . '/includes/header.php';
?>

  <section class="page-header outil-header">
    <div class="container">
      <nav class="article-breadcrumb" aria-label="Fil d'Ariane"><a href="/">Accueil</a> › <span>Outils</span></nav>
      <div class="hero-badge" data-animate><span class="dot"></span>Gratuits · sans inscription · développés par Pertec</div>
      <h1 data-animate>Outils gratuits pour <span class="gradient-text">les entreprises de sécurité</span></h1>
      <p data-animate>Des outils simples pour gagner du temps au quotidien : planning des agents, rapports de ronde, main courante. Tout fonctionne dans votre navigateur, même sur téléphone : rien n'est envoyé sur internet, et votre travail est sauvegardé automatiquement sur votre appareil.</p>
    </div>
  </section>

  <section class="outil-zone">
    <div class="container">
      <div class="outils-grille">
<?php foreach ($outils as [$url, $ico, $titre, $desc]): ?>
        <a class="outil-carte" href="<?= $url ?>" data-animate>
          <span class="outil-ico" aria-hidden="true"><?= $ico ?></span>
          <h2><?= htmlspecialchars($titre) ?></h2>
          <p><?= htmlspecialchars($desc) ?></p>
          <span class="outil-lien">Ouvrir l'outil →</span>
        </a>
<?php endforeach; ?>
        <a class="outil-carte" href="/devis-detaille#esquisse" data-animate>
          <span class="outil-ico" aria-hidden="true">✨</span>
          <h2>Esquisse de votre futur site</h2>
          <p>Décrivez votre projet en quelques phrases : une esquisse de votre site se dessine et le devis se règle tout seul sur la formule conseillée.</p>
          <span class="outil-lien">Essayer →</span>
        </a>
      </div>

      <div class="article-cta glass-strong" style="margin-top: 3rem;">
        <h2>Besoin d'un outil adapté à votre organisation ?</h2>
        <p>Ces outils sont développés par Pertec : je suis développeur web à Évreux. Planning multi-sites, main courante partagée, application de ronde, espace client : je développe aussi des outils sur mesure, à partir de vos méthodes de travail, et des <a href="/secteurs/securite-privee" style="color:#fff;text-decoration:underline">sites internet pour les sociétés de sécurité</a>.</p>
        <div class="hero-buttons">
          <a href="/sur-mesure" class="btn btn-primary">Outils métier</a>
          <a href="/contact?projet=application" class="btn btn-secondary">Parler de mon projet</a>
        </div>
      </div>
    </div>
  </section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
